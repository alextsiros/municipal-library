
<?php
// Database connection for Municipal Library

$host = '127.0.0.1';
$dbname = 'municipal_library';
$dbuser = 'root';
$dbpassword = '';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $dbuser,
        $dbpassword,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );

} catch (PDOException $e) {

    http_response_code(500);

    exit(
        'Αδυναμία σύνδεσης με τη βάση δεδομένων. ' .
        'Ελέγξτε ότι λειτουργεί η MariaDB στο XAMPP.'
    );
}
