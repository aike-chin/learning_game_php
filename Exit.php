<?php
session_start();


$nickname = $_SESSION['nickname'] ?? 'Guest'; 


$leaderboardFile = 'data/leaderboard.txt';
$overallCumulativeScore = 0; 

if (file_exists($leaderboardFile)) {
    $lines = file($leaderboardFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $parts = explode(",", $line);
        if (count($parts) === 2) {
            $name = trim($parts[0]);
            $score = (int)trim($parts[1]);
            if ($name === $nickname) {
                $overallCumulativeScore = $score;
                break; 
            }
        }
    }
}


?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Game Completed!</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="body-exit">
    <div class="main-container exit-container">
        <h1>Completed</h1> <p>Name: **<?php echo htmlspecialchars($nickname); ?>**</p>
        <p>Overall: **<?php echo htmlspecialchars($overallCumulativeScore); ?> points**</p>

        <br>
        <a href="index.php" class="button">Restart</a>
    </div>
</body>
</html>