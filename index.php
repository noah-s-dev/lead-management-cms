<?php
/**
 * Main Index File
 * Lead Management CMS
 */

require_once 'config/config.php';

// Redirect based on login status
if (is_logged_in()) {
    header('Location: pages/dashboard.php');
} else {
    header('Location: pages/login.php');
}
exit();
?>
