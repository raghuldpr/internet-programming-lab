<?php

require __DIR__ . '/reports.php';

$app = [
    'title' => 'Home Finder',
    'experiment' => 'CSA45 · Set 03 · Question 3',
    'description' => 'Find residential or commercial listings, save favourites, ask an agent and schedule a viewing.',
    'roles' => ['Admin', 'Buyer', 'Seller', 'Renter'],
    'register' => ['Buyer', 'Seller', 'Renter'],
    'accounts' => ['Admin'],
    'sections' => [
        'properties' => [
            'title' => 'Property listings',
            'fields' => [
                'name' => ['label' => 'Listing title', 'type' => 'text', 'required' => true],
                'type' => [
                    'label' => 'Property type',
                    'type' => 'select',
                    'required' => true,
                    'options' => ['Residential', 'Commercial'],
                ],
                'location' => [
                    'label' => 'Location',
                    'type' => 'select',
                    'required' => true,
                    'options' => ['Adyar', 'Velachery', 'Anna Nagar'],
                ],
                'listing' => [
                    'label' => 'Listing',
                    'type' => 'select',
                    'required' => true,
                    'options' => ['For sale', 'For rent'],
                ],
                'price' => [
                    'label' => 'Price (₹)',
                    'type' => 'number',
                    'required' => true,
                    'min' => 0,
                    'max' => 100000000,
                    'step' => '0.01',
                ],
                'area' => ['label' => 'Area (sq ft)', 'type' => 'number', 'required' => true, 'min' => 1, 'max' => 100000],
                'amenity' => [
                    'label' => 'Main amenity',
                    'type' => 'select',
                    'required' => true,
                    'options' => ['Parking', 'Garden', 'Lift'],
                ],
                'description' => ['label' => 'Description and tour notes', 'type' => 'textarea', 'required' => true],
                'agent' => ['label' => 'Agent name and contact', 'type' => 'text', 'required' => true],
                'photo' => [
                    'label' => 'Property image',
                    'type' => 'file',
                    'required' => false,
                    'accept' => ['image/jpeg', 'image/png', 'image/webp'],
                ],
                'sample' => ['label' => 'Sample image', 'type' => 'asset', 'required' => true],
            ],
            'view' => ['*'],
            'create' => ['Seller'],
            'manage' => ['Admin'],
            'private' => false,
            'seed' => [
                [
                    'name' => 'Adyar Garden Flat',
                    'type' => 'Residential',
                    'location' => 'Adyar',
                    'listing' => 'For sale',
                    'price' => 4800000,
                    'area' => 920,
                    'amenity' => 'Garden',
                    'description' => 'Two bedrooms, balcony and a common garden.',
                    'owner' => 'seller',
                    'agent' => 'Demo agent Priya · 555-0101',
                    'sample' => 'assets/images/flat.jpg',
                ],
                [
                    'name' => 'Velachery Work Loft',
                    'type' => 'Commercial',
                    'location' => 'Velachery',
                    'listing' => 'For rent',
                    'price' => 32000,
                    'area' => 720,
                    'amenity' => 'Parking',
                    'description' => 'Open work area and visitor parking.',
                    'owner' => 'seller',
                    'agent' => 'Demo agent Raj · 555-0102',
                    'sample' => 'assets/images/loft.jpg',
                ],
            ],
            'filters' => ['location', 'type', 'listing', 'amenity'],
            'price' => 'price',
            'ownEdit' => true,
            'ownDelete' => true,
            'actions' => [
                'bookmark' => [
                    'label' => 'Save favourite',
                    'roles' => ['Buyer', 'Renter'],
                    'fields' => [],
                    'record' => true,
                    'owner' => false,
                    'run' => static function ($values, $row, &$data, $user) {
                        foreach (rows($data,'favourites') as $saved) {
                            check($saved['owner'] !== $user['id'] || $saved['property'] !== $row['id'], 'This listing is already saved.');
                        }
                        $id = newId('FAV');
                        $data['records']['favourites'][$id] = ['id'=>$id,'owner'=>$user['id'],'created'=>date('Y-m-d H:i:s'),'property'=>$row['id'],'name'=>$row['name'],'location'=>$row['location']];
                    },
                ],
            ],
        ],
        'favourites' => [
            'title' => 'Favourites',
            'fields' => [],
            'view' => ['Buyer', 'Renter'],
            'create' => [],
            'manage' => [],
            'private' => true,
            'seed' => [],
            'ownDelete' => true,
            'columns' => [
                'name' => ['label' => 'Listing', 'type' => 'text', 'required' => true],
                'location' => ['label' => 'Location', 'type' => 'text', 'required' => true],
            ],
        ],
        'viewings' => [
            'title' => 'Property viewings',
            'fields' => [
                'property' => ['label' => 'Property', 'type' => 'select', 'required' => true, 'ref' => 'properties'],
                'start' => ['label' => 'Viewing date', 'type' => 'date', 'required' => true],
                'time' => ['label' => 'Viewing time', 'type' => 'time', 'required' => true],
                'name' => ['label' => 'Visitor name', 'type' => 'text', 'required' => true],
            ],
            'view' => ['Buyer', 'Renter'],
            'create' => ['Buyer', 'Renter'],
            'manage' => ['Admin'],
            'private' => true,
            'seed' => [],
            'ownEdit' => true,
            'ownDelete' => true,
            'save' => static function ($record, $prior, &$data, $user) {
                check($record['start'] >= date('Y-m-d'), 'Choose a future viewing date.');
                foreach (rows($data,'viewings') as $viewing) {
                    check($viewing['id'] === $record['id'] || [$viewing['property'],$viewing['start'],$viewing['time']] !== [$record['property'],$record['start'],$record['time']], 'The viewing slot is taken.');
                }
                return $record;
            },
        ],
        'locations' => [
            'title' => 'Area map',
            'fields' => [
                'name' => ['label' => 'Area', 'type' => 'text', 'required' => true],
                'directions' => ['label' => 'Local location details', 'type' => 'textarea', 'required' => true],
            ],
            'view' => ['*'],
            'create' => [],
            'manage' => ['Admin'],
            'private' => false,
            'seed' => [
                [
                    'name' => 'Adyar',
                    'directions' => 'South of the Adyar River · 13.006° N, 80.257° E · Bus stop near the junction.',
                ],
                [
                    'name' => 'Velachery',
                    'directions' => 'Southwest of Adyar · 12.976° N, 80.221° E · Near Velachery station.',
                ],
                [
                    'name' => 'Anna Nagar',
                    'directions' => 'Northwest Chennai · 13.085° N, 80.210° E · Metro access from Second Avenue.',
                ],
            ],
            'filters' => [],
        ],
        'estimates' => [
            'title' => 'Valuation and mortgage',
            'fields' => [],
            'view' => ['*'],
            'create' => [],
            'manage' => [],
            'private' => false,
            'seed' => [],
            'intro' => 'Enter the floor area and local price per square foot to estimate property value. The loan estimate uses the standard monthly amortization formula.',
            'panel' => static function ($data, $user) {
                $area = (float) input('area', $_GET);
                $rate = (float) input('rate', $_GET);
                $principal = (float) input('loan', $_GET);
                $annual = (float) input('interest', $_GET);
                $years = (int) input('years', $_GET);
                echo '<form class="filters"><input type="hidden" name="section" value="estimates">';
                foreach (['area'=>'Area (sq ft)', 'rate'=>'Price per sq ft (₹)', 'loan'=>'Loan (₹)', 'interest'=>'Annual rate (%)', 'years'=>'Years'] as $key => $label) {
                    echo '<label>' . h($label) . '<input type="number" name="' . h($key) . '" min="0" step="any" value="' . h(input($key, $_GET)) . '"></label>';
                }
                echo '<button>Calculate</button></form>';
                if ($area > 0 && $rate > 0) echo '<p>Estimated value: ₹' . h(number_format($area * $rate, 2)) . '</p>';
                if ($principal > 0 && $annual >= 0 && $annual <= 100 && $years >= 1 && $years <= 50) {
                    $months = $years * 12;
                    $rate = $annual / 1200;
                    $emi = $rate > 0 ? $principal * $rate / (1 - (1 + $rate) ** -$months) : $principal / $months;
                    echo '<p>Estimated monthly payment: ₹' . h(number_format($emi, 2)) . '</p>';
                }
            },
        ],
        'contact' => [
            'title' => 'Contact listing agents',
            'fields' => [
                'property' => ['label' => 'Property', 'type' => 'select', 'required' => true, 'ref' => 'properties'],
                'name' => ['label' => 'Subject', 'type' => 'text', 'required' => true],
                'message' => ['label' => 'Enquiry', 'type' => 'textarea', 'required' => true],
            ],
            'view' => ['Buyer', 'Renter', 'Seller'],
            'create' => ['Buyer', 'Renter'],
            'manage' => ['Admin'],
            'private' => true,
            'seed' => [],
            'assigned' => 'seller',
            'manageOnlyExisting' => true,
            'columns' => [
                'reply' => ['label' => 'Agent reply', 'type' => 'text', 'required' => true],
            ],
            'save' => static function ($record, $prior, &$data, $user) {
                $record['seller'] = reference($data,'properties',$record['property'])['owner'];
                return $record;
            },
            'actions' => [
                'reply' => [
                    'label' => 'Reply to enquiry',
                    'roles' => ['Seller', 'Admin'],
                    'fields' => [
                        'reply' => ['label' => 'Reply', 'type' => 'textarea', 'required' => true],
                    ],
                    'record' => true,
                    'owner' => false,
                    'run' => static function ($values, $row, &$data, $user) {
                        $data['records']['contact'][$row['id']]['reply'] = $values['reply'];
                    },
                ],
            ],
        ],
    ],
    'info' => [],
];
