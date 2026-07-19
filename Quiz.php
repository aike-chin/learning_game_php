<?php
session_start();

if (isset($_POST['nickname'])) {
    $_SESSION['nickname'] = $_POST['nickname'];
    $_SESSION['current_points'] = 0;
    $_SESSION['overall_game_points'] = 0; 
}


if (!isset($_SESSION['overall_game_points'])) {
    $_SESSION['overall_game_points'] = 0;
}

$nickname = $_SESSION['nickname'] ?? null;
$topicRaw = $_POST['topic'] ?? null;


$topicMap = [
    "Science and Nature" => "science",
    "Numbers" => "numbers"
];

if (!$nickname || !isset($topicMap[$topicRaw])) {
    echo "Invalid nickname or topic.";
    exit();
}

$topic = $topicMap[$topicRaw];
$filename = "data/" . $topic . ".txt";


$questions = file($filename, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
if (count($questions) < 3) {
    echo "Not enough questions in the $topic file.";
    exit();
}


shuffle($questions);
$selected = array_slice($questions, 0, 3);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Quiz - <?php echo htmlspecialchars($topicRaw); ?></title>
</head>
<body>
    <h2><?php echo htmlspecialchars($topicRaw); ?> Quiz</h2>
    <form action="result.php" method="post">
        <?php foreach ($selected as $index => $line): ?>
            <?php list($questionText, $answer) = explode(":", $line, 2); ?>
            <p><strong>Q<?php echo $index + 1; ?>:</strong> <?php echo htmlspecialchars($questionText); ?></p>
          
            <input type="hidden" name="question<?php echo $index; ?>" value="<?php echo htmlspecialchars($questionText); ?>">
            <input type="hidden" name="correct<?php echo $index; ?>" value="<?php echo trim($answer); ?>">

            <?php if ($topic === 'science'): ?>
                <label><input type="radio" name="answer<?php echo $index; ?>" value="true" required> True</label><br>
                <label><input type="radio" name="answer<?php echo $index; ?>" value="false"> False</label><br>
            <?php else: ?>
                <input type="text" name="answer<?php echo $index; ?>" required><br>
            <?php endif; ?>
            <br>
        <?php endforeach; ?>

        <input type="hidden" name="topic" value="<?php echo $topic; ?>">
        <input type="submit" value="Submit Quiz">
    </form>
</body>
</html>
