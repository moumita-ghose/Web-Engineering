<?php
require_once '../config.php';

if (!isAdminLoggedIn()) {
    $_SESSION['error'] = "Please login as admin first";
    redirect('admin_login.php');
}

// Get statistics
$totalCampaigns = $pdo->query("SELECT COUNT(*) FROM campaigns")->fetchColumn();
$pendingCampaigns = $pdo->query("SELECT COUNT(*) FROM campaigns WHERE status='pending'")->fetchColumn();
$approvedCampaigns = $pdo->query("SELECT COUNT(*) FROM campaigns WHERE status='approved'")->fetchColumn();
$rejectedCampaigns = $pdo->query("SELECT COUNT(*) FROM campaigns WHERE status='rejected'")->fetchColumn();

include 'admin_header.php';
?>

<h1 class="mb-4">Admin Dashboard</h1>

<div class="row">
    <div class="col-md-3">
        <div class="card text-white bg-primary mb-3">
            <div class="card-body">
                <h5 class="card-title">Total Campaigns</h5>
                <p class="card-text display-6"><?php echo $totalCampaigns; ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-warning mb-3">
            <div class="card-body">
                <h5 class="card-title">Pending</h5>
                <p class="card-text display-6"><?php echo $pendingCampaigns; ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success mb-3">
            <div class="card-body">
                <h5 class="card-title">Approved</h5>
                <p class="card-text display-6"><?php echo $approvedCampaigns; ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-danger mb-3">
            <div class="card-body">
                <h5 class="card-title">Rejected</h5>
                <p class="card-text display-6"><?php echo $rejectedCampaigns; ?></p>
            </div>
        </div>
    </div>
</div>

<div class="mt-4">
    <a href="admin_campaigns.php" class="btn btn-primary">Manage Campaigns</a>
    <a href="admin_logout.php" class="btn btn-secondary">Logout</a>
</div>

<?php include 'admin_footer.php'; ?>