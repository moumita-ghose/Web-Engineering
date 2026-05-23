<?php
require_once 'header.php';

if (!isLoggedIn()) {
    $_SESSION['error'] = "Please login first";
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT campaigns.*, categories.name as category_name FROM campaigns LEFT JOIN categories ON campaigns.category_id = categories.id WHERE campaigns.user_id = ? ORDER BY campaigns.created_at DESC");
$stmt->execute([$user_id]);
$campaigns = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>My Campaigns</h2>
<?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
<?php endif; ?>
<?php if (isset($_SESSION['error'])): ?>
    <div class="alert alert-danger"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
<?php endif; ?>

<a href="create_campaign.php" class="btn btn-primary mb-3">Start New Campaign</a>

<?php if (count($campaigns) > 0): ?>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Title</th>
                <th>Category</th>
                <th>Target</th>
                <th>Status</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($campaigns as $campaign): ?>
                <tr>
                    <td><?php echo htmlspecialchars($campaign['title']); ?></td>
                    <td><?php echo htmlspecialchars($campaign['category_name'] ?? 'Uncategorized'); ?></td>
                    <td>$<?php echo number_format($campaign['target_amount'], 2); ?></td>
                    <td>
                        <?php
                        $badge_class = '';
                        if ($campaign['status'] == 'approved') $badge_class = 'bg-success';
                        elseif ($campaign['status'] == 'pending') $badge_class = 'bg-warning';
                        elseif ($campaign['status'] == 'rejected') $badge_class = 'bg-danger';
                        ?>
                        <span class="badge <?php echo $badge_class; ?>"><?php echo $campaign['status']; ?></span>
                    </td>
                    <td><?php echo date('d M Y', strtotime($campaign['created_at'])); ?></td>
                    <td>
                        <a href="campaign.php?id=<?php echo $campaign['id']; ?>" class="btn btn-sm btn-info">View</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <p class="text-center">You haven't created any campaigns yet. <a href="create_campaign.php">Start one now!</a></p>
<?php endif; ?>

<?php require_once 'footer.php'; ?>