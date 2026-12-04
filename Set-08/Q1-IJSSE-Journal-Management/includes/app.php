<?php

require __DIR__ . '/reports.php';
require __DIR__ . '/workflow.php';

$app = [
    'title' => 'IJSSE Journal Management',
    'experiment' => 'CSA45 · Set 08 · Question 1',
    'description' => 'Browse sample issues and author resources. Authors submit manuscripts, editors assign reviewers and reviewers record recommendations.',
    'roles' => ['Editor', 'Author', 'Reviewer'],
    'register' => ['Editor', 'Author', 'Reviewer'],
    'accounts' => ['Editor'],
    'sections' => [
        'current' => [
            'title' => 'Current issue',
            'fields' => [],
            'view' => ['*'],
            'create' => [],
            'manage' => [],
            'private' => false,
            'seed' => [],
            'columns' => [
                'name' => ['label' => 'Article', 'type' => 'text', 'required' => true],
                'author' => ['label' => 'Author', 'type' => 'text', 'required' => true],
                'abstract' => ['label' => 'Abstract', 'type' => 'text', 'required' => true],
                'issue' => ['label' => 'Issue', 'type' => 'text', 'required' => true],
                'views' => ['label' => 'Views', 'type' => 'text', 'required' => true],
                'citations' => ['label' => 'Citations', 'type' => 'text', 'required' => true],
            ],
            'panel' => static function ($data, $user) {
                journalArticles($data, 'Current issue');
            },
            'display' => [],
        ],
        'archive' => [
            'title' => 'Archive',
            'fields' => [],
            'view' => ['*'],
            'create' => [],
            'manage' => [],
            'private' => false,
            'seed' => [],
            'columns' => [
                'name' => ['label' => 'Article', 'type' => 'text', 'required' => true],
                'author' => ['label' => 'Author', 'type' => 'text', 'required' => true],
                'abstract' => ['label' => 'Abstract', 'type' => 'text', 'required' => true],
                'issue' => ['label' => 'Issue', 'type' => 'text', 'required' => true],
                'views' => ['label' => 'Views', 'type' => 'text', 'required' => true],
                'citations' => ['label' => 'Citations', 'type' => 'text', 'required' => true],
            ],
            'panel' => static function ($data, $user) {
                journalArticles($data, 'Archive');
            },
            'display' => [],
        ],
        'forthcoming' => [
            'title' => 'About to print',
            'fields' => [],
            'view' => ['*'],
            'create' => [],
            'manage' => [],
            'private' => false,
            'seed' => [],
            'columns' => [
                'name' => ['label' => 'Article', 'type' => 'text', 'required' => true],
                'author' => ['label' => 'Author', 'type' => 'text', 'required' => true],
                'abstract' => ['label' => 'Abstract', 'type' => 'text', 'required' => true],
                'issue' => ['label' => 'Issue', 'type' => 'text', 'required' => true],
                'views' => ['label' => 'Views', 'type' => 'text', 'required' => true],
                'citations' => ['label' => 'Citations', 'type' => 'text', 'required' => true],
            ],
            'panel' => static function ($data, $user) {
                journalArticles($data, 'About to print');
            },
            'display' => [],
        ],
        'popular' => [
            'title' => 'Most viewed and most cited',
            'fields' => [],
            'view' => ['*'],
            'create' => [],
            'manage' => [],
            'private' => false,
            'seed' => [],
            'panel' => static function ($data, $user) {
                journalArticles($data, '', 'views');
                journalArticles($data, '', 'citations');
            },
        ],
        'guidelines' => [
            'title' => 'For authors',
            'fields' => [],
            'view' => ['*'],
            'create' => [],
            'manage' => [],
            'private' => false,
            'seed' => [],
            'intro' => 'Submit an original article with an abstract, methods, references and a disclosure of conflicts. Demo publication charge: ₹1,000 after acceptance.',
            'panel' => static function ($data, $user) {
                echo '<p><a download href="assets/docs/article-template.txt">Article template</a> · <a download href="assets/docs/copyright-form.txt">Copyright form</a></p>';
            },
        ],
        'board' => [
            'title' => 'Editorial board and ethics',
            'fields' => [],
            'view' => ['*'],
            'create' => [],
            'manage' => [],
            'private' => false,
            'seed' => [],
            'intro' => 'Editorial committee: Dr. Devika Rao (editor-in-chief), Dr. K. Sen (methods editor). Editors allocate reviewers, check conflicts and make publication decisions. Reviewers keep manuscripts confidential. Authors disclose funding, conflicts and reused material.',
        ],
        'reviewers' => [
            'title' => 'For reviewers',
            'fields' => [],
            'view' => ['*'],
            'create' => [],
            'manage' => [],
            'private' => false,
            'seed' => [],
            'intro' => 'Reviewers should check the research question, methods, evidence and references. Sign in to read the manuscripts assigned to your account.',
            'panel' => static function ($data, $user) {
                echo '<p>Reviewer directory: ';
                $names = [];
                foreach ($data['accounts'] as $person) {
                    if ($person['role'] === 'Reviewer' && $person['status'] === 'Active') $names[] = $person['name'];
                }
                echo h(implode(', ', $names)) . '</p>';
            },
        ],
        'submissions' => [
            'title' => 'Submissions and peer review',
            'fields' => [
                'name' => ['label' => 'Manuscript title', 'type' => 'text', 'required' => true],
                'abstract' => ['label' => 'Abstract', 'type' => 'textarea', 'required' => true],
                'upload' => ['label' => 'Manuscript (PDF or text)', 'type' => 'file', 'required' => false],
            ],
            'view' => ['Author', 'Reviewer'],
            'create' => ['Author'],
            'manage' => ['Editor'],
            'private' => true,
            'seed' => [
                [
                    'name' => 'Student Web Labs',
                    'abstract' => 'A sample paper on the use of small offline web exercises.',
                    'owner' => 'author',
                    'reviewer' => 'reviewer',
                    'status' => 'In review',
                ],
            ],
            'assigned' => 'reviewer',
            'manageOnlyExisting' => true,
            'noDelete' => true,
            'staffFields' => [
                'reviewer' => [
                    'label' => 'Assigned reviewer',
                    'type' => 'select',
                    'required' => false,
                    'account' => ['Reviewer'],
                    'directory' => true,
                ],
                'status' => [
                    'label' => 'Status',
                    'type' => 'select',
                    'required' => false,
                    'options' => ['Submitted', 'In review', 'Revision requested', 'Accepted', 'Rejected'],
                ],
            ],
            'columns' => [
                'review' => ['label' => 'Peer review', 'type' => 'text', 'required' => true],
                'recommendation' => ['label' => 'Reviewer recommendation', 'type' => 'text', 'required' => true],
            ],
            'save' => static function ($record, $prior, &$data, $user) {
                $record['status'] = ($record['status'] ?? '') ?: 'Submitted';
                return $record;
            },
            'actions' => [
                'recommend' => [
                    'label' => 'Submit peer review',
                    'roles' => ['Reviewer'],
                    'fields' => [
                        'recommendation' => [
                            'label' => 'Recommendation',
                            'type' => 'select',
                            'required' => true,
                            'options' => ['Accept', 'Request revision', 'Reject'],
                        ],
                        'comment' => ['label' => 'Review', 'type' => 'textarea', 'required' => true],
                    ],
                    'record' => true,
                    'owner' => false,
                    'run' => static function ($values, $row, &$data, $user) {
                        $entry = &$data['records']['submissions'][$row['id']];
                        $entry['review'] = $values['comment'];
                        $entry['recommendation'] = $values['recommendation'];
                    },
                ],
                'publish' => [
                    'label' => 'Add accepted paper to issues',
                    'roles' => ['Editor'],
                    'fields' => [
                        'category' => [
                            'label' => 'Issue category',
                            'type' => 'select',
                            'required' => true,
                            'options' => ['Current issue', 'Archive', 'About to print'],
                        ],
                        'issue' => ['label' => 'Issue label', 'type' => 'text', 'required' => true],
                    ],
                    'record' => true,
                    'owner' => false,
                    'run' => static function ($values, $row, &$data, $user) {
                        check($row['status'] === 'Accepted', 'Accept the manuscript first.');
                        foreach (rows($data,'articles') as $article) check(($article['submission'] ?? '') !== $row['id'], 'This manuscript already has an issue record.');
                        $id = newId('ARTICLE');
                        $data['records']['articles'][$id] = [
                            'id'=>$id,'owner'=>$user['id'],'created'=>date('Y-m-d H:i:s'),'name'=>$row['name'],
                            'author'=>$data['accounts'][$row['owner']]['name'],'abstract'=>$row['abstract'],'views'=>0,'citations'=>0,
                            'submission'=>$row['id']
                        ] + $values;
                    },
                ],
            ],
        ],
        'articles' => [
            'title' => 'Manage issues',
            'fields' => [
                'name' => ['label' => 'Article title', 'type' => 'text', 'required' => true],
                'author' => ['label' => 'Author', 'type' => 'text', 'required' => true],
                'abstract' => ['label' => 'Abstract', 'type' => 'textarea', 'required' => true],
                'issue' => ['label' => 'Issue', 'type' => 'text', 'required' => true],
                'category' => [
                    'label' => 'Issue category',
                    'type' => 'select',
                    'required' => true,
                    'options' => ['Current issue', 'Archive', 'About to print'],
                ],
                'views' => ['label' => 'Views', 'type' => 'number', 'required' => true, 'min' => 0, 'max' => 100000000],
                'citations' => ['label' => 'Citations', 'type' => 'number', 'required' => true, 'min' => 0, 'max' => 100000000],
            ],
            'view' => ['Editor'],
            'create' => ['Editor'],
            'manage' => ['Editor'],
            'private' => false,
            'seed' => [
                [
                    'name' => 'Teaching Local Web Applications',
                    'author' => 'A. Raman',
                    'abstract' => 'A demonstration article about local web lab exercises.',
                    'issue' => 'Vol 4 No 1',
                    'category' => 'Current issue',
                    'views' => 42,
                    'citations' => 6,
                ],
                [
                    'name' => 'Patterns for Practical Labs',
                    'author' => 'K. Devi',
                    'abstract' => 'A sample archive entry about small software exercises.',
                    'issue' => 'Vol 3 No 2',
                    'category' => 'Archive',
                    'views' => 87,
                    'citations' => 4,
                ],
                [
                    'name' => 'Accessible Practical Worksheets',
                    'author' => 'M. Sen',
                    'abstract' => 'A study scheduled for the next issue.',
                    'issue' => 'Vol 4 No 2',
                    'category' => 'About to print',
                    'views' => 12,
                    'citations' => 1,
                ],
            ],
        ],
    ],
    'info' => [
        'About the journal' => 'International Journal of Scientific and Social Excellence. Print ISSN 2395-1443 · Online ISSN 2395-1451. Scope: scientific and social research. The site and its sample articles are a lab demonstration.',
    ],
    'approval' => ['Editor'],
];
