<?php
require_once 'includes/header.php';
?>

<div class="container">
    <div class="form-container">
        <h1 class="page-title">Login</h1>
        
        <?php if (isset($_SESSION['error_message'])): ?>
            <div class="error-message">
                <?php 
                echo $_SESSION['error_message']; 
                unset($_SESSION['error_message']);
                ?>
            </div>
        <?php endif; ?>

        <form action="actions/login_handler.php" method="POST">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit" class="form-btn">Login</button>
        </form>
        <p class="form-switch">Don't have an account? <a href="register.php">Register here</a>.</p>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>