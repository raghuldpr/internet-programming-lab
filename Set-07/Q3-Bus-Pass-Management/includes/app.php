<?php

require __DIR__ . '/reports.php';
require __DIR__ . '/workflow.php';

$app = [
    'title' => 'Bus Pass Management System',
    'experiment' => 'CSA45 · Set 07 · Question 3',
    'description' => 'Apply for a student or route pass, renew by month and verify passes and tickets as a conductor.',
    'roles' => ['Admin', 'Conductor', 'User'],
    'register' => ['User'],
    'accounts' => ['Admin'],
    'sections' => [
        'buses' => [
            'title' => 'Buses',
            'fields' => [
                'name' => ['label' => 'Bus number', 'type' => 'text', 'required' => true],
                'capacity' => ['label' => 'Seat capacity', 'type' => 'number', 'required' => true, 'min' => 1, 'max' => 100],
                'location' => ['label' => 'Current location', 'type' => 'text', 'required' => true],
            ],
            'view' => ['*'],
            'create' => [],
            'manage' => ['Admin'],
            'private' => false,
            'seed' => [
                ['name' => 'Route Bus 42', 'capacity' => 45, 'location' => 'Central stop'],
            ],
            'filters' => [],
            'actions' => [
                'location' => [
                    'label' => 'Update bus location',
                    'roles' => ['Conductor'],
                    'fields' => [
                        'location' => ['label' => 'Current location', 'type' => 'text', 'required' => true],
                    ],
                    'record' => true,
                    'owner' => false,
                    'run' => static function ($values, $row, &$data, $user) {
                        $data['records']['buses'][$row['id']]['location'] = $values['location'];
                    },
                ],
            ],
        ],
        'routes' => [
            'title' => 'Routes',
            'fields' => [
                'name' => ['label' => 'Route name', 'type' => 'text', 'required' => true],
                'bus' => ['label' => 'Bus', 'type' => 'select', 'required' => true, 'ref' => 'buses'],
                'origin' => ['label' => 'From', 'type' => 'text', 'required' => true],
                'destination' => ['label' => 'To', 'type' => 'text', 'required' => true],
                'time' => ['label' => 'Time', 'type' => 'time', 'required' => true],
                'stops' => ['label' => 'Route stops', 'type' => 'textarea', 'required' => true],
                'monthly' => [
                    'label' => 'Monthly fee (₹)',
                    'type' => 'number',
                    'required' => true,
                    'min' => 0,
                    'max' => 100000000,
                    'step' => '0.01',
                ],
                'fare' => [
                    'label' => 'Ticket fare (₹)',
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
                [
                    'name' => 'Market Loop',
                    'bus' => 'buses-1',
                    'origin' => 'Central',
                    'destination' => 'Market',
                    'time' => '08:15',
                    'stops' => 'School stop → Library stop → Market',
                    'monthly' => 350,
                    'fare' => 25,
                ],
            ],
            'filters' => [],
        ],
        'passes' => [
            'title' => 'Bus passes',
            'fields' => [
                'name' => ['label' => 'Candidate name', 'type' => 'text', 'required' => true],
                'address' => ['label' => 'Address', 'type' => 'textarea', 'required' => true],
                'dob' => ['label' => 'Date of birth', 'type' => 'date', 'required' => true],
                'email' => ['label' => 'Email', 'type' => 'email', 'required' => true],
                'type' => [
                    'label' => 'Pass type',
                    'type' => 'select',
                    'required' => true,
                    'options' => ['Government school student', 'Other student', 'Working route pass'],
                ],
                'organization' => ['label' => 'School or employer', 'type' => 'text', 'required' => true],
                'route' => ['label' => 'Route', 'type' => 'select', 'required' => true, 'ref' => 'routes'],
                'months' => ['label' => 'Validity in months', 'type' => 'number', 'required' => true, 'min' => 1, 'max' => 12],
                'photo' => [
                    'label' => 'Candidate photo',
                    'type' => 'file',
                    'required' => false,
                    'accept' => ['image/jpeg', 'image/png', 'image/webp'],
                ],
                'method' => [
                    'label' => 'Payment method',
                    'type' => 'select',
                    'required' => true,
                    'options' => ['Card (demo)', 'Net banking (demo)', 'Wallet (demo)'],
                ],
            ],
            'view' => ['User'],
            'create' => ['User'],
            'manage' => ['Admin'],
            'private' => true,
            'seed' => [],
            'prefix' => 'PASS',
            'receipt' => 'bus pass',
            'columns' => [
                'status' => ['label' => 'Status', 'type' => 'text', 'required' => true],
                'amount' => ['label' => 'Amount paid (₹)', 'type' => 'text', 'required' => true],
                'valid_until' => ['label' => 'Valid until', 'type' => 'text', 'required' => true],
                'code' => ['label' => 'Simulated QR', 'type' => 'text', 'required' => true],
            ],
            'display' => ['name', 'type', 'route', 'months', 'status', 'amount', 'valid_until', 'code'],
            'noDelete' => true,
            'save' => static function ($record, $prior, &$data, $user) {
                check($record['dob'] < date('Y-m-d'), 'Date of birth must be in the past.');
                check(!$prior || $prior['status'] === 'Pending', 'Approved passes must be renewed through Renew.');
                $record['status'] = 'Pending';
                return $record;
            },
            'actions' => [
                'approve' => [
                    'label' => 'Approve and issue demo QR',
                    'roles' => ['Admin'],
                    'fields' => [],
                    'record' => true,
                    'owner' => false,
                    'run' => static function ($values, $row, &$data, $user) {
                        check($row['status'] === 'Pending','This pass is already approved.');
                        $route = reference($data,'routes',$row['route']);
                        $months = (int) $row['months'];
                        $fee = passFee($row,$route,$months);
                        $pass = &$data['records']['passes'][$row['id']];
                        $pass['status'] = 'Approved';
                        $pass['amount'] = $fee;
                        $pass['valid_until'] = date('Y-m-d', strtotime('+' . $months . ' months'));
                        $pass['code'] = 'QR-DEMO:' . $row['id'];
                        passPayment($data,$row,$fee,$row['method']);
                    },
                ],
                'renew' => [
                    'label' => 'Renew bus pass',
                    'roles' => ['User'],
                    'fields' => [
                        'months' => ['label' => 'Renewal months', 'type' => 'number', 'required' => true, 'min' => 1, 'max' => 12],
                        'method' => [
                            'label' => 'Payment method',
                            'type' => 'select',
                            'required' => true,
                            'options' => ['Card (demo)', 'Net banking (demo)', 'Wallet (demo)'],
                        ],
                    ],
                    'record' => true,
                    'owner' => true,
                    'run' => static function ($values, $row, &$data, $user) {
                        check($row['status'] === 'Approved', 'This pass has not been approved.');
                        $months = (int) $values['months'];
                        $route = reference($data,'routes',$row['route']);
                        $fee = passFee($row,$route,$months);
                        $pass = &$data['records']['passes'][$row['id']];
                        $pass['valid_until'] = date('Y-m-d', strtotime(max(date('Y-m-d'),$row['valid_until']) . ' +' . $months . ' months'));
                        $pass['amount'] += $fee;
                        passPayment($data,$row,$fee,$values['method']);
                    },
                ],
            ],
        ],
        'tickets' => [
            'title' => 'Bus tickets',
            'fields' => [
                'route' => ['label' => 'Route', 'type' => 'select', 'required' => true, 'ref' => 'routes'],
                'start' => ['label' => 'Travel date', 'type' => 'date', 'required' => true],
                'method' => [
                    'label' => 'Payment method',
                    'type' => 'select',
                    'required' => true,
                    'options' => ['Card (demo)', 'Net banking (demo)', 'Wallet (demo)'],
                ],
            ],
            'view' => ['User'],
            'create' => ['User'],
            'manage' => ['Admin'],
            'private' => true,
            'seed' => [],
            'prefix' => 'TKT',
            'columns' => [
                'amount' => ['label' => 'Fare (₹)', 'type' => 'text', 'required' => true],
                'status' => ['label' => 'Status', 'type' => 'text', 'required' => true],
            ],
            'receipt' => 'ticket',
            'save' => static function ($record, $prior, &$data, $user) {
                check(!$prior && $record['start'] >= date('Y-m-d'), 'Choose a current or future trip date for a new ticket.');
                $record['amount'] = reference($data,'routes',$record['route'])['fare'];
                $record['status'] = 'Paid';
                return $record;
            },
        ],
        'payments' => [
            'title' => 'Pass payments',
            'fields' => [],
            'view' => ['User'],
            'create' => [],
            'manage' => [],
            'private' => true,
            'seed' => [],
            'seeAll' => ['Admin'],
            'columns' => [
                'pass_id' => ['label' => 'Pass reference', 'type' => 'text', 'required' => true],
                'pass_' => ['label' => 'Pass', 'type' => 'text', 'required' => true],
                'amount' => ['label' => 'Amount (₹)', 'type' => 'text', 'required' => true],
                'method' => ['label' => 'Method', 'type' => 'text', 'required' => true],
                'pass' => ['label' => 'Pass reference', 'type' => 'text', 'required' => true],
            ],
            'display' => ['pass', 'amount', 'method'],
            'receipt' => 'receipt',
        ],
        'verify' => [
            'title' => 'Conductor verification',
            'fields' => [],
            'view' => ['Conductor'],
            'create' => [],
            'manage' => [],
            'private' => false,
            'seed' => [],
            'intro' => 'Paste the simulated QR text or enter a pass ID or ticket ID.',
            'actions' => [
                'verify' => [
                    'label' => 'Verify pass or ticket',
                    'roles' => ['Conductor'],
                    'fields' => [
                        'reference' => ['label' => 'Simulated QR / pass ID / ticket ID', 'type' => 'text', 'required' => true],
                    ],
                    'record' => false,
                    'owner' => false,
                    'run' => static function ($values, $row, &$data, $user) {
                        $id = strtoupper($values['reference']);
                        if (str_starts_with($id,'QR-DEMO:')) $id = substr($id,8);
                        $pass = rows($data,'passes')[$id] ?? null;
                        $ticket = rows($data,'tickets')[$id] ?? null;
                        if ($pass) {
                            check($pass['status'] === 'Approved' && $pass['valid_until'] >= date('Y-m-d'), 'Pass is pending or expired.');
                            $_SESSION['notice'] = 'Approved pass for ' . $pass['name'] . ' · Valid until ' . $pass['valid_until'];
                        } else {
                            check($ticket && $ticket['status'] === 'Paid' && $ticket['start'] === date('Y-m-d'), 'No valid ticket for today with that reference.');
                            $_SESSION['notice'] = 'Valid paid ticket ' . $id . '.';
                        }
                    },
                ],
            ],
        ],
    ],
    'info' => [],
];
