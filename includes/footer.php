<?php
/**
 * Footer Include
 * Lead Management CMS
 */
?>

<footer class="main-footer">
    <div class="container">
        <div class="footer-content">
            <div class="footer-section">
                <h3><?php echo APP_NAME; ?></h3>
                <p>Manage your leads efficiently and grow your business.</p>
            </div>
            <div class="footer-section">
                <h4>Quick Links</h4>
                <ul>
                    <?php if (is_logged_in()): ?>
                        <li><a href="dashboard.php">Dashboard</a></li>
                        <li><a href="leads.php">All Leads</a></li>
                        <li><a href="add_lead.php">Add Lead</a></li>
                    <?php else: ?>
                        <li><a href="login.php">Login</a></li>
                        <li><a href="register.php">Register</a></li>
                    <?php endif; ?>
                </ul>
            </div>
            <div class="footer-section">
                <h4>Support</h4>
                <ul>
                    <li><a href="#" onclick="showHelp()">Help</a></li>
                    <li><a href="#" onclick="showAbout()">About</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <div style="display: flex; justify-content: center; align-items: center; flex-wrap: wrap; gap: 5px;">
                <span>© <?php echo date('Y'); ?> . </span>
                <span class="text- ">Developed by </span>
                <a href="https://rivertheme.com" class="fw-bold text-decoration-none" target="_blank" rel="noopener">RiverTheme</a>
            </div>
        </div>
    </div>
</footer>

<!-- Help Modal -->
<div id="helpModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('helpModal')">&times;</span>
        <h2>Help & Support</h2>
        <div class="help-content">
            <h3>Getting Started</h3>
            <ul>
                <li><strong>Dashboard:</strong> View your lead statistics and today's follow-ups</li>
                <li><strong>Add Lead:</strong> Create new lead entries with contact information</li>
                <li><strong>Manage Leads:</strong> Edit, update status, and delete leads</li>
                <li><strong>Search:</strong> Find leads by name, company, or status</li>
            </ul>
            
            <h3>Lead Status</h3>
            <ul>
                <li><strong>New:</strong> Recently added leads that haven't been contacted</li>
                <li><strong>Contacted:</strong> Leads that have been reached out to</li>
                <li><strong>Qualified:</strong> Leads that show genuine interest</li>
                <li><strong>Closed:</strong> Completed deals or lost opportunities</li>
            </ul>
        </div>
    </div>
</div>

<!-- About Modal -->
<div id="aboutModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('aboutModal')">&times;</span>
        <h2>About <?php echo APP_NAME; ?></h2>
        <div class="about-content">
            <p><?php echo APP_NAME; ?> is a simple yet powerful lead management system designed to help businesses and individuals organize, track, and manage their potential customers effectively.</p>
            
            <h3>Features</h3>
            <ul>
                <li>User authentication and secure login</li>
                <li>Lead management with detailed contact information</li>
                <li>Status tracking and follow-up scheduling</li>
                <li>Search and filter capabilities</li>
                <li>Responsive design for mobile and desktop</li>
                <li>Dashboard with statistics and insights</li>
            </ul>
            
            <p><strong>Version:</strong> <?php echo APP_VERSION; ?></p>
        </div>
    </div>
</div>

<script>
function showHelp() {
    document.getElementById('helpModal').style.display = 'block';
}

function showAbout() {
    document.getElementById('aboutModal').style.display = 'block';
}

function closeModal(modalId) {
    document.getElementById(modalId).style.display = 'none';
}

// Close modal when clicking outside
window.onclick = function(event) {
    const helpModal = document.getElementById('helpModal');
    const aboutModal = document.getElementById('aboutModal');
    
    if (event.target == helpModal) {
        helpModal.style.display = 'none';
    }
    if (event.target == aboutModal) {
        aboutModal.style.display = 'none';
    }
}
</script>

