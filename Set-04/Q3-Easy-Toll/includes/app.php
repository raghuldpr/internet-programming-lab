<?php

require __DIR__ . '/reports.php';
require __DIR__ . '/workflow.php';

$app = [
    'title' => 'Easy Toll',
    'experiment' => 'CSA45 · Set 04 · Question 3',
    'description' => 'Manage vehicles, apply for and renew a toll pass, and purchase simulated toll e-tickets.',
    'roles' => ['Admin', 'User'],
    'register' => ['User'],
    'accounts' => ['Admin'],
    'sections' => [
        'gates' => [
            'title' => 'Toll gates',
            'fields' => [
                'name' => ['label' => 'Toll gate', 'type' => 'text', 'required' => true],
                'location' => ['label' => 'Location', 'type' => 'text', 'required' => true],
                'price' => [
                    'label' => 'Single trip (₹)',
                    'type' => 'number',
                    'required' => true,
                    'min' => 0,
                    'max' => 100000000,
                    'step' => '0.01',
                ],
                'pass_fee' => [
                    'label' => 'Pass fee (₹)',
                    'type' => 'number',
                    'required' => true,
                    'min' => 0,
                    'max' => 100000000,
                    'step' => '0.01',
                ],
            ],
            'view' => ['*'],
            'create' => [],
            'manage' => ['Admin'],
            'private' => false,
            'seed' => [
                ['name' => 'East Coast Toll', 'location' => 'Chennai', 'price' => 60, 'pass_fee' => 750],
                ['name' => 'Trichy Bypass', 'location' => 'Trichy', 'price' => 45, 'pass_fee' => 590],
            ],
            'filters' => [],
        ],
        'vehicles' => [
            'title' => 'My vehicles',
            'fields' => [
                'name' => ['label' => 'Vehicle registration', 'type' => 'text', 'required' => true],
                'type' => [
                    'label' => 'Vehicle type',
                    'type' => 'select',
                    'required' => true,
                    'options' => ['Car', 'Van', 'Truck'],
                ],
            ],
            'view' => ['User'],
            'create' => ['User'],
            'manage' => ['Admin'],
            'private' => true,
            'seed' => [],
            'ownEdit' => true,
            'ownDelete' => true,
        ],
        'passes' => [
            'title' => 'Toll passes',
            'fields' => [
                'vehicle' => ['label' => 'Vehicle', 'type' => 'select', 'required' => true, 'ref' => 'vehicles'],
                'gate' => ['label' => 'Toll gate', 'type' => 'select', 'required' => true, 'ref' => 'gates'],
            ],
            'view' => ['User'],
            'create' => ['User'],
            'manage' => ['Admin'],
            'private' => true,
            'seed' => [],
            'prefix' => 'PASS',
            'columns' => [
                'status' => ['label' => 'Status', 'type' => 'text', 'required' => true],
                'code' => ['label' => 'Simulated QR', 'type' => 'text', 'required' => true],
                'valid_until' => ['label' => 'Valid until', 'type' => 'text', 'required' => true],
            ],
            'receipt' => 'pass',
            'actions' => [
                'approve' => [
                    'label' => 'Approve and generate demo QR',
                    'roles' => ['Admin'],
                    'fields' => [],
                    'record' => true,
                    'owner' => false,
                    'run' => static function ($values, $row, &$data, $user) {
                        $pass = &$data['records']['passes'][$row['id']];
                        $pass['status'] = 'Approved';
                        $pass['code'] = 'QR-DEMO:' . $row['id'];
                        $pass['valid_until'] = date('Y-m-d', strtotime('+30 days'));
                    },
                ],
                'renew' => [
                    'label' => 'Renew for 30 days (demo)',
                    'roles' => ['User'],
                    'fields' => [
                        'method' => [
                            'label' => 'Simulated payment method',
                            'type' => 'select',
                            'required' => true,
                            'options' => ['Card (demo)', 'Net banking (demo)', 'Lab toll wallet (demo)'],
                        ],
                    ],
                    'record' => true,
                    'owner' => true,
                    'run' => static function ($values, $row, &$data, $user) {
                        check($row['status'] === 'Approved', 'Only approved passes can be renewed.');
                        $gate = reference($data,'gates',$row['gate']);
                        $pass = &$data['records']['passes'][$row['id']];
                        $pass['valid_until'] = date('Y-m-d', strtotime(max(date('Y-m-d'),$pass['valid_until']) . ' +30 days'));
                        tollPayment($data,$user,$row['id'],(float) $gate['pass_fee'],$values['method'], 'Pass renewal');
                    },
                ],
            ],
            'save' => static function ($record, $prior, &$data, $user) {
                $record['status'] = $prior['status'] ?? 'Pending';
                return $record;
            },
        ],
        'tickets' => [
            'title' => 'Buy toll e-ticket',
            'fields' => [
                'vehicle' => ['label' => 'Vehicle', 'type' => 'select', 'required' => true, 'ref' => 'vehicles'],
                'gate' => ['label' => 'Toll gate', 'type' => 'select', 'required' => true, 'ref' => 'gates'],
                'start' => ['label' => 'Travel date', 'type' => 'date', 'required' => true],
                'method' => [
                    'label' => 'Simulated payment method',
                    'type' => 'select',
                    'required' => true,
                    'options' => ['Card (demo)', 'Net banking (demo)', 'Lab toll wallet (demo)'],
                ],
            ],
            'view' => ['User'],
            'create' => ['User'],
            'manage' => [],
            'private' => true,
            'seed' => [],
            'prefix' => 'ETKT',
            'columns' => [
                'amount' => ['label' => 'Paid (₹)', 'type' => 'text', 'required' => true],
                'code' => ['label' => 'Simulated QR', 'type' => 'text', 'required' => true],
                'status' => ['label' => 'Status', 'type' => 'text', 'required' => true],
            ],
            'receipt' => 'e-ticket',
            'save' => static function ($record, $prior, &$data, $user) {
                check($record['start'] >= date('Y-m-d'), 'Choose a current or future trip date.');
                $gate = reference($data,'gates',$record['gate']);
                $record['amount'] = $gate['price'];
                $record['code'] = 'QR-DEMO:' . $record['id'];
                $record['status'] = 'Paid';
                tollPayment($data,$user,$record['id'],(float) $record['amount'],$record['method'],'E-ticket');
                return $record;
            },
        ],
        'payments' => [
            'title' => 'Toll account and transactions',
            'fields' => [],
            'view' => ['User'],
            'create' => [],
            'manage' => [],
            'private' => true,
            'seed' => [],
            'seeAll' => ['Admin'],
            'columns' => [
                'name' => ['label' => 'Transaction', 'type' => 'text', 'required' => true],
                'reference' => ['label' => 'Ticket or pass', 'type' => 'text', 'required' => true],
                'amount' => ['label' => 'Amount (₹)', 'type' => 'text', 'required' => true],
                'method' => ['label' => 'Method', 'type' => 'text', 'required' => true],
            ],
            'receipt' => 'receipt',
            'panel' => static function ($data, $user) {
                if ($user['role'] !== 'User') return;
                $balance = (float) ($user['balance'] ?? 0);
                echo '<p>Demo toll wallet balance: ₹' . h(number_format($balance,2)) . '</p>';
            },
            'actions' => [
                'topup' => [
                    'label' => 'Top up demo toll balance',
                    'roles' => ['User'],
                    'fields' => [
                        'amount' => [
                            'label' => 'Top-up amount (₹)',
                            'type' => 'number',
                            'required' => true,
                            'min' => 1,
                            'max' => 100000000,
                            'step' => '0.01',
                        ],
                        'method' => [
                            'label' => 'Payment method',
                            'type' => 'select',
                            'required' => true,
                            'options' => ['Card (demo)', 'Net banking (demo)', 'Wallet (demo)'],
                        ],
                    ],
                    'record' => false,
                    'owner' => false,
                    'run' => static function ($values, $row, &$data, $user) {
                        $data['accounts'][$user['id']]['balance'] = round((float) ($user['balance'] ?? 0) + (float) $values['amount'],2);
                        tollPayment($data,$user,'Wallet',(float) $values['amount'],$values['method'],'Balance top-up');
                    },
                ],
            ],
        ],
    ],
    'info' => [],
];
