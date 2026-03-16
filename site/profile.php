<?php

session_start();
include 'db.php';

$profile_user_id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($profile_user_id === 0) {
    if (isset($_SESSION['user_id'])) {
        header("Location: profile.php?id=" . $_SESSION['user_id']);
        exit;
    } else {
        header("Location: login.php");
        exit;
    }
}

$user = null;
$error_message = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user_id'])) {
    $editing_user_id = (int) $_POST['user_id'];

    if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $editing_user_id) {
        $username = trim($_POST['username']);
        $description = trim($_POST['description']);

        try {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
            $stmt->execute([$editing_user_id]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$user) {
                throw new Exception('Kullanıcı bulunamadı.');
            }

            $image_path = $user['image'];

            if (!empty($_FILES['profile_image']['name'])) {
                $upload_dir = 'upload/';
                $file_info = $_FILES['profile_image'];

                $file_ext = pathinfo($file_info['name'], PATHINFO_EXTENSION);
                $new_filename = uniqid('profile_') . '.' . $file_ext;
                $destination = $upload_dir . $new_filename;

                if (move_uploaded_file($file_info['tmp_name'], $destination)) {
                    $image_path = $new_filename;
                } else {
                    throw new Exception('Resim yüklenirken bir hata oluştu.');
                }
            }

            $update_stmt = $pdo->prepare("UPDATE users SET username = ?, description = ?, image = ? WHERE id = ?");
            $update_stmt->execute([$username, $description, $image_path, $editing_user_id]);

            if ($_SESSION['user_id'] == $editing_user_id) {
                $_SESSION['username'] = $username;
            }

            header("Location: profile.php?id=" . $editing_user_id);
            exit;
        } catch (Exception $e) {
            $error_message = $e->getMessage();
        }
    }
}

try {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$profile_user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        header("Location: 404.php");
        exit;
    }

    $is_own_profile = isset($_SESSION['user_id']) && ($_SESSION['user_id'] == $profile_user_id);

    $contentStmt = $pdo->prepare("SELECT COUNT(*) FROM contents WHERE user_id = ?");
    $contentStmt->execute([$profile_user_id]);
    $contentCount = $contentStmt->fetchColumn();

    $contentListStmt = $pdo->prepare("SELECT * FROM contents WHERE user_id = ? ORDER BY date DESC");
    $contentListStmt->execute([$profile_user_id]);
    $userContents = $contentListStmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Veritabanı hatası: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="tr">

<head>
    <title><?= htmlspecialchars($user['username']) ?> | MagaGame</title>
    <?php include 'links.php'; ?>
</head>

<body>

    <?php include 'navbar.php'; ?>

    <div class="kintaro-container">
        <div class='kintaro-user-profile'>

            <div class="kintaro-user-profile-head">
                <img src="/upload/<?= htmlspecialchars($user['image']) ?>" alt="Profil Resmi"
                    class="kintaro-user-profile-head-profile-image" />
                <div class="kintaro-user-profile-head-main">
                    <h1 class="kintaro-title-1 kintaro-title-reset"><?= htmlspecialchars($user['username']) ?></h1>
                    <div class="kintaro-user-profile-head-main-buttons">
                        <button class="kintaro-button-reset kintaro-button-2">
                            <?= htmlspecialchars($user['auth']) ?>
                        </button>

                        <?php if ($is_own_profile): ?>
                            <button class="kintaro-button-reset kintaro-button-2-accent" onclick="toggleEditBox()">
                                Profili Düzenle
                            </button>
                        <?php endif; ?>
                    </div>

                    <div class="kintaro-user-profile-head-main-followers-following">
                        <div class="kintaro-user-profile-head-main-followers-following-item"><?= $contentCount ?> Oyun
                        </div>
                    </div>
                </div>
            </div>

            <div class="kintaro-user-profile-main">
                <div class="kintaro-user-profile-main-badges">
                    <img src="/img/profile.png" alt="Rozet" class="kintaro-user-profile-main-badges-item" />
                    <img src="/img/check.png" alt="Rozet" class="kintaro-user-profile-main-badges-item" />
                    <img src="/img/turkey.png" alt="Rozet" class="kintaro-user-profile-main-badges-item" />
                </div>
                <div class="kintaro-user-profile-main-description">
                    <h2 class="kintaro-title-2 kintaro-title-reset">Hakkımda</h2>
                    <p class="kintaro-description-text">
                        <?= !empty($user['description']) ? htmlspecialchars($user['description']) : 'Bu kullanıcı henüz bir açıklama eklemedi.' ?>
                    </p>
                </div>
            </div>

            <?php if ($userContents && count($userContents) > 0): ?>
                <div class="kintaro-content-box-1-container">
                    <?php foreach ($userContents as $content): ?>
                        <a href="/content-page.php?id=<?= urlencode($content['id']) ?>" class="kintaro-content-box-1">
                            <img src="upload/<?= htmlspecialchars($content['image']) ?>"
                                alt="<?= htmlspecialchars($content['name']) ?>" class="kintaro-content-box-1-image" />

                            <div class="kintaro-content-box-1-overlay-zone">
                                <div class="kintaro-content-box-1-overlay"></div>
                                <img src="upload/<?= htmlspecialchars($content['image']) ?>"
                                    alt="<?= htmlspecialchars($content['name']) ?>"
                                    class="kintaro-content-box-1-overlay-image" />
                            </div>

                            <div class="kintaro-content-box-1-price">
                                <?= htmlspecialchars($content['price']) ?>
                            </div>

                            <div class="kintaro-content-box-1-elements">
                                <p class="kintaro-content-box-1-title"><?= htmlspecialchars($content['name']) ?></p>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div id="edit-box" class="kintaro-confirmation-dialog" style="display: none;">
        <div class="kintaro-confirmation-dialog-overlay" onclick="toggleEditBox()"></div>
        <div class="kintaro-confirmation-dialog-box">
            <div class="kintaro-confirmation-dialog-header">
                <h2 class="kintaro-title-2 kintaro-title-reset">Profili Düzenle</h2>
                <button onclick="toggleEditBox()" class="kintaro-close-button kintaro-button-reset"
                    style="transform: rotate(45deg);">+</button>
            </div>

            <?php if (isset($error_message)): ?>
                <div class="kintaro-alert-error">
                    <?= htmlspecialchars($error_message) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="" class="kintaro-confirmation-dialog-content" enctype="multipart/form-data">

                <div class="dsdadshfkddjsfsdkff">
                    <h3 class="kintaro-title-3 kintaro-title-reset">Profil Resmi</h3>
                    <input type="file" name="profile_image" id="profile_image" accept="image/*">
                </div>

                <div class="kintaro-floating-layout">
                    <input class="kintaro-txtbox-1-textbox" name="username" type="text" required placeholder=""
                        value="<?= htmlspecialchars($user['username']) ?>" />
                    <label class="kintaro-txtbox-1-label">Kullanıcı Adı</label>
                </div>

                <div class="kintaro-floating-layout">
                    <input class="kintaro-txtbox-1-textbox" name="description" type="text" placeholder=""
                        value="<?= htmlspecialchars($user['description']) ?>" />
                    <label class="kintaro-txtbox-1-label">Hakkımda</label>
                </div>

                <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                <div class="kintaro-confirmation-dialog-footer">
                    <button type="button" onclick="toggleEditBox()"
                        class="kintaro-button-2 kintaro-button-reset">İptal</button>
                    <button type="submit" class="kintaro-button-2-accent kintaro-button-reset">Kaydet</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleEditBox() {
            const box = document.getElementById("edit-box");
            box.style.display = box.style.display === "none" ? "flex" : "none";
        }
    </script>

</body>

</html>