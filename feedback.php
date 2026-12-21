<?php
require_once __DIR__ . '/security.php';

$errors = [];
$success = false;
$name = '';
$emailRaw = '';
$ratingRaw = '';
$rating = null;
$email = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submittedToken = (string) ($_POST['token'] ?? '');
    if (!isValidToken($submittedToken)) {
        http_response_code(403);
        exit('Permintaan tidak sah.');
    }

    $name = trim((string) ($_POST['name'] ?? ''));
    $emailRaw = trim((string) ($_POST['email'] ?? ''));
    $ratingRaw = trim((string) ($_POST['rating'] ?? ''));
    $captchaInput = trim((string) ($_POST['captcha'] ?? ''));

    $nameLength = function_exists('mb_strlen') ? mb_strlen($name) : strlen($name);
    if ($name === '' || $nameLength > 50) {
        $errors[] = 'Isi nama (tidak melebihi 50 aksara).';
    }

    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    if ($email === false || $email === null) {
        $errors[] = 'Isi alamat e-mel yang sah.';
    }

    $rating = filter_input(INPUT_POST, 'rating', FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => 5],
    ]);
    if (!is_int($rating)) {
        $errors[] = 'Beri penilaian dari 1 hingga 5.';
    }

    if (!isCorrectCaptcha($captchaInput)) {
        $errors[] = 'Jawapan CAPTCHA salah.';
    }

    $success = ($errors === []);
}
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Maklum Balas</title>
</head>
<body>
    <h1>Maklum Balas Kursus</h1>

    <?php if ($success): ?>
        <p>Terima kasih, <?= escape($name) ?> (<?= escape($email) ?>). Penilaian anda: <?= $rating ?>.</p>
    <?php else: ?>
        <?php foreach ($errors as $error): ?>
            <p style="color: red;"><?= escape($error) ?></p>
        <?php endforeach; ?>

        <form method="post" novalidate>
            <input type="hidden" name="token" value="<?= escape(csrfToken()) ?>">
            <p>
                <label for="name">Nama:</label>
                <input id="name" name="name" value="<?= escape($name) ?>">
            </p>
            <p>
                <label for="email">E-mel:</label>
                <input id="email" name="email" value="<?= escape($emailRaw) ?>">
            </p>
            <p>
                <label for="rating">Penilaian (1-5):</label>
                <input id="rating" name="rating" value="<?= escape($ratingRaw) ?>">
            </p>
            <p>
                <label for="captcha">Berapakah <?= escape(newCaptcha()) ?>?</label>
                <input id="captcha" name="captcha">
            </p>
            <button type="submit">Hantar</button>
        </form>
    <?php endif; ?>
</body>
</html>
