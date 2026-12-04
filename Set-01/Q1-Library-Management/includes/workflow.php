<?php

function fineFor(array $loan): int
{
    $until = new DateTimeImmutable($loan['returned'] ?: date('Y-m-d'));
    $due = new DateTimeImmutable($loan['due']);
    return max(0, (int) $due->diff($until)->format('%r%a')) * 2;
}

function saveLoan(array $loan, ?array $prior, array $data): array
{
    $book = reference($data, 'books', $loan['book']);
    check($loan['start'] <= date('Y-m-d') && $loan['due'] >= $loan['start'], 'Check the issue and expiry dates.');
    check($loan['returned'] === '' || ($loan['returned'] >= $loan['start'] && $loan['returned'] <= date('Y-m-d')), 'Choose a valid return date.');
    $open = array_filter(rows($data, 'loans'), fn($row) => $row['book'] === $loan['book'] && $row['id'] !== $loan['id'] && !$row['returned']);
    check($loan['returned'] !== '' || count($open) < (int) $book['copies'], 'All copies are issued.');
    $loan['status'] = $loan['returned'] ? 'Returned' : 'Issued';
    $loan['fine'] = fineFor($loan);
    return $loan;
}
