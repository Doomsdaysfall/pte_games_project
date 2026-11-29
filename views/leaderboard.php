<article class="custom-form">
    <div class="custom-form-header">
        <h1>Leaderboard</h1>
    </div>
    <?php if (isset($errorMessage)) { ?>
        <p class="error" role="alert"><?= htmlspecialchars($errorMessage) ?></p>
    <?php } ?>

    <h3>Rock Paper Scissors</h3>
    <table class="table leaderboard">
        <thead>
        <tr>
        <th>Username</th>
        <th>Wins</th>
        <th>Played</th>
        </tr>
        </thead>
        <tbody>
    <?php $rpsBoard = $rpsBoard ?? []; if(empty($rpsBoard)){ ?>
            <tr><td colspan="3">No games played yet</td></tr>
    <?php }else{ foreach($rpsBoard as $row){?>
        <tr>
            <td><?= htmlspecialchars((string)$row['user_name']) ?></td>
            <td><?= htmlspecialchars((string)$row['wins']) ?></td>
            <td><?= htmlspecialchars((string)$row['played']) ?></td>
        </tr> 
    <?php }} ?>
        </tbody>
    </table >
    <h3>Guess The Number</h3>
    <table class="table leaderboard">
        <thead>
        <tr>
        <th>Username</th>
        <th>Wins</th>
        <th>Played</th>
        </tr>
        </thead>
        <tbody>
    <?php $gtnBoard = $gtnBoard ?? [];if(empty($gtnBoard)){ ?>
            <tr><td colspan="3">No games played yet</td></tr>
    <?php }else{ foreach($gtnBoard as $row){?>
        <tr>
            <td><?= htmlspecialchars((string)$row['user_name']) ?></td>
            <td><?= htmlspecialchars((string)$row['wins']) ?></td>
            <td><?= htmlspecialchars((string)$row['played']) ?></td>
        </tr> 
    <?php }} ?>
        </tbody>
    </table>    
</article>