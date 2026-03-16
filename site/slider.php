<?php
require_once 'db.php';

try {
    $stmt = $pdo->query("SELECT c.*, cat.category as category_name 
                        FROM contents c
                        LEFT JOIN categories cat ON c.category_id = cat.id
                        ORDER BY RAND() LIMIT 10");
    $slides = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("İçerik çekme başarısız: " . $e->getMessage());
}
?>

<div class="kintaro-slider-container">
    <div class="kintaro-slider" id="slider">
        <?php foreach ($slides as $index => $slide): ?>
            <div class="kintaro-slider-item<?= $index === 0 ? ' active' : '' ?>">
                <div class="kintaro-slider-item-image-overlay"></div>
                <img src="upload/<?= htmlspecialchars($slide['image']) ?>" class="kintaro-slider-item-image"
                    alt="<?= htmlspecialchars($slide['name']) ?>" />
                <div class="kintaro-slider-item-elements">
                    <h1 class="kintaro-slider-item-title"><?= htmlspecialchars($slide['name']) ?></h1>
                    <span class="kintaro-slider-item-rated"><?= htmlspecialchars($slide['category_name']) ?></span>
                    <p class="kintaro-slider-item-text">
                        <?= htmlspecialchars($slide['description']) ?>
                    </p>
                    <a href="/content-page.php?id=<?php echo urlencode($slide['id']); ?>"
                        class="kintaro-slider-item-button">Oyunu İncele</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="kintaro-slider-nav-container">
        <div class="kintaro-slider-nav" id="slider-nav">
            <?php foreach ($slides as $index => $slide): ?>
                <div class="kintaro-slider-nav-item<?= $index === 0 ? ' nav-active' : '' ?>" data-index="<?= $index ?>">
                    <div class="kintaro-slider-nav-item-image-overlay"></div>
                    <img src="upload/<?= htmlspecialchars($slide['image']) ?>" class="kintaro-slider-nav-item-image"
                        alt="thumbnail" />
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<script>
    const items = document.querySelectorAll(".kintaro-slider-item");
    const navItems = document.querySelectorAll(".kintaro-slider-nav-item");
    let current = 0;

    function showSlide(index) {
        items.forEach((item, i) => {
            item.classList.toggle("active", i === index);
            navItems[i].classList.toggle("nav-active", i === index);
        });
        current = index;
    }

    navItems.forEach((nav, i) => {
        nav.addEventListener("click", () => {
            showSlide(i);
        });
    });

    setInterval(() => {
        let next = (current + 1) % items.length;
        showSlide(next);
    }, 5000);
</script>