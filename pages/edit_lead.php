<?php
/**
 * Edit Lead Page
 * Lead Management CMS
 */

require_once '../config/config.php';
require_once '../includes/Lead.php';

// Require login
require_login();

$error_message = '';
$success_message = '';

// Get lead ID
$lead_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($lead_id <= 0) {
    header('Location: leads.php');
    exit();
}

$database = new Database();
$db = $database->getConnection();
$lead = new Lead($db);

// Get lead data
$lead->id = $lead_id;
$lead->user_id = $_SESSION['user_id'];

if (!$lead->read_single()) {
    header('Location: leads.php');
    exit();
}

// Handle form submission
if ($_POST) {
    if (verify_csrf_token($_POST['csrf_token'])) {
        $first_name = sanitize_input($_POST['first_name']);
        $last_name = sanitize_input($_POST['last_name']);
        $email = sanitize_input($_POST['email']);
        $phone = sanitize_input($_POST['phone']);
        $company = sanitize_input($_POST['company']);
        $position = sanitize_input($_POST['position']);
        $source = sanitize_input($_POST['source']);
        $status = sanitize_input($_POST['status']);
        $notes = sanitize_input($_POST['notes']);
        $follow_up_date = sanitize_input($_POST['follow_up_date']);

        // Validation
        $errors = [];

        if (empty($first_name)) {
            $errors[] = 'First name is required.';
        }

        if (empty($last_name)) {
            $errors[] = 'Last name is required.';
        }

        if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email address.';
        }

        if (!empty($follow_up_date) && !DateTime::createFromFormat('Y-m-d', $follow_up_date)) {
            $errors[] = 'Please enter a valid follow-up date.';
        }

        if (empty($errors)) {
            $lead->first_name = $first_name;
            $lead->last_name = $last_name;
            $lead->email = $email;
            $lead->phone = $phone;
            $lead->company = $company;
            $lead->position = $position;
            $lead->source = $source;
            $lead->status = $status;
            $lead->notes = $notes;
            $lead->follow_up_date = !empty($follow_up_date) ? $follow_up_date : null;

            if ($lead->update()) {
                $success_message = 'Lead updated successfully!';
            } else {
                $errors[] = 'Failed to update lead. Please try again.';
            }
        }

        if (!empty($errors)) {
            $error_message = implode('<br>', $errors);
        }
    } else {
        $error_message = 'Invalid request. Please try again.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Lead - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <div class="container">
        <div class="page-header">
            <h1>Edit Lead</h1>
            <div class="header-actions">
                <a href="leads.php" class="btn btn-secondary">Back to Leads</a>
                <a href="leads.php?action=delete&id=<?php echo $lead->id; ?>&token=<?php echo generate_csrf_token(); ?>" 
                   class="btn btn-danger" 
                   onclick="return confirm('Are you sure you want to delete this lead?')">Delete Lead</a>
            </div>
        </div>

        <?php if (!empty($error_message)): ?>
            <div class="alert alert-error">
                <?php echo $error_message; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($success_message)): ?>
            <div class="alert alert-success">
                <?php echo $success_message; ?>
            </div>
        <?php endif; ?>

        <div class="form-container">
            <form method="POST" action="edit_lead.php?id=<?php echo $lead->id; ?>" class="lead-form">
                <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                
                <div class="form-section">
                    <h3>Contact Information</h3>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="first_name">First Name *</label>
                            <input type="text" id="first_name" name="first_name" required 
                                   value="<?php echo htmlspecialchars($lead->first_name); ?>">
                        </div>
                        <div class="form-group">
                            <label for="last_name">Last Name *</label>
                            <input type="text" id="last_name" name="last_name" required 
                                   value="<?php echo htmlspecialchars($lead->last_name); ?>">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" 
                                   value="<?php echo htmlspecialchars($lead->email); ?>">
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone" 
                                   value="<?php echo htmlspecialchars($lead->phone); ?>">
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <h3>Company Information</h3>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="company">Company</label>
                            <input type="text" id="company" name="company" 
                                   value="<?php echo htmlspecialchars($lead->company); ?>">
                        </div>
                        <div class="form-group">
                            <label for="position">Position/Title</label>
                            <input type="text" id="position" name="position" 
                                   value="<?php echo htmlspecialchars($lead->position); ?>">
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <h3>Lead Details</h3>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="source">Lead Source</label>
                            <select id="source" name="source">
                                <option value="">Select Source</option>
                                <option value="Website" <?php echo ($lead->source == 'Website') ? 'selected' : ''; ?>>Website</option>
                                <option value="Referral" <?php echo ($lead->source == 'Referral') ? 'selected' : ''; ?>>Referral</option>
                                <option value="Social Media" <?php echo ($lead->source == 'Social Media') ? 'selected' : ''; ?>>Social Media</option>
                                <option value="Email Campaign" <?php echo ($lead->source == 'Email Campaign') ? 'selected' : ''; ?>>Email Campaign</option>
                                <option value="Cold Call" <?php echo ($lead->source == 'Cold Call') ? 'selected' : ''; ?>>Cold Call</option>
                                <option value="Trade Show" <?php echo ($lead->source == 'Trade Show') ? 'selected' : ''; ?>>Trade Show</option>
                                <option value="LinkedIn" <?php echo ($lead->source == 'LinkedIn') ? 'selected' : ''; ?>>LinkedIn</option>
                                <option value="Conference" <?php echo ($lead->source == 'Conference') ? 'selected' : ''; ?>>Conference</option>
                                <option value="Other" <?php echo ($lead->source == 'Other') ? 'selected' : ''; ?>>Other</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="status">Status</label>
                            <select id="status" name="status">
                                <option value="New" <?php echo ($lead->status == 'New') ? 'selected' : ''; ?>>New</option>
                                <option value="Contacted" <?php echo ($lead->status == 'Contacted') ? 'selected' : ''; ?>>Contacted</option>
                                <option value="Qualified" <?php echo ($lead->status == 'Qualified') ? 'selected' : ''; ?>>Qualified</option>
                                <option value="Closed" <?php echo ($lead->status == 'Closed') ? 'selected' : ''; ?>>Closed</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="follow_up_date">Follow-up Date</label>
                        <input type="date" id="follow_up_date" name="follow_up_date" 
                               value="<?php echo htmlspecialchars($lead->follow_up_date); ?>">
                    </div>

                    <div class="form-group">
                        <label for="notes">Notes</label>
                        <textarea id="notes" name="notes" rows="4" placeholder="Add any additional notes about this lead..."><?php echo htmlspecialchars($lead->notes); ?></textarea>
                    </div>
                </div>

                <div class="form-section">
                    <h3>Lead History</h3>
                    <div class="lead-meta">
                        <p><strong>Created:</strong> <?php echo format_datetime($lead->created_at); ?></p>
                        <p><strong>Last Updated:</strong> <?php echo format_datetime($lead->updated_at); ?></p>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Update Lead</button>
                    <a href="leads.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html>

