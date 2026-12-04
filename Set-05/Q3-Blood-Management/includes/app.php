<?php

require __DIR__ . '/reports.php';

$app = [
    'title' => 'Blood Management Information System',
    'experiment' => 'CSA45 · Set 05 · Question 3',
    'description' => 'Find sample donors and blood banks by blood group. Donors manage personal listings and hospitals update stock availability.',
    'roles' => ['Donor', 'Hospital'],
    'register' => ['Donor', 'Hospital'],
    'accounts' => [],
    'sections' => [
        'donors' => [
            'title' => 'Find donors',
            'fields' => [
                'name' => ['label' => 'Donor name', 'type' => 'text', 'required' => true],
                'group' => [
                    'label' => 'Blood group',
                    'type' => 'select',
                    'required' => true,
                    'options' => ['O+', 'O-', 'A+', 'A-', 'B+', 'B-', 'AB+', 'AB-'],
                ],
                'city' => ['label' => 'City', 'type' => 'text', 'required' => true],
                'availability' => [
                    'label' => 'Availability',
                    'type' => 'select',
                    'required' => true,
                    'options' => ['Available', 'Unavailable'],
                ],
            ],
            'view' => ['Donor', 'Hospital'],
            'create' => ['Donor'],
            'manage' => [],
            'private' => false,
            'seed' => [
                [
                    'name' => 'Anita (sample)',
                    'group' => 'O+',
                    'city' => 'Chennai',
                    'availability' => 'Available',
                    'owner' => 'donor',
                ],
                [
                    'name' => 'Vijay (sample)',
                    'group' => 'A-',
                    'city' => 'Madurai',
                    'availability' => 'Unavailable',
                    'owner' => 'sample',
                ],
            ],
            'ownEdit' => true,
            'ownDelete' => true,
            'filters' => ['group', 'city', 'availability'],
            'intro' => 'Search demo donor records by blood group and city. Sign in as a donor to register or update your own listing.',
            'save' => static function ($record, $prior, &$data, $user) {
                foreach (rows($data,'donors') as $row) check($row['owner'] !== $user['id'] || $row['id'] === $record['id'], 'Update your existing donor listing.');
                return $record;
            },
        ],
        'bank' => [
            'title' => 'Find blood banks',
            'fields' => [
                'name' => ['label' => 'Blood bank', 'type' => 'text', 'required' => true],
                'city' => ['label' => 'City', 'type' => 'text', 'required' => true],
                'group' => [
                    'label' => 'Blood group',
                    'type' => 'select',
                    'required' => true,
                    'options' => ['O+', 'O-', 'A+', 'A-', 'B+', 'B-', 'AB+', 'AB-'],
                ],
                'units' => ['label' => 'Available units', 'type' => 'number', 'required' => true, 'min' => 0, 'max' => 10000],
            ],
            'view' => ['Donor', 'Hospital'],
            'create' => ['Hospital'],
            'manage' => [],
            'private' => false,
            'seed' => [
                [
                    'name' => 'City Hospital (sample)',
                    'city' => 'Chennai',
                    'group' => 'O+',
                    'units' => 8,
                    'availability' => 'Available',
                    'owner' => 'hospital',
                ],
                [
                    'name' => 'Lake Hospital (sample)',
                    'city' => 'Madurai',
                    'group' => 'AB-',
                    'units' => 0,
                    'availability' => 'Unavailable',
                    'owner' => 'sample',
                ],
            ],
            'ownEdit' => true,
            'ownDelete' => true,
            'filters' => ['group', 'city', 'availability'],
            'columns' => [
                'availability' => ['label' => 'Availability', 'type' => 'text', 'required' => true],
            ],
            'save' => static function ($record, $prior, &$data, $user) {
                $record['availability'] = (int) $record['units'] > 0 ? 'Available' : 'Unavailable';
                return $record;
            },
        ],
        'personal' => [
            'title' => 'My donor information',
            'fields' => [],
            'view' => ['Donor'],
            'create' => [],
            'manage' => [],
            'private' => false,
            'seed' => [],
            'panel' => static function ($data, $user) {
                foreach (rows($data,'donors') as $row) {
                    if ($row['owner'] !== $user['id']) continue;
                    echo '<p>' . h($row['name'] . ' · ' . $row['group'] . ' · ' . $row['city'] . ' · ' . $row['availability']) . '</p>';
                    echo '<p><a href="' . h(formLink('donors',['edit'=>$row['id']])) . '">Edit donor information</a></p>';
                    return;
                }
                echo '<p><a href="?section=donors">Add donor information</a></p>';
            },
        ],
    ],
    'info' => [],
];
