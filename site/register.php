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
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if (empty($username) || empty($password) || empty($confirmPassword)) {
        $message = "Tüm alanlar doldurulmalıdır.";
    } elseif ($password !== $confirmPassword) {
        $message = "Şifreler eşleşmiyor.";
    } else {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $date = date('Y-m-d H:i:s');
        $auth = 'user';
        $image = 'default.jpg';
        $description = 'Bu kullanıcı henüz bir açıklama eklemedi.';

        try {
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ?");
            $stmt->execute([$username]);
            if ($stmt->fetchColumn() > 0) {
                $message = "Bu kullanıcı adı zaten kullanılıyor.";
            } else {
                $stmt = $pdo->prepare("INSERT INTO users (username, password, date, auth, image, description) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([$username, $hashedPassword, $date, $auth, $image, $description]);

                $userId = $pdo->lastInsertId();
                $_SESSION['user_id'] = $userId;

                header("Location: profile.php");
                exit;
            }
        } catch (PDOException $e) {
            $message = "Kayıt sırasında hata oluştu: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="tr">

<head>
    <title>Kayıt | MagaGame</title>
    <?php include 'links.php'; ?>
</head>

<body>

    <?php include 'navbar.php'; ?>

    <div class="kintaro-xahzy">

        <form method="POST" action="register.php" class="kintaro-user-form">

            <img src="/img/welcome.jpg" alt="logo" class="kintaro-kintaro-user-form-logo" />

            <div class="kintaro-floating-layout">
                <input class="kintaro-txtbox-1-textbox" name="username" type="text" required placeholder="" />
                <label class="kintaro-txtbox-1-label">Kullanıcı Adı</label>
            </div>

            <div class="kintaro-floating-layout">
                <input class="kintaro-txtbox-1-textbox" name="password" type="password" required placeholder="" />
                <label class="kintaro-txtbox-1-label">Şifre</label>
            </div>

            <div class="kintaro-floating-layout">
                <input class="kintaro-txtbox-1-textbox" name="confirm_password" type="password" required
                    placeholder="" />
                <label class="kintaro-txtbox-1-label">Şifre Tekrar</label>
            </div>

            <button type="submit" class="kintaro-accent-button kintaro-button-reset">Kayıt Ol!</button>

            <?php if (!empty($message)): ?>
                <label
                    style="display:block; margin-top:10px; color:<?= ($message === 'Kayıt başarılı!') ? 'green' : 'red'; ?>;">
                    <?= htmlspecialchars($message) ?>
                </label>
            <?php endif; ?>

        </form>

    </div>

</body>

</html>