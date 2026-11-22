
<article class="custom-form">
    <div class="custom-form-header">
        <h1>Register</h1>
        <a href="<?= BASE_URL ?>user-list" role="button">User List</a>
    </div>
    <?php if (isset($errorMessage)) { ?>
        <p class="error" role="alert"><?= htmlspecialchars($errorMessage) ?></p>
    <?php } ?>
    <?php if (isset($user)) { ?>
        <form method="POST" action="<?= BASE_URL?>">
            
            
            <label for="name">Name</label>
            <input type="text" name="name" id="name" value="<?= htmlspecialchars($user?->getName() ?? '') ?>" placeholder="Enter name">

            <label for="email">Email</label>
            <input type="email" name="email" id="email" value="<?= htmlspecialchars($user?->getEmail() ?? '') ?>" placeholder="Enter email">

            <button type="submit">register</button>
        </form>
    <?php } else { ?>
        <div class="error" role="alert">
            User not found.
        </div>
    <?php } ?>
</article>