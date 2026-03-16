<?php
require 'db.php';

$contentId = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$stmt = $pdo->prepare("SELECT * FROM contents WHERE id = ?");
$stmt->execute([$contentId]);
$content = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$content) {
    echo "<p>İçerik bulunamadı.</p>";
    exit;
}

$userStmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$userStmt->execute([$content['user_id']]);
$user = $userStmt->fetch(PDO::FETCH_ASSOC);

$categoryStmt = $pdo->prepare("SELECT category FROM categories WHERE id = ?");
$categoryStmt->execute([$content['category_id']]);
$category = $categoryStmt->fetchColumn();
?>

<!DOCTYPE html>
<html lang="tr">

<head>
    <title><?php echo htmlspecialchars($content['name']); ?> | MagaGame</title>
    <?php include 'links.php'; ?>
</head>

<body>

    <?php include 'navbar.php'; ?>

    <div class="kintaro-container">

        <div class="kintaro-content-info-header">

            <div class="kintaro-content-info-header-background">
                <img class="kintaro-content-info-header-background-image"
                    src="upload/<?php echo htmlspecialchars($content['image']); ?>" alt="content image" />
                <div class="kintaro-content-info-header-background-image-overlay"></div>
            </div>

            <div class="kintaro-content-info-header-main">

                <h1 class="kintaro-title-1 kintaro-title-reset">
                    <?php echo htmlspecialchars($content['name']); ?>
                </h1>

                <h3 class="kintaro-title-3 kintaro-title-reset">
                    <?php echo htmlspecialchars($category); ?>
                </h3>

                <p class="kintaro-slider-item-rated">
                    <?php echo htmlspecialchars($content['price']); ?> TL
                </p>

                <p class="kintaro-description-text">
                    <?php echo htmlspecialchars($content['description']); ?>
                </p>

                <a class="kintaro-button-2-accent kintaro-button-reset"
                    href="upload/<?php echo htmlspecialchars($content['image']); ?>" download>İndir</a>

            </div>
        </div>

        <div class="kintaro-content-page-main">

            <div class="kintaro-content-page-uploader">
                <a href="/profile.php?id=<?php echo urlencode($user['id']); ?>">
                    <img src="upload/<?php echo htmlspecialchars($user['image']); ?>" alt="Uploader"
                        class="kintaro-content-page-uploader-image">
                </a>
                <a href="/profile.php?id=<?php echo urlencode($user['id']); ?>">
                    <h3 class="kintaro-title-3 kintaro-title-reset">
                        <?php echo htmlspecialchars($user['username']); ?>
                    </h3>
                </a>
                <p class="kintaro-description-text">Tarafından Yüklenmiştir.</p>
                <p class="kintaro-description-text">
                    <?php echo htmlspecialchars($content['date']); ?>
                </p>
            </div>

            <div class="kintaro-content-page-description">
                <h3 class="kintaro-title-3 kintaro-title-reset">
                    Not
                </h3>
                <p class="kintaro-description-text">
                    <?php
                    if (empty(trim($content['note']))) {
                        echo "Not yazılmamış.";
                    } else {
                        echo nl2br(htmlspecialchars($content['note']));
                    }
                    ?>
                </p>
            </div>

        </div>

    </div>

</body>

</html>