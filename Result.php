<?php
session_start();


if (!isset($_SESSION['nickname']) || !isset($_POST['topic'])) {
    header("Location: index.php");
    exit();
}


$nickname = $_SESSION['nickname'];
$quizTopicMapped = $_POST['topic']; 

$submittedAnswers = [];
$correctAnswers = [];
for ($i = 0; $i < 3; $i++) { 
    $answerKey = 'answer' . $i;
    $correctKey = 'correct' . $i;
    if (isset($_POST[$answerKey]) && isset($_POST[$correctKey])) {
        $submittedAnswers[$i] = $_POST[$answerKey];
        $correctAnswers[$i] = $_POST[$correctKey];
    } else {
        $submittedAnswers[$i] = ''; 
        $correctAnswers[$i] = '';
    }
}

$displayTopicMap = [
    "science" => "Science and Nature",
    "numbers" => "Numbers"
];
$quizTopicDisplay = $displayTopicMap[$quizTopicMapped] ?? $quizTopicMapped; // Fallback if topic is unexpected


$correctCount = 0;
$incorrectCount = 0;
$currentScore = 0;
$pointsPerCorrect = 3;
$pointsPerIncorrect = 2;

foreach ($submittedAnswers as $index => $userAnswer) {
    $userAnswer = trim($userAnswer);
    $expectedAnswer = trim($correctAnswers[$index]); // Already checked isset above

    if ($quizTopicMapped === "numbers") {
        $userAnswer = str_replace(',', '', $userAnswer);
        $expectedAnswer = str_replace(',', '', $expectedAnswer);


        if (empty($userAnswer) || !is_numeric($userAnswer) || (float)$userAnswer !== (float)$expectedAnswer) {
            $incorrectCount++;
            $currentScore -= $pointsPerIncorrect;
        } else {
            $correctCount++;
            $currentScore += $pointsPerCorrect;
        }
    } else {
        if (strtolower($userAnswer) === strtolower($expectedAnswer)) {
            $correctCount++;
            $currentScore += $pointsPerCorrect;
        } else {
            $incorrectCount++;
            $currentScore -= $pointsPerIncorrect;
        }
    }
}


$_SESSION['overall_game_points'] = ($_SESSION['overall_game_points'] ?? 0) + $currentScore;
$totalScore = $_SESSION['overall_game_points'];

$leaderboardFile = 'data/leaderboard.txt';
$leaderboard = []; 


if (file_exists($leaderboardFile)) {
    $lines = file($leaderboardFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $parts = explode(",", $line);
        if (count($parts) === 2) {
            $name = trim($parts[0]);
            $score = (int)trim($parts[1]);
            $leaderboard[$name] = $score;
        }
    }
}

if (!isset($leaderboard[$nickname]) || $totalScore > $leaderboard[$nickname]) {
    $leaderboard[$nickname] = $totalScore;
}


$content = "";
foreach ($leaderboard as $name => $score) {
    $content .= htmlspecialchars($name) . "," . $score . "\n";
}
file_put_contents($leaderboardFile, $content, LOCK_EX);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Quiz Result</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="body-result">
    <div class="main-container result-container">
        <h2>Quiz Result</h2>

        <p>Number of correct: <?php echo $correctCount; ?></p>
        <p>Number of incorrect: <?php echo $incorrectCount; ?></p>
        <p>Current points: <?php echo $currentScore; ?> points</p>
        <p>Overall points: <?php echo $totalScore; ?> points</p> <br> <p>New Quiz:</p>
        <div class="topic-selection">
            <form action="quiz.php" method="post">
                <input type="hidden" name="nickname" value="<?php echo htmlspecialchars($nickname); ?>">
                <input type="submit" name="topic" value="Science and Nature" class="button">
                <input type="submit" name="topic" value="Numbers" class="button">
            </form>
        </div>
        
        <div class="navigation-buttons">
            <a href="leaderboard.php" class="button">Leaderboard</a>
            <a href="index.php" class="button exit-button">Exit</a>
        </div>
    </div>
</body>
</html>


