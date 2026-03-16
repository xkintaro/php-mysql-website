<?php
session_start();

if (!isset($_SESSION['user_auth']) || $_SESSION['user_auth'] !== 'admin') {
    header("Location: index.php");
    exit();
}

include 'db.php';

$users = [];
try {
    $stmt = $pdo->query("SELECT id, username, image, date, description, auth FROM users ORDER BY id DESC");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = "Kullanıcılar yüklenirken hata oluştu: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="tr">

<head>
    <title>MagaGame - Admin | Kullanıcılar</title>
    <?php include 'links.php'; ?>
</head>

<body>
    <?php include 'navbar.php'; ?>

    <div class="kintaro-container">

        <div class="admin-container">

            <?php if (isset($error)): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <div class="admin-header">
                <h1 class="kintaro-title-1 kintaro-title-reset">Kullanıcı Listesi</h1>
            </div>

            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Resim</th>
                        <th>Kullanıcı Adı</th>
                        <th>Tarih</th>
                        <th>Açıklama</th>
                        <th>Yetki</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?php echo $user['id']; ?></td>
                            <td>
                                <img src="upload/<?= $user['image'] ?>" class="admin-table-image"
                                    alt="<?= $user['username'] ?>">
                            </td>
                            <td>
                                <a href="profile.php?id=<?php echo $user['id']; ?>">
                                    <?php echo htmlspecialchars($user['username']); ?>
                                </a>
                            </td>
                            <td><?= date('d.m.Y H:i', strtotime($user['date'])) ?></td>
                            <td>
                                <?php if (!empty($user['description'])): ?>
                                    <?php
                                    $desc = htmlspecialchars($user['description']);
                                    echo mb_strlen($desc) > 30
                                        ? mb_substr($desc, 0, 30) . '...'
                                        : $desc;
                                    ?>
                                <?php else: ?>
                                    <span class="kintaro-description-text">Açıklama yok</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <button
                                    class=" kintaro-button-reset <?php echo $user['auth'] === 'admin' ? 'kintaro-button-2-accent' : 'kintaro-button-2'; ?>">
                                    <?php echo $user['auth'] === 'admin' ? 'Yönetici' : 'Kullanıcı'; ?>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <script>
        function toggleText(button) {
            const row = button.closest('td');
            const preview = row.querySelector('.text-preview');
            const fullText = row.querySelector('.text-full');

            if (preview.style.display === 'none') {
                preview.style.display = 'inline-block';
                fullText.style.display = 'none';
            } else {
                preview.style.display = 'none';
                fullText.style.display = 'block';
            }
        }
    </script>
</body>

</html>