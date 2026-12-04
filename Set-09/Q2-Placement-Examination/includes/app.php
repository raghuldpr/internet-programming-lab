<?php

require __DIR__ . '/reports.php';
require __DIR__ . '/workflow.php';

$app = [
    'title' => 'Online Placement Examination',
    'experiment' => 'CSA45 · Set 09 · Question 2',
    'description' => 'Schedule a placement examination, take a timed test and view automatically evaluated results after publication.',
    'roles' => ['Admin', 'Candidate'],
    'register' => [],
    'accounts' => ['Admin'],
    'sections' => [
        'exams' => [
            'title' => 'Examination schedule',
            'fields' => [
                'name' => ['label' => 'Exam name', 'type' => 'text', 'required' => true],
                'allotted' => [
                    'label' => 'Allotted candidate',
                    'type' => 'select',
                    'required' => true,
                    'account' => ['Candidate'],
                    'directory' => true,
                ],
                'start' => ['label' => 'Opens on', 'type' => 'date', 'required' => true],
                'end' => ['label' => 'Closes on', 'type' => 'date', 'required' => true],
                'opens' => ['label' => 'Opening time', 'type' => 'time', 'required' => true],
                'closes' => ['label' => 'Closing time', 'type' => 'time', 'required' => true],
                'duration' => ['label' => 'Time limit in minutes', 'type' => 'number', 'required' => true, 'min' => 1, 'max' => 180],
                'pass_mark' => ['label' => 'Pass mark (%)', 'type' => 'number', 'required' => true, 'min' => 1, 'max' => 100],
            ],
            'view' => ['Candidate'],
            'create' => ['Admin'],
            'manage' => ['Admin'],
            'private' => true,
            'seed' => [
                [
                    'name' => 'Web Basics Placement Demo',
                    'allotted' => 'candidate',
                    'start' => '@-1d',
                    'end' => '@+7d',
                    'opens' => '00:00',
                    'closes' => '23:59',
                    'duration' => 20,
                    'pass_mark' => 50,
                ],
            ],
            'assigned' => 'allotted',
            'noDelete' => true,
            'panel' => 'examPaper',
            'save' => static function ($record, $prior, &$data, $user) {
                check($record['start'].' '.$record['opens'] < $record['end'].' '.$record['closes'],'Enter a valid examination window.');
                return $record;
            },
            'actions' => [
                'start_exam' => [
                    'label' => 'Start or resume exam',
                    'roles' => ['Candidate'],
                    'fields' => [],
                    'record' => true,
                    'owner' => false,
                    'run' => static function ($values, $row, &$data, $user) {
                        check(examAllowed($row,$user), 'This examination is not allotted to you.');
                        $deadline = strtotime($row['end'].' '.$row['closes']);
                        check(time() >= strtotime($row['start'].' '.$row['opens']) && time() <= $deadline,'The examination window is closed.');
                        $attempt = examAttempt($data,$row['id'],$user['id']);
                        if ($attempt) check($attempt['status'] === 'In progress' && $attempt['deadline'] >= time(), 'This examination attempt is closed.');
                        if (!$attempt) {
                            $questions = array_values(array_filter(rows($data,'questions'), fn($question) => $question['exam'] === $row['id']));
                            check((bool) $questions,'No questions have been loaded.');
                            $id = newId('ATTEMPT');
                            $data['records']['attempts'][$id] = ['id'=>$id,'owner'=>$user['id'],'created'=>date('Y-m-d H:i:s'),
                                'exam'=>$row['id'],'status'=>'In progress','deadline'=>min(time() + 60 * (int) $row['duration'],$deadline),'questions'=>$questions,
                                'pass_mark'=>(int) $row['pass_mark']];
                        }
                        $_SESSION['next_query'] = ['exam'=>$row['id']];
                        $_SESSION['notice'] = 'The examination is open below.';
                    },
                ],
                'submit_answers' => [
                    'label' => 'Submit answers',
                    'roles' => ['Candidate'],
                    'fields' => [],
                    'record' => true,
                    'owner' => false,
                    'run' => static function ($values, $row, &$data, $user) {
                        check(examAllowed($row,$user), 'This examination is not allotted to you.');
                        $attempt = examAttempt($data,$row['id'],$user['id']);
                        check($attempt && $attempt['status'] === 'In progress' && time() <= $attempt['deadline'], 'This attempt is closed or expired.');
                        $score = 0;
                        $feedback = [];
                        foreach ($attempt['questions'] as $question) {
                            $answer = input('answer_'.$question['id']);
                            $right = $answer !== '' && $answer === $question[strtolower($question['correct'])];
                            if ($right) $score++;
                            $feedback[] = $question['name'] . ' — ' . ($right ? 'Correct' : 'Review this topic');
                        }
                        $item = &$data['records']['attempts'][$attempt['id']];
                        $item['score'] = $score . ' / ' . count($attempt['questions']);
                        $item['percent'] = round(100*$score/count($attempt['questions']),2);
                        $item['outcome'] = $item['percent'] >= $item['pass_mark'] ? 'Passed' : 'Needs improvement';
                        $item['feedback'] = implode("
                        ",$feedback);
                        $item['status'] = 'Submitted';
                        $_SESSION['notice'] = 'Exam submitted. Your scorecard is available after publication.';
                    },
                    'show' => static fn() => false,
                ],
                'publish' => [
                    'label' => 'Publish completed results',
                    'roles' => ['Admin'],
                    'fields' => [],
                    'record' => true,
                    'owner' => false,
                    'run' => static function ($values, $row, &$data, $user) {
                        $count = 0;
                        foreach (rows($data,'attempts') as $id=>$attempt) {
                            if ($attempt['exam'] === $row['id'] && $attempt['status'] === 'Submitted') {
                                $data['records']['attempts'][$id]['status'] = 'Published';
                                $count++;
                            }
                        }
                        $_SESSION['notice'] = 'Published scorecards: ' . $count;
                    },
                ],
            ],
        ],
        'questions' => [
            'title' => 'Question bank',
            'fields' => [
                'exam' => ['label' => 'Exam', 'type' => 'select', 'required' => true, 'ref' => 'exams'],
                'name' => ['label' => 'Question', 'type' => 'text', 'required' => true],
                'a' => ['label' => 'Option A', 'type' => 'text', 'required' => true],
                'b' => ['label' => 'Option B', 'type' => 'text', 'required' => true],
                'c' => ['label' => 'Option C', 'type' => 'text', 'required' => true],
                'd' => ['label' => 'Option D', 'type' => 'text', 'required' => true],
                'correct' => [
                    'label' => 'Correct option',
                    'type' => 'select',
                    'required' => true,
                    'options' => ['A', 'B', 'C', 'D'],
                ],
            ],
            'view' => ['Admin'],
            'create' => ['Admin'],
            'manage' => ['Admin'],
            'private' => false,
            'seed' => [
                [
                    'exam' => 'exams-1',
                    'name' => 'Which HTTP method commonly submits a form to create a record?',
                    'a' => 'GET',
                    'b' => 'POST',
                    'c' => 'HEAD',
                    'd' => 'OPTIONS',
                    'correct' => 'B',
                ],
                [
                    'exam' => 'exams-1',
                    'name' => 'Which technology styles an HTML page?',
                    'a' => 'JSON',
                    'b' => 'PHP',
                    'c' => 'CSS',
                    'd' => 'SQL',
                    'correct' => 'C',
                ],
                [
                    'exam' => 'exams-1',
                    'name' => 'Which element labels a form control?',
                    'a' => 'label',
                    'b' => 'div',
                    'c' => 'table',
                    'd' => 'section',
                    'correct' => 'A',
                ],
            ],
            'save' => static function ($record, $prior, &$data, $user) {
                check(count(array_unique([$record['a'],$record['b'],$record['c'],$record['d']])) === 4,'Enter four distinct answer choices.');
                return $record;
            },
        ],
        'attempts' => [
            'title' => 'Published scorecards',
            'fields' => [],
            'view' => ['Candidate'],
            'create' => [],
            'manage' => [],
            'private' => true,
            'seed' => [],
            'seeAll' => ['Admin'],
            'receipt' => 'scorecard',
            'columns' => [
                'exam' => ['label' => 'Exam', 'type' => 'select', 'required' => true, 'ref' => 'exams'],
                'score' => ['label' => 'Score', 'type' => 'text', 'required' => true],
                'percent' => ['label' => 'Percentage', 'type' => 'text', 'required' => true],
                'outcome' => ['label' => 'Outcome', 'type' => 'text', 'required' => true],
                'feedback' => ['label' => 'Performance feedback', 'type' => 'text', 'required' => true],
                'status' => ['label' => 'Status', 'type' => 'text', 'required' => true],
            ],
            'visible' => static fn($row,$data,$user) => $row['status'] === 'Published' || ($user && $user['role'] === 'Admin'),
        ],
        'ranks' => [
            'title' => 'Rankings and passed candidates',
            'fields' => [],
            'view' => ['Candidate', 'Admin'],
            'create' => [],
            'manage' => [],
            'private' => false,
            'seed' => [],
            'panel' => 'examResults',
        ],
        'reviews' => [
            'title' => 'Re-evaluation requests',
            'fields' => [
                'scorecard' => [
                    'label' => 'Published scorecard',
                    'type' => 'select',
                    'required' => true,
                    'ref' => 'attempts',
                    'labelField' => 'id',
                ],
                'message' => ['label' => 'Reason', 'type' => 'textarea', 'required' => true],
            ],
            'view' => ['Candidate'],
            'create' => ['Candidate'],
            'manage' => ['Admin'],
            'private' => true,
            'seed' => [],
            'manageOnlyExisting' => true,
            'staffFields' => [
                'status' => [
                    'label' => 'Status',
                    'type' => 'select',
                    'required' => false,
                    'options' => ['Submitted', 'Reviewed'],
                ],
                'response' => ['label' => 'Decision', 'type' => 'textarea', 'required' => false],
            ],
            'save' => static function ($record, $prior, &$data, $user) {
                $record['status'] = ($record['status'] ?? '') ?: 'Submitted';
                return $record;
            },
        ],
    ],
    'info' => [],
];
