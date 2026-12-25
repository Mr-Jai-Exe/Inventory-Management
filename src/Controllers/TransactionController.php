<?php

declare(strict_types=1);

namespace App\Controllers;

use App\App;
use App\Models\TransactionHistory;

class TransactionController extends Controller
{
    public function index(App $app): void
    {
        $this->requireAuth();

        $type = $this->input('action_type');
        // Use cached data instead of fresh queries
        $transactionHistory = new TransactionHistory();
        $transactions = $transactionHistory->all($type);

        $this->view('transactions/index', [
            'transactions' => $transactions,
            'type' => $type,
            'username' => $this->username(),
        ]);
    }

    public function export(App $app): void
    {
        $this->requireAuth();

        $type = $this->input('action_type');
        $transactions = (new TransactionHistory())->all($type);

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="transactions_export.csv"');
        $out = fopen('php://output', 'w');
        fputcsv($out, ['Trans ID', 'Item', 'Serial', 'Action', 'Quantity', 'Date', 'User', 'Notes']);
        foreach ($transactions as $t) {
            fputcsv($out, [
                $t['trans_id'], $t['item_name'], $t['serial_number'], $t['action_type'],
                $t['quantity'], $t['action_date'], $t['username'], $t['notes'],
            ]);
        }
        fclose($out);
        exit;
    }
}