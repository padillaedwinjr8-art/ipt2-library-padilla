<?php
$jsonFile = __DIR__ . '/books.json';
$jsonText = file_get_contents($jsonFile);
$data = json_decode($jsonText, true);

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

if (json_last_error() !== JSON_ERROR_NONE) {
    http_response_code(400);
    echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>Library Catalog</title></head><body>';
    echo '<h1>Library Catalog</h1>';
    echo '<p>Invalid JSON: ' . h(json_last_error_msg()) . '</p>';
    echo '</body></html>';
    exit;
}

$books = $data['books'] ?? [];
$totalCopies = 0;
$availableBooks = 0;
foreach ($books as $book) {
    $totalCopies += (int)($book['copies'] ?? 0);
    if (!empty($book['available'])) {
        $availableBooks++;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SLCB Library Catalog</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; background: #f4f7fb; color: #222; }
        header { background: #142b4a; color: white; padding: 22px; border-radius: 8px; }
        h1 { margin: 0 0 6px; }
        .summary { display: flex; gap: 16px; flex-wrap: wrap; margin: 18px 0; }
        .summary div { background: white; padding: 14px 18px; border-radius: 8px; box-shadow: 0 1px 4px #ddd; }
        table { width: 100%; border-collapse: collapse; background: white; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; vertical-align: top; }
        th { background: #e7edf5; }
        small { display: block; color: #666; margin-top: 4px; }
        .available { color: #18733b; font-weight: bold; }
        .borrowed { color: #a33a32; font-weight: bold; }
    </style>
</head>
<body>
<header>
    <h1><?= h($data['library'] ?? 'Library Catalog') ?></h1>
    <p>Book collection and availability</p>
</header>
<div class="summary">
    <div><strong>Total books:</strong> <?= count($books) ?></div>
    <div><strong>Total copies:</strong> <?= $totalCopies ?></div>
    <div><strong>Available books:</strong> <?= $availableBooks ?></div>
</div>
<table>
    <thead>
        <tr><th>Title</th><th>Author</th><th>Year</th><th>Genres</th><th>Shelf</th><th>Status</th></tr>
    </thead>
    <tbody>
    <?php foreach ($books as $book): ?>
        <tr>
            <td><?= h($book['title'] ?? '') ?>
                <?php if (!empty($book['subtitle'])): ?><small><?= h($book['subtitle']) ?></small><?php endif; ?>
            </td>
            <td><?= h($book['author'] ?? '') ?></td>
            <td><?= h($book['year'] ?? '') ?></td>
            <td><?= h(implode(', ', $book['genres'] ?? [])) ?></td>
            <td>Floor <?= h($book['shelf']['floor'] ?? '') ?> - <?= h($book['shelf']['section'] ?? '') ?></td>
            <td class="<?= !empty($book['available']) ? 'available' : 'borrowed' ?>">
                <?= !empty($book['available']) ? 'Available' : 'Borrowed' ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</body>
</html>
