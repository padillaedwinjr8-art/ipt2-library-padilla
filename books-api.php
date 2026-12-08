<?php
header('Content-Type: application/json; charset=utf-8');

$file = __DIR__ . '/books.json';
$data = json_decode(file_get_contents($file), true);

if (json_last_error() !== JSON_ERROR_NONE) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid JSON: " . json_last_error_msg()], JSON_PRETTY_PRINT);
    exit;
}

$books = $data['books'] ?? [];

if (isset($_GET['genre']) && $_GET['genre'] !== '') {
    $genre = strtolower(trim($_GET['genre']));
    $books = array_filter($books, function ($book) use ($genre) {
        foreach (($book['genres'] ?? []) as $item) {
            if (strtolower($item) === $genre) return true;
        }
        return false;
    });
}

if (isset($_GET['available']) && $_GET['available'] !== '') {
    $value = filter_var($_GET['available'], FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
    if ($value === null) {
        http_response_code(400);
        echo json_encode(["error" => "Use available=true or available=false"], JSON_PRETTY_PRINT);
        exit;
    }
    $books = array_filter($books, function ($book) use ($value) {
        return (bool)($book['available'] ?? false) === $value;
    });
}

$books = array_values($books);

echo json_encode([
    "count" => count($books),
    "books" => $books
], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
