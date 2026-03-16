<?php
session_start();

if (!isset($_SESSION['user_auth']) || $_SESSION['user_auth'] !== 'admin') {
    header("Location: index.php");
    exit();
}

include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add'])) {
        $uploadDir = 'upload/';
        $imagePath = null;

        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $fileName = uniqid() . '_' . basename($_FILES['image']['name']);
            $targetPath = $uploadDir . $fileName;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                $imagePath = $fileName;
            }
        }

        try {
            $stmt = $pdo->prepare("INSERT INTO contents (name, price, date, image, description, note, category_id, user_id) 
                                    VALUES (?, ?, NOW(), ?, ?, ?, ?, ?)");
            $stmt->execute([
                $_POST['name'],
                $_POST['price'],
                $imagePath,
                $_POST['description'],
                $_POST['note'],
                $_POST['category_id'],
                $_SESSION['user_id']
            ]);

            $message = ['type' => 'success', 'text' => 'İçerik başarıyla eklendi'];
        } catch (PDOException $e) {
            $message = ['type' => 'error', 'text' => 'Ekleme hatası: ' . $e->getMessage()];
        }
    }

    if (isset($_POST['update'])) {
        $uploadDir = 'upload/';
        $imagePath = $_POST['existing_image'];

        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $fileName = uniqid() . '_' . basename($_FILES['image']['name']);
            $targetPath = $uploadDir . $fileName;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                $imagePath = $fileName;
                if ($_POST['existing_image'] && file_exists($uploadDir . $_POST['existing_image'])) {
                    unlink($uploadDir . $_POST['existing_image']);
                }
            }
        }

        try {
            $stmt = $pdo->prepare("UPDATE contents 
                                    SET name = ?, price = ?, image = ?, 
                                        description = ?, note = ?, category_id = ?
                                    WHERE id = ?");
            $stmt->execute([
                $_POST['name'],
                $_POST['price'],
                $imagePath,
                $_POST['description'],
                $_POST['note'],
                $_POST['category_id'],
                $_POST['id']
            ]);

            $message = ['type' => 'success', 'text' => 'İçerik başarıyla güncellendi'];
        } catch (PDOException $e) {
            $message = ['type' => 'error', 'text' => 'Güncelleme hatası: ' . $e->getMessage()];
        }
    }

    if (isset($_POST['delete'])) {
        try {
            $stmt = $pdo->prepare("DELETE FROM contents WHERE id = ?");
            $stmt->execute([$_POST['id']]);

            $message = ['type' => 'success', 'text' => 'İçerik başarıyla silindi'];
        } catch (PDOException $e) {
            $message = ['type' => 'error', 'text' => 'Silme hatası: ' . $e->getMessage()];
        }
    }
}

$contents = $pdo->query("SELECT c.*, cat.category 
                            FROM contents c 
                            JOIN categories cat ON c.category_id = cat.id
                            ORDER BY c.date DESC")->fetchAll(PDO::FETCH_ASSOC);

$categories = $pdo->query("SELECT * FROM categories")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="tr">

<head>
    <title>MagaGame - Admin | İçerikler</title>
    <?php include 'links.php'; ?>

</head>

<body>
    <?php include 'navbar.php'; ?>

    <div class="admin-container">

        <div class="admin-header">
            <h1 class="kintaro-title-1 kintaro-title-reset">İçerik Yönetimi</h1>
            <button class="kintaro-accent-button kintaro-button-reset" onclick="openModal('addModal')">
                Yeni İçerik Ekle</button>
        </div>

        <?php if (isset($message)): ?>
            <div class="alert alert-<?= $message['type'] ?>">
                <?= $message['text'] ?>
            </div>
        <?php endif; ?>

        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Resim</th>
                    <th>Ad</th>
                    <th>Fiyat</th>
                    <th>Tarih</th>
                    <th>Kategori</th>
                    <th>İşlemler</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($contents as $content): ?>
                    <tr>
                        <td><?= $content['id'] ?></td>
                        <td><img src=" upload/<?= $content['image'] ?>" class="admin-table-image"
                                alt="<?= $content['name'] ?>">
                        </td>
                        <td><a href="content-page.php?id=<?= $content['id'] ?>"><?= $content['name'] ?></a></td>
                        <td><?= $content['price'] ?> TL</td>
                        <td><?= date('d.m.Y H:i', strtotime($content['date'])) ?></td>
                        <td><?= $content['category'] ?></td>
                        <td class="admin-table-actions">
                            <button class="kintaro-button-2-accent kintaro-button-reset" onclick="openEditModal(
                                    '<?= $content['id'] ?>',
                                    `<?= addslashes(str_replace(["\r", "\n"], '', $content['name'])) ?>`,
                                    '<?= $content['price'] ?>',
                                    `<?= addslashes(str_replace(["\r", "\n"], '', $content['description'])) ?>`,
                                    `<?= addslashes(str_replace(["\r", "\n"], '', $content['note'])) ?>`,
                                    '<?= $content['category_id'] ?>',
                                    '<?= $content['image'] ?>'
                                )">Düzenle</button>
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="delete" value="1">
                                <input type="hidden" name="id" value="<?= $content['id'] ?>">
                                <button type="submit" class="kintaro-error-button-2 kintaro-button-reset"
                                    onclick="return confirm('Bu içeriği silmek istediğinize emin misiniz?')">Sil</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div id="addModal" class="kintaro-confirmation-dialog" style="display: none;">
            <div class="kintaro-confirmation-dialog-overlay" onclick="closeModal('addModal')"></div>
            <div class="kintaro-confirmation-dialog-box">

                <div class="kintaro-confirmation-dialog-header">
                    <h2 class="kintaro-title-2 kintaro-title-reset">Yeni İçerik Ekle</h2>
                    <button onclick="closeModal('addModal')" class="kintaro-close-button kintaro-button-reset"
                        style="transform: rotate(45deg);">+</button>
                </div>

                <form method="POST" class="kintaro-confirmation-dialog-content" enctype="multipart/form-data">
                    <input type="hidden" name="add" value="1">

                    <div class="dsdadshfkddjsfsdkff">
                        <h3 class="kintaro-title-3 kintaro-title-reset">Profil Resmi</h3>
                        <input type="file" name="image" accept="image/*">
                    </div>

                    <div class="kintaro-floating-layout">
                        <input class="kintaro-txtbox-1-textbox" name="name" type="text" required placeholder="" />
                        <label class="kintaro-txtbox-1-label">İçerik Adı</label>
                    </div>

                    <div class="kintaro-floating-layout">
                        <input class="kintaro-txtbox-1-textbox" name="price" type="number" required placeholder="" />
                        <label class="kintaro-txtbox-1-label">Fiyat</label>
                    </div>

                    <select class="kintaro-dropdown-select" name="category_id" required>
                        <option value="" disabled selected>Kategori Seçiniz</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= $category['id'] ?>"><?= $category['category'] ?></option>
                        <?php endforeach; ?>
                    </select>

                    <div class="kintaro-floating-layout">
                        <input class="kintaro-txtbox-1-textbox" name="description" type="text" required
                            placeholder="" />
                        <label class="kintaro-txtbox-1-label">Açıklama</label>
                    </div>

                    <div class="kintaro-floating-layout">
                        <input class="kintaro-txtbox-1-textbox" name="note" type="text" placeholder="" />
                        <label class="kintaro-txtbox-1-label">Not (Opsiyonel)</label>
                    </div>

                    <div class="kintaro-confirmation-dialog-footer">
                        <button type="button" onclick="closeModal('addModal')"
                            class=" kintaro-button-2 kintaro-button-reset">İptal</button>
                        <button type="submit" class="kintaro-button-2-accent kintaro-button-reset">Kaydet</button>
                    </div>
                </form>
            </div>
        </div>

        <div id="editModal" class="kintaro-confirmation-dialog" style="display: none;">
            <div class="kintaro-confirmation-dialog-overlay" onclick="closeModal('editModal')"></div>
            <div class="kintaro-confirmation-dialog-box">

                <div class="kintaro-confirmation-dialog-header">
                    <h2 class="kintaro-title-2 kintaro-title-reset">İçerik Düzenle</h2>
                    <button onclick="closeModal('editModal')" class="kintaro-close-button kintaro-button-reset"
                        style="transform: rotate(45deg);">+</button>
                </div>

                <form method="POST" class="kintaro-confirmation-dialog-content" enctype="multipart/form-data">
                    <input type="hidden" name="update" value="1">
                    <input type="hidden" name="id" id="editId">
                    <input type="hidden" name="existing_image" id="existingImage">

                    <div class="dsdadshfkddjsfsdkff">
                        <h3 class="kintaro-title-3 kintaro-title-reset">İçerik Resmi</h3>
                        <input type="file" name="image" accept="image/*">
                        <div class="current-image" id="currentImageContainer"></div>
                    </div>

                    <div class="kintaro-floating-layout">
                        <input class="kintaro-txtbox-1-textbox" name="name" id="editName" type="text" required
                            placeholder="" />
                        <label class="kintaro-txtbox-1-label">İçerik Adı</label>
                    </div>

                    <div class="kintaro-floating-layout">
                        <input class="kintaro-txtbox-1-textbox" name="price" id="editPrice" type="number" required
                            placeholder="" />
                        <label class="kintaro-txtbox-1-label">Fiyat</label>
                    </div>

                    <select class="kintaro-dropdown-select" name="category_id" id="editCategoryId" required>
                        <option value="" disabled selected>Kategori Seçiniz</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= $category['id'] ?>"><?= $category['category'] ?></option>
                        <?php endforeach; ?>
                    </select>

                    <div class="kintaro-floating-layout">
                        <input class="kintaro-txtbox-1-textbox" name="description" id="editDescription" type="text"
                            required placeholder="" />
                        <label class="kintaro-txtbox-1-label">Açıklama</label>
                    </div>

                    <div class="kintaro-floating-layout">
                        <input class="kintaro-txtbox-1-textbox" name="note" id="editNote" type="text" placeholder="" />
                        <label class="kintaro-txtbox-1-label">Not (Opsiyonel)</label>
                    </div>

                    <div class="kintaro-confirmation-dialog-footer">
                        <button type="button" onclick="closeModal('editModal')"
                            class=" kintaro-button-2 kintaro-button-reset">İptal</button>
                        <button type="submit" class="kintaro-button-2-accent kintaro-button-reset">Kaydet</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openModal(modalId) {
            document.getElementById(modalId).style.display = 'flex';
        }

        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }

        function openEditModal(id, name, price, description, note, categoryId, image) {
            document.getElementById('editId').value = id;
            document.getElementById('editName').value = name;
            document.getElementById('editPrice').value = price;
            document.getElementById('editDescription').value = description;
            document.getElementById('editNote').value = note;
            document.getElementById('editCategoryId').value = categoryId;
            document.getElementById('existingImage').value = image;

            const currentImageContainer = document.getElementById('currentImageContainer');
            if (image) {
                currentImageContainer.innerHTML = `<p>Mevcut Resim:</p><img src="upload/${image}" class="current-image">`;
            } else {
                currentImageContainer.innerHTML = '<p>Resim yok</p>';
            }

            openModal('editModal');
        }
    </script>
</body>

</html>