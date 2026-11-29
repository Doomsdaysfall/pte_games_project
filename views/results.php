<article class="custom-form">
    <div class="custom-form-header">
        <?php if(isset($game)){?>
        <h1><?= htmlspecialchars_decode($game) ?></h1>
        <?php }?>
    </div>
    <?php if (isset($errorMessage)) { ?>
        <p class="error" role="alert"><?= htmlspecialchars($errorMessage) ?></p>
    <?php } ?>
    
    <?php if(isset($failedSave)) { ?>
        <p class="error" role = "alert"><?= htmlspecialchars($failedSave) ?></p>
    <?php }?>
    <?php if(isset($cpMove)) { ?>
        <p class="info" role = "status">Computer: <?= htmlspecialchars($cpMove) ?></p>
    <?php }?>
    <?php if(isset($playerMove)) { ?>
        <p class="info" role = "status">Player: <?= htmlspecialchars($playerMove) ?></p>
    <?php }?>
    <?php if(isset($result)) { ?>
        <p class="info result result-<?= htmlspecialchars($result) ?>" role = "status">You <?= htmlspecialchars($result) ?></p>
    <?php }?>
    <?php if(isset($fromURL)) {?>
     <a href="<?= BASE_URL ?><?= htmlspecialchars($fromURL) ?>" role="button">
        Play again</a>
    <?php }?>
    
</article>