<?php
require_once 'header.php';

// Get selected category (if any)
$selected_category = isset($_GET['category']) ? intval($_GET['category']) : 0;

// Fetch all categories for filter bar
$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);

// Build query
$sql = "SELECT campaigns.*, categories.name as category_name FROM campaigns 
        LEFT JOIN categories ON campaigns.category_id = categories.id 
        WHERE campaigns.status='approved'";
$params = [];
if ($selected_category > 0) {
    $sql .= " AND campaigns.category_id = ?";
    $params[] = $selected_category;
}
$sql .= " ORDER BY campaigns.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$campaigns = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h1 class="mb-4">Featured Campaigns</h1>

<!-- Category filter -->
<div class="mb-4">
    <ul class="nav nav-pills">
        <li class="nav-item">
            <a class="nav-link <?php echo $selected_category == 0 ? 'active' : ''; ?>" href="index.php">All</a>
        </li>
        <?php foreach ($categories as $cat): ?>
            <li class="nav-item">
                <a class="nav-link <?php echo $selected_category == $cat['id'] ? 'active' : ''; ?>" href="index.php?category=<?php echo $cat['id']; ?>">
                    <?php echo htmlspecialchars($cat['name']); ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</div>

<div class="row">
    <!-- same campaign display as before -->
    <?php if (count($campaigns) > 0): ?>
        <?php foreach ($campaigns as $campaign): ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100 campaign-card">
                    <img src="<?php echo htmlspecialchars($campaign['image_path']); ?>" class="card-img-top" alt="Campaign Image" style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($campaign['title']); ?></h5>
                        <p class="card-text"><small class="text-muted">Category: <?php echo htmlspecialchars($campaign['category_name'] ?? 'Uncategorized'); ?></small></p>
                        <p class="card-text"><?php echo nl2br(htmlspecialchars(substr($campaign['description'], 0, 100))); ?>...</p>
                        <p class="fw-bold">Target: $<?php echo number_format($campaign['target_amount'], 2); ?></p>
                        <a href="campaign.php?id=<?php echo $campaign['id']; ?>" class="btn btn-primary">View Campaign</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p class="text-center">No campaigns available in this category.</p>
    <?php endif; ?>
</div>

<?php require_once 'footer.php'; ?>