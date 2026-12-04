<?php

require __DIR__ . '/reports.php';
require __DIR__ . '/workflow.php';

$app = [
    'title' => 'Vote Online',
    'experiment' => 'CSA45 · Set 06 · Question 1',
    'description' => 'Run a simulated ward election with voter eligibility, one-time verification and one vote per eligible voter.',
    'roles' => ['Admin', 'Candidate', 'Voter'],
    'register' => [],
    'accounts' => ['Admin'],
    'sections' => [
        'elections' => [
            'title' => 'Elections',
            'fields' => [
                'name' => ['label' => 'Election', 'type' => 'text', 'required' => true],
                'start' => ['label' => 'Opens', 'type' => 'date', 'required' => true],
                'end' => ['label' => 'Closes', 'type' => 'date', 'required' => true],
                'description' => ['label' => 'Election details', 'type' => 'textarea', 'required' => true],
            ],
            'view' => ['*'],
            'create' => [],
            'manage' => ['Admin'],
            'private' => false,
            'seed' => [
                [
                    'name' => 'Campus Council Demo',
                    'start' => '@-1d',
                    'end' => '@+30d',
                    'description' => 'A mock ward election for practicing form processing.',
                ],
            ],
            'filters' => [],
            'save' => static function ($record, $prior, &$data, $user) {
                check($record['end'] >= $record['start'], 'Close date must follow the opening date.');
                return $record;
            },
            'actions' => [
                'vote_code' => [
                    'label' => 'Get demo voting OTP',
                    'roles' => ['Voter'],
                    'fields' => [],
                    'record' => true,
                    'owner' => false,
                    'run' => static function ($values, $row, &$data, $user) {
                        check(eligibleWard($data,$user,$row['id']) !== '', 'You are not on the voter list for this election.');
                        check($row['start'] <= date('Y-m-d') && $row['end'] >= date('Y-m-d'), 'This election is closed.');
                        $code = (string) random_int(100000,999999);
                        $_SESSION['vote_otp'] = [$row['id'],$code,time()+300,$user['id']];
                        $_SESSION['notice'] = 'Demo voting OTP: ' . $code;
                    },
                ],
                'cast' => [
                    'label' => 'Submit vote',
                    'roles' => ['Voter'],
                    'fields' => [
                        'candidate' => ['label' => 'Candidate', 'type' => 'select', 'required' => true, 'ref' => 'candidates'],
                        'otp' => ['label' => 'Voting OTP', 'type' => 'text', 'required' => true],
                    ],
                    'record' => true,
                    'owner' => false,
                    'run' => static function ($values, $row, &$data, $user) {
                        $election = $row['id'];
                        check($row['start'] <= date('Y-m-d') && $row['end'] >= date('Y-m-d'), 'This election is closed.');
                        $ward = eligibleWard($data,$user,$election);
                        check($ward !== '', 'You are not on the voter list for this election.');
                        foreach (rows($data,'votes') as $ballot) {
                            check($ballot['owner'] !== $user['id'] || $ballot['election'] !== $election, 'You have already voted in this election.');
                        }
                        $candidate = reference($data,'candidates',$values['candidate']);
                        check($candidate['election'] === $election && $candidate['ward'] === $ward, 'Select a candidate from your election and ward.');
                        [$id,$code,$expiry,$voter] = $_SESSION['vote_otp'] ?? ['', '', 0, ''];
                        check($id === $election && $voter === $user['id'] && $expiry >= time() && hash_equals($code,$values['otp']), 'Request and enter the voting OTP.');
                        $receipt = newId('VOTE');
                        $data['records']['votes'][$receipt] = ['id'=>$receipt,'owner'=>$user['id'],'created'=>date('Y-m-d H:i:s'),'election'=>$election,'candidate'=>$candidate['id'],'status'=>'Confirmed'];
                        unset($_SESSION['vote_otp']);
                        $_SESSION['notice'] = 'Vote recorded. Confirmation: ' . $receipt . '.';
                    },
                    'class' => 'confirm',
                ],
            ],
        ],
        'candidates' => [
            'title' => 'Candidates',
            'fields' => [
                'name' => ['label' => 'Candidate', 'type' => 'text', 'required' => true],
                'election' => ['label' => 'Election', 'type' => 'select', 'required' => true, 'ref' => 'elections'],
                'ward' => ['label' => 'Ward', 'type' => 'text', 'required' => true],
                'description' => ['label' => 'Candidate statement', 'type' => 'textarea', 'required' => true],
            ],
            'view' => ['*'],
            'create' => [],
            'manage' => ['Admin'],
            'private' => false,
            'seed' => [
                [
                    'name' => 'Ananya S',
                    'election' => 'elections-1',
                    'ward' => 'Ward A',
                    'description' => 'More library study hours.',
                ],
                [
                    'name' => 'Ravi M',
                    'election' => 'elections-1',
                    'ward' => 'Ward A',
                    'description' => 'Peer tutoring and lab practice.',
                ],
            ],
            'filters' => ['ward'],
        ],
        'voters' => [
            'title' => 'Voter list and wards',
            'fields' => [
                'account' => [
                    'label' => 'Voter ID',
                    'type' => 'select',
                    'required' => true,
                    'account' => ['Voter'],
                    'directory' => true,
                ],
                'election' => ['label' => 'Election', 'type' => 'select', 'required' => true, 'ref' => 'elections'],
                'ward' => ['label' => 'Ward', 'type' => 'text', 'required' => true],
            ],
            'view' => ['Admin', 'Candidate'],
            'create' => ['Admin', 'Candidate'],
            'manage' => ['Admin', 'Candidate'],
            'private' => false,
            'seed' => [
                ['account' => 'voter', 'election' => 'elections-1', 'ward' => 'Ward A'],
            ],
            'save' => static function ($record, $prior, &$data, $user) {
                return voterEntry($data,$record['account'],$record['election'],$record['ward'],$prior['id'] ?? null) + $record;
            },
            'actions' => [
                'import' => [
                    'label' => 'Import voter list',
                    'roles' => ['Admin'],
                    'fields' => [
                        'election' => ['label' => 'Election', 'type' => 'select', 'required' => true, 'ref' => 'elections'],
                        'csv' => ['label' => 'CSV rows: voter_id,ward', 'type' => 'textarea', 'required' => true],
                    ],
                    'record' => false,
                    'owner' => false,
                    'run' => static function ($values, $row, &$data, $user) {
                        foreach (preg_split('/\R/', $values['csv'], -1, PREG_SPLIT_NO_EMPTY) as $line) {
                            [$voter, $ward] = array_pad(array_map('trim', str_getcsv($line, ',', '"', '')), 2, '');
                            $record = voterEntry($data,$voter,$values['election'],$ward);
                            $id = newId('WARD');
                            $data['records']['voters'][$id] = $record + ['id'=>$id,'owner'=>$user['id'],'created'=>date('Y-m-d H:i:s')];
                        }
                    },
                ],
            ],
        ],
        'votes' => [
            'title' => 'Voting confirmation',
            'fields' => [],
            'view' => ['Voter'],
            'create' => [],
            'manage' => [],
            'private' => true,
            'seed' => [],
            'receipt' => 'confirmation',
            'columns' => [
                'election' => ['label' => 'Election', 'type' => 'select', 'required' => true, 'ref' => 'elections'],
                'status' => ['label' => 'Status', 'type' => 'text', 'required' => true],
            ],
        ],
        'results' => [
            'title' => 'Election results',
            'fields' => [],
            'view' => ['Admin'],
            'create' => [],
            'manage' => [],
            'private' => false,
            'seed' => [],
            'panel' => static function ($data, $user) {
                $totals = [];
                foreach (rows($data,'candidates') as $id => $candidate) {
                    $election = rows($data,'elections')[$candidate['election']]['name'] ?? $candidate['election'];
                    $totals[$id] = ['label'=>$election . ' · ' . $candidate['ward'] . ' · ' . $candidate['name'], 'votes'=>0];
                }
                foreach (rows($data,'votes') as $vote) {
                    if (isset($totals[$vote['candidate']])) $totals[$vote['candidate']]['votes']++;
                }
                echo '<table><thead><tr><th>Election and candidate</th><th>Votes</th></tr></thead><tbody>';
                foreach ($totals as $result) echo '<tr><td>' . h($result['label']) . '</td><td>' . h($result['votes']) . '</td></tr>';
                echo '</tbody></table>';
            },
        ],
    ],
    'info' => [],
    'otp' => true,
    'loginLabel' => 'Username / Voter ID',
];
