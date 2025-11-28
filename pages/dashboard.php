<?php
/**
 * Dashboard Page
 * Lead Management CMS
 */

require_once '../config/config.php';
require_once '../includes/Lead.php';

// Require login
require_login();

$database = new Database();
$db = $database->getConnection();
$lead = new Lead($db);

// Get statistics
$stats = $lead->get_status_stats($_SESSION['user_id']);
$status_counts = [];
while ($row = $stats->fetch(PDO::FETCH_ASSOC)) {
    $status_counts[$row['status']] = $row['count'];
}

// Get today's follow-ups
$follow_ups = $lead->get_follow_ups($_SESSION['user_id']);
$follow_up_leads = [];
while ($row = $follow_ups->fetch(PDO::FETCH_ASSOC)) {
    $follow_up_leads[] = $row;
}

// Get recent leads
$recent_leads_stmt = $lead->read($_SESSION['user_id'], '', '', 5, 0);
$recent_leads = [];
while ($row = $recent_leads_stmt->fetch(PDO::FETCH_ASSOC)) {
    $recent_leads[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <div class="container">
        <div class="page-header">
            <h1>Dashboard</h1>
            <p>Welcome back, <?php echo htmlspecialchars($_SESSION['first_name'] ?? $_SESSION['username'] ?? 'User'); ?>!</p>
        </div>

        <!-- Statistics Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">📊</div>
                <div class="stat-content">
                    <h3><?php echo isset($status_counts['New']) ? $status_counts['New'] : 0; ?></h3>
                    <p>New Leads</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">📞</div>
                <div class="stat-content">
                    <h3><?php echo isset($status_counts['Contacted']) ? $status_counts['Contacted'] : 0; ?></h3>
                    <p>Contacted</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">✅</div>
                <div class="stat-content">
                    <h3><?php echo isset($status_counts['Qualified']) ? $status_counts['Qualified'] : 0; ?></h3>
                    <p>Qualified</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">🎉</div>
                <div class="stat-content">
                    <h3><?php echo isset($status_counts['Closed']) ? $status_counts['Closed'] : 0; ?></h3>
                    <p>Closed</p>
                </div>
            </div>
        </div>

        <div class="dashboard-grid">
            <!-- Today's Follow-ups -->
            <div class="dashboard-section">
                <div class="section-header">
                    <h2>Today's Follow-ups</h2>
                    <span class="badge"><?php echo count($follow_up_leads); ?></span>
                </div>
                <div class="section-content">
                    <?php if (empty($follow_up_leads)): ?>
                        <p class="empty-state">No follow-ups scheduled for today.</p>
                    <?php else: ?>
                        <div class="lead-list">
                            <?php foreach ($follow_up_leads as $follow_up): ?>
                                <div class="lead-item">
                                    <div class="lead-info">
                                        <h4><?php echo htmlspecialchars($follow_up['first_name'] . ' ' . $follow_up['last_name']); ?></h4>
                                        <p><?php echo htmlspecialchars($follow_up['company']); ?></p>
                                        <span class="status-badge status-<?php echo strtolower($follow_up['status']); ?>">
                                            <?php echo $follow_up['status']; ?>
                                        </span>
                                    </div>
                                    <div class="lead-actions">
                                        <a href="edit_lead.php?id=<?php echo $follow_up['id']; ?>" class="btn btn-sm">Edit</a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Recent Leads -->
            <div class="dashboard-section">
                <div class="section-header">
                    <h2>Recent Leads</h2>
                    <a href="leads.php" class="btn btn-sm">View All</a>
                </div>
                <div class="section-content">
                    <?php if (empty($recent_leads)): ?>
                        <p class="empty-state">No leads found. <a href="add_lead.php">Add your first lead</a></p>
                    <?php else: ?>
                        <div class="lead-list">
                            <?php foreach ($recent_leads as $recent_lead): ?>
                                <div class="lead-item">
                                    <div class="lead-info">
                                        <h4><?php echo htmlspecialchars($recent_lead['first_name'] . ' ' . $recent_lead['last_name']); ?></h4>
                                        <p><?php echo htmlspecialchars($recent_lead['company']); ?></p>
                                        <span class="status-badge status-<?php echo strtolower($recent_lead['status']); ?>">
                                            <?php echo $recent_lead['status']; ?>
                                        </span>
                                    </div>
                                    <div class="lead-actions">
                                        <a href="edit_lead.php?id=<?php echo $recent_lead['id']; ?>" class="btn btn-sm">Edit</a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="quick-actions">
            <h2>Quick Actions</h2>
            <div class="action-buttons">
                <a href="add_lead.php" class="btn btn-primary">Add New Lead</a>
                <a href="leads.php" class="btn btn-secondary">View All Leads</a>
                <a href="leads.php?status=New" class="btn btn-secondary">New Leads</a>
                <a href="leads.php?status=Qualified" class="btn btn-secondary">Qualified Leads</a>
            </div>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html>

