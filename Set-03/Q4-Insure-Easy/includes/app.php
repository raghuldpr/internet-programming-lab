<?php

require __DIR__ . '/reports.php';

$app = [
    'title' => 'Insure Easy',
    'experiment' => 'CSA45 · Set 03 · Question 4',
    'description' => 'Compare health, auto and home cover. Manage customer policies, premium payments, claims and simulated alerts.',
    'roles' => ['Admin', 'Agent', 'User'],
    'register' => ['Agent', 'User'],
    'accounts' => ['Admin'],
    'sections' => [
        'plans' => [
            'title' => 'Compare insurance plans',
            'fields' => [
                'name' => ['label' => 'Plan', 'type' => 'text', 'required' => true],
                'coverage' => ['label' => 'Coverage', 'type' => 'textarea', 'required' => true],
                'price' => [
                    'label' => 'Annual premium (₹)',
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
                ['name' => 'Health Basic', 'coverage' => 'Demo hospital cover up to ₹200,000.', 'price' => 1200],
                ['name' => 'Auto Protect', 'coverage' => 'Demo repair cover up to ₹80,000.', 'price' => 1600],
                ['name' => 'Home Secure', 'coverage' => 'Demo home cover up to ₹300,000.', 'price' => 1900],
            ],
            'filters' => [],
            'price' => 'price',
        ],
        'customers' => [
            'title' => 'Customer accounts',
            'fields' => [
                'name' => ['label' => 'Customer name', 'type' => 'text', 'required' => true],
                'account' => ['label' => 'Customer username', 'type' => 'text', 'required' => true],
                'email' => ['label' => 'Customer email', 'type' => 'email', 'required' => true],
                'phone' => ['label' => 'Phone', 'type' => 'text', 'required' => true],
            ],
            'view' => ['Agent'],
            'create' => ['Agent'],
            'manage' => ['Admin'],
            'private' => true,
            'seed' => [
                [
                    'name' => 'Demo User',
                    'account' => 'user',
                    'email' => 'user@example.test',
                    'phone' => '555-0103',
                    'owner' => 'agent',
                ],
            ],
            'ownEdit' => true,
            'noDelete' => true,
            'intro' => 'New customers receive the local demonstration password LabDemo123.',
            'save' => static function ($record, $prior, &$data, $user) {
                $id = strtolower($record['account']);
                check(preg_match('/^[a-z0-9][a-z0-9_.-]{2,31}$/D', $id) === 1, 'Use a valid username.');
                check(!$prior || $prior['account'] === $id, 'Keep the customer username when editing.');
                if (!$prior) {
                    check(!isset($data['accounts'][$id]), 'This username already exists.');
                    $data['accounts'][$id] = account($id, $record['name'], 'LabDemo123', 'User', 'Active');
                }
                foreach (['name','email','phone'] as $field) $data['accounts'][$id][$field] = $record[$field];
                $record['account'] = $id;
                return $record;
            },
        ],
        'policies' => [
            'title' => 'Customer policies',
            'fields' => [
                'name' => ['label' => 'Policy title', 'type' => 'text', 'required' => true],
                'plan' => ['label' => 'Insurance plan', 'type' => 'select', 'required' => true, 'ref' => 'plans'],
                'customer' => ['label' => 'Customer', 'type' => 'select', 'required' => true, 'ref' => 'customers'],
                'due' => ['label' => 'Renewal date', 'type' => 'date', 'required' => true],
                'beneficiary' => ['label' => 'Beneficiary', 'type' => 'text', 'required' => true],
            ],
            'view' => ['Agent', 'User'],
            'create' => ['Agent'],
            'manage' => ['Admin'],
            'private' => true,
            'seed' => [
                [
                    'name' => 'Sample health cover',
                    'plan' => 'plans-1',
                    'customer' => 'customers-1',
                    'due' => '@+28d',
                    'beneficiary' => 'Demo User',
                    'owner' => 'agent',
                    'account' => 'user',
                    'premium' => 1200,
                    'status' => 'Active',
                ],
            ],
            'ownEdit' => true,
            'assigned' => 'account',
            'noDelete' => true,
            'save' => static function ($record, $prior, &$data, $user) {
                $customer = reference($data,'customers',$record['customer']);
                check($user['role'] === 'Admin' || $customer['owner'] === $user['id'], 'Choose one of your customers.');
                $plan = reference($data,'plans',$record['plan']);
                $record['account'] = $customer['account'];
                $record['premium'] = $plan['price'];
                $record['status'] = $record['status'] ?? 'Active';
                return $record;
            },
            'columns' => [
                'premium' => ['label' => 'Premium (₹)', 'type' => 'text', 'required' => true],
                'status' => ['label' => 'Status', 'type' => 'text', 'required' => true],
            ],
            'actions' => [
                'beneficiary' => [
                    'label' => 'Update beneficiary',
                    'roles' => ['User'],
                    'fields' => [
                        'name' => ['label' => 'Beneficiary', 'type' => 'text', 'required' => true],
                    ],
                    'record' => true,
                    'owner' => false,
                    'run' => static function ($values, $row, &$data, $user) {
                        $data['records']['policies'][$row['id']]['beneficiary'] = $values['name'];
                    },
                ],
                'renew' => [
                    'label' => 'Pay premium (demo)',
                    'roles' => ['User'],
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
                        $id = newId('PAY');
                        $data['records']['payments'][$id] = ['id'=>$id,'owner'=>$user['id'],'created'=>date('Y-m-d H:i:s'),
                            'name'=>$row['name'],'amount'=>$row['premium'],'method'=>$values['method']];
                        $renewal = max(date('Y-m-d'), $row['due']);
                        $data['records']['policies'][$row['id']]['due'] = date('Y-m-d', strtotime($renewal . ' +1 year'));
                    },
                ],
                'sms' => [
                    'label' => 'Send demo SMS alert',
                    'roles' => ['Agent', 'Admin'],
                    'fields' => [
                        'message' => ['label' => 'Alert', 'type' => 'textarea', 'required' => true],
                    ],
                    'record' => true,
                    'owner' => false,
                    'run' => static function ($values, $row, &$data, $user) {
                        $id = newId('SMS');
                        $data['records']['alerts'][$id] = ['id'=>$id,'owner'=>$row['account'],'created'=>date('Y-m-d H:i:s'),
                            'name'=>$row['name'],'message'=>$values['message']];
                    },
                ],
            ],
        ],
        'alerts' => [
            'title' => 'Renewal and SMS alerts',
            'fields' => [],
            'view' => ['User'],
            'create' => [],
            'manage' => [],
            'private' => true,
            'seed' => [],
            'columns' => [
                'name' => ['label' => 'Policy', 'type' => 'text', 'required' => true],
                'message' => ['label' => 'Message (simulated)', 'type' => 'text', 'required' => true],
            ],
            'panel' => static function ($data, $user) {
                foreach (rows($data,'policies') as $policy) {
                    if ($policy['account'] === $user['id'] && $policy['due'] <= date('Y-m-d',strtotime('+30 days'))) {
                        echo '<p>Renewal reminder: ' . h($policy['name']) . ' · Due ' . h($policy['due']) . '</p>';
                    }
                }
            },
        ],
        'payments' => [
            'title' => 'Premium payments',
            'fields' => [],
            'view' => ['User'],
            'create' => [],
            'manage' => [],
            'private' => true,
            'seed' => [],
            'receipt' => 'receipt',
            'columns' => [
                'name' => ['label' => 'Policy', 'type' => 'text', 'required' => true],
                'method' => ['label' => 'Method', 'type' => 'text', 'required' => true],
                'amount' => ['label' => 'Amount (₹)', 'type' => 'text', 'required' => true],
            ],
        ],
        'claims' => [
            'title' => 'Claims and applications',
            'fields' => [
                'name' => ['label' => 'Subject', 'type' => 'text', 'required' => true],
                'kind' => [
                    'label' => 'Request type',
                    'type' => 'select',
                    'required' => true,
                    'options' => ['Claim', 'New policy application'],
                ],
                'plan' => ['label' => 'Plan', 'type' => 'select', 'required' => true, 'ref' => 'plans'],
                'description' => ['label' => 'Details', 'type' => 'textarea', 'required' => true],
                'proof' => ['label' => 'Supporting proof', 'type' => 'file', 'required' => false],
            ],
            'view' => ['User'],
            'create' => ['User'],
            'manage' => ['Admin'],
            'private' => true,
            'seed' => [],
            'staffFields' => [
                'status' => [
                    'label' => 'Status',
                    'type' => 'select',
                    'required' => false,
                    'options' => ['Submitted', 'Under review', 'Approved', 'Rejected'],
                ],
            ],
            'manageOnlyExisting' => true,
            'save' => static function ($record, $prior, &$data, $user) {
                $record['status'] = ($record['status'] ?? '') ?: 'Submitted';
                return $record;
            },
        ],
    ],
    'info' => [],
    'approval' => ['Agent'],
];
