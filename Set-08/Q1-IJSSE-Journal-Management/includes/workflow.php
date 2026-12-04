<?php

function journalArticles(array $data, string $category, string $rank = ''): void
{
    $articles = array_filter(rows($data,'articles'),fn($row) => $category === '' || $row['category'] === $category);
    if ($rank) {
        uasort($articles,fn($a,$b) => $b[$rank] <=> $a[$rank]);
        echo '<h3>' . h($rank === 'views' ? 'Most viewed' : 'Most cited') . '</h3>';
    }
    echo '<div class="table"><table><thead><tr><th>Title and abstract</th><th>Author</th><th>Issue</th><th>Views</th><th>Citations</th></tr></thead><tbody>';
    foreach ($articles as $row) {
        echo '<tr><td><strong>' . h($row['name']) . '</strong><br>' . h($row['abstract']) . '</td><td>' . h($row['author']) .
            '</td><td>' . h($row['issue']) . '</td><td>' . h($row['views']) . '</td><td>' . h($row['citations']) . '</td></tr>';
    }
    if (!$articles) echo '<tr><td colspan="5">No articles in this issue.</td></tr>';
    echo '</tbody></table></div>';
}
