
<article class="custom-form">
    <div class="custom-form-header">
        <h1>Register</h1>
    </div>
    <?php if (isset($errorMessage)) { ?>
        <p class="error" role="alert"><?= htmlspecialchars($errorMessage) ?></p>
    <?php } ?>
    
        <form method="POST" action="<?= BASE_URL ?>register-store">
            <label for="username">Username</label>
            <input type="text" name="username" id="username" required maxlength="20" <?= htmlspecialchars($username ?? '') ?> placeholder="Enter username">

            <label for="password">Password</label>
            <input type="password" name="password" id="password" required minlength = "8" placeholder="Enter password">

            <label for="confirmPassword">Confirm Password</label>
            <input type="password" name="confirmPassword" id="confirmPassword" required minlength="8" placeholder="Confirm password">
            
            <button type="submit">Register</button>
        </form>
</article>