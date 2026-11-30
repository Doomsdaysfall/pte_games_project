<?php

use Controllers\BaseController;
?>
<!DOCTYPE html>
<html lang="en">
<!-- Have copied professors layout so I have basic structure, need to redfine and add as need for project in later commits--> 

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pte Games Project</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>css/mainStyle.css?cache=<?= rand(1, 1E4) ?>">
    <link rel="stylesheet" href="<?= BASE_URL ?>css/styles.css?cache=<?= rand(1, 1E4) ?>">
    <link rel="stylesheet" href="<?= BASE_URL ?>css/games.css?cache=<?= rand(1, 1E4) ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">
</head>

<body>

    <aside class="side-nav">
        <nav aria-label="Main navigation">
            <div class="logo">PTE GAMES</div>
            <ul>
				<li><a href="<?= BASE_URL ?>"><i class="fas fa-home"></i><span>Home</span></a></li>
                <?php if(!isset($_SESSION['userId'])){  ?>
                <li><a href="<?= BASE_URL ?>register-create"><i class="fas fa-user-plus"></i><span>Register</span></a></li>
                <li><a href="<?= BASE_URL ?>login"><i class="fas fa-right-to-bracket"></i><span>Login</span></a></li>
                <?php } if(isset($_SESSION['userId'])){  ?>
                <li><a href="<?= BASE_URL ?>rps"><i class="fas fa-hand-scissors"></i><span>Rock Paper Scissors</span></a></li>
                <li><a href="<?= BASE_URL ?>gtn"><i class="fas fa-hashtag"></i><span>Guess The Number</span></a></li>
                <li><a href="<?= BASE_URL ?>leaderboard"><i class="fas fa-trophy"></i><span>Leaderboard</span></a></li>
                <li><a href="<?= BASE_URL ?>logout"><i class="fas fa-right-from-bracket"></i><span>Logout</span></a></li>
                <?php } ?>
            </ul>
        </nav>
    </aside>

    <header>
        <h2>Pte Games</h2>
        <button type="button" class="menu-icon" aria-label="Main navigation menu" aria-controls="menu" commandfor="menu"
            command="toggle-popover">
            <i class="fas fa-bars" aria-hidden="true"></i>
        </button>
        <nav id="menu" class="floating-menu" popover="auto" aria-label="Main navigation">
            <ul>
                <li><a href="<?= BASE_URL ?>"><i class="fas fa-home"></i><span>Home</span></a></li>
                <?php if(!isset($_SESSION['userId'])){  ?>
                <li><a href="<?= BASE_URL ?>register-create"><i class="fas fa-user-plus"></i><span>Register</span></a></li>
                <li><a href="<?= BASE_URL ?>login"><i class="fas fa-right-to-bracket"></i><span>Login</span></a></li>
                <?php } if(isset($_SESSION['userId'])){ ?>
                <li><a href="<?= BASE_URL ?>rps"><i class="fas fa-hand-scissors"></i><span>Rock Paper Scissors</span></a></li>
                <li><a href="<?= BASE_URL ?>gtn"><i class="fas fa-hashtag"></i><span>Guess the number</span></a></li>
                <li><a href="<?= BASE_URL ?>leaderboard"><i class="fas fa-trophy"></i><span>Leaderboard</span></a></li>
                <li><a href="<?= BASE_URL ?>logout"><i class="fas fa-right-from-bracket"></i><span>Logout</span></a></li>
                <?php } ?>
            </ul>
        </nav>
    </header>

    <main>
        <?php require_once $content ?? 'views/home.php'; ?>
    </main>

    <footer>
        <p>&copy; 2026 Pte Games</p>
    </footer>

</body>

</html>