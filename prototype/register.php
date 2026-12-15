<?php
declare(strict_types=1);

session_start();
require_once __DIR__ . '/db.php';

// Escape text before displaying it in HTML
function e(string $value): string {
    return htmlspecialchars(
        $value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

// CSRF protection token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$errors = [];
$success = '';

$username = '';
$email = '';
$role = '';

// Process registration form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim((string)($_POST['username'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    $confirmPassword = (string)($_POST['confirm_password'] ?? '');
    $role = (string)($_POST['role'] ?? '');
    $registrationCode = trim(
        (string)($_POST['registration_code'] ?? '')
    );

    $submittedToken = (string)($_POST['csrf_token'] ?? '');

    // Validate CSRF token
    if (!hash_equals(
        $_SESSION['csrf_token'],
        $submittedToken
    )) {
        $errors[] = 'Μη έγκυρη υποβολή φόρμας.';
    }

    // Validate username
    if (!preg_match('/^[A-Za-z0-9_]{3,30}$/D', $username)) {
        $errors[] =
            'Το username πρέπει να έχει 3-30 λατινικούς ' .
            'χαρακτήρες, αριθμούς ή κάτω παύλα.';
    }

    // Validate email
    if (
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($email) > 255
    ) {
        $errors[] = 'Πληκτρολογήστε έγκυρο email.';
    }

    // Validate password
    if (
        !preg_match('/^.{8,}$/us', $password) ||
        strlen($password) > 72
    ) {
        $errors[] =
            'Ο κωδικός πρέπει να έχει τουλάχιστον ' .
            '8 χαρακτήρες και έως 72 bytes.';
    }

    // Check password confirmation
    if ($password !== $confirmPassword) {
        $errors[] = 'Οι κωδικοί πρόσβασης δεν ταιριάζουν.';
    }

    // Validate selected role
    $validRoles = ['Member', 'Librarian'];

    if (!in_array($role, $validRoles, true)) {
        $errors[] = 'Επιλέξτε έγκυρο ρόλο.';
    }

    // Role-specific registration codes
    $registrationCodes = [
        'Member' => 'MEMB2026',
        'Librarian' => 'LIBR2026'
    ];

    if (in_array($role, $validRoles, true)) {

        if (!hash_equals(
            $registrationCodes[$role],
            $registrationCode
        )) {
            $errors[] = 'Λανθασμένος ειδικός κωδικός εγγραφής.';
        }
    }

    // Save only when all checks pass
    if (empty($errors)) {

        try {
            // Find the role ID in the database
            $stmt = $pdo->prepare(
                'SELECT role_id
                 FROM roles
                 WHERE role_name = ?
                 LIMIT 1'
            );

            $stmt->execute([$role]);
            $roleId = $stmt->fetchColumn();

            if ($roleId === false) {

                $errors[] = 'Ο ρόλος δεν βρέθηκε στη βάση.';

            } else {

                // Hash password before saving
                $passwordHash = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                // Insert the new user
                $stmt = $pdo->prepare(
                    'INSERT INTO users
                     (username, email, password_hash, role_id)
                     VALUES (?, ?, ?, ?)'
                );

                $stmt->execute([
                    $username,
                    $email,
                    $passwordHash,
                    (int)$roleId
                ]);

                $success = 'Η εγγραφή ολοκληρώθηκε με επιτυχία!';

                // Clear form after successful registration
                $username = '';
                $email = '';
                $role = '';

                // Refresh CSRF token
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            }

        } catch (PDOException $e) {

            if ($e->getCode() === '23000') {

                $errors[] =
                    'Το username ή το email χρησιμοποιείται ήδη.';

            } else {

                $errors[] =
                    'Η εγγραφή απέτυχε. Ελέγξτε τη βάση δεδομένων.';
            }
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

    <title>Εγγραφή | Δημοτική Βιβλιοθήκη</title>

    <link rel="stylesheet" href="css/style.css">

    <style>
        .registration-page {
            padding: 55px 20px;
            min-height: 75vh;
        }

        .registration-card {
            background: white;
            max-width: 520px;
            margin: 0 auto;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.10);
        }

        .registration-card h2 {
            color: #17365d;
            text-align: center;
            margin-top: 0;
        }

        .registration-card > p {
            text-align: center;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 1px solid #cccccc;
            border-radius: 6px;
            font: inherit;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: 2px solid #d4a84b;
            outline-offset: 1px;
        }

        .submit-button {
            width: 100%;
            padding: 13px;
            background: #17365d;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
        }

        .submit-button:hover {
            background: #2b527d;
        }

        .message {
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 6px;
        }

        .message-error {
            background: #fde8e8;
            color: #842029;
        }

        .message-success {
            background: #e4f5e9;
            color: #155724;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #17365d;
        }

        @media (max-width: 600px) {
            .registration-card {
                padding: 22px;
            }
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
                <a href="register.php">Εγγραφή</a>
            </nav>

        </div>
    </header>

    <main class="registration-page">

        <section class="registration-card">

            <h2>Εγγραφή Χρήστη</h2>

            <p>
                Δημιουργήστε έναν νέο λογαριασμό
                στη Δημοτική Βιβλιοθήκη.
            </p>

            <?php if (!empty($errors)): ?>
                <div class="message message-error" role="alert">
                    <?php foreach ($errors as $error): ?>
                        <p><?= e($error) ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if ($success !== ''): ?>
                <div class="message message-success" role="status">
                    <?= e($success) ?>
                </div>
            <?php endif; ?>

            <form id="registration-form"
                  action="register.php"
                  method="POST">

                <input type="hidden"
                       name="csrf_token"
                       value="<?= e($_SESSION['csrf_token']) ?>">

                <div class="form-group">
                    <label for="username">Όνομα χρήστη</label>

                    <input type="text"
                           id="username"
                           name="username"
                           value="<?= e($username) ?>"
                           minlength="3"
                           maxlength="30"
                           pattern="[A-Za-z0-9_]{3,30}"
                           title="Λατινικά γράμματα, αριθμοί ή κάτω παύλα"
                           autocomplete="username"
                           required>
                </div>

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
                    <label for="password">Κωδικός πρόσβασης</label>

                    <input type="password"
                           id="password"
                           name="password"
                           minlength="8"
                           autocomplete="new-password"
                           required>
                </div>

                <div class="form-group">
                    <label for="confirm_password">
                        Επιβεβαίωση κωδικού
                    </label>

                    <input type="password"
                           id="confirm_password"
                           name="confirm_password"
                           minlength="8"
                           autocomplete="new-password"
                           required>
                </div>

                <div class="form-group">
                    <label for="role">Επιλογή ρόλου</label>

                    <select id="role" name="role" required>

                        <option value="">-- Επιλέξτε ρόλο --</option>

                        <option value="Member"
                            <?= $role === 'Member' ? 'selected' : '' ?>>
                            Μέλος
                        </option>

                        <option value="Librarian"
                            <?= $role === 'Librarian' ? 'selected' : '' ?>>
                            Βιβλιοθηκονόμος
                        </option>

                    </select>
                </div>

                <div class="form-group">
                    <label for="registration_code">
                        Ειδικός κωδικός εγγραφής
                    </label>

                    <input type="password"
                           id="registration_code"
                           name="registration_code"
                           required>
                </div>

                <button type="submit" class="submit-button">
                    Δημιουργία λογαριασμού
                </button>

            </form>

            <a href="index.php" class="back-link">
                Επιστροφή στην αρχική σελίδα
            </a>

        </section>

    </main>

    <footer class="site-footer">
        <div class="container">
            <p>&copy; 2026 Δημοτική Βιβλιοθήκη</p>
        </div>
    </footer>

    <!-- Browser-side JavaScript validation -->
    <script>
        const form = document.getElementById('registration-form');

        form.addEventListener('submit', function(event) {

            const password =
                document.getElementById('password').value;

            const confirmPassword =
                document.getElementById('confirm_password').value;

            const username =
                document.getElementById('username').value.trim();

            const usernamePattern = /^[A-Za-z0-9_]{3,30}$/;

            if (!usernamePattern.test(username)) {
                event.preventDefault();
                alert('Μη έγκυρο όνομα χρήστη.');
                return;
            }

            if (password !== confirmPassword) {
                event.preventDefault();
                alert('Οι κωδικοί πρόσβασης δεν ταιριάζουν.');
                return;
            }

            if (new TextEncoder().encode(password).length > 72) {
                event.preventDefault();
                alert('Ο κωδικός είναι πολύ μεγάλος.');
                return;
            }
        });
    </script>

</body>
</html>
