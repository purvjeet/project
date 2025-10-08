<?php
require_once __DIR__ . '/data base/db.php';
session_start();

$error = '';
$success = '';

// Open access to sell page as requested (no auth redirect)

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $breed = trim($_POST['breed'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $age = (int)($_POST['age'] ?? 0);
    $gender = trim($_POST['gender'] ?? '');
    $height = trim($_POST['height'] ?? '');
    $training_level = trim($_POST['training_level'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($name === '' || $breed === '' || $price <= 0 || $age <= 0 || $gender === '' || $location === '') {
        $error = 'Please fill out all required fields.';
    } else {
        if (function_exists('isDemoMode') && isDemoMode()) {
            $success = 'Demo mode: horse listing accepted (not saved).';
        } elseif ($conn instanceof PDO) {
            try {
                $conn->beginTransaction();
                $userStmt = $conn->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
                $userStmt->execute([$_SESSION['email']]);
                $user = $userStmt->fetch(PDO::FETCH_ASSOC);
                $userId = $user ? (int)$user['id'] : null;
                if (!$userId) { throw new Exception('User not found'); }

                $stmt = $conn->prepare('INSERT INTO horses (name, breed, price, age, gender, height, training_level, location, description, status, user_id, created_at) VALUES (?,?,?,?,?,?,?,?,?,"available",?,NOW())');
                $stmt->execute([$name, $breed, $price, $age, $gender, $height, $training_level, $location, $description, $userId]);
                $horseId = (int)$conn->lastInsertId();

                if (!empty($_FILES['images']['name'][0])) {
                    $uploadDir = __DIR__ . '/uploads/horses';
                    if (!is_dir($uploadDir)) { @mkdir($uploadDir, 0777, true); }
                    $isFirst = true;
                    $allowed = ['image/jpeg','image/jpg','image/png','image/gif','image/webp'];
                    $maxSize = 5 * 1024 * 1024; // 5MB
                    $uploadedCount = 0;
                    foreach ($_FILES['images']['name'] as $idx => $origName) {
                        if ($uploadedCount >= 5) { break; }
                        if (!$_FILES['images']['tmp_name'][$idx]) { continue; }
                        $type = $_FILES['images']['type'][$idx] ?? '';
                        $size = $_FILES['images']['size'][$idx] ?? 0;
                        if (!in_array($type, $allowed) || $size <= 0 || $size > $maxSize) { continue; }
                        $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
                        if ($ext === '') { $ext = 'jpg'; }
                        $safeName = uniqid('horse_', true) . '.' . $ext;
                        $dest = $uploadDir . '/' . $safeName;
                        if (move_uploaded_file($_FILES['images']['tmp_name'][$idx], $dest)) {
                            $relPath = 'uploads/horses/' . $safeName;
                            $imgStmt = $conn->prepare('INSERT INTO horse_images (horse_id, image_path, is_primary) VALUES (?,?,?)');
                            $imgStmt->execute([$horseId, $relPath, $isFirst ? 1 : 0]);
                            $isFirst = false;
                            $uploadedCount++;
                        }
                    }
                }

                $conn->commit();
                $success = 'Your horse has been listed successfully!';
            } catch (Exception $e) {
                if ($conn->inTransaction()) { $conn->rollBack(); }
                $error = 'Failed to save your listing.';
            }
        } else {
            // MySQLi
            $conn->begin_transaction();
            $buyer_stmt = $conn->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
            $buyer_stmt->bind_param('s', $_SESSION['email']);
            $buyer_stmt->execute();
            $buyer = $buyer_stmt->get_result()->fetch_assoc();
            $userId = $buyer ? (int)$buyer['id'] : null;
            if (!$userId) { $conn->rollback(); $error = 'User not found.'; }
            if (!$error) {
                $stmt = $conn->prepare('INSERT INTO horses (name, breed, price, age, gender, height, training_level, location, description, status, user_id, created_at) VALUES (?,?,?,?,?,?,?,?,?,"available",?,NOW())');
                $stmt->bind_param('ssdisssssi', $name, $breed, $price, $age, $gender, $height, $training_level, $location, $description, $userId);
                if (!$stmt->execute()) { $conn->rollback(); $error = 'Failed to save your listing.'; }
                if (!$error) {
                    $horseId = $conn->insert_id;
                    if (!empty($_FILES['images']['name'][0])) {
                        $uploadDir = __DIR__ . '/uploads/horses';
                        if (!is_dir($uploadDir)) { @mkdir($uploadDir, 0777, true); }
                        $isFirst = true;
                        $allowed = ['image/jpeg','image/jpg','image/png','image/gif','image/webp'];
                        $maxSize = 5 * 1024 * 1024; // 5MB
                        $uploadedCount = 0;
                        foreach ($_FILES['images']['name'] as $idx => $origName) {
                            if ($uploadedCount >= 5) { break; }
                            if (!$_FILES['images']['tmp_name'][$idx]) { continue; }
                            $type = $_FILES['images']['type'][$idx] ?? '';
                            $size = $_FILES['images']['size'][$idx] ?? 0;
                            if (!in_array($type, $allowed) || $size <= 0 || $size > $maxSize) { continue; }
                            $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
                            if ($ext === '') { $ext = 'jpg'; }
                            $safeName = uniqid('horse_', true) . '.' . $ext;
                            $dest = $uploadDir . '/' . $safeName;
                            if (move_uploaded_file($_FILES['images']['tmp_name'][$idx], $dest)) {
                                $relPath = 'uploads/horses/' . $safeName;
                                $isPrimary = $isFirst ? 1 : 0;
                                $imgStmt = $conn->prepare('INSERT INTO horse_images (horse_id, image_path, is_primary) VALUES (?,?,?)');
                                $imgStmt->bind_param('isi', $horseId, $relPath, $isPrimary);
                                $imgStmt->execute();
                                $isFirst = false;
                                $uploadedCount++;
                            }
                        }
                    }
                    $conn->commit();
                    $success = 'Your horse has been listed successfully!';
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List Your Horse</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include('includes/navbar.php'); ?>

<div class="container" style="padding: 30px 0 60px;">
    <h1>List Your Horse</h1>
    <div style="margin:15px 0 25px;">
        <img src="images/sell-hero.jpg" alt="Sell your horse" style="width:100%;max-height:280px;object-fit:cover;border-radius:12px;box-shadow:0 6px 18px rgba(0,0,0,0.08);">
        </div>
    <?php if ($error): ?><div class="error-message"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
    <?php if ($success): ?><div class="success-message"><?php echo htmlspecialchars($success); ?></div><?php endif; ?>

    <form method="POST" enctype="multipart/form-data" class="sell-form">
        <div class="form-grid">
            <label>Name*
                <input type="text" name="name" required>
                            </label>
            <label>Breed*
                <input type="text" name="breed" required>
                            </label>
            <label>Price (USD)*
                <input type="number" name="price" step="0.01" required>
                            </label>
            <label>Age (years)*
                <input type="number" name="age" min="0" required>
                            </label>
            <label>Gender*
                <select name="gender" required>
                    <option value="">Select</option>
                    <option value="male">Stallion</option>
                    <option value="female">Mare</option>
                    <option value="gelding">Gelding</option>
                </select>
                            </label>
            <label>Height (hands or inches)
                <input type="text" name="height" placeholder="e.g., 15.2 or 62">
                            </label>
            <label>Training Level
                <select name="training_level">
                    <option value="">Select</option>
                    <option value="basic">Basic</option>
                    <option value="intermediate">Intermediate</option>
                    <option value="advanced">Advanced</option>
                    <option value="professional">Professional</option>
                </select>
                        </label>
            <label>Location*
                <input type="text" name="location" required>
                        </label>
        </div>

        <label>Description
            <textarea name="description" rows="5"></textarea>
        </label>

        <label>Photos
            <input type="file" name="images[]" multiple accept="image/*">
        </label>

        <button type="submit" class="btn btn-primary">Publish Listing</button>
    </form>
</div>

<?php include('includes/footer.php'); ?>

<style>
.sell-form { display: grid; gap: 20px; }
.form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 15px; }
label { display: grid; gap: 6px; }
input, select, textarea { padding: 10px; border: 1px solid #e1e8ed; border-radius: 6px; }
.error-message { background: #f8d7da; border: 1px solid #f5c6cb; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 15px; }
.success-message { background: #d4edda; border: 1px solid #c3e6cb; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 15px; }
</style>

</body>
</html> 