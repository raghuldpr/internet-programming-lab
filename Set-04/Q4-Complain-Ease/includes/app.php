<?php

require __DIR__ . '/reports.php';

$app = [
    'title' => 'Complain Ease',
    'experiment' => 'CSA45 · Set 04 · Question 4',
    'description' => 'Submit a complaint with supporting evidence and a local location, and track its assignment and resolution.',
    'roles' => ['Admin', 'Officer', 'User'],
    'register' => ['Officer', 'User'],
    'accounts' => ['Admin'],
    'sections' => [
        'complaints' => [
            'title' => 'Complaints and status',
            'fields' => [
                'name' => ['label' => 'Subject', 'type' => 'text', 'required' => true],
                'category' => [
                    'label' => 'Category',
                    'type' => 'select',
                    'required' => true,
                    'options' => ['Roads', 'Waste', 'Water', 'Other'],
                ],
                'description' => ['label' => 'Description', 'type' => 'textarea', 'required' => true],
                'location' => ['label' => 'Landmark or coordinates', 'type' => 'text', 'required' => true],
                'proof' => ['label' => 'Supporting proof', 'type' => 'file', 'required' => false],
            ],
            'view' => ['User', 'Officer'],
            'create' => ['User'],
            'manage' => ['Admin'],
            'private' => true,
            'seed' => [],
            'assigned' => 'officer',
            'ownEdit' => true,
            'staffFields' => [
                'officer' => [
                    'label' => 'Assigned officer',
                    'type' => 'select',
                    'required' => false,
                    'account' => ['Officer'],
                ],
            ],
            'columns' => [
                'status' => ['label' => 'Status', 'type' => 'text', 'required' => true],
                'resolution' => ['label' => 'Officer response', 'type' => 'text', 'required' => true],
                'work' => ['label' => 'Proof of work', 'type' => 'file', 'required' => false],
            ],
            'filters' => ['category', 'status'],
            'actions' => [
                'resolve' => [
                    'label' => 'Update status and proof',
                    'roles' => ['Officer', 'Admin'],
                    'fields' => [
                        'status' => [
                            'label' => 'Status',
                            'type' => 'select',
                            'required' => true,
                            'options' => ['Open', 'In progress', 'Resolved'],
                        ],
                        'resolution' => ['label' => 'Work description', 'type' => 'textarea', 'required' => true],
                        'work' => ['label' => 'Proof of work', 'type' => 'file', 'required' => false],
                    ],
                    'record' => true,
                    'owner' => false,
                    'run' => static function ($values, $row, &$data, $user) {
                        $item = &$data['records']['complaints'][$row['id']];
                        foreach ($values as $key => $value) $item[$key] = $value;
                    },
                ],
            ],
            'save' => static function ($record, $prior, &$data, $user) {
                $record['status'] = $prior['status'] ?? 'Open';
                return $record;
            },
        ],
        'feedback' => [
            'title' => 'Resolution feedback',
            'fields' => [
                'name' => ['label' => 'Subject', 'type' => 'text', 'required' => true],
                'message' => ['label' => 'Message', 'type' => 'textarea', 'required' => true],
                'complaint' => [
                    'label' => 'Complaint',
                    'type' => 'select',
                    'required' => true,
                    'ref' => 'complaints',
                    'labelField' => 'id',
                ],
            ],
            'view' => ['User'],
            'create' => ['User'],
            'manage' => ['Admin'],
            'private' => true,
            'seed' => [],
            'manageOnlyExisting' => true,
        ],
        'contact' => [
            'title' => 'Admin contact',
            'fields' => [],
            'view' => ['*'],
            'create' => [],
            'manage' => [],
            'private' => false,
            'seed' => [],
            'intro' => 'Demo help desk · complain-ease@example.test · 09:00–17:00.',
        ],
    ],
    'info' => [],
    'approval' => ['Officer'],
];
