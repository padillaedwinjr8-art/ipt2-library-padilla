
<?php
header('Content-Type: application/json; charset=utf-8');

// Prevent MySQL from displaying fatal connection errors
mysqli_report(MYSQLI_REPORT_OFF);

// Connect to the database
$conn = new mysqli("localhost", "root", "", "ipt2");

// Check database connection
if ($conn->connect_error) {
    http_response_code(500);

    echo json_encode([
        "error" => "Database connection failed"
    ], JSON_PRETTY_PRINT);

    exit;
}

// Set character encoding
$conn->set_charset("utf8mb4");

// Get all book records
$sql = "SELECT isbn, title, author, year, copies, available,
        subtitle, genres, floor, section FROM books";

$result = $conn->query($sql);

// Check query result
if (!$result) {
    http_response_code(500);

    echo json_encode([
        "error" => "Unable to retrieve books"
    ], JSON_PRETTY_PRINT);

    $conn->close();
    exit;
}

// Prepare the books array
$books = [];

while ($row = $result->fetch_assoc()) {

    // Convert genres string into an array
    $genres = array_filter(
        array_map('trim', explode(',', $row['genres'] ?? ''))
    );

    // Convert database values into proper JSON types
    $books[] = [
        "isbn" => $row["isbn"],
        "title" => $row["title"],
        "author" => $row["author"],
        "year" => (int)$row["year"],
        "copies" => (int)$row["copies"],
        "available" => (bool)$row["available"],
        "subtitle" => $row["subtitle"] !== ''
            ? $row["subtitle"]
            : null,
        "genres" => array_values($genres),
        "shelf" => [
            "floor" => (int)$row["floor"],
            "section" => $row["section"]
        ]
    ];
}

// Return JSON response
echo json_encode([
    "count" => count($books),
    "books" => $books
], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

// Close database connection
$conn->close();
?>
