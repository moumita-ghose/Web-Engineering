<?php
require_once 'header.php';

if (!isLoggedIn()) {
    $_SESSION['error'] = "Please login to create a campaign";
    redirect('login.php');
}

// Fetch all categories for dropdown
$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $target_amount = floatval($_POST['target_amount']);
    $category_id = intval($_POST['category_id']);
    $user_id = $_SESSION['user_id'];
    
    $errors = [];

    // Validate category
    if ($category_id <= 0) {
        $errors[] = "Please select a category";
    } else {
        // Verify category exists
        $stmt = $pdo->prepare("SELECT id FROM categories WHERE id = ?");
        $stmt->execute([$category_id]);
        if (!$stmt->fetch()) {
            $errors[] = "Invalid category selected";
        }
    }

    // Image upload code (same as before)
    $target_dir = "uploads/";
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    $image_name = time() . '_' . basename($_FILES["image"]["name"]);
    $target_file = $target_dir . $image_name;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];

    if (empty($title)) $errors[] = "Title is required";
    if (empty($description)) $errors[] = "Description is required";
    if ($target_amount <= 0) $errors[] = "Target amount must be greater than zero";
    if (empty($_FILES["image"]["name"])) $errors[] = "Image is required";
    elseif (!in_array($imageFileType, $allowed_types)) $errors[] = "Only JPG, JPEG, PNG, GIF files are allowed";
    elseif ($_FILES["image"]["size"] > 2 * 1024 * 1024) $errors[] = "Image size must be less than 2MB";

    if (empty($errors)) {
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $stmt = $pdo->prepare("INSERT INTO campaigns (user_id, category_id, title, description, target_amount, image_path, status) VALUES (?, ?, ?, ?, ?, ?, 'pending')");
            if ($stmt->execute([$user_id, $category_id, $title, $description, $target_amount, $target_file])) {
                $_SESSION['success'] = "Campaign created successfully! It is pending admin approval.";
                redirect('dashboard.php');
            } else {
                $errors[] = "Database error, please try again";
                unlink($target_file);
            }
        } else {
            $errors[] = "Sorry, there was an error uploading your file.";
        }
    }
}
?>

<h2>Create New Campaign</h2>
<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <?php foreach ($errors as $error): ?>
            <p><?php echo $error; ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<form method="post" action="" enctype="multipart/form-data">
    <div class="mb-3">
        <label for="title" class="form-label">Campaign Title</label>
        <input type="text" class="form-control" id="title" name="title" value="<?php echo isset($title) ? htmlspecialchars($title) : ''; ?>" required>
    </div>
    <div class="mb-3">
        <label for="category_id" class="form-label">Category</label>
        <select class="form-select" id="category_id" name="category_id" required>
            <option value="">Select a category</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?php echo $cat['id']; ?>" <?php echo (isset($category_id) && $category_id == $cat['id']) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($cat['name']); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="mb-3">
        <label for="description" class="form-label">Description</label>
        <textarea class="form-control" id="description" name="description" rows="5" required><?php echo isset($description) ? htmlspecialchars($description) : ''; ?></textarea>
    </div>
    <div class="mb-3">
        <label for="target_amount" class="form-label">Target Amount ($)</label>
        <input type="number" step="0.01" class="form-control" id="target_amount" name="target_amount" value="<?php echo isset($target_amount) ? htmlspecialchars($target_amount) : ''; ?>" required>
    </div>
    <div class="mb-3">
        <label for="image" class="form-label">Campaign Image</label>
        <input type="file" class="form-control" id="image" name="image" accept="image/*" required>
    </div>
    <button type="submit" class="btn btn-primary">Submit Campaign</button>
</form>

<?php require_once 'footer.php'; ?>