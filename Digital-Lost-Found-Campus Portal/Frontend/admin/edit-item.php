<?php
$pageTitle = "Edit Item";
include "partials/header.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid item ID");
}

$id = (int) $_GET['id'];

$stmt = mysqli_prepare($conn, "SELECT * FROM items1 WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (!$row = mysqli_fetch_assoc($result)) {
    die("Item not found");
}

$success = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $type = trim($_POST['type'] ?? '');
    $status = trim($_POST['status'] ?? '');
    $oldImage = $row['image'] ?? '';
    $newImageName = $oldImage;

    if ($name === '' || $description === '' || $category === '' || $location === '' || $type === '' || $status === '') {
        $error = "Please fill all required fields.";
    } else {
        if (isset($_FILES['image']) && !empty($_FILES['image']['name']) && $_FILES['image']['error'] === 0) {
            $fileName = $_FILES['image']['name'];
            $tmpName = $_FILES['image']['tmp_name'];
            $fileSize = $_FILES['image']['size'];
            $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'webp'];

            if (!in_array($ext, $allowed)) {
                $error = "Only JPG, JPEG, PNG, and WEBP files are allowed.";
            } elseif ($fileSize > 2 * 1024 * 1024) {
                $error = "Image size must be less than 2MB.";
            } else {
                $uploadDir = __DIR__ . '/../uploads/items/';

                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }

                $newImageName = time() . "_" . preg_replace('/[^a-zA-Z0-9._-]/', '_', $fileName);
                $targetFile = $uploadDir . $newImageName;

                if (move_uploaded_file($tmpName, $targetFile)) {
                    $oldFilePath = __DIR__ . '/../uploads/items/' . basename($oldImage);
                    if (!empty($oldImage) && file_exists($oldFilePath)) {
                        unlink($oldFilePath);
                    }
                } else {
                    $error = "Failed to upload image.";
                }
            }
        }

        if ($error === "") {
            $update = mysqli_prepare($conn, "UPDATE items1 SET name=?, description=?, category=?, location=?, type=?, status=?, image=? WHERE id=?");
            mysqli_stmt_bind_param($update, "sssssssi", $name, $description, $category, $location, $type, $status, $newImageName, $id);

            if (mysqli_stmt_execute($update)) {
                $success = "Item updated successfully.";

                $stmt = mysqli_prepare($conn, "SELECT * FROM items1 WHERE id = ?");
                mysqli_stmt_bind_param($stmt, "i", $id);
                mysqli_stmt_execute($stmt);
                $result = mysqli_stmt_get_result($stmt);
                $row = mysqli_fetch_assoc($result);
            } else {
                $error = "Failed to update item.";
            }
        }
    }
}

$rawImage = $row['image'] ?? '';
$cleanImage = basename(trim($rawImage));

$imgPath = '../assets/no-image.png';

if (!empty($cleanImage)) {
    $browserPath = '../uploads/items/' . $cleanImage;
    $serverPath = __DIR__ . '/../uploads/items/' . $cleanImage;

    if (file_exists($serverPath)) {
        $imgPath = $browserPath;
    }
}
?>

<style>
    .edit-panel {
        max-width: 1100px;
        margin: auto;
        background: rgba(255, 255, 255, .04);
        border: 1px solid rgba(255, 255, 255, .08);
        border-radius: 28px;
        padding: 28px;
        backdrop-filter: blur(12px);
    }

    .edit-grid {
        display: grid;
        grid-template-columns: 320px 1fr;
        gap: 26px;
    }

    .image-box {
        background: rgba(255, 255, 255, .04);
        border: 1px solid rgba(255, 255, 255, .08);
        border-radius: 22px;
        padding: 18px;
    }

    .preview-img {
        width: 100%;
        height: 280px;
        border-radius: 18px;
        object-fit: cover;
        display: block;
        background: rgba(255, 255, 255, .06);
        border: 1px solid rgba(255, 255, 255, .08);
        margin-bottom: 14px;
    }

    .upload-note {
        color: rgba(255, 255, 255, .65);
        font-size: 13px;
        line-height: 1.5;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(220px, 1fr));
        gap: 18px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .form-group.full {
        grid-column: 1 / -1;
    }

    .form-group label {
        color: #fff;
        font-size: 14px;
        font-weight: 700;
    }

    .form-control {
        height: 50px;
        border: none;
        outline: none;
        border-radius: 14px;
        padding: 0 16px;
        background: rgba(255, 255, 255, .08);
        border: 1px solid rgba(255, 255, 255, .08);
        color: #fff;
        font-size: 15px;
    }

    textarea.form-control {
        height: 130px;
        padding: 14px 16px;
        resize: none;
    }

    .form-control option {
        color: #000;
    }

    .message {
        padding: 14px 16px;
        border-radius: 14px;
        margin-bottom: 18px;
        font-weight: 600;
    }

    .message.success {
        background: rgba(34, 197, 94, .16);
        color: #86efac;
        border: 1px solid rgba(34, 197, 94, .24);
    }

    .message.error {
        background: rgba(239, 68, 68, .14);
        color: #fca5a5;
        border: 1px solid rgba(239, 68, 68, .24);
    }

    .form-actions {
        display: flex;
        gap: 12px;
        margin-top: 22px;
        flex-wrap: wrap;
    }

    .btn-action {
        height: 50px;
        padding: 0 20px;
        border: none;
        border-radius: 14px;
        text-decoration: none;
        color: #fff;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        background: rgba(255, 255, 255, .06);
        border: 1px solid rgba(255, 255, 255, .08);
    }

    .btn-save {
        background: linear-gradient(135deg, #38bdf8, #7c3aed);
        box-shadow: 0 12px 24px rgba(124, 58, 237, .22);
    }

    @media(max-width: 900px) {
        .edit-grid {
            grid-template-columns: 1fr;
        }

        .form-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="page-header">
    <div>
        <h1>Edit Item</h1>
        <p>Update item details and image</p>
    </div>
</div>

<div class="edit-panel">
    <?php if ($success !== '') { ?>
        <div class="message success"><?php echo htmlspecialchars($success); ?></div>
    <?php } ?>

    <?php if ($error !== '') { ?>
        <div class="message error"><?php echo htmlspecialchars($error); ?></div>
    <?php } ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="edit-grid">
            <div class="image-box">
                <img
                    src="<?php echo htmlspecialchars($imgPath); ?>"
                    alt="Item Image"
                    class="preview-img"
                    onerror="this.onerror=null;this.src='../assets/no-image.png';">

                <div class="form-group">
                    <label>Change Image</label>
                    <input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                </div>

                <div class="upload-note">
                    Allowed: JPG, JPEG, PNG, WEBP. Max size: 2MB.
                </div>
            </div>

            <div>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Item Name</label>
                        <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($row['name'] ?? ''); ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Category</label>
                        <select name="category" class="form-control" required>
                            <option value="Books" <?php echo (($row['category'] ?? '') === 'Books') ? 'selected' : ''; ?>>Books</option>
                            <option value="Electronics" <?php echo (($row['category'] ?? '') === 'Electronics') ? 'selected' : ''; ?>>Electronics</option>
                            <option value="ID Card" <?php echo (($row['category'] ?? '') === 'ID Card') ? 'selected' : ''; ?>>ID Card</option>
                            <option value="Accessories" <?php echo (($row['category'] ?? '') === 'Accessories') ? 'selected' : ''; ?>>Accessories</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Location</label>
                        <input type="text" name="location" class="form-control" value="<?php echo htmlspecialchars($row['location'] ?? ''); ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Type</label>
                        <select name="type" class="form-control" required>
                            <option value="lost" <?php echo (($row['type'] ?? '') === 'lost') ? 'selected' : ''; ?>>Lost</option>
                            <option value="found" <?php echo (($row['type'] ?? '') === 'found') ? 'selected' : ''; ?>>Found</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" class="form-control" required>
                            <option value="open" <?php echo (($row['status'] ?? '') === 'open') ? 'selected' : ''; ?>>Open</option>
                            <option value="pending" <?php echo (($row['status'] ?? '') === 'pending') ? 'selected' : ''; ?>>Pending</option>
                            <option value="claimed" <?php echo (($row['status'] ?? '') === 'claimed') ? 'selected' : ''; ?>>Claimed</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Created At</label>
                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['created_at'] ?? ''); ?>" readonly>
                    </div>

                    <div class="form-group full">
                        <label>Description</label>
                        <textarea name="description" class="form-control" required><?php echo htmlspecialchars($row['description'] ?? ''); ?></textarea>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-action btn-save">Update Item</button>
                    <a href="view-item.php?id=<?php echo $row['id']; ?>" class="btn-action">View Item</a>
                    <a href="manage-items.php" class="btn-action">Back</a>
                </div>
            </div>
        </div>
    </form>
</div>

<?php include "partials/footer.php"; ?>