<?php

require __DIR__ . '/reports.php';

$app = [
    'title' => 'Solid Waste Management System',
    'experiment' => 'CSA45 · Set 05 · Question 2',
    'description' => 'Record bin loads, generate collection routes and follow public complaints.',
    'roles' => ['Admin', 'Public', 'Driver'],
    'register' => ['Public'],
    'accounts' => ['Admin'],
    'sections' => [
        'bins' => [
            'title' => 'Garbage bins',
            'fields' => [
                'name' => ['label' => 'Bin identifier', 'type' => 'text', 'required' => true],
                'zone' => [
                    'label' => 'Zone',
                    'type' => 'select',
                    'required' => true,
                    'options' => ['North', 'Central', 'South'],
                ],
                'location' => ['label' => 'Landmark', 'type' => 'text', 'required' => true],
                'sequence' => ['label' => 'Collection order', 'type' => 'number', 'required' => true, 'min' => 1, 'max' => 100],
                'capacity' => ['label' => 'Capacity (kg)', 'type' => 'number', 'required' => true, 'min' => 1, 'max' => 5000],
                'load' => ['label' => 'Current load (kg)', 'type' => 'number', 'required' => true, 'min' => 0, 'max' => 5000],
            ],
            'view' => ['Admin'],
            'create' => ['Admin'],
            'manage' => ['Admin'],
            'private' => false,
            'seed' => [
                [
                    'name' => 'North Market Bin',
                    'zone' => 'North',
                    'location' => 'Market entrance',
                    'sequence' => 1,
                    'capacity' => 160,
                    'load' => 80,
                ],
                [
                    'name' => 'North School Bin',
                    'zone' => 'North',
                    'location' => 'School gate',
                    'sequence' => 2,
                    'capacity' => 120,
                    'load' => 50,
                ],
                [
                    'name' => 'Central Park Bin',
                    'zone' => 'Central',
                    'location' => 'Park gate',
                    'sequence' => 1,
                    'capacity' => 180,
                    'load' => 85,
                ],
            ],
            'filters' => ['zone'],
            'save' => static function ($record, $prior, &$data, $user) {
                check((int) $record['load'] <= (int) $record['capacity'], 'Load exceeds capacity.');
                return $record;
            },
        ],
        'routes' => [
            'title' => 'Assigned collection routes',
            'fields' => [
                'name' => ['label' => 'Shift', 'type' => 'text', 'required' => true],
                'zone' => [
                    'label' => 'Zone',
                    'type' => 'select',
                    'required' => true,
                    'options' => ['North', 'Central', 'South'],
                ],
                'driver' => [
                    'label' => 'Driver',
                    'type' => 'select',
                    'required' => true,
                    'account' => ['Driver'],
                ],
                'start' => ['label' => 'Work date', 'type' => 'date', 'required' => true],
            ],
            'view' => ['Driver'],
            'create' => ['Admin'],
            'manage' => ['Admin'],
            'private' => true,
            'seed' => [
                [
                    'name' => 'Morning pickup',
                    'zone' => 'North',
                    'driver' => 'driver',
                    'start' => '@0d',
                    'stops' => 'North Market Bin → North School Bin → Transfer station',
                    'status' => 'Assigned',
                    'load' => 0,
                ],
            ],
            'assigned' => 'driver',
            'columns' => [
                'stops' => ['label' => 'Generated route', 'type' => 'text', 'required' => true],
                'status' => ['label' => 'Status', 'type' => 'text', 'required' => true],
                'load' => ['label' => 'Collected load (kg)', 'type' => 'text', 'required' => true],
            ],
            'save' => static function ($record, $prior, &$data, $user) {
                $stops = array_values(array_filter(rows($data,'bins'), fn($bin) => $bin['zone'] === $record['zone']));
                usort($stops, fn($a,$b) => (int) $a['sequence'] <=> (int) $b['sequence']);
                check((bool) $stops, 'Create bins for this zone first.');
                $record['stops'] = implode(' → ', array_merge(array_column($stops,'name'), ['Transfer station']));
                $record['status'] = $prior['status'] ?? 'Assigned';
                $record['load'] = $prior['load'] ?? 0;
                return $record;
            },
            'actions' => [
                'start_route' => [
                    'label' => 'Select route',
                    'roles' => ['Driver'],
                    'fields' => [],
                    'record' => true,
                    'owner' => false,
                    'run' => static function ($values, $row, &$data, $user) {
                        check($row['start'] === date('Y-m-d') && $row['status'] === 'Assigned','Choose an assigned route for today.');
                        $data['records']['routes'][$row['id']]['status'] = 'In progress';
                    },
                ],
                'load' => [
                    'label' => 'Update collection load',
                    'roles' => ['Driver'],
                    'fields' => [
                        'load' => ['label' => 'Collected load (kg)', 'type' => 'number', 'required' => true, 'min' => 0, 'max' => 10000],
                        'status' => [
                            'label' => 'Work status',
                            'type' => 'select',
                            'required' => true,
                            'options' => ['In progress', 'Completed'],
                        ],
                    ],
                    'record' => true,
                    'owner' => false,
                    'run' => static function ($values, $row, &$data, $user) {
                        check($row['status'] === 'In progress','Select this route first.');
                        $data['records']['routes'][$row['id']]['load'] = $values['load'];
                        $data['records']['routes'][$row['id']]['status'] = $values['status'];
                    },
                ],
            ],
        ],
        'complaints' => [
            'title' => 'Public complaints',
            'fields' => [
                'name' => ['label' => 'Subject', 'type' => 'text', 'required' => true],
                'location' => ['label' => 'Location', 'type' => 'text', 'required' => true],
                'details' => ['label' => 'Description', 'type' => 'textarea', 'required' => true],
            ],
            'view' => ['Public'],
            'create' => ['Public'],
            'manage' => ['Admin'],
            'private' => true,
            'seed' => [],
            'staffFields' => [
                'status' => [
                    'label' => 'Status',
                    'type' => 'select',
                    'required' => false,
                    'options' => ['Open', 'Assigned', 'Resolved'],
                ],
            ],
            'manageOnlyExisting' => true,
            'save' => static function ($record, $prior, &$data, $user) {
                $record['status'] = ($record['status'] ?? '') ?: 'Open';
                return $record;
            },
        ],
        'report' => [
            'title' => 'Garbage collection report',
            'fields' => [],
            'view' => ['Admin'],
            'create' => [],
            'manage' => [],
            'private' => false,
            'seed' => [],
            'panel' => static function ($data, $user) {
                showReport(rows($data, 'routes'), 'zone', ['load']);
            },
        ],
        'bin_report' => [
            'title' => 'Bin capacity report',
            'fields' => [],
            'view' => ['Admin'],
            'create' => [],
            'manage' => [],
            'private' => false,
            'seed' => [],
            'panel' => static function ($data, $user) {
                showReport(rows($data, 'bins'), 'zone', ['capacity', 'load']);
            },
        ],
    ],
    'info' => [],
];
