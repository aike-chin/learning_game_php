# Learning Game (PHP)

A simple PHP-based quiz game where players enter a nickname, pick a topic, answer questions, and track their scores on a leaderboard.

## Features

- **Nickname-based sessions** — players enter a nickname before starting a quiz.
- **Two quiz topics** — Science and Nature (true/false questions) and Numbers (short-answer math questions).
- **Random question selection** — 3 random questions are pulled from the topic's question bank each round.
- **Scoring system** — +3 points for a correct answer, -2 points for an incorrect one.
- **Persistent leaderboard** — scores are saved to a text file and only updated if the new score beats the player's previous best.
- **Sortable leaderboard** — view rankings sorted by score or alphabetically by name.

## How It Works

1. `index.php` — welcome screen where the player enters a nickname and picks a topic.
2. `quiz.php` — loads 3 random questions from the selected topic and displays the quiz form.
3. `result.php` — grades the submitted answers, updates the player's score, and saves it to the leaderboard.
4. `leaderboard.php` — displays all players' scores, sortable by score or name.
5. `exit.php` — shows the player's final cumulative score and offers a restart.

## Project Structure

```
learninggame3/
├── index.php
├── quiz.php
├── result.php
├── leaderboard.php
├── exit.php
├── css/
│   └── style.css
└── data/
    ├── leaderboard.txt
    ├── numbers.txt
    └── science.txt
```

## Running Locally

This project requires a PHP server (e.g. [XAMPP](https://www.apachefriends.org/)).

1. Place the project folder inside your `htdocs` directory (e.g. `xamppfiles/htdocs/`).
2. Start Apache from the XAMPP control panel.
3. Visit `http://localhost/learninggame3/index.php` in your browser.

## Tech Stack

- PHP (sessions, file handling)
- HTML/CSS
- Plain text files used as a lightweight data store (no database required)

## Future Improvements

- Add more quiz topics and questions
- Move from text-file storage to a database (e.g. MySQL)
- Add a timer for each question
- Improve input validation and styling
