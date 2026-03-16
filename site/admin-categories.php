<?php
session_start();

if (!isset($_SESSION['user_auth']) || $_SESSION['user_auth'] !== 'admin') {
    header("Location: index.php");
    exit();
}

include 'db.php';

$categories = [];
try {
    $stmt = $pdo->query("SELECT * FROM categories ORDER BY id DESC");
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = "Kategoriler yüklenirken hata oluştu: " . $e->getMessage();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_category'])) {
    $category_name = trim($_POST['category_name']);

    if (!empty($category_name)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO categories (category) VALUES (?)");
            $stmt->execute([$category_name]);
            header("Location: " . $_SERVER['PHP_SELF']);
            exit();
        } catch (PDOException $e) {
            $error = "Kategori eklenirken hata oluştu: " . $e->getMessage();
        }
    } else {
        $error = "Kategori adı boş olamaz!";
    }
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    try {
        $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
        $stmt->execute([$id]);
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    } catch (PDOException $e) {
        $error = "Kategori silinirken hata oluştu: " . $e->getMessage();
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_category'])) {
    $id = $_POST['category_id'];
    $category_name = trim($_POST['category_name']);

    if (!empty($category_name)) {
        try {
            $stmt = $pdo->prepare("UPDATE categories SET category = ? WHERE id = ?");
            $stmt->execute([$category_name, $id]);
            header("Location: " . $_SERVER['PHP_SELF']);
            exit();
        } catch (PDOException $e) {
            $error = "Kategori güncellenirken hata oluştu: " . $e->getMessage();
        }
    } else {
        $error = "Kategori adı boş olamaz!";
    }
}
?>

<!DOCTYPE html>
<html lang="tr">

<head>
    <title>MagaGame - Admin | Kategoriler</title>
    <?php include 'links.php'; ?>
</head>

<body>
    <?php include 'navbar.php'; ?>

    <div class="kintaro-container">

        <div class="admin-container">

            <div class="admin-header">
                <h1 class="kintaro-title-1 kintaro-title-reset">Kategori Yönetimi</h1>
                <button class="kintaro-accent-button kintaro-button-reset" onclick="openModal('addModal')">
                    Yeni Kategori Ekle</button>
            </div>

            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Kategori Adı</th>
                        <th>İşlemler</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($categories as $category): ?>
                        <tr>
                            <td><?php echo $category['id']; ?></td>

                            <td><?php echo htmlspecialchars($category['category']); ?></td>

                            <td class="admin-table-actions">
                                <button
                                    onclick="openEditModal(<?php echo $category['id']; ?>, '<?php echo htmlspecialchars($category['category'], ENT_QUOTES); ?>')"
                                    class="kintaro-button-2-accent kintaro-button-reset">Düzenle</button>
                                <a href="?delete=<?php echo $category['id']; ?>"
                                    onclick="return confirm('Bu kategoriyi silmek istediğinize emin misiniz?')"
                                    class="kintaro-error-button-2 kintaro-button-reset">Sil</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div id="addModal" class="kintaro-confirmation-dialog" style="display: none;">
                <div class="kintaro-confirmation-dialog-overlay" onclick="closeModal('addModal')"></div>
                <div class="kintaro-confirmation-dialog-box">

                    <div class="kintaro-confirmation-dialog-header">
                        <h2 class="kintaro-title-2 kintaro-title-reset">Yeni Kategori Ekle</h2>
                        <button onclick="closeModal('addModal')" class="kintaro-close-button kintaro-button-reset"
                            style="transform: rotate(45deg);">+</button>
                    </div>

                    <form method="POST" class="kintaro-confirmation-dialog-content" enctype="multipart/form-data">

                        <div class="kintaro-floating-layout">
                            <input class="kintaro-txtbox-1-textbox" id="category_name" name="category_name" type="text"
                                placeholder="" required />
                            <label class="kintaro-txtbox-1-label">Kategori Adı</label>
                        </div>

                        <div class="kintaro-confirmation-dialog-footer">
                            <button type="button" onclick="closeModal('addModal')"
                                class=" kintaro-button-2 kintaro-button-reset">İptal</button>
                            <button type="submit" name="add_category" class=" kintaro-button-2-accent
                            kintaro-button-reset">Kaydet</button>
                        </div>
                    </form>
                </div>
            </div>

            <div id="editModal" class="kintaro-confirmation-dialog" style="display: none;">
                <div class="kintaro-confirmation-dialog-overlay" onclick="closeEditModal('editModal')"></div>
                <div class="kintaro-confirmation-dialog-box">

                    <div class="kintaro-confirmation-dialog-header">
                        <h2 class="kintaro-title-2 kintaro-title-reset">Yeni Kategori Ekle</h2>
                        <button onclick="closeEditModal('editModal')" class="kintaro-close-button kintaro-button-reset"
                            style="transform: rotate(45deg);">+</button>
                    </div>

                    <form method="POST" class="kintaro-confirmation-dialog-content">
                        <input type="hidden" id="edit_category_id" name="category_id">

                        <div class="kintaro-floating-layout">
                            <input class="kintaro-txtbox-1-textbox" id="edit_category_name" name="category_name"
                                type="text" placeholder="" required />
                            <label class="kintaro-txtbox-1-label">Kategori Adı</label>
                        </div>

                        <div class="kintaro-confirmation-dialog-footer">
                            <button type="button" onclick="closeEditModal('editModal')"
                                class=" kintaro-button-2 kintaro-button-reset">İptal</button>
                            <button type="submit" name="update_category" class=" kintaro-button-2-accent
                            kintaro-button-reset">Kaydet</button>
                        </div>
                    </form>
                </div>
            </div>

            <script>
                function openEditModal(id, name) {
                    document.getElementById('edit_category_id').value = id;
                    document.getElementById('edit_category_name').value = name;
                    document.getElementById('editModal').style.display = 'flex';
                }

                function closeEditModal() {
                    document.getElementById('editModal').style.display = 'none';
                }

                window.onclick = function(event) {
                    const modal = document.getElementById('editModal');
                    if (event.target == modal) {
                        closeEditModal();
                    }
                }

                function openModal(modalId) {
                    document.getElementById(modalId).style.display = 'flex';
                }

                function closeModal(modalId) {
                    document.getElementById(modalId).style.display = 'none';
                }
            </script>
</body>

</html>