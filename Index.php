<?php
session_start();
$_SESSION['points']=$_SESSION['points']??0;
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Learning Game</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="body-welcome">
    <div class="main-container welcome-container">
        <h1>Welcome to the Learning Game!</h1>

        <form action="Quiz.php" method="post">
            <label for="nickname">Enter your nickname:</label><br>
            <input type="text" id="nickname" name="nickname" required><br>
        	<p>Pick Quiz</p>
	<div class="topic-selection">
    	<input type="submit" name="topic" value="Science and Nature">
    	<input type="submit" name="topic" value="Numbers">
	</div>
         
        </form>
    </div>
</body>
</html>