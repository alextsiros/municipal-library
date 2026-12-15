<?php
// Municipal Library - User Login

session_start();
require_once __DIR__ . '/db.php';

// Escape text for safe HTML output
function e(string $value): string {
    return htmlspecialchars(
        $value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

// Create CSRF protection token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$error = '';
$email = '';

// Process login form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim((string)($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    $submittedToken = (string)($_POST['csrf_token'] ?? '');

    // Check form security token
    if (!hash_equals(
        $_SESSION['csrf_token'],
        $submittedToken
    )) {
        $error = 'Μη έγκυρη υποβολή φόρμας.';

    } elseif (
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($email) > 255 ||
        $password === ''
    ) {
        $error = 'Συμπληρώστε έγκυρο email και κωδικό.';

    } else {

        try {

            // Find user by email
            $stmt = $pdo->prepare(
                'SELECT user_id, username, email,
                        password_hash, role_id
                 FROM users
                 WHERE email = ?
                 LIMIT 1'
            );

            $stmt->execute([$email]);
            $user = $stmt->fetch();

            // Verify password against stored hash
            if (
                $user &&
                password_verify(
                    $password,
                    $user['password_hash']
                )
            ) {

                // Prevent session fixation
                session_regenerate_id(true);

                // Store user information in session
                $_SESSION['user_id'] = (int)$user['user_id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role_id'] = (int)$user['role_id'];

                // Redirect to dashboard
                header('Location: dashboard.php');
                exit;

            } else {

                $error = 'Λανθασμένο email ή κωδικός πρόσβασης.';
            }

        } catch (PDOException $e) {

            $error = 'Πρόβλημα κατά τη σύνδεση. Δοκιμάστε ξανά.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Σύνδεση | Δημοτική Βιβλιοθήκη</title>

    <link rel="stylesheet" href="css/style.css">

    <style>
        .login-page {
            min-height: 75vh;
            padding: 70px 20px;
        }

        .login-card {
            max-width: 480px;
            margin: 0 auto;
            padding: 40px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.10);
        }

        .login-card h2 {
            color: #17365d;
            text-align: center;
            margin-top: 0;
            font-size: 28px;
        }

        .login-description {
            text-align: center;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        .form-group input {
            width: 100%;
            padding: 13px;
            border: 1px solid #cccccc;
            border-radius: 6px;
            font: inherit;
        }

        .form-group input:focus {
            outline: 2px solid #d4a84b;
            outline-offset: 1px;
        }

        .login-button {
            width: 100%;
            padding: 14px;
            background-color: #17365d;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
        }

        .login-button:hover {
            background-color: #2b527d;
        }

        .error-message {
            background-color: #fde8e8;
            color: #842029;
            padding: 14px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .register-link {
            text-align: center;
            margin-top: 25px;
        }

        .register-link a {
            color: #17365d;
            font-weight: bold;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #17365d;
        }

        @media (max-width: 600px) {
            .login-card {
                padding: 25px;
            }

            .login-page {
                padding: 45px 15px;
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
                <a href="register.php">Εγγραφή</a>
            </nav>

        </div>
    </header>

    <!-- Login form -->
    <main class="login-page">

        <section class="login-card">

            <h2>Σύνδεση Χρήστη</h2>

            <p class="login-description">
                Συνδεθείτε στον λογαριασμό σας
                στη Δημοτική Βιβλιοθήκη.
            </p>

            <?php if ($error !== ''): ?>
                <div class="error-message" role="alert">
                    <?= e($error) ?>
                </div>
            <?php endif; ?>

            <form action="login.php" method="POST">

                <input type="hidden"
                       name="csrf_token"
                       value="<?= e($_SESSION['csrf_token']) ?>">

                <div class="form-group">
                    <label for="email">Email</label>

                    <input type="email"
                           id="email"
                           name="email"
                           value="<?= e($email) ?>"
                           maxlength="255"
                           autocomplete="email"
                           required>
                </div>

                <div class="form-group">
                    <label for="password">
                        Κωδικός πρόσβασης
                    </label>

                    <input type="password"
                           id="password"
                           name="password"
                           autocomplete="current-password"
                           required>
                </div>

                <button type="submit" class="login-button">
                    Σύνδεση
                </button>

            </form>

            <div class="register-link">
                Δεν έχετε λογαριασμό;
                <a href="register.php">Εγγραφείτε εδώ</a>
            </div>

            <a href="index.php" class="back-link">
                Επιστροφή στην αρχική σελίδα
            </a>

        </section>

    </main>

    <!-- Footer -->
    <footer class="site-footer">
        <div class="container">
            <p>&copy; 2026 Δημοτική Βιβλιοθήκη</p>
        </div>
    </footer>

</body>
</html>
