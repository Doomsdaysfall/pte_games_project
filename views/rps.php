
<article class="custom-form">
    <div class="custom-form-header">
        <h1>Rock Paper Scissors</h1>
    </div>
    <?php if (isset($errorMessage)) { ?>
        <p class="error" role="alert"><?= htmlspecialchars($errorMessage) ?></p>
    <?php } ?>
    
        <form method="POST" action="<?= BASE_URL ?>rps-play">
            <button type = "submit" class="move" name="move" value = 'rock'>Rock</button>
            <button type = "submit" class="move" name="move" value = 'paper'>Paper</button>
            <button type = "submit" class="move" name="move" value = 'scissors'>Scissors</button>
        </form>
</article>