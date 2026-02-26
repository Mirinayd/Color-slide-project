<?php

session_start();

require_once("db.php");

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Color Slide - Leaderboard</title>
    <link rel="stylesheet" type="text/css" href="../css/styles.css">
</head>

<body>
    <header>
        <?php require_once "header1.php"; ?>
    </header>

    <main id="leaderboard-main">
        <div class="dbleaderboard-gradient-wrapper">
            <div class="dbleaderboard-container">
                <?php
                // Requête SQL pour récupérer tout le leaderboard
                $sql = "SELECT 
                            u.id,
                            u.username, /*On récupère l’id et le username des utilisateurs depuis la table users (alias u).*/
                            COUNT(s.id) AS levels_completed, 
                            SUM(s.moves) AS total_moves, /*On additionne tous les coups joués par chaque utilisateur*/
                            MIN(s.date) AS first_record_date
                        FROM users u
                        JOIN stats s ON s.user_id = u.id
                        GROUP BY u.id
                        ORDER BY levels_completed DESC, total_moves ASC, first_record_date ASC";
                $stmt = $pdo->query($sql);

                // On stocke tout le leaderboard dans un tableau pour pouvoir retrouver le rang de l'utilisateur connecté
                $leaderboard = [];
                $myRank = null;
                $myRow = null;
                $rank = 1;
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    $leaderboard[] = $row;
                    if (
                        isset($_SESSION['user_id']) &&
                        $row['id'] == $_SESSION['user_id']
                    ) {
                        $myRank = $rank;
                        $myRow = $row;
                    }
                    $rank++;
                }
                ?>
                <div class="leaderboard-structure">
            <!-- En-tête fixe (non scrollable) -->
            <div class="leaderboard-header">
                <table class="dbleaderboard-header">
                    <thead>
                        <tr>
                            <th>Ranking</th>
                            <th>Username</th>
                            <th>Total moves</th>
                            <th>Levels completed</th>
                        </tr>
                    </thead>
                </table>
            </div>
            
            <!-- Corps de table avec défilement -->
            <div class="leaderboard-body">
                <table class="dbleaderboard-body">
                    <tbody>
                    <?php if ($myRow): ?>
                        <!-- Ligne sticky "Moi" qui disparaîtra au défilement -->
                        <tr id="sticky-my-score" class="my-score sticky-score">
                            <td><?= $myRank ?></td>
                            <td><strong>Me</strong></td>
                            <td><?= $myRow['total_moves'] ?></td>
                            <td><?= $myRow['levels_completed'] ?></td>
                        </tr>
                    <?php endif; ?>
                    
                    <?php
                    $rank = 1;
                    foreach ($leaderboard as $row):
                        $isUser = isset($_SESSION['user_id']) && $row['id'] == $_SESSION['user_id'];
                    ?>
                        <tr<?= $isUser ? ' id="real-my-score" class="my-score"' : '' ?>>
                            <td><?= $rank ?></td>
                            <td><strong><?= htmlspecialchars($row['username']) ?></strong></td>
                            <td><?= $row['total_moves'] ?></td>
                            <td><?= $row['levels_completed'] ?></td>
                        </tr>
                    <?php
                        $rank++;
                    endforeach;
                    ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
    </main>
    <footer>
        <?php require_once "footer.php"; ?>
    </footer>

</body>
</html>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const stickyScore = document.getElementById('sticky-my-score');
    const realScore = document.getElementById('real-my-score');
    const leaderboardBody = document.querySelector('.leaderboard-body');
    
    if (stickyScore && realScore && leaderboardBody) {
        setTimeout(() => {
            // Mesures complètes des positions et dimensions
            const realScorePosition = realScore.offsetTop;
            const stickyHeight = stickyScore.offsetHeight;
            const realScoreHeight = realScore.offsetHeight;
            
            // Seuil pour la disparition - quand les bas s'alignent (fonctionne bien)
            const downThreshold = realScorePosition + realScoreHeight - stickyHeight;
            
            // NOUVEAU: Seuil pour la réapparition - quand le haut du score réel touche le bas du sticky
            // C'est simplement la position du score réel, sans ajustement
           const upThreshold = realScorePosition - stickyHeight;
            
            console.log("Positions calculées:", {
                realScorePosition,
                realScoreHeight,
                stickyHeight,
                downThreshold,
                upThreshold
            });
            
            let isHidden = false;
            let lastScrollPosition = 0;
            let lastStateChangeTime = Date.now();
            const STATE_CHANGE_DELAY = 300;
            
            leaderboardBody.addEventListener('scroll', function() {
                const currentScrollPosition = leaderboardBody.scrollTop;
                const scrollingDown = currentScrollPosition > lastScrollPosition;
                const currentTime = Date.now();
                
                if (currentTime - lastStateChangeTime < STATE_CHANGE_DELAY) {
                    lastScrollPosition = currentScrollPosition;
                    return;
                }
                
                // Logique de disparition inchangée (fonctionne bien)
                if (scrollingDown && currentScrollPosition >= downThreshold && !isHidden) {
                    stickyScore.style.display = 'none';
                    isHidden = true;
                    lastStateChangeTime = currentTime;
                    console.log("Masquage à position:", currentScrollPosition);
                } 
                // Nouvelle logique de réapparition avec le nouveau seuil
                else if (!scrollingDown && currentScrollPosition <= upThreshold && isHidden) {
                    stickyScore.style.display = '';
                    isHidden = false;
                    lastStateChangeTime = currentTime;
                    console.log("Réaffichage à position:", currentScrollPosition);
                }
                
                lastScrollPosition = currentScrollPosition;
            });
            
            // Initialisation
            leaderboardBody.dispatchEvent(new Event('scroll'));
        }, 300);
    }
});
</script>