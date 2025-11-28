<?php
/**
 * User Profile Page
 * Lead Management CMS
 */

require_once '../config/config.php';
require_once '../includes/User.php';

// Require login
require_login();

$error_message = '';
$success_message = '';

$database = new Database();
$db = $database->getConnection();
$user = new User($db);

// Get user data
$user->id = $_SESSION['user_id'];
$user->read_single();

// Handle form submission
if ($_POST) {
    if (verify_csrf_token($_POST['csrf_token'])) {
        $first_name = sanitize_input($_POST['first_name']);
        $last_name = sanitize_input($_POST['last_name']);
        $email = sanitize_input($_POST['email']);

        // Validation
        $errors = [];

        if (empty($first_name)) {
            $errors[] = 'First name is required.';
        }

        if (empty($last_name)) {
            $errors[] = 'Last name is required.';
        }

        if (empty($email)) {
            $errors[] = 'Email is required.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email address.';
        }

        if (empty($errors)) {
            // Check if email already exists (for other users)
            if ($email != $user->email) {
                $temp_user = new User($db);
                $temp_user->email = $email;
                if ($temp_user->email_exists() && $temp_user->id != $user->id) {
                    $errors[] = 'Email already exists. Please use a different email address.';
                }
            }

            if (empty($errors)) {
                $user->first_name = $first_name;
                $user->last_name = $last_name;
                $user->email = $email;

                if ($user->update()) {
                    // Update session variables
                    $_SESSION['first_name'] = $first_name;
                    $_SESSION['last_name'] = $last_name;
                    $_SESSION['email'] = $email;
                    
                    $success_message = 'Profile updated successfully!';
                } else {
                    $errors[] = 'Failed to update profile. Please try again.';
                }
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
    <title>Profile - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <div class="container">
        <div class="page-header">
            <h1>My Profile</h1>
            <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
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

        <div class="profile-container">
            <div class="profile-card">
                <div class="profile-header">
                    <div class="profile-avatar">
                        <?php echo strtoupper(substr($user->first_name, 0, 1) . substr($user->last_name, 0, 1)); ?>
                    </div>
                    <div class="profile-info">
                        <h2><?php echo htmlspecialchars($user->first_name . ' ' . $user->last_name); ?></h2>
                        <p><?php echo htmlspecialchars($user->email); ?></p>
                        <p class="text-muted">Member since <?php echo format_date($user->created_at); ?></p>
                    </div>
                </div>

                <form method="POST" action="profile.php" class="profile-form">
                    <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                    
                    <div class="form-section">
                        <h3>Personal Information</h3>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="first_name">First Name</label>
                                <input type="text" id="first_name" name="first_name" required 
                                       value="<?php echo htmlspecialchars($user->first_name); ?>">
                            </div>
                            <div class="form-group">
                                <label for="last_name">Last Name</label>
                                <input type="text" id="last_name" name="last_name" required 
                                       value="<?php echo htmlspecialchars($user->last_name); ?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" required 
                                   value="<?php echo htmlspecialchars($user->email); ?>">
                        </div>

                        <div class="form-group">
                            <label for="username">Username</label>
                            <input type="text" id="username" value="<?php echo htmlspecialchars($user->username); ?>" disabled>
                            <small class="text-muted">Username cannot be changed</small>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Update Profile</button>
                        <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>

            <div class="account-stats">
                <h3>Account Statistics</h3>
                <?php
                // Get user's lead statistics
                require_once '../includes/Lead.php';
                $lead_stats = new Lead($db);
                $stats = $lead_stats->get_status_stats($_SESSION['user_id']);
                $status_counts = [];
                while ($row = $stats->fetch(PDO::FETCH_ASSOC)) {
                    $status_counts[$row['status']] = $row['count'];
                }
                $total_leads = array_sum($status_counts);
                ?>
                
                <div class="stats-grid">
                    <div class="stat-item">
                        <h4><?php echo $total_leads; ?></h4>
                        <p>Total Leads</p>
                    </div>
                    <div class="stat-item">
                        <h4><?php echo isset($status_counts['New']) ? $status_counts['New'] : 0; ?></h4>
                        <p>New Leads</p>
                    </div>
                    <div class="stat-item">
                        <h4><?php echo isset($status_counts['Qualified']) ? $status_counts['Qualified'] : 0; ?></h4>
                        <p>Qualified</p>
                    </div>
                    <div class="stat-item">
                        <h4><?php echo isset($status_counts['Closed']) ? $status_counts['Closed'] : 0; ?></h4>
                        <p>Closed</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html>

