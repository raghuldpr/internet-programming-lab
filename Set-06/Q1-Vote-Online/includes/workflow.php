<?php

function voterEntry(array &$data, string $voter, string $election, string $ward, ?string $current = null): array
{
    reference($data,'elections',$election);
    check(isset($data['accounts'][$voter]) && $data['accounts'][$voter]['role'] === 'Voter', 'Choose an existing voter ID.');
    check($ward !== '' && strlen($ward) <= 80, 'Enter a ward.');
    foreach (rows($data,'voters') as $row) {
        check($row['id'] === $current || $row['account'] !== $voter || $row['election'] !== $election, 'This voter is already on the list.');
    }
    return ['account'=>$voter,'election'=>$election,'ward'=>$ward];
}

function eligibleWard(array $data, array $user, string $election): string
{
    foreach (rows($data,'voters') as $row) {
        if ($row['election'] === $election && $row['account'] === $user['id']) return $row['ward'];
    }
    return '';
}
