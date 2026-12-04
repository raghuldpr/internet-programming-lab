<?php

require __DIR__ . '/reports.php';

$app = [
    'title' => 'Traffic FIR and Penalty Management',
    'experiment' => 'CSA45 · Set 10 · Question 2',
    'description' => 'File fictional FIR records with vehicle-owner details and proof photos. Search local traffic updates and download a case receipt.',
    'roles' => ['Admin', 'Police', 'User'],
    'register' => ['User'],
    'accounts' => ['Admin'],
    'sections' => [
        'rules' => [
            'title' => 'Traffic rules and demo penalties',
            'fields' => [
                'name' => ['label' => 'Rule', 'type' => 'text', 'required' => true],
                'amount' => [
                    'label' => 'Demo fine (₹)',
                    'type' => 'number',
                    'required' => true,
                    'min' => 0,
                    'max' => 100000000,
                    'step' => '0.01',
                ],
                'description' => ['label' => 'Rule description', 'type' => 'textarea', 'required' => true],
            ],
            'view' => ['*'],
            'create' => [],
            'manage' => ['Admin'],
            'private' => false,
            'seed' => [
                [
                    'name' => 'No helmet',
                    'amount' => 500,
                    'description' => 'Sample lab fine for a two-wheeler rider without a helmet.',
                ],
                [
                    'name' => 'Red signal violation',
                    'amount' => 1000,
                    'description' => 'Sample lab fine for passing a red traffic light.',
                ],
                [
                    'name' => 'Restricted parking',
                    'amount' => 400,
                    'description' => 'Sample lab fine for parking in a restricted area.',
                ],
            ],
            'filters' => [],
        ],
        'cases' => [
            'title' => 'Challans and FIR cases',
            'fields' => [
                'account' => [
                    'label' => 'Vehicle owner account',
                    'type' => 'select',
                    'required' => true,
                    'account' => ['User'],
                    'directory' => true,
                ],
                'name' => ['label' => 'Vehicle owner name', 'type' => 'text', 'required' => true],
                'vehicle' => ['label' => 'Vehicle registration', 'type' => 'text', 'required' => true],
                'violation' => ['label' => 'Violation or rule', 'type' => 'select', 'required' => true, 'ref' => 'rules'],
                'start' => ['label' => 'Incident date', 'type' => 'date', 'required' => true],
                'location' => ['label' => 'Incident location', 'type' => 'text', 'required' => true],
                'description' => ['label' => 'Case notes', 'type' => 'textarea', 'required' => true],
                'vehicle_photo' => [
                    'label' => 'Vehicle photo',
                    'type' => 'file',
                    'required' => false,
                    'accept' => ['image/jpeg', 'image/png', 'image/webp'],
                ],
                'proof' => [
                    'label' => 'Violation proof photo',
                    'type' => 'file',
                    'required' => false,
                    'accept' => ['image/jpeg', 'image/png', 'image/webp'],
                ],
                'status' => [
                    'label' => 'Case status',
                    'type' => 'select',
                    'required' => true,
                    'options' => ['Filed', 'Under review', 'Resolved', 'Closed'],
                ],
            ],
            'view' => ['User', 'Police'],
            'create' => ['Police'],
            'manage' => ['Police', 'Admin'],
            'private' => true,
            'seed' => [
                [
                    'account' => 'user',
                    'name' => 'Demo User',
                    'vehicle' => 'TN00-LAB-100',
                    'violation' => 'rules-1',
                    'start' => '@0d',
                    'location' => 'Demo central junction',
                    'description' => 'Fictional example for the lab.',
                    'status' => 'Filed',
                    'amount' => 500,
                    'owner' => 'police',
                ],
            ],
            'receipt' => 'FIR / challan',
            'prefix' => 'FIR',
            'filters' => ['status', 'start'],
            'columns' => [
                'amount' => ['label' => 'Demo penalty (₹)', 'type' => 'text', 'required' => true],
            ],
            'noDelete' => true,
            'save' => static function ($record, $prior, &$data, $user) {
                check($record['start'] <= date('Y-m-d'), 'The incident date cannot be in the future.');
                $rule = reference($data,'rules',$record['violation']);
                $record['amount'] = $rule['amount'];
                return $record;
            },
        ],
        'traffic' => [
            'title' => 'Simulated traffic updates',
            'fields' => [
                'name' => ['label' => 'Road', 'type' => 'text', 'required' => true],
                'location' => ['label' => 'Local location', 'type' => 'text', 'required' => true],
                'description' => ['label' => 'Status update', 'type' => 'textarea', 'required' => true],
            ],
            'view' => ['Police', 'Admin'],
            'create' => ['Police'],
            'manage' => ['Police', 'Admin'],
            'private' => false,
            'seed' => [
                [
                    'name' => 'Central junction',
                    'location' => 'Demo map grid C3',
                    'description' => 'Sample congestion near the bus stand.',
                ],
            ],
            'intro' => 'Local map placeholder: Central junction is grid C3 and the bus stand is D3. Traffic updates are saved locally for the demonstration.',
        ],
        'report' => [
            'title' => 'Daily traffic report',
            'fields' => [],
            'view' => ['Admin'],
            'create' => [],
            'manage' => [],
            'private' => false,
            'seed' => [],
            'panel' => static function ($data, $user) {
                showReport(rows($data, 'cases'), 'start', ['amount']);
            },
        ],
    ],
    'info' => [],
];
