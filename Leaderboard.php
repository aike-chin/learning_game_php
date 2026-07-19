<?php
session_start();

$sortBy = $_GET['sort'] ?? 'score'; 

$filename = "data/leaderboard.txt";
$leaderboard = [];

if (file_exists($filename)) {
    $lines = file($filename, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        list($name, $score) = explode(",", $line, 2);
        $leaderboard[trim($name)] = (int)trim($score);
    }
}


if ($sortBy === 'name') {
    ksort($leaderboard);
} else {
    arsort($leaderboard);
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Leaderboard</title>
</head>
<body>
    <h2>Leaderboard</h2>

    <div>
        <a href="?sort=score">Sort by Score</a> |
        <a href="?sort=name">Sort by Name</a>
    </div>

    <table border="1" cellpadding="10">
        <tr>
            <th>Nickname</th>
            <th>Score</th>
        </tr>
        <?php foreach ($leaderboard as $name => $score): ?>
            <tr>
                <td><?php echo htmlspecialchars($name); ?></td>
                <td><?php echo $score; ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <br>
    <a href="quiz.php">New Quiz</a> |
    <a href="exit.php">Exit</a>
</body>
</html>
