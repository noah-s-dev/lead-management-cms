<?php
/**
 * Add Lead Page
 * Lead Management CMS
 */

require_once '../config/config.php';
require_once '../includes/Lead.php';

// Require login
require_login();

$error_message = '';
$success_message = '';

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
            $database = new Database();
            $db = $database->getConnection();
            $lead = new Lead($db);

            $lead->user_id = $_SESSION['user_id'];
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

            if ($lead->create()) {
                $success_message = 'Lead added successfully!';
                // Clear form data
                $_POST = [];
            } else {
                $errors[] = 'Failed to add lead. Please try again.';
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
    <title>Add Lead - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <div class="container">
        <div class="page-header">
            <h1>Add New Lead</h1>
            <a href="leads.php" class="btn btn-secondary">Back to Leads</a>
        </div>

        <?php if (!empty($error_message)): ?>
            <div class="alert alert-error">
                <?php echo $error_message; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($success_message)): ?>
            <div class="alert alert-success">
                <?php echo $success_message; ?>
                <a href="leads.php" class="btn btn-sm btn-primary" style="margin-left: 10px;">View All Leads</a>
            </div>
        <?php endif; ?>

        <div class="form-container">
            <form method="POST" action="add_lead.php" class="lead-form">
                <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                
                <div class="form-section">
                    <h3>Contact Information</h3>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="first_name">First Name *</label>
                            <input type="text" id="first_name" name="first_name" required 
                                   value="<?php echo isset($_POST['first_name']) ? htmlspecialchars($_POST['first_name']) : ''; ?>">
                        </div>
                        <div class="form-group">
                            <label for="last_name">Last Name *</label>
                            <input type="text" id="last_name" name="last_name" required 
                                   value="<?php echo isset($_POST['last_name']) ? htmlspecialchars($_POST['last_name']) : ''; ?>">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" 
                                   value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone" 
                                   value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <h3>Company Information</h3>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="company">Company</label>
                            <input type="text" id="company" name="company" 
                                   value="<?php echo isset($_POST['company']) ? htmlspecialchars($_POST['company']) : ''; ?>">
                        </div>
                        <div class="form-group">
                            <label for="position">Position/Title</label>
                            <input type="text" id="position" name="position" 
                                   value="<?php echo isset($_POST['position']) ? htmlspecialchars($_POST['position']) : ''; ?>">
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
                                <option value="Website" <?php echo (isset($_POST['source']) && $_POST['source'] == 'Website') ? 'selected' : ''; ?>>Website</option>
                                <option value="Referral" <?php echo (isset($_POST['source']) && $_POST['source'] == 'Referral') ? 'selected' : ''; ?>>Referral</option>
                                <option value="Social Media" <?php echo (isset($_POST['source']) && $_POST['source'] == 'Social Media') ? 'selected' : ''; ?>>Social Media</option>
                                <option value="Email Campaign" <?php echo (isset($_POST['source']) && $_POST['source'] == 'Email Campaign') ? 'selected' : ''; ?>>Email Campaign</option>
                                <option value="Cold Call" <?php echo (isset($_POST['source']) && $_POST['source'] == 'Cold Call') ? 'selected' : ''; ?>>Cold Call</option>
                                <option value="Trade Show" <?php echo (isset($_POST['source']) && $_POST['source'] == 'Trade Show') ? 'selected' : ''; ?>>Trade Show</option>
                                <option value="LinkedIn" <?php echo (isset($_POST['source']) && $_POST['source'] == 'LinkedIn') ? 'selected' : ''; ?>>LinkedIn</option>
                                <option value="Conference" <?php echo (isset($_POST['source']) && $_POST['source'] == 'Conference') ? 'selected' : ''; ?>>Conference</option>
                                <option value="Other" <?php echo (isset($_POST['source']) && $_POST['source'] == 'Other') ? 'selected' : ''; ?>>Other</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="status">Status</label>
                            <select id="status" name="status">
                                <option value="New" <?php echo (!isset($_POST['status']) || $_POST['status'] == 'New') ? 'selected' : ''; ?>>New</option>
                                <option value="Contacted" <?php echo (isset($_POST['status']) && $_POST['status'] == 'Contacted') ? 'selected' : ''; ?>>Contacted</option>
                                <option value="Qualified" <?php echo (isset($_POST['status']) && $_POST['status'] == 'Qualified') ? 'selected' : ''; ?>>Qualified</option>
                                <option value="Closed" <?php echo (isset($_POST['status']) && $_POST['status'] == 'Closed') ? 'selected' : ''; ?>>Closed</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="follow_up_date">Follow-up Date</label>
                        <input type="date" id="follow_up_date" name="follow_up_date" 
                               value="<?php echo isset($_POST['follow_up_date']) ? htmlspecialchars($_POST['follow_up_date']) : ''; ?>">
                    </div>

                    <div class="form-group">
                        <label for="notes">Notes</label>
                        <textarea id="notes" name="notes" rows="4" placeholder="Add any additional notes about this lead..."><?php echo isset($_POST['notes']) ? htmlspecialchars($_POST['notes']) : ''; ?></textarea>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Add Lead</button>
                    <a href="leads.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html>

