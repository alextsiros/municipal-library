<?php
// Municipal Library - Dashboard Placeholder Pages

session_start();

// Prevent caching of protected pages
header('Cache-Control: no-store, no-cache, must-revalidate');

// Check if the user is logged in
if (
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['username']) ||
    !isset($_SESSION['role_id'])
) {
    header('Location: login.php');
    exit;
}

// Get the selected page
$page = (string)($_GET['page'] ?? '');
$roleId = (int)$_SESSION['role_id'];

// Available pages and required roles
$pages = [
    'member_catalog' => [
        'title' => 'Κατάλογος Βιβλίων',
        'description' => 'Αναζήτηση βιβλίων και διαθεσιμότητα.',
        'role' => 1
    ],

    'member_reservations' => [
        'title' => 'Οι Κρατήσεις μου',
        'description' => 'Προβολή προσωπικών κρατήσεων.',
        'role' => 1
    ],

    'member_loans' => [
        'title' => 'Οι Δανεισμοί μου',
        'description' => 'Προβολή προσωπικών δανεισμών.',
        'role' => 1
    ],

    'librarian_reservations' => [
        'title' => 'Κρατήσεις Μελών',
        'description' => 'Διαχείριση κρατήσεων βιβλίων.',
        'role' => 2
    ],

    'librarian_loans' => [
        'title' => 'Δανεισμοί και Επιστροφές',
        'description' => 'Διαχείριση δανεισμών και επιστροφών.',
        'role' => 2
    ]
];

// Reject unknown pages
if (!isset($pages[$page])) {
    http_response_code(404);
    exit('Page Not Found');
}

// Check role permissions
if ($roleId !== $pages[$page]['role']) {
    http_response_code(403);
    exit('Forbidden Action');
}

// Prepare the page content
$pageTitle = $pages[$page]['title'];
$pageDescription = $pages[$page]['description'];

function e(string $value): string {
    return htmlspecialchars(
        $value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}
?>

<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title><?= e($pageTitle) ?> | Δημοτική Βιβλιοθήκη</title>

    <link rel="stylesheet" href="css/style.css">

    <style>
        .placeholder-page {
            min-height: 70vh;
            padding: 70px 20px;
        }

        .placeholder-card {
            max-width: 700px;
            margin: 0 auto;
            padding: 45px 30px;
            background: white;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 5px 25px rgba(0,0,0,0.08);
        }

        .placeholder-card h2 {
            color: #17365d;
            font-size: 28px;
        }

        .placeholder-card p {
            line-height: 1.8;
        }

        .placeholder-notice {
            display: inline-block;
            margin: 25px 0;
            padding: 12px 20px;
            background: #f5ead0;
            color: #705318;
            border-radius: 6px;
        }

        .back-button {
            display: inline-block;
            background: #17365d;
            color: white;
            text-decoration: none;
            padding: 12px 22px;
            border-radius: 6px;
        }

        .back-button:hover {
            background: #2b527d;
        }
    </style>
</head>

<body>

    <header class="site-header">
        <div class="container header-content">

            <div class="logo">
                <h1>Δημοτική Βιβλιοθήκη</h1>
                <p>Ένας κόσμος γνώσης για όλους</p>
            </div>

            <nav class="main-nav" aria-label="Κύριο μενού">
                <a href="index.php">Αρχική</a>
                <a href="dashboard.php">Dashboard</a>
            </nav>

        </div>
    </header>

    <main class="placeholder-page">

        <section class="placeholder-card">

            <h2><?= e($pageTitle) ?></h2>

            <p><?= e($pageDescription) ?></p>

            <div class="placeholder-notice">
                Η λειτουργία θα υλοποιηθεί στο Β΄ Μέρος
                της εργασίας.
            </div>

            <p>
                Η πρόσβαση στη συγκεκριμένη σελίδα
                επιτρέπεται στον ρόλο σας.
            </p>

            <a href="dashboard.php" class="back-button">
                Επιστροφή στον Πίνακα Ελέγχου
            </a>

        </section>

    </main>

    <footer class="site-footer">
        <div class="container">
            <p>&copy; 2026 Δημοτική Βιβλιοθήκη</p>
        </div>
    </footer>

</body>
</html>
