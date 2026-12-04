<?php

require __DIR__ . '/reports.php';

$app = [
    'title' => 'On Road Vehicle Breakdown Assistance',
    'experiment' => 'CSA45 · Set 10 · Question 3',
    'description' => 'Search by locality to find approved, licensed mechanics. Manage business details and review customer feedback.',
    'roles' => ['Admin', 'Mechanic', 'User'],
    'register' => ['Mechanic', 'User'],
    'accounts' => ['Admin'],
    'sections' => [
        'mechanics' => [
            'title' => 'Find licensed mechanics',
            'fields' => [
                'name' => ['label' => 'Business name', 'type' => 'text', 'required' => true],
                'license' => ['label' => 'Licence number', 'type' => 'text', 'required' => true],
                'location' => ['label' => 'Service area or locality', 'type' => 'text', 'required' => true],
                'address' => ['label' => 'Address or landmark', 'type' => 'text', 'required' => true],
                'coordinates' => ['label' => 'Local map coordinates', 'type' => 'text', 'required' => true],
                'phone' => ['label' => 'Demo contact number', 'type' => 'text', 'required' => true],
                'description' => ['label' => 'Services offered', 'type' => 'textarea', 'required' => true],
            ],
            'view' => ['*'],
            'create' => ['Mechanic'],
            'manage' => ['Admin'],
            'private' => false,
            'seed' => [
                [
                    'name' => 'Lake Road Auto Care',
                    'license' => 'MECH-LAB-101',
                    'location' => 'Kodaikanal',
                    'address' => 'Near Lake Road junction',
                    'coordinates' => '10.235° N, 77.489° E',
                    'phone' => '555-0104',
                    'description' => 'Puncture repair and towing.',
                    'owner' => 'mechanic',
                ],
            ],
            'ownEdit' => true,
            'ownDelete' => true,
            'filters' => ['location'],
            'visible' => static function ($row, $data, $user) {
                $person = $data['accounts'][$row['owner']] ?? null;
                return ($user && ($user['role'] === 'Admin' || $user['id'] === $row['owner']))
                    || ($person && $person['role'] === 'Mechanic' && $person['status'] === 'Active' && trim($row['license']) !== '');
            },
            'save' => static function ($record, $prior, &$data, $user) {
                check(strlen($record['license']) >= 5, 'Enter the mechanic licence number.');
                return $record;
            },
            'intro' => 'Search by locality or business name. The directory lists active, approved mechanics with a licence number.',
        ],
        'feedback' => [
            'title' => 'Mechanic feedback',
            'fields' => [
                'business' => ['label' => 'Mechanic', 'type' => 'select', 'required' => true, 'ref' => 'mechanics'],
                'rating' => ['label' => 'Rating (1–5)', 'type' => 'number', 'required' => true, 'min' => 1, 'max' => 5],
                'message' => ['label' => 'Feedback', 'type' => 'textarea', 'required' => true],
            ],
            'view' => ['User', 'Mechanic'],
            'create' => ['User'],
            'manage' => ['Admin'],
            'private' => true,
            'seed' => [
                [
                    'business' => 'mechanics-1',
                    'rating' => 5,
                    'message' => 'Sample feedback for a tyre repair.',
                    'owner' => 'user',
                    'mechanic' => 'mechanic',
                ],
            ],
            'assigned' => 'mechanic',
            'manageOnlyExisting' => true,
            'save' => static function ($record, $prior, &$data, $user) {
                $record['mechanic'] = reference($data,'mechanics',$record['business'])['owner'];
                return $record;
            },
        ],
    ],
    'info' => [],
    'approval' => ['Mechanic'],
];
