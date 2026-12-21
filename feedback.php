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
    <title>Maklum Balas Kursus</title>
</head>
<body>
    <table align="center" width="520" cellpadding="14" cellspacing="0" border="1">
        <tr>
            <td align="center">
                <h1>Maklum Balas Kursus</h1>
                <p><em>DFP40443 Full Stack Web Development &mdash; Lab 4</em></p>
            </td>
        </tr>
        <tr>
            <td>
                <?php if ($success): ?>
                    <fieldset>
                        <legend><strong>Berjaya Dihantar</strong></legend>
                        <p>Terima kasih, <strong><?= escape($name) ?></strong>.</p>
                        <p><strong>E-mel:</strong> <?= escape($email) ?></p>
                        <p><strong>Penilaian anda:</strong> <?= $rating ?> / 5</p>
                    </fieldset>
                    <br>
                    <p align="center"><a href="feedback.php"><button type="button">Hantar Maklum Balas Lain</button></a></p>
                <?php else: ?>
                    <?php if (!empty($errors)): ?>
                        <fieldset>
                            <legend><strong>Ralat Pengesahan</strong></legend>
                            <ul>
                                <?php foreach ($errors as $error): ?>
                                    <li><strong><?= escape($error) ?></strong></li>
                                <?php endforeach; ?>
                            </ul>
                        </fieldset>
                        <br>
                    <?php endif; ?>

                    <form method="post" novalidate>
                        <input type="hidden" name="token" value="<?= escape(csrfToken()) ?>">

                        <fieldset>
                            <legend><strong>Borang Maklum Balas</strong></legend>
                            <table width="100%" cellpadding="8" cellspacing="0" border="0">
                                <tr>
                                    <td width="35%"><label for="name"><strong>Nama:</strong></label></td>
                                    <td><input id="name" name="name" size="32" value="<?= escape($name) ?>"></td>
                                </tr>
                                <tr>
                                    <td><label for="email"><strong>E-mel:</strong></label></td>
                                    <td><input id="email" name="email" size="32" value="<?= escape($emailRaw) ?>"></td>
                                </tr>
                                <tr>
                                    <td><label for="rating"><strong>Penilaian (1&ndash;5):</strong></label></td>
                                    <td><input id="rating" name="rating" size="10" value="<?= escape($ratingRaw) ?>"></td>
                                </tr>
                                <tr>
                                    <td><label for="captcha"><strong>Berapakah <?= escape(newCaptcha()) ?>?</strong></label></td>
                                    <td><input id="captcha" name="captcha" size="10"></td>
                                </tr>
                            </table>
                        </fieldset>

                        <br>
                        <p align="center">
                            <button type="submit"><strong>Hantar</strong></button>
                            &nbsp;&nbsp;
                            <button type="reset">Padam</button>
                        </p>
                    </form>
                <?php endif; ?>
            </td>
        </tr>
    </table>
</body>
</html>
