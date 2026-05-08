<?php
declare(strict_types=1);
require __DIR__ . '/partials/layout.php';
render_header('Hotel Booking System - Authentication', 'auth');
?>

<section class="card">
    <h2>User Authentication</h2>
    <p class="section-note">Please login to continue. If you are new, create an account.</p>
    <div class="auth-shell">
        <form id="loginForm" class="auth-panel">
            <h3>Login</h3>
            <label>Email</label>
            <input type="email" name="email" required>
            <label>Password</label>
            <input type="password" name="password" required minlength="6">
            <button type="submit">Login</button>
            <p class="auth-switch">Don't have an account? <a href="#" id="showRegister">Create new account</a></p>
        </form>

        <form id="registerForm" class="auth-panel is-hidden">
            <h3>Create New Account</h3>
            <label>Full Name</label>
            <input type="text" name="full_name" required minlength="3">
            <label>Email</label>
            <input type="email" name="email" required>
            <label>Phone</label>
            <input type="text" name="phone" required minlength="10">
            <label>Password</label>
            <input type="password" name="password" required minlength="6">
            <button type="submit">Register</button>
            <p class="auth-switch">Already have an account? <a href="#" id="showLogin">Back to login</a></p>
        </form>
    </div>
</section>

<?php render_footer(); ?>
