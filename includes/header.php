<?php
/**
 * Header Include
 * Lead Management CMS
 */

// Ensure user is logged in for protected pages
if (!is_logged_in() && basename($_SERVER['PHP_SELF']) != 'login.php' && basename($_SERVER['PHP_SELF']) != 'register.php') {
    header('Location: login.php');
    exit();
}
?>

<header class="main-header">
    <nav class="navbar">
        <div class="nav-brand">
            <a href="dashboard.php"><?php echo APP_NAME; ?></a>
        </div>
        
        <?php if (is_logged_in()): ?>
        <div class="nav-menu">
            <ul class="nav-links">
                <li><a href="dashboard.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">Dashboard</a></li>
                <li><a href="leads.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'leads.php' ? 'active' : ''; ?>">Leads</a></li>
                <li><a href="add_lead.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'add_lead.php' ? 'active' : ''; ?>">Add Lead</a></li>
            </ul>
        </div>

        <div class="nav-user">
            <div class="user-dropdown">
                <button class="user-btn" onclick="toggleDropdown()">
                    <span class="user-name"><?php 
                        $firstName = isset($_SESSION['first_name']) ? $_SESSION['first_name'] : '';
                        $lastName = isset($_SESSION['last_name']) ? $_SESSION['last_name'] : '';
                        $fullName = trim($firstName . ' ' . $lastName);
                        echo htmlspecialchars($fullName ?: $_SESSION['username'] ?? 'User'); 
                    ?></span>
                    <span class="dropdown-arrow">▼</span>
                </button>
                <div class="dropdown-menu" id="userDropdown">
                    <a href="profile.php">Profile</a>
                    <a href="logout.php">Logout</a>
                </div>
            </div>
        </div>

        <!-- Mobile menu toggle -->
        <div class="mobile-menu-toggle" onclick="toggleMobileMenu()">
            <span></span>
            <span></span>
            <span></span>
        </div>
        <?php endif; ?>
    </nav>
</header>

<script>
function toggleDropdown() {
    const dropdown = document.getElementById('userDropdown');
    dropdown.classList.toggle('show');
}

function toggleMobileMenu() {
    const navMenu = document.querySelector('.nav-menu');
    const toggle = document.querySelector('.mobile-menu-toggle');
    navMenu.classList.toggle('show');
    toggle.classList.toggle('active');
}

// Close dropdown when clicking outside
window.onclick = function(event) {
    if (!event.target.matches('.user-btn') && !event.target.matches('.user-name') && !event.target.matches('.dropdown-arrow')) {
        const dropdown = document.getElementById('userDropdown');
        if (dropdown && dropdown.classList.contains('show')) {
            dropdown.classList.remove('show');
        }
    }
}
</script>

