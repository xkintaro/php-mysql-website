<?php
session_start();
include 'db.php';

if (isset($_SESSION['user_id'])) {
    header("Location: profile.php");
    exit;
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $message = "Tüm alanlar doldurulmalıdır.";
    } else {
        $stmt = $pdo->prepare("SELECT id, password, auth FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_auth'] = $user['auth'];

            header("Location: profile.php");
            exit;
        } else {
            $message = "Geçersiz kullanıcı adı veya şifre.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="tr">

<head>
    <title>Giriş | MagaGame</title>
    <?php include 'links.php'; ?>
</head>

<body>

    <?php include 'navbar.php'; ?>

    <div class="kintaro-xahzy">

        <form method="POST" action="login.php" class="kintaro-user-form">

            <img src="/img/welcome.jpg" alt="logo" class="kintaro-kintaro-user-form-logo" />

            <div class="kintaro-floating-layout">
                <input class="kintaro-txtbox-1-textbox" name="username" type="text" required placeholder="" />
                <label class="kintaro-txtbox-1-label">Kullanıcı Adı</label>
            </div>

            <div class="kintaro-floating-layout">
                <input class="kintaro-txtbox-1-textbox" name="password" type="password" required placeholder="" />
                <label class="kintaro-txtbox-1-label">Şifre</label>
            </div>

            <button type="submit" class="kintaro-accent-button kintaro-button-reset">Giriş Yap!</button>

            <?php if (!empty($message)): ?>
                <label
                    style="display:block; margin-top:10px; color:<?= ($message === 'Geçersiz kullanıcı adı veya şifre.') ? 'red' : 'green'; ?>;">
                    <?= htmlspecialchars($message) ?>
                </label>
            <?php endif; ?>

        </form>

    </div>

</body>

</html>