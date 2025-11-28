<?php
/**
 * Leads Listing Page
 * Lead Management CMS
 */

require_once '../config/config.php';
require_once '../includes/Lead.php';

// Require login
require_login();

$database = new Database();
$db = $database->getConnection();
$lead = new Lead($db);

// Get search and filter parameters
$search = isset($_GET['search']) ? sanitize_input($_GET['search']) : '';
$status_filter = isset($_GET['status']) ? sanitize_input($_GET['status']) : '';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$per_page = 20;
$offset = ($page - 1) * $per_page;

// Get leads
$leads_stmt = $lead->read($_SESSION['user_id'], $search, $status_filter, $per_page, $offset);
$leads = [];
while ($row = $leads_stmt->fetch(PDO::FETCH_ASSOC)) {
    $leads[] = $row;
}

// Get total count for pagination
$total_leads = $lead->count($_SESSION['user_id'], $search, $status_filter);
$total_pages = ceil($total_leads / $per_page);

// Handle delete action
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    if (verify_csrf_token($_GET['token'])) {
        $lead->id = (int)$_GET['id'];
        $lead->user_id = $_SESSION['user_id'];
        
        if ($lead->delete()) {
            header('Location: leads.php?deleted=1');
            exit();
        }
    }
}

$success_message = '';
if (isset($_GET['deleted']) && $_GET['deleted'] == '1') {
    $success_message = 'Lead deleted successfully.';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leads - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <div class="container">
        <div class="page-header">
            <h1>All Leads</h1>
            <a href="add_lead.php" class="btn btn-primary">Add New Lead</a>
        </div>

        <?php if (!empty($success_message)): ?>
            <div class="alert alert-success">
                <?php echo $success_message; ?>
            </div>
        <?php endif; ?>

        <!-- Search and Filter -->
        <div class="search-filter-bar">
            <form method="GET" action="leads.php" class="search-form">
                <div class="search-group">
                    <input type="text" name="search" placeholder="Search by name, company, or email..." 
                           value="<?php echo htmlspecialchars($search); ?>" class="search-input">
                    <select name="status" class="filter-select">
                        <option value="">All Status</option>
                        <option value="New" <?php echo $status_filter == 'New' ? 'selected' : ''; ?>>New</option>
                        <option value="Contacted" <?php echo $status_filter == 'Contacted' ? 'selected' : ''; ?>>Contacted</option>
                        <option value="Qualified" <?php echo $status_filter == 'Qualified' ? 'selected' : ''; ?>>Qualified</option>
                        <option value="Closed" <?php echo $status_filter == 'Closed' ? 'selected' : ''; ?>>Closed</option>
                    </select>
                    <button type="submit" class="btn btn-secondary">Search</button>
                    <?php if (!empty($search) || !empty($status_filter)): ?>
                        <a href="leads.php" class="btn btn-outline">Clear</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- Results Summary -->
        <div class="results-summary">
            <p>Showing <?php echo count($leads); ?> of <?php echo $total_leads; ?> leads
            <?php if (!empty($search)): ?>
                for "<?php echo htmlspecialchars($search); ?>"
            <?php endif; ?>
            <?php if (!empty($status_filter)): ?>
                with status "<?php echo htmlspecialchars($status_filter); ?>"
            <?php endif; ?>
            </p>
        </div>

        <!-- Leads Table -->
        <?php if (empty($leads)): ?>
            <div class="empty-state">
                <h3>No leads found</h3>
                <?php if (!empty($search) || !empty($status_filter)): ?>
                    <p>Try adjusting your search criteria or <a href="leads.php">view all leads</a>.</p>
                <?php else: ?>
                    <p>Get started by <a href="add_lead.php">adding your first lead</a>.</p>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="table-container">
                <table class="leads-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Company</th>
                            <th>Contact</th>
                            <th>Status</th>
                            <th>Source</th>
                            <th>Follow-up</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($leads as $lead_item): ?>
                            <tr>
                                <td>
                                    <div class="lead-name">
                                        <strong><?php echo htmlspecialchars($lead_item['first_name'] . ' ' . $lead_item['last_name']); ?></strong>
                                        <?php if (!empty($lead_item['position'])): ?>
                                            <small><?php echo htmlspecialchars($lead_item['position']); ?></small>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td><?php echo htmlspecialchars($lead_item['company']); ?></td>
                                <td>
                                    <div class="contact-info">
                                        <?php if (!empty($lead_item['email'])): ?>
                                            <div><a href="mailto:<?php echo htmlspecialchars($lead_item['email']); ?>"><?php echo htmlspecialchars($lead_item['email']); ?></a></div>
                                        <?php endif; ?>
                                        <?php if (!empty($lead_item['phone'])): ?>
                                            <div><a href="tel:<?php echo htmlspecialchars($lead_item['phone']); ?>"><?php echo htmlspecialchars($lead_item['phone']); ?></a></div>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td>
                                    <span class="status-badge status-<?php echo strtolower($lead_item['status']); ?>">
                                        <?php echo $lead_item['status']; ?>
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars($lead_item['source']); ?></td>
                                <td>
                                    <?php if (!empty($lead_item['follow_up_date'])): ?>
                                        <span class="follow-up-date <?php echo (strtotime($lead_item['follow_up_date']) < time()) ? 'overdue' : ''; ?>">
                                            <?php echo format_date($lead_item['follow_up_date']); ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo format_date($lead_item['created_at']); ?></td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="edit_lead.php?id=<?php echo $lead_item['id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                                        <a href="leads.php?action=delete&id=<?php echo $lead_item['id']; ?>&token=<?php echo generate_csrf_token(); ?>" 
                                           class="btn btn-sm btn-danger" 
                                           onclick="return confirm('Are you sure you want to delete this lead?')">Delete</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <?php if ($total_pages > 1): ?>
                <div class="pagination">
                    <?php if ($page > 1): ?>
                        <a href="?page=<?php echo ($page - 1); ?>&search=<?php echo urlencode($search); ?>&status=<?php echo urlencode($status_filter); ?>" class="btn btn-sm">Previous</a>
                    <?php endif; ?>

                    <?php for ($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++): ?>
                        <a href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&status=<?php echo urlencode($status_filter); ?>" 
                           class="btn btn-sm <?php echo $i == $page ? 'btn-primary' : ''; ?>"><?php echo $i; ?></a>
                    <?php endfor; ?>

                    <?php if ($page < $total_pages): ?>
                        <a href="?page=<?php echo ($page + 1); ?>&search=<?php echo urlencode($search); ?>&status=<?php echo urlencode($status_filter); ?>" class="btn btn-sm">Next</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html>

