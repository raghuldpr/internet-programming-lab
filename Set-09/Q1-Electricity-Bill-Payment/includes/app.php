<?php

require __DIR__ . '/reports.php';
require __DIR__ . '/billing.php';

$app = [
    'title' => 'Electricity Bill Payment',
    'experiment' => 'CSA45 · Set 09 · Question 1',
    'description' => 'Inspect two-month electricity bills, calculate the specified domestic or commercial tariff and pay with a simulated method.',
    'roles' => ['Admin', 'Customer'],
    'register' => ['Customer'],
    'accounts' => ['Admin'],
    'sections' => [
        'bills' => [
            'title' => 'Bills and outstanding totals',
            'fields' => [
                'account' => [
                    'label' => 'Customer',
                    'type' => 'select',
                    'required' => true,
                    'account' => ['Customer'],
                ],
                'start' => ['label' => 'Period start', 'type' => 'date', 'required' => true],
                'end' => ['label' => 'Period end', 'type' => 'date', 'required' => true],
                'due' => ['label' => 'Last payment date', 'type' => 'date', 'required' => true],
                'connection' => [
                    'label' => 'Connection type',
                    'type' => 'select',
                    'required' => true,
                    'options' => ['Domestic', 'Commercial'],
                ],
                'units' => ['label' => 'Meter units', 'type' => 'number', 'required' => true, 'min' => 0, 'max' => 200],
            ],
            'view' => ['Customer'],
            'create' => [],
            'manage' => ['Admin'],
            'private' => true,
            'seed' => [
                [
                    'account' => 'customer',
                    'start' => '@-64d',
                    'end' => '@-5d',
                    'due' => '@-2d',
                    'charge' => 225,
                    'paid_on' => '',
                    'status' => 'Unpaid',
                    'connection' => 'Domestic',
                    'units' => 150,
                ],
            ],
            'noDelete' => true,
            'prefix' => 'BILL',
            'columns' => [
                'charge' => ['label' => 'Charge before fine (₹)', 'type' => 'text', 'required' => true],
                'status' => ['label' => 'Status', 'type' => 'text', 'required' => true],
                'paid_on' => ['label' => 'Paid on', 'type' => 'text', 'required' => true],
            ],
            'panel' => 'billSummary',
            'intro' => 'Tariff per question paper: domestic first 100 units at ₹1 each and next 100 at ₹2.50 each. Commercial first 100 at ₹2 each. Higher usage has no supplied rate. The daily fine is ₹10 per calendar day after the last payment date.',
            'save' => static function ($record, $prior, &$data, $user) {
                check($record['start'] <= $record['end'] && $record['end'] <= $record['due'], 'Order the period and last payment dates correctly.');
                if ($prior) check(billPaid($data,$prior['id']) === 0.0, 'A bill with payments cannot be edited.');
                foreach (rows($data,'bills') as $other) {
                    if ($other['id'] === $record['id'] || $other['account'] !== $record['account']) continue;
                    check($other['end'] < $record['start'] || $other['start'] > $record['end'], 'This customer already has a bill for an overlapping period.');
                }

                $units = (int) $record['units'];
                if ($record['connection'] === 'Commercial') {
                    check($units <= 100, 'The paper supplies only the first 100 commercial units.');
                    $record['charge'] = 2 * $units;
                } else {
                    $record['charge'] = min($units,100) + max(0,$units-100) * 2.50;
                }

                $record['paid_on'] = '';
                $record['status'] = $record['charge'] === 0 ? 'Paid' : 'Unpaid';
                if ($record['charge'] === 0) $record['paid_on'] = $record['due'];
                return $record;
            },
            'actions' => [
                'pay' => [
                    'label' => 'Pay bill (demo)',
                    'roles' => ['Customer'],
                    'fields' => [
                        'method' => [
                            'label' => 'Payment method',
                            'type' => 'select',
                            'required' => true,
                            'options' => ['Card (demo)', 'Net banking (demo)', 'Wallet (demo)'],
                        ],
                    ],
                    'record' => true,
                    'owner' => false,
                    'run' => static function ($values, $row, &$data, $user) {
                        payBill($data,$user,$row,$values,false);
                    },
                    'show' => static fn($row) => $row['status'] !== 'Paid',
                    'class' => 'confirm',
                ],
            ],
        ],
        'payments' => [
            'title' => 'Payment history and receipts',
            'fields' => [],
            'view' => ['Customer'],
            'create' => [],
            'manage' => [],
            'private' => true,
            'seed' => [],
            'seeAll' => ['Admin'],
            'columns' => [
                'bill' => ['label' => 'Bill', 'type' => 'text', 'required' => true],
                'amount' => ['label' => 'Amount paid (₹)', 'type' => 'text', 'required' => true],
                'status' => ['label' => 'Status', 'type' => 'text', 'required' => true],
                'method' => ['label' => 'Method', 'type' => 'text', 'required' => true],
                'fine' => ['label' => 'Fine at payment (₹)', 'type' => 'text', 'required' => true],
            ],
            'receipt' => 'receipt',
        ],
        'settings' => [
            'title' => 'Reminder and recurring settings',
            'fields' => [],
            'view' => ['Customer'],
            'create' => [],
            'manage' => [],
            'private' => false,
            'seed' => [],
            'intro' => 'These settings are stored locally for demonstration.',
            'panel' => static function ($data, $user) {
                $saved = $user['billing_settings'] ?? ['reminders'=>'Off','recurring'=>'Off'];
                echo '<p>Reminders: ' . h($saved['reminders']) . ' · Recurring payment: ' . h($saved['recurring']) . '</p>';
                if ($saved['reminders'] === 'On') {
                    foreach (rows($data,'bills') as $bill) {
                        if ($bill['account'] !== $user['id'] || $bill['status'] === 'Paid' || $bill['due'] > date('Y-m-d',strtotime('+7 days'))) continue;
                        echo '<p>Demo reminder: ' . h($bill['id']) . ' · Last payment date ' . h($bill['due']) . '.</p>';
                    }
                }
            },
            'actions' => [
                'settings' => [
                    'label' => 'Save billing preferences',
                    'roles' => ['Customer'],
                    'fields' => [
                        'reminders' => [
                            'label' => 'Demo notifications',
                            'type' => 'select',
                            'required' => true,
                            'options' => ['Off', 'On'],
                        ],
                        'recurring' => [
                            'label' => 'Demo recurring payments',
                            'type' => 'select',
                            'required' => true,
                            'options' => ['Off', 'On'],
                        ],
                    ],
                    'record' => false,
                    'owner' => false,
                    'run' => static function ($values, $row, &$data, $user) {
                        $data['accounts'][$user['id']]['billing_settings'] = $values;
                    },
                ],
            ],
        ],
    ],
    'info' => [],
];
