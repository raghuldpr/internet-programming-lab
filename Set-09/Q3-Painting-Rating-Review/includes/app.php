<?php

require __DIR__ . '/reports.php';

$app = [
    'title' => 'Painting Rating and Review',
    'experiment' => 'CSA45 · Set 09 · Question 3',
    'description' => 'Browse scheduled paintings, submit ratings and see positive and negative feedback summaries.',
    'roles' => ['Admin', 'Owner', 'Customer'],
    'register' => ['Owner', 'Customer'],
    'accounts' => ['Admin'],
    'sections' => [
        'paintings' => [
            'title' => 'Paintings',
            'fields' => [
                'name' => ['label' => 'Painting', 'type' => 'text', 'required' => true],
                'description' => ['label' => 'Description', 'type' => 'textarea', 'required' => true],
                'image' => [
                    'label' => 'Painting image',
                    'type' => 'file',
                    'required' => false,
                    'accept' => ['image/jpeg', 'image/png', 'image/webp'],
                ],
                'sample' => ['label' => 'Sample painting', 'type' => 'asset', 'required' => true],
                'start' => ['label' => 'Display from', 'type' => 'date', 'required' => true],
            ],
            'view' => ['*'],
            'create' => [],
            'manage' => ['Admin'],
            'private' => false,
            'seed' => [
                [
                    'name' => 'Monsoon Study',
                    'description' => 'Muted bands of rain over a city horizon.',
                    'sample' => 'assets/images/monsoon.jpg',
                    'start' => '@-3d',
                    'owner' => 'owner',
                ],
                [
                    'name' => 'Quiet Hills',
                    'description' => 'Late light over four distant ridges.',
                    'sample' => 'assets/images/hills.jpg',
                    'start' => '@-1d',
                    'owner' => 'owner',
                ],
            ],
            'filters' => [],
            'visible' => static function ($row, $data, $user) {
                return $row['start'] <= date('Y-m-d') || ($user && ($user['role'] === 'Admin' || $row['owner'] === $user['id']));
            },
        ],
        'submissions' => [
            'title' => 'Owner submissions and packages',
            'fields' => [
                'name' => ['label' => 'Painting title', 'type' => 'text', 'required' => true],
                'description' => ['label' => 'Painting details', 'type' => 'textarea', 'required' => true],
                'image' => [
                    'label' => 'Painting image',
                    'type' => 'file',
                    'required' => true,
                    'accept' => ['image/jpeg', 'image/png', 'image/webp'],
                ],
                'package' => [
                    'label' => 'Display package',
                    'type' => 'select',
                    'required' => true,
                    'options' => ['Basic (₹100)', 'Extended (₹250)'],
                ],
                'method' => [
                    'label' => 'Payment method',
                    'type' => 'select',
                    'required' => true,
                    'options' => ['Card (demo)', 'Net banking (demo)', 'Wallet (demo)'],
                ],
            ],
            'view' => ['Owner'],
            'create' => ['Owner'],
            'manage' => ['Admin'],
            'private' => true,
            'seed' => [],
            'manageOnlyExisting' => true,
            'noDelete' => true,
            'columns' => [
                'amount' => ['label' => 'Simulated payment (₹)', 'type' => 'text', 'required' => true],
                'status' => ['label' => 'Status', 'type' => 'text', 'required' => true],
                'transaction' => ['label' => 'Payment reference', 'type' => 'text', 'required' => true],
            ],
            'receipt' => 'package receipt',
            'save' => static function ($record, $prior, &$data, $user) {
                check(!$prior,'This submission is already paid.');
                $record['amount'] = $record['package'] === 'Basic (₹100)' ? 100 : 250;
                $record['status'] = 'Submitted';
                $record['transaction'] = newId('PAY');
                return $record;
            },
            'actions' => [
                'schedule' => [
                    'label' => 'Schedule painting display',
                    'roles' => ['Admin'],
                    'fields' => [
                        'start' => ['label' => 'Display date', 'type' => 'date', 'required' => true],
                    ],
                    'record' => true,
                    'owner' => false,
                    'run' => static function ($values, $row, &$data, $user) {
                        check($row['status'] === 'Submitted','This painting is already scheduled.');
                        $id = newId('ART');
                        $data['records']['paintings'][$id] = array_replace(array_intersect_key($row,array_flip(['owner','name','description','image'])),
                            ['id'=>$id,'created'=>date('Y-m-d H:i:s'),'start'=>$values['start']]);
                        $data['records']['submissions'][$row['id']]['status'] = 'Scheduled';
                    },
                ],
            ],
        ],
        'reviews' => [
            'title' => 'Ratings and reviews',
            'fields' => [
                'painting' => ['label' => 'Painting', 'type' => 'select', 'required' => true, 'ref' => 'paintings'],
                'stars' => ['label' => 'Rating (1–5)', 'type' => 'number', 'required' => true, 'min' => 1, 'max' => 5],
                'message' => ['label' => 'Review', 'type' => 'textarea', 'required' => true],
            ],
            'view' => ['Customer', 'Owner'],
            'create' => ['Customer'],
            'manage' => ['Admin'],
            'private' => true,
            'seed' => [],
            'assigned' => 'artist',
            'ownEdit' => true,
            'seeAll' => ['Admin'],
            'columns' => [
                'sentiment' => ['label' => 'Review type', 'type' => 'text', 'required' => true],
                'response' => ['label' => 'Admin response', 'type' => 'text', 'required' => true],
            ],
            'save' => static function ($record, $prior, &$data, $user) {
                $record['artist'] = reference($data,'paintings',$record['painting'])['owner'];
                $record['sentiment'] = (int) $record['stars'] >= 4 ? 'Positive' : ((int) $record['stars'] <= 2 ? 'Negative' : 'Neutral');
                foreach (rows($data,'reviews') as $item) {
                    check($item['id'] === $record['id'] || $item['painting'] !== $record['painting'] || $item['owner'] !== $user['id'], 'Edit your existing review.');
                }
                return $record;
            },
            'actions' => [
                'respond' => [
                    'label' => 'Respond to review',
                    'roles' => ['Admin'],
                    'fields' => [
                        'response' => ['label' => 'Admin response', 'type' => 'textarea', 'required' => true],
                    ],
                    'record' => true,
                    'owner' => false,
                    'run' => static function ($values, $row, &$data, $user) {
                        $data['records']['reviews'][$row['id']]['response'] = $values['response'];
                    },
                ],
            ],
        ],
        'summary' => [
            'title' => 'Review summary',
            'fields' => [],
            'view' => ['*'],
            'create' => [],
            'manage' => [],
            'private' => false,
            'seed' => [],
            'panel' => static function ($data, $user) {
                foreach (rows($data,'paintings') as $painting) {
                    if ($painting['start'] > date('Y-m-d')) continue;
                    $reviews = array_filter(rows($data,'reviews'),fn($row) => $row['painting'] === $painting['id']);
                    echo '<article class="entry"><h3>' . h($painting['name']) . '</h3>';
                    $count = count($reviews);
                    if (!$count) { echo '<p>No reviews yet.</p></article>'; continue; }
                    $average = array_sum(array_column($reviews,'stars')) / $count;
                    $counts = array_count_values(array_column($reviews,'sentiment'));
                    echo '<p>Average: ' . h(number_format($average,2)) . ' / 5 · Positive: ' . ($counts['Positive'] ?? 0) . ' · Negative: ' . ($counts['Negative'] ?? 0) . ' · Neutral: ' . ($counts['Neutral'] ?? 0) . '</p>';
                    foreach ($reviews as $review) {
                        echo '<p><strong>' . h($review['sentiment']) . '</strong> · ' . h($review['message']) . '</p>';
                        if (!empty($review['response'])) echo '<p>Admin response: ' . h($review['response']) . '</p>';
                    }
                    echo '</article>';
                }
            },
        ],
    ],
    'info' => [
        'Demonstration sign-in' => 'Customer email and social sign-in use the local lab credentials. Owner accounts can submit a painting and choose a display package in Owner submissions.',
    ],
    'authModes' => ['Email (demo)', 'Social sign-in (demo)'],
];
