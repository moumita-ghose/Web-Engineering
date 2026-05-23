<?php
require_once 'header.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if (!$id) {
    $_SESSION['error'] = "Invalid campaign";
    redirect('index.php');
}

$stmt = $pdo->prepare("SELECT campaigns.*, categories.name as category_name FROM campaigns LEFT JOIN categories ON campaigns.category_id = categories.id WHERE campaigns.id = ?");
$stmt->execute([$id]);
$campaign = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$campaign) {
    $_SESSION['error'] = "Campaign not found";
    redirect('index.php');
}

// Check if user can view this campaign: 
// If status is approved, anyone can view.
// If not approved, only the owner or admin can view.
$canView = false;
if ($campaign['status'] == 'approved') {
    $canView = true;
} else {
    if (isLoggedIn() && $campaign['user_id'] == $_SESSION['user_id']) {
        $canView = true;
    }
    if (isAdminLoggedIn()) {
        $canView = true;
    }
}

if (!$canView) {
    $_SESSION['error'] = "You are not authorized to view this campaign";
    redirect('index.php');
}
?>

<div class="row">
    <div class="col-md-6">
        <img src="<?php echo htmlspecialchars($campaign['image_path']); ?>" class="img-fluid rounded" alt="Campaign Image">
    </div>
    <div class="col-md-6">
        <h2><?php echo htmlspecialchars($campaign['title']); ?></h2>
        <p class="text-muted">Category: <?php echo htmlspecialchars($campaign['category_name'] ?? 'Uncategorized'); ?></p>
        <p class="text-muted">Created: <?php echo date('d M Y', strtotime($campaign['created_at'])); ?></p>
        <p class="lead"><?php echo nl2br(htmlspecialchars($campaign['description'])); ?></p>
        <p class="fw-bold">Target Amount: $<?php echo number_format($campaign['target_amount'], 2); ?></p>
        <p>
            Status: 
            <?php
            $badge_class = '';
            if ($campaign['status'] == 'approved') $badge_class = 'bg-success';
            elseif ($campaign['status'] == 'pending') $badge_class = 'bg-warning';
            elseif ($campaign['status'] == 'rejected') $badge_class = 'bg-danger';
            ?>
            <span class="badge <?php echo $badge_class; ?>"><?php echo $campaign['status']; ?></span>
        </p>
        <?php if (isLoggedIn() && $campaign['user_id'] == $_SESSION['user_id']): ?>
            <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
        <?php else: ?>
            <a href="index.php" class="btn btn-secondary">Back to Home</a>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'footer.php'; ?>