<?php
$base = 'http://127.0.0.1:8000';
$cookies = [];

function req(string $method, string $url, array $form = []): array {
    global $base, $cookies;
    $real = $base . $url;
    $headers = [];
    if ($cookies) {
        $headers[] = 'Cookie: ' . http_build_query($cookies, '', '; ');
    }
    $ctx_opts = ['http' => [
        'method' => $method,
        'header' => implode("\r\n", $headers) . "\r\n",
        'follow_location' => 0,
        'ignore_errors' => true,
    ]];
    if ($method === 'POST' && $form) {
        $ctx_opts['http']['header'] .= 'Content-Type: application/x-www-form-urlencoded' . "\r\n";
        $ctx_opts['http']['content'] = http_build_query($form);
    }
    $ctx = stream_context_create($ctx_opts);
    $body = @file_get_contents($real, false, $ctx);
    $hdr = $http_response_header ?? [];
    foreach ($hdr as $line) {
        if (stripos($line, 'Set-Cookie:') === 0) {
            $pair = explode(';', substr($line, 12), 2)[0];
            [$k, $v] = explode('=', $pair, 2);
            $GLOBALS['cookies'][$k] = $v;
        }
        if (stripos($line, 'Location:') === 0) {
            return ['code' => null, 'location' => trim(substr($line, 9)), 'body' => $body];
        }
    }
    $code = null;
    foreach ($hdr as $line) {
        if (preg_match('/^HTTP\/\d\.\d (\d+)/', $line, $m)) {
            $code = (int) $m[1];
        }
    }
    return ['code' => $code, 'location' => null, 'body' => $body];
}

function csrf(string $html): ?string {
    if (preg_match('/name="csrf_token"[^>]*value="([^"]+)"/', $html, $m)) {
        return $m[1];
    }
    return null;
}

$pass = 0; $fail = 0;
function check(string $name, bool $cond): void {
    global $pass, $fail;
    if ($cond) { $pass++; echo "PASS: $name\n"; }
    else { $fail++; echo "FAIL: $name\n"; }
}

// 1. GET /login
$r = req('GET', '/login');
check('GET /login -> 200', $r['code'] === 200);
$token = csrf($r['body']);
check('login page has csrf token', $token !== null);

// 2. POST /login admin/admin123
$r = req('POST', '/login', ['csrf_token' => $token, 'username' => 'admin', 'password' => 'admin123']);
check('POST /login redirects to /admin/users', $r['location'] === '/admin/users');

// 3. GET /admin/users (admin)
$r = req('GET', '/admin/users');
check('GET /admin/users -> 200', $r['code'] === 200);
check('admin page lists admin user', strpos($r['body'], 'admin') !== false);

// 4. GET /dashboard
$r = req('GET', '/dashboard');
check('GET /dashboard -> 200', $r['code'] === 200);

// 5. Invalid login bounces back to /login
$r = req('POST', '/login', ['csrf_token' => csrf(file_get_contents($base . '/login')), 'username' => 'nope', 'password' => 'wrong']);
check('invalid login redirects back to /login', $r['location'] === '/login');

// 6. Re-login to restore valid session
$r = req('POST', '/login', ['csrf_token' => csrf(file_get_contents($base . '/login')), 'username' => 'admin', 'password' => 'admin123']);
check('re-login redirects to /admin/users', $r['location'] === '/admin/users');

// 7. Feature pages while logged in
$r = req('GET', '/inventory');
check('GET /inventory -> 200', $r['code'] === 200);

$r = req('GET', '/receive');
check('GET /receive -> 200', $r['code'] === 200);

$r = req('GET', '/manage');
check('GET /manage -> 200', $r['code'] === 200);

$r = req('GET', '/transactions');
check('GET /transactions -> 200', $r['code'] === 200);

$r = req('GET', '/category');
check('GET /category -> 200', $r['code'] === 200);

$r = req('GET', '/admin/codegen');
check('GET /admin/codegen -> 200', $r['code'] === 200);

// 8. CSV exports
$r = req('GET', '/inventory/export');
check('GET /inventory/export -> 200', $r['code'] === 200);

$r = req('GET', '/transactions/export');
check('GET /transactions/export -> 200', $r['code'] === 200);

// 9. Admin codegen produces a 6-hex code
$r = req('GET', '/admin/codegen');
check('admin codegen page has a code', preg_match('/[0-9a-f]{6}/', $r['body']) === 1);

echo "\n$pass passed, $fail failed\n";
exit($fail === 0 ? 0 : 1);
