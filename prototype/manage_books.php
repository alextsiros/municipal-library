<?php
// Municipal Library - Librarian Only

session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id']) ||
    !isset($_SESSION['role_id'])) {

    header('Location: login.php');
    exit;
}

// Only Librarian (role_id = 2) is allowed
if ((int)$_SESSION['role_id'] !== 2) {

    http_response_code(403);
    exit('Forbidden Action');
}

// Escape the username for safe HTML output
$username = htmlspecialchars(
    (string)($_SESSION['username'] ?? ''),
    ENT_QUOTES | ENT_SUBSTITUTE,
    'UTF-8'
);
?>

<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Διαχείριση Βιβλίων</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <header class="site-header">
        <div class="container">
            <h1>Δημοτική Βιβλιοθήκη</h1>
        </div>
    </header>

    <main class="content-section">
        <div class="container">

            <h2>Διαχείριση Βιβλίων</h2>

            <p>
                Καλώς ήρθες,
                <?= $username ?>!
            </p>

            <p>
                Έχεις πρόσβαση ως βιβλιοθηκονόμος.
            </p>

            <p>
                Η διαχείριση βιβλίων θα υλοποιηθεί
                στο Β΄ Μέρος της εργασίας.
            </p>

            <p style="margin-top: 30px;">
                <a href="dashboard.php">
                    Επιστροφή στον Πίνακα Ελέγχου
                </a>
            </p>

        </div>
    </main>

</body>
</html>
