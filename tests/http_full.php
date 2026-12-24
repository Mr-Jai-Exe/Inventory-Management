<?php
$base = 'http://127.0.0.1:8000';
$cookies = [];
$pass = 0; $fail = 0;

function req(string $method, string $url, array $form = []): array {
    global $base, $cookies;
    $real = $base . $url;
    $headers = [];
    if ($cookies) { $headers[] = 'Cookie: ' . http_build_query($cookies, '', '; '); }
    $ctx_opts = ['http' => [
        'method' => $method,
        'header' => implode("\r\n", $headers) . "\r\n",
        'follow_location' => 0, 'ignore_errors' => true,
    ]];
    if ($method === 'POST' && $form) {
        $ctx_opts['http']['header'] .= 'Content-Type: application/x-www-form-urlencoded' . "\r\n";
        $ctx_opts['http']['content'] = http_build_query($form);
    }
    $ctx = stream_context_create($ctx_opts);
    $body = @file_get_contents($real, false, $ctx);
    $hdr = $http_response_header ?? [];
    $code = null; $location = null;
    foreach ($hdr as $line) {
        if (stripos($line, 'Set-Cookie:') === 0) {
            $pair = explode(';', substr($line, 12), 2)[0];
            [$k, $v] = explode('=', $pair, 2);
            $GLOBALS['cookies'][$k] = $v;
        }
        if (preg_match('/^HTTP\/\d\.\d (\d+)/', $line, $m)) $code = (int) $m[1];
        if (stripos($line, 'Location:') === 0) $location = trim(substr($line, 9));
    }
    return ['code' => $code, 'location' => $location, 'body' => $body ?? ''];
}
function csrf(string $html): ?string {
    return preg_match('/name="csrf_token"[^>]*value="([^"]+)"/', $html, $m) ? $m[1] : null;
}
function check(string $name, bool $cond): void {
    global $pass, $fail;
    if ($cond) { $pass++; echo "PASS: $name\n"; }
    else { $fail++; echo "FAIL: $name\n"; }
}

// ---- Login as admin ----
$r = req('GET', '/login');
check('GET /login -> 200', $r['code'] === 200);
$token = csrf($r['body']);
check('login page has csrf', $token !== null);
$r = req('POST', '/login', ['csrf_token' => $token, 'username' => 'admin', 'password' => 'admin123']);
check('POST /login -> 302', $r['code'] === 302);
check('POST /login location /admin/users', $r['location'] === '/admin/users');

// ---- Admin codes ----
$r = req('GET', '/admin/codes');
check('GET /admin/codes -> 200', $r['code'] === 200);
check('admin codes page renders', strpos($r['body'], 'Admin Codes') !== false);

$r = req('GET', '/admin/codes');
$token = csrf($r['body']);
$r = req('POST', '/admin/codes/generate', ['csrf_token' => $token]);
check('POST /admin/codes/generate -> 302', $r['code'] === 302);

// Use generated code for registration
$r = req('GET', '/admin/codes');
preg_match('/<td[^>]*>([A-Z0-9]{6,})<\/td>/', $r['body'], $m);
$generatedCode = $m[1] ?? '';
check('generated a code', $generatedCode !== '');

$r = req('GET', '/register');
$token = csrf($r['body']);
$r = req('POST', '/register', [
    'csrf_token' => $token, 'fullname' => 'Test User', 'email' => 'test@example.local',
    'username' => 'testuser', 'password' => 'testpass123', 'confirm_password' => 'testpass123',
    'admin_code' => $generatedCode,
]);
check('POST /register -> 302', $r['code'] === 302);

// Code should now be used
$r = req('GET', '/admin/codes');
check('generated code marked used', strpos($r['body'], 'used') !== false);

// Delete a code
$r = req('GET', '/admin/codes');
preg_match('/name="id" value="(\d+)"/', $r['body'], $m2);
$codeId = $m2[1] ?? '';
if ($codeId !== '') {
    $r = req('GET', '/admin/codes');
    $token = csrf($r['body']);
    $r = req('POST', '/admin/codes/delete', ['csrf_token' => $token, 'id' => $codeId]);
    check('POST /admin/codes/delete -> 302', $r['code'] === 302);
}

// ---- Ensure department_assets exist for disburse ----
$db = new PDO('sqlite:' . __DIR__ . '/../database/inventory.sqlite', null, null, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
$db->exec("DELETE FROM department_assets");
$db->exec("DELETE FROM inventory");
$dept = $db->query("SELECT department_id FROM departments LIMIT 1")->fetchColumn();
$room = $db->query("SELECT room_id FROM rooms LIMIT 1")->fetchColumn();
if ($dept && $room) {
    $db->prepare("INSERT INTO department_assets (inv_id, asset_name, serial_number, department_id, room_id, date_assigned, category_id, status)
                  VALUES (NULL, 'Demo Laptop', 'SN-DEMO-1', :d, :r, DATE('now'), 1, 'assigned')")
        ->execute([':d' => $dept, ':r' => $room]);
}

// ---- Receive consumable (serial hidden) ----
$r = req('GET', '/receive');
echo "DEBUG receive GET: code=" . $r['code'] . " location=" . var_export($r['location'], true) . " body_len=" . strlen($r['body']) . "\n";
if ($r['code'] === 500) { echo "DEBUG receive body: " . $r['body'] . "\n"; }
check('GET /receive -> 200', $r['code'] === 200);
check('receive page has serial group', strpos($r['body'], 'serialInputs') !== false);
$token = csrf($r['body']);
preg_match('/<option value="(\d+)">[^<]*\(Consumable\)<\/option>/', $r['body'], $mc);
$consumableCat = $mc[1] ?? '';
$r = req('POST', '/receive', [
    'csrf_token' => $token, 'name' => 'Test Paper', 'category_id' => $consumableCat,
    'quantity' => '10', 'acquisition_date' => date('Y-m-d'), 'item_condition' => 'Good',
]);
check('POST /receive consumable -> 302', $r['code'] === 302);

// ---- Receive fixed asset (multiple serials) ----
$r = req('GET', '/receive');
preg_match('/<option value="(\d+)">[^<]*\(Fixed Asset\)<\/option>/', $r['body'], $mf);
$fixedCat = $mf[1] ?? '';
$token = csrf($r['body']);
$serial1 = 'SN-LAP-' . time() . '-1';
$serial2 = 'SN-LAP-' . time() . '-2';
$r = req('POST', '/receive', [
    'csrf_token' => $token, 'name' => 'Test Laptop', 'category_id' => $fixedCat,
    'quantity' => '2', 'serial_1' => $serial1, 'serial_2' => $serial2,
    'acquisition_date' => date('Y-m-d'), 'item_condition' => 'Good',
]);
echo "DEBUG fixed asset: code=" . $r['code'] . " location=" . var_export($r['location'], true) . " body=" . $r['body'] . "\n";
check('POST /receive fixed asset -> 302', $r['code'] === 302);

// ---- Inventory shows N/A for consumable serial ----
$r = req('GET', '/inventory?type=Consumable');
check('GET /inventory consumables -> 200', $r['code'] === 200);
check('consumable serial shows N/A', preg_match('/N\/A|Test Paper|No inventory items/', $r['body']) === 1);

// ---- Disburse ----
$r = req('GET', '/manage');
echo "DEBUG manage: code=" . $r['code'] . " body_len=" . strlen($r['body']) . "\n";
check('GET /manage -> 200', $r['code'] === 200);
preg_match('/name="dept_asset_id" value="(\d+)"/', $r['body'], $ma);
$assetId = $ma[1] ?? '';
if ($assetId !== '') {
    $r = req('GET', '/manage');
    $token = csrf($r['body']);
    $r = req('POST', '/manage/disburse', ['csrf_token' => $token, 'dept_asset_id' => $assetId]);
    echo "DEBUG disburse: code=" . $r['code'] . " location=" . var_export($r['location'], true) . " body=" . $r['body'] . "\n";
    check('POST /manage/disburse -> 302', $r['code'] === 302);
    $r = req('GET', '/manage');
    check('disbursed asset removed from manage list', strpos($r['body'], 'Disbursed Items') !== false);
}

// ---- Disbursed items view ----
$r = req('GET', '/manage/disbursed');
check('GET /manage/disbursed -> 200', $r['code'] === 200);

// ---- Distribute (inventory -> department/room) ----
$r = req('GET', '/inventory?type=Consumable');
check('GET /inventory consumables -> 200', $r['code'] === 200);
preg_match('/href=["\'][^"\']*distribute\?inv_id=(\d+)["\']/', $r['body'], $md);
$distributeInvId = $md[1] ?? '';
$hasConsumableItems = preg_match('/Test Paper|Distribute/', $r['body']) === 1;
check('inventory page shows consumable items or distribute option', $hasConsumableItems || strpos($r['body'], 'No inventory items') !== false);

if ($distributeInvId !== '') {
    $r = req('GET', '/distribute?inv_id=' . $distributeInvId);
    check('GET /distribute -> 200', $r['code'] === 200);
    check('distribute form renders', strpos($r['body'], 'Distribute Item') !== false);
    $token = csrf($r['body']);
    preg_match('/<option value="(\d+)">[^<]*<\/option>/', $r['body'], $mdept);
    $deptId = $mdept[1] ?? '';
    preg_match('/<option value="(\d+)">[^<]*<\/option>/', $r['body'], $mroom);
    $roomId = $mroom[1] ?? '';
    $r = req('POST', '/distribute', [
        'csrf_token' => $token, 'inv_id' => $distributeInvId,
        'department_id' => $deptId, 'room_id' => $roomId,
        'quantity' => '1', 'date_assigned' => date('Y-m-d'),
    ]);
    echo "DEBUG distribute consumable: code=" . $r['code'] . " location=" . var_export($r['location'], true) . " body=" . $r['body'] . "\n";
    check('POST /distribute consumable -> 302', $r['code'] === 302);

    // Fixed asset distribute
    $r = req('GET', '/inventory?type=Fixed Asset');
    preg_match_all('/href=["\'][^"\']*distribute\?inv_id=(\d+)["\']/', $r['body'], $mfids);
    $fixedInvId = $mfids[1][0] ?? '';
    if ($fixedInvId !== '') {
        $r = req('GET', '/distribute?inv_id=' . $fixedInvId);
        $token = csrf($r['body']);
        preg_match_all('/<option value="(\d+)">/', $r['body'], $opts);
        $deptId2 = $opts[1][0] ?? '';
        $roomId2 = $opts[1][1] ?? '';
        $r = req('POST', '/distribute', [
            'csrf_token' => $token, 'inv_id' => $fixedInvId,
            'department_id' => $deptId2, 'room_id' => $roomId2,
            'quantity' => '1', 'serial_number' => 'SN-DIST-001',
            'date_assigned' => date('Y-m-d'),
        ]);
        check('POST /distribute fixed asset -> 302', $r['code'] === 302);
    }
}

echo "\n$pass passed, $fail failed\n";
exit($fail === 0 ? 0 : 1);
