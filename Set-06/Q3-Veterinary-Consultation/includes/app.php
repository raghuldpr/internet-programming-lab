<?php

require __DIR__ . '/reports.php';

$app = [
    'title' => 'Veterinary Consultation',
    'experiment' => 'CSA45 · Set 06 · Question 3',
    'description' => 'Use local clinic subscriptions and sample consultation records to demonstrate farmer and doctor workflows.',
    'roles' => ['Farmer', 'Doctor'],
    'register' => ['Farmer', 'Doctor'],
    'accounts' => [],
    'sections' => [
        'doctors' => [
            'title' => 'Doctors and clinics',
            'fields' => [
                'name' => ['label' => 'Doctor', 'type' => 'text', 'required' => true],
                'type' => [
                    'label' => 'Clinic type',
                    'type' => 'select',
                    'required' => true,
                    'options' => ['Government CVH', 'Private clinic'],
                ],
                'location' => ['label' => 'Location', 'type' => 'text', 'required' => true],
                'fee' => [
                    'label' => 'Subscription fee (₹)',
                    'type' => 'number',
                    'required' => true,
                    'min' => 0,
                    'max' => 100000000,
                    'step' => '0.01',
                ],
                'details' => ['label' => 'Clinic and demo transfer details', 'type' => 'textarea', 'required' => true],
            ],
            'view' => ['*'],
            'create' => ['Doctor'],
            'manage' => [],
            'private' => false,
            'seed' => [
                [
                    'name' => 'Demo Dr. Nila',
                    'type' => 'Government CVH',
                    'location' => 'Madurai',
                    'fee' => 0,
                    'details' => 'Office hours 09:00–14:00.',
                    'owner' => 'doctor',
                ],
                [
                    'name' => 'Demo Dr. Anand',
                    'type' => 'Private clinic',
                    'location' => 'Chennai',
                    'fee' => 500,
                    'details' => 'Demo bank reference: VET-LAB.',
                    'owner' => 'doctor',
                ],
            ],
            'ownEdit' => true,
            'ownDelete' => true,
            'filters' => ['type', 'location'],
            'save' => static function ($record, $prior, &$data, $user) {
                if ($record['type'] === 'Government CVH') $record['fee'] = 0;
                return $record;
            },
        ],
        'subscriptions' => [
            'title' => 'Subscriptions and payments',
            'fields' => [
                'clinic' => ['label' => 'Doctor or clinic', 'type' => 'select', 'required' => true, 'ref' => 'doctors'],
                'method' => [
                    'label' => 'Demo payment method',
                    'type' => 'select',
                    'required' => true,
                    'options' => ['Free CVH', 'Bank transfer (demo)', 'EasyPaisa (demo)'],
                ],
            ],
            'view' => ['Farmer', 'Doctor'],
            'create' => ['Farmer'],
            'manage' => [],
            'private' => true,
            'seed' => [],
            'assigned' => 'doctor',
            'columns' => [
                'amount' => ['label' => 'Amount (₹)', 'type' => 'text', 'required' => true],
                'status' => ['label' => 'Status', 'type' => 'text', 'required' => true],
            ],
            'receipt' => 'subscription receipt',
            'save' => static function ($record, $prior, &$data, $user) {
                $doctor = reference($data,'doctors',$record['clinic']);
                foreach (rows($data,'subscriptions') as $item) check($item['clinic'] !== $record['clinic'] || $item['owner'] !== $user['id'], 'You already have this subscription.');
                check(($doctor['type'] === 'Government CVH') === ($record['method'] === 'Free CVH'), 'Select the free option for CVH or a demo payment method for a private clinic.');
                $record['doctor'] = $doctor['owner'];
                $record['amount'] = $doctor['fee'];
                $record['status'] = 'Active';
                return $record;
            },
        ],
        'cases' => [
            'title' => 'Consultation requests',
            'fields' => [
                'name' => ['label' => 'Animal and subject', 'type' => 'text', 'required' => true],
                'clinic' => ['label' => 'Doctor or clinic', 'type' => 'select', 'required' => true, 'ref' => 'doctors'],
                'symptoms' => ['label' => 'Symptoms', 'type' => 'textarea', 'required' => true],
                'image' => ['label' => 'Simulated image filename', 'type' => 'text', 'required' => false],
                'audio' => ['label' => 'Simulated audio filename', 'type' => 'text', 'required' => false],
                'video' => ['label' => 'Simulated video filename', 'type' => 'text', 'required' => false],
            ],
            'view' => ['Farmer', 'Doctor'],
            'create' => ['Farmer'],
            'manage' => [],
            'private' => true,
            'seed' => [],
            'assigned' => 'doctor',
            'columns' => [
                'status' => ['label' => 'Status', 'type' => 'text', 'required' => true],
                'reply' => ['label' => 'Doctor response', 'type' => 'text', 'required' => true],
                'farmer' => ['label' => 'Farmer', 'type' => 'text', 'required' => true],
            ],
            'filters' => ['status'],
            'receipt' => 'consultation report',
            'save' => static function ($record, $prior, &$data, $user) {
                $doctor = reference($data,'doctors',$record['clinic']);
                $active = false;
                foreach (rows($data,'subscriptions') as $item) {
                    if ($item['owner'] === $user['id'] && $item['clinic'] === $record['clinic'] && $item['status'] === 'Active') $active = true;
                }
                check($active, 'Subscribe to this clinic before creating a request.');
                $record['doctor'] = $doctor['owner'];
                $record['status'] = 'Submitted';
                $record['farmer'] = $user['name'];
                return $record;
            },
            'actions' => [
                'reply' => [
                    'label' => 'Post a response',
                    'roles' => ['Doctor'],
                    'fields' => [
                        'reply' => ['label' => 'Response', 'type' => 'textarea', 'required' => true],
                    ],
                    'record' => true,
                    'owner' => false,
                    'run' => static function ($values, $row, &$data, $user) {
                        $data['records']['cases'][$row['id']]['reply'] = $values['reply'];
                        $data['records']['cases'][$row['id']]['status'] = 'Completed';
                    },
                ],
            ],
        ],
        'cures' => [
            'title' => 'Cure and follow-up notes',
            'fields' => [
                'name' => ['label' => 'Topic', 'type' => 'text', 'required' => true],
                'details' => ['label' => 'Follow-up notes', 'type' => 'textarea', 'required' => true],
            ],
            'view' => ['*'],
            'create' => ['Doctor'],
            'manage' => [],
            'private' => false,
            'seed' => [
                [
                    'name' => 'Sample follow-up',
                    'details' => 'Record observations and arrange a follow-up visit with the attending veterinarian.',
                    'owner' => 'doctor',
                ],
            ],
            'ownEdit' => true,
            'ownDelete' => true,
        ],
        'news' => [
            'title' => 'Clinic news',
            'fields' => [
                'name' => ['label' => 'Headline', 'type' => 'text', 'required' => true],
                'details' => ['label' => 'Update', 'type' => 'textarea', 'required' => true],
            ],
            'view' => ['*'],
            'create' => ['Doctor'],
            'manage' => [],
            'private' => false,
            'seed' => [
                [
                    'name' => 'Demo clinic hours',
                    'details' => 'The sample public clinic is open weekday mornings.',
                    'owner' => 'doctor',
                ],
            ],
            'ownEdit' => true,
            'ownDelete' => true,
        ],
        'feedback' => [
            'title' => 'Feedback',
            'fields' => [
                'clinic' => ['label' => 'Clinic', 'type' => 'select', 'required' => true, 'ref' => 'doctors'],
                'message' => ['label' => 'Comments', 'type' => 'textarea', 'required' => true],
            ],
            'view' => ['Farmer', 'Doctor'],
            'create' => ['Farmer'],
            'manage' => [],
            'private' => true,
            'seed' => [],
            'assigned' => 'doctor',
            'save' => static function ($record, $prior, &$data, $user) {
                $record['doctor'] = reference($data,'doctors',$record['clinic'])['owner'];
                return $record;
            },
        ],
    ],
    'info' => [],
];
