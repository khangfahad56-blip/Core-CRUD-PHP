<?php

declare(strict_types=1);

require __DIR__ . '/config.php';

$countries = [
    'US' => 'United States',
    'CA' => 'Canada',
    'GB' => 'United Kingdom',
    'AU' => 'Australia',
    'DE' => 'Germany',
    'FR' => 'France',
    'IT' => 'Italy',
    'ES' => 'Spain',
    'NL' => 'Netherlands',
    'SE' => 'Sweden',
    'NO' => 'Norway',
    'DK' => 'Denmark',
    'FI' => 'Finland',
    'CH' => 'Switzerland',
    'AT' => 'Austria',
    'BE' => 'Belgium',
    'IE' => 'Ireland',
    'PT' => 'Portugal',
    'PL' => 'Poland',
    'CZ' => 'Czech Republic',
    'GR' => 'Greece',
    'TR' => 'Turkey',
    'JP' => 'Japan',
    'KR' => 'South Korea',
    'CN' => 'China',
    'IN' => 'India',
    'BR' => 'Brazil',
    'MX' => 'Mexico',
    'AR' => 'Argentina',
    'ZA' => 'South Africa',
    'NG' => 'Nigeria',
    'EG' => 'Egypt',
    'SA' => 'Saudi Arabia',
    'AE' => 'United Arab Emirates',
    'SG' => 'Singapore',
    'MY' => 'Malaysia',
    'NZ' => 'New Zealand',
    'RU' => 'Russia',
    'UA' => 'Ukraine',
    'RO' => 'Romania',
    'HU' => 'Hungary',
    'IL' => 'Israel',
];

$errors = [];
$success = '';
$old = [
    'name'    => '',
    'email'   => '',
    'phone'   => '',
    'country' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim((string) ($_POST['name'] ?? ''));
    $email    = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $phone    = trim((string) ($_POST['phone'] ?? ''));
    $country  = trim((string) ($_POST['country'] ?? ''));
    $terms    = isset($_POST['terms']) ? 1 : 0;

    $old = [
        'name'    => $name,
        'email'   => $email,
        'phone'   => $phone,
        'country' => $country,
    ];

    if ($name === '') {
        $errors[] = 'Full name is required.';
    } elseif (mb_strlen($name) > 100) {
        $errors[] = 'Full name must be 100 characters or fewer.';
    }

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    } elseif (mb_strlen($email) > 190) {
        $errors[] = 'Email address is too long.';
    }

    if ($password === '') {
        $errors[] = 'Password is required.';
    } elseif (strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters long.';
    }

    if ($phone === '') {
        $errors[] = 'Phone number is required.';
    } elseif (!preg_match('/^[0-9+\-\s()]{5,30}$/', $phone)) {
        $errors[] = 'Phone number may only contain digits, spaces, +, -, ( and ), and must be 5 to 30 characters.';
    }

    if ($country === '' || !array_key_exists($country, $countries)) {
        $errors[] = 'Please select a valid country.';
    }

    if ($terms !== 1) {
        $errors[] = 'You must agree to the Terms & Conditions.';
    }

    if (!$errors) {
        try {
            $conn = db();

            $check = $conn->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
            $check->bind_param('s', $email);
            $check->execute();
            $check->store_result();

            if ($check->num_rows > 0) {
                $errors[] = 'An account with this email already exists.';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $insert = $conn->prepare(
                    'INSERT INTO users (name, email, password, phone, country, terms) VALUES (?, ?, ?, ?, ?, ?)'
                );
                $insert->bind_param('sssssi', $name, $email, $hash, $phone, $country, $terms);
                $insert->execute();

                $success = 'Your account has been created successfully. You can now sign in to the Admin Area to view it.';
                $old = ['name' => '', 'email' => '', 'phone' => '', 'country' => ''];
            }

            $check->close();
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() === 1062) {
                $errors[] = 'An account with this email already exists.';
            } else {
                $errors[] = 'Something went wrong while creating your account. Please try again.';
            }
        } catch (Throwable $e) {
            $errors[] = 'Something went wrong while creating your account. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account · UserHub</title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>
    <div class="app-wrapper">
        <nav class="navbar">
            <a href="index.php" class="brand">
                <span class="brand-mark" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 2l2.4 6.9L21 11l-6.6 2.1L12 20l-2.4-6.9L3 11l6.6-2.1z" />
                    </svg>
                </span>
                <span class="brand-text">UserHub</span>
            </a>
            <ul class="nav-links">
                <li><a href="index.php">Sign In</a></li>
                <li><a href="register.php" class="active">Create Account</a></li>
                <li><a href="admin.php">Admin Area</a></li>
            </ul>
        </nav>

        <div class="card form-card">
            <div class="auth-badge" aria-hidden="true">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                    <circle cx="9" cy="7" r="4" />
                    <path d="M19 8v6M22 11h-6" />
                </svg>
            </div>

            <h2>Create account</h2>
            <p class="subhead">Join UserHub — it’s quick, free and secure.</p>

            <?php if ($success !== ''): ?>
                <div class="message success"><?= e($success) ?></div>
            <?php endif; ?>

            <?php if ($errors): ?>
                <div class="message error">
                    <div>
                        <?php foreach ($errors as $i => $message): ?>
                            <div><?= e($message) ?></div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <form method="POST" action="register.php" autocomplete="off">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="reg-name">Full Name</label>
                        <input type="text" id="reg-name" name="name" value="<?= e($old['name']) ?>" placeholder="John Doe" maxlength="100" required>
                    </div>

                    <div class="form-group">
                        <label for="reg-email">Email address</label>
                        <input type="email" id="reg-email" name="email" value="<?= e($old['email']) ?>" placeholder="john@example.com" maxlength="190" required>
                    </div>

                    <div class="form-group">
                        <label for="reg-password">Password</label>
                        <div class="password-wrap">
                            <input type="password" id="reg-password" name="password" placeholder="At least 6 characters" minlength="6" autocomplete="new-password" required>
                            <button type="button" class="toggle-pass" data-target="reg-password" aria-label="Show password">Show</button>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="reg-phone">Phone number</label>
                        <input type="tel" id="reg-phone" name="phone" value="<?= e($old['phone']) ?>" placeholder="+1 555 123 4567" maxlength="30" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="reg-country">Country</label>
                    <select id="reg-country" name="country" required>
                        <option value="">— Select your country —</option>
                        <?php foreach ($countries as $code => $label): ?>
                            <option value="<?= e($code) ?>" <?= $old['country'] === $code ? 'selected' : '' ?>><?= e($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="checkbox-row">
                    <input type="checkbox" id="reg-terms" name="terms" value="1" required>
                    <label for="reg-terms">I agree to the <a href="#">Terms &amp; Conditions</a> and <a href="#">Privacy Policy</a>.</label>
                </div>

                <button type="submit" class="btn">Create Account</button>
            </form>

            <p class="auth-footer">
                Already have an account? <a href="index.php">Sign in</a>
            </p>
        </div>
    </div>

    <script>
        document.querySelectorAll('.toggle-pass').forEach(function (button) {
            button.addEventListener('click', function () {
                var input = document.getElementById(button.dataset.target);
                if (!input) {
                    return;
                }
                var show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                button.textContent = show ? 'Hide' : 'Show';
                button.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
            });
        });
    </script>
</body>

</html>
