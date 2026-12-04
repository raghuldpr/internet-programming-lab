<?php

function examAllowed(array $exam, array $user): bool
{
    return $user['role'] === 'Admin' || $exam['allotted'] === $user['id'];
}

function examAttempt(array $data, string $exam, string $candidate): ?array
{
    foreach (rows($data,'attempts') as $attempt) {
        if ($attempt['exam'] === $exam && $attempt['owner'] === $candidate) return $attempt;
    }
    return null;
}

function examPaper(array $data, array $user): void
{
    $id = input('exam',$_GET);
    $exam = rows($data,'exams')[$id] ?? null;
    if (!$exam || !examAllowed($exam,$user) || $user['role'] !== 'Candidate') return;
    $attempt = examAttempt($data,$id,$user['id']);
    if (!$attempt || $attempt['status'] !== 'In progress') return;
    echo '<div class="entry"><h3>' . h($exam['name']) . '</h3>';
    echo '<p>Submission deadline: ' . h(date('Y-m-d H:i:s', $attempt['deadline'])) . ' IST.</p>';
    if ($attempt['deadline'] < time()) {
        echo '<p>This attempt has expired.</p></div>';
        return;
    }
    beginForm('exams',$exam['id']);
    foreach ($attempt['questions'] as $question) {
        $field = ['type'=>'select','label'=>$question['name'],'options'=>[$question['a'],$question['b'],$question['c'],$question['d']]];
        renderFields(['answer_'.$question['id']=>$field],[],$data,[],$user);
    }
    button('submit_answers','Submit answers','confirm');
    echo '</form></div>';
}

function examResults(array $data, array $user): void
{
    $items = array_values(array_filter(rows($data,'attempts'), static fn($row) => $row['status'] === 'Published'));
    usort($items, static fn($a,$b) => strcmp($a['exam'],$b['exam']) ?: $b['percent'] <=> $a['percent']);
    echo '<div class="table"><table><thead><tr><th>Exam</th><th>Rank</th><th>Candidate</th><th>Score</th><th>Outcome</th></tr></thead><tbody>';
    $previous = '';
    $place = 0;
    $ranking = 0;
    $score = -1;
    foreach ($items as $row) {
        if ($row['exam'] !== $previous) {
            $place = 0;
            $score = -1;
            $previous = $row['exam'];
        }
        $place++;
        if ($row['percent'] !== $score) {
            $ranking = $place;
            $score = $row['percent'];
        }
        if ($row['outcome'] !== 'Passed' && !in_array($user['id'],[$row['owner'],'admin'],true) && $user['role'] !== 'Admin') continue;
        $exam = rows($data,'exams')[$row['exam']]['name'] ?? $row['exam'];
        $name = $data['accounts'][$row['owner']]['name'] ?? $row['owner'];
        echo '<tr><td>' . h($exam) . '</td><td>' . $ranking . '</td><td>' . h($name) . '</td><td>' . h($row['percent']) . '%</td><td>' . h($row['outcome']) . '</td></tr>';
    }
    if (!$items) echo '<tr><td colspan="5">No published results yet.</td></tr>';
    echo '</tbody></table></div>';
}
