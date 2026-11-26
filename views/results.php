<article class="custom-form">
    <div class="custom-form-header">
        <h1>Rock Paper Scissors</h1>
    </div>
    <?php if (isset($errorMessage)) { ?>
        <p class="error" role="alert"><?= htmlspecialchars($errorMessage) ?></p>
    <?php } ?>
    
    <?php if(isset($failedSave)) { ?>
        <p class="error" role = "alert"><?= htmlspecialchars($failedSave) ?>
    <?php }?>
    <?php if(isset($cpMove)) { ?>
        <p class="info" role = "info"><?= htmlspecialchars($cpMove) ?>
    <?php }?>
    <?php if(isset($playerMove)) { ?>
        <p class="info" role = "info"><?= htmlspecialchars($playerMove) ?>
    <?php }?>
    <?php if(isset($result)) { ?>
        <p class="info" role = "info"><?= htmlspecialchars($result) ?>
    <?php }?>
    <?php if(isset($fromURL)) {?>
    <form method="POST" action="<?= BASE_URL ?><?= $fromURL ?>">
        <button type = "submit" name="play-again" >Play again</button>
    <?php }?>
    </form>
</article>