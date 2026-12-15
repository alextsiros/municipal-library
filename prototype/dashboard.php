<?php
// Municipal Library - User Dashboard

session_start();

header('Cache-Control: no-store, no-cache, must-revalidate');

// Check login session
if (
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['username']) ||
    !isset($_SESSION['role_id'])
) {
    header('Location: login.php');
    exit;
}

// User information
$username = (string)$_SESSION['username'];
$roleId = (int)$_SESSION['role_id'];

// Validate user role
if (!in_array($roleId, [1, 2], true)) {
    http_response_code(403);
    exit('Forbidden Action');
}

$isLibrarian = ($roleId === 2);
$roleName = $isLibrarian ? 'Βιβλιοθηκονόμος' : 'Μέλος';

// CSRF token for logout
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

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

    <title>Dashboard | Δημοτική Βιβλιοθήκη</title>

    <link rel="stylesheet" href="css/style.css">

    <style>
        .dashboard-page {
            min-height: 75vh;
            padding: 55px 20px;
        }

        .dashboard-container {
            width: 90%;
            max-width: 1100px;
            margin: 0 auto;
        }

        .welcome-panel {
            background: white;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.07);
            margin-bottom: 30px;
        }

        .welcome-panel h2 {
            color: #17365d;
            margin-top: 0;
        }

        .role-badge {
            display: inline-block;
            background: #e8eef5;
            color: #17365d;
            padding: 8px 15px;
            border-radius: 6px;
            font-weight: bold;
        }

        .dashboard-title {
            color: #17365d;
            margin: 30px 0 20px;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .dashboard-card {
            background: white;
            padding: 30px 25px;
            border: 1px solid #e1e6ec;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
        }

        .dashboard-card h3 {
            color: #17365d;
            margin-top: 0;
        }

        .dashboard-card p {
            color: #555555;
        }

        .coming-soon {
            display: block;
            margin: 15px 0;
            color: #705318;
            font-size: 13px;
        }

        .dashboard-link {
            display: inline-block;
            margin-top: 10px;
            padding: 10px 16px;
            background: #17365d;
            color: white;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
        }

        .dashboard-link:hover {
            background: #2b527d;
        }

        .logout-form {
            margin: 0;
        }

        .logout-button {
            background: #d4a84b;
            color: #17365d;
            font: inherit;
            font-weight: bold;
            border: none;
            border-radius: 5px;
            padding: 10px 18px;
            cursor: pointer;
        }

        .logout-button:hover {
            background: #e8bd62;
        }

        @media (max-width: 900px) {
            .dashboard-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            .dashboard-grid {
                grid-template-columns: 1fr;
            }

            .welcome-panel {
                padding: 25px;
            }

            .dashboard-page {
                padding: 35px 15px;
            }
        }
    </style>
</head>

<body>

    <!-- Header -->
    <header class="site-header">
        <div class="container header-content">

            <div class="logo">
                <h1>Δημοτική Βιβλιοθήκη</h1>
                <p>Ένας κόσμος γνώσης για όλους</p>
            </div>

            <nav class="main-nav" aria-label="Κύριο μενού">

                <a href="index.php">Αρχική</a>

                <form action="logout.php"
                      method="POST"
                      class="logout-form">

                    <input type="hidden"
                           name="csrf_token"
                           value="<?= e($_SESSION['csrf_token']) ?>">

                    <button type="submit"
                            class="logout-button">
                        Αποσύνδεση
                    </button>

                </form>

            </nav>

        </div>
    </header>

    <main class="dashboard-page">

        <div class="dashboard-container">

            <!-- Welcome panel -->
            <section class="welcome-panel">

                <h2>
                    Καλώς ήρθες, <?= e($username) ?>!
                </h2>

                <p>
                    Συνδέθηκες επιτυχώς στο σύστημα
                    της Δημοτικής Βιβλιοθήκης.
                </p>

                <p>Ο ρόλος σου στο σύστημα είναι:</p>

                <span class="role-badge">
                    <?= e($roleName) ?>
                </span>

            </section>

            <h2 class="dashboard-title">
                Πίνακας Ελέγχου
            </h2>

            <?php if (!$isLibrarian): ?>

                <!-- MEMBER DASHBOARD -->
                <div class="dashboard-grid">

                    <article class="dashboard-card">

                        <h3>Κατάλογος Βιβλίων</h3>

                        <p>
                            Αναζήτηση βιβλίων και
                            πληροφορίες διαθεσιμότητας.
                        </p>

                        <span class="coming-soon">
                            Λειτουργία Β΄ Μέρους
                        </span>

                        <a class="dashboard-link"
                           href="section.php?page=member_catalog">
                            Άνοιγμα σελίδας
                        </a>

                    </article>

                    <article class="dashboard-card">

                        <h3>Οι Κρατήσεις μου</h3>

                        <p>
                            Προβολή και διαχείριση
                            προσωπικών κρατήσεων.
                        </p>

                        <span class="coming-soon">
                            Λειτουργία Β΄ Μέρους
                        </span>

                        <a class="dashboard-link"
                           href="section.php?page=member_reservations">
                            Άνοιγμα σελίδας
                        </a>

                    </article>

                    <article class="dashboard-card">

                        <h3>Οι Δανεισμοί μου</h3>

                        <p>
                            Προβολή δανεισμένων βιβλίων
                            και ημερομηνιών επιστροφής.
                        </p>

                        <span class="coming-soon">
                            Λειτουργία Β΄ Μέρους
                        </span>

                        <a class="dashboard-link"
                           href="section.php?page=member_loans">
                            Άνοιγμα σελίδας
                        </a>

                    </article>

                </div>

            <?php else: ?>

                <!-- LIBRARIAN DASHBOARD -->
                <div class="dashboard-grid">

                    <article class="dashboard-card">

                        <h3>Διαχείριση Βιβλίων</h3>

                        <p>
                            Προσθήκη, τροποποίηση και
                            διαχείριση βιβλίων.
                        </p>

                        <span class="coming-soon">
                            Λειτουργία Β΄ Μέρους
                        </span>

                        <a class="dashboard-link"
                           href="manage_books.php">
                            Άνοιγμα σελίδας
                        </a>

                    </article>

                    <article class="dashboard-card">

                        <h3>Κρατήσεις Μελών</h3>

                        <p>
                            Προβολή και διαχείριση
                            κρατήσεων των μελών.
                        </p>

                        <span class="coming-soon">
                            Λειτουργία Β΄ Μέρους
                        </span>

                        <a class="dashboard-link"
                           href="section.php?page=librarian_reservations">
                            Άνοιγμα σελίδας
                        </a>

                    </article>

                    <article class="dashboard-card">

                        <h3>Δανεισμοί και Επιστροφές</h3>

                        <p>
                            Καταχώριση δανεισμών
                            και επιστροφών βιβλίων.
                        </p>

                        <span class="coming-soon">
                            Λειτουργία Β΄ Μέρους
                        </span>

                        <a class="dashboard-link"
                           href="section.php?page=librarian_loans">
                            Άνοιγμα σελίδας
                        </a>

                    </article>

                </div>

            <?php endif; ?>

        </div>

    </main>

    <footer class="site-footer">
        <div class="container">
            <p>&copy; 2026 Δημοτική Βιβλιοθήκη</p>
        </div>
    </footer>

</body>
</html>
