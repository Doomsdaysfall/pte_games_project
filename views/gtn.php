<article class="custom-form">
    <div class="custom-form-header">
        <h1>Guess The Number!</h1>
    </div>
    <?php if (isset($errorMessage)) { ?>
        <p class="error" role="alert"><?= htmlspecialchars($errorMessage) ?></p>
    <?php } ?>

        <?php if (isset($guesses)) { ?>
            <p class="info" role="status">You have guessed: <?= htmlspecialchars($guesses) ?></p>
        <?php } ?>
        <?php if (isset($response)&&isset($guess)) { ?>
            <p class="info" role="status">Your last guess was <?= htmlspecialchars($guess) ?>, which was <?= htmlspecialchars($response) ?>  </p>
        <?php } ?>

    
        <form method="POST" action="<?= BASE_URL ?>gtn-play">
            <label for="guess">Guess</label>
            <input type="text" inputmode="numeric" name="guess" class="guess" placeholder="A number between 1 and 1000">
            <button class="guessbtn" type="submit">Guess</button>
        </form>
</article>