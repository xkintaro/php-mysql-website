<?php
require 'db.php';

try {

    $stmt = $pdo->query("SELECT contents.id, contents.name,contents.price, contents.image, categories.category 
                         FROM contents 
                         JOIN categories ON contents.category_id = categories.id");
    $contents = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Veri çekme hatası: " . $e->getMessage());
}
?>
<div class="ghdsuhgdsfhsdsdfsf" style="margin:100px 0">
    <div class="kintaro-xvaslore">
        <h1 class="kintaro-title-1 kintaro-title-reset">Oyunlar</h1>

        <div class="kintaro-content-box-1-container">
            <?php foreach ($contents as $content): ?>
                <a href="/content-page.php?id=<?php echo urlencode($content['id']); ?>" class="kintaro-content-box-1">
                    <img src="upload/<?php echo htmlspecialchars($content['image']); ?>"
                        alt="<?php echo htmlspecialchars($content['name']); ?>" class="kintaro-content-box-1-image" />

                    <div class="kintaro-content-box-1-overlay-zone">
                        <div class="kintaro-content-box-1-overlay"></div>
                        <img src="upload/<?php echo htmlspecialchars($content['image']); ?>"
                            alt="<?php echo htmlspecialchars($content['name']); ?>"
                            class="kintaro-content-box-1-overlay-image" />
                    </div>

                    <div class="kintaro-content-box-1-price">
                        <?php echo htmlspecialchars($content['price']); ?> TL
                    </div>

                    <div class="kintaro-content-box-1-elements">
                        <p class="kintaro-content-box-1-title"><?php echo htmlspecialchars($content['name']); ?></p>
                        <p class="kintaro-content-box-1-title"><?php echo htmlspecialchars($content['category']); ?></p>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</div>