<div class="kintaro-navbar">
    <a href="index.php" title="Anasayfa">
        <h1 class="kintaro-title-2 kintaro-title-reset">MagaGame</h1>
    </a>

    <div class="kintaro-navbar-links">
        <a href="index.php" class="kintaro-navbar-links-item">Anasayfa</a>

        <?php
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (isset($_SESSION['user_auth']) && $_SESSION['user_auth'] === 'admin'): ?>
            <div class="kintaro-navbar-links-item admin-toggle" onclick="toggleAdminMenu()" role="button">
                Admin ▾
                <div class="kintaro-admin-menu" id="admin-menu" role="menu" aria-hidden="true">
                    <a href="admin-users.php" class="kintaro-profile-item">Kullanıcı Listesi</a>
                    <a href="admin-contents.php" class="kintaro-profile-item">İçerik İşlemleri</a>
                    <a href="admin-categories.php" class="kintaro-profile-item">Kategori İşlemleri</a>
                </div>
            </div>
        <?php endif; ?>

        <div class="kintaro-navbar-links-item more-toggle" onclick="toggleMoreMenu()" role="button">
            Daha Fazla ▾
            <div class="kintaro-more-menu" id="more-menu" role="menu" aria-hidden="true">
                <?php if (!isset($_SESSION['user_id'])): ?>
                    <a href="login.php" class="kintaro-profile-item">Giriş Yap</a>
                    <a href="register.php" class="kintaro-profile-item">Kayıt Ol</a>
                <?php else: ?>
                    <a href="profile.php" class="kintaro-profile-item">Profilim</a>
                    <a href="logout.php" class="kintaro-profile-item">Çıkış Yap</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>


<script>
    function toggleMoreMenu() {
        const menu = document.getElementById('more-menu');
        const isVisible = menu.classList.contains('visible');
        menu.classList.toggle('visible');
        menu.setAttribute('aria-hidden', !isVisible);

        const adminMenu = document.getElementById('admin-menu');
        if (adminMenu) {
            adminMenu.classList.remove('visible');
            adminMenu.setAttribute('aria-hidden', 'true');
        }
    }

    function toggleAdminMenu() {
        const menu = document.getElementById('admin-menu');
        const isVisible = menu.classList.contains('visible');
        menu.classList.toggle('visible');
        menu.setAttribute('aria-hidden', !isVisible);

        const moreMenu = document.getElementById('more-menu');
        moreMenu.classList.remove('visible');
        moreMenu.setAttribute('aria-hidden', 'true');
    }

    document.addEventListener('click', function(event) {
        const moreMenu = document.getElementById('more-menu');
        const moreToggle = document.querySelector('.more-toggle');
        const adminMenu = document.getElementById('admin-menu');
        const adminToggle = document.querySelector('.admin-toggle');

        if (moreToggle && !moreToggle.contains(event.target)) {
            moreMenu.classList.remove('visible');
            moreMenu.setAttribute('aria-hidden', 'true');
        }

        if (adminToggle && !adminToggle.contains(event.target)) {
            adminMenu.classList.remove('visible');
            adminMenu.setAttribute('aria-hidden', 'true');
        }
    });
</script>