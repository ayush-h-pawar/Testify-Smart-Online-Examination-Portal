<?php
session_start();
include_once 'dbConnection.php';

// Check if the start time is set in session
if (!isset($_SESSION['start_time'])) {
    $_SESSION['start_time'] = time();
}

// Calculate time remaining
$test_duration = 60 * 30; // 30 minutes
$elapsed_time = time() - $_SESSION['start_time'];
$time_remaining = $test_duration - $elapsed_time;
$time_remaining = max(0, $time_remaining); // Ensure time remaining is not negative

// Query to retrieve MCQs from the database
$result = mysqli_query($con, "SELECT * FROM mcq_questions1 ORDER BY RAND() LIMIT 20") or die('Error');

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Page</title>
    <?php
    // Check if the user is logged in by verifying the presence of the email in the session
    if (isset($_SESSION['email'])) {
        $email = $_SESSION['email']; // Retrieve the email from the session
    } else {
        // Redirect the user to the login page if they are not logged in
        header("Location: login.php"); // Adjust the login page URL as needed
        exit();
    }
    ?>

    <script>
        window.onload = function() {
            var countDownDate = new Date().getTime() + <?php echo $time_remaining * 1000; ?>; // Convert time remaining to milliseconds
            var x = setInterval(function() {
                var now = new Date().getTime();
                var distance = countDownDate - now;
                var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                var seconds = Math.floor((distance % (1000 * 60)) / 1000);
                document.getElementById("timer").innerHTML = hours + "h " + minutes + "m " + seconds + "s ";
                if (distance < 0) {
                    clearInterval(x);
                    document.getElementById("timer").innerHTML = "EXPIRED";
                    document.getElementById("quizForm").submit(); // Automatically submit the form when time is up
                }
            }, 1000);
        };
    </script>
</head>

<body>
    <h1>Test Page</h1>
    <p>Time remaining: <span id="timer"></span></p>
    <form method="post" action="submit_quiz1.php" id="quizForm">
        <?php
        // Loop through each MCQ and display it
        $question_number = 1; // Initialize question number counter
        while ($row = mysqli_fetch_array($result)) {
            echo '<p><strong>Question ' . $question_number . ': </strong>' . $row["question_text"] . '</p>';
            echo '<input type="hidden" name="question_text_' . $row["question_id"] . '" value="' . htmlspecialchars($row["question_text"], ENT_QUOTES, 'UTF-8') . '">'; // Hidden input for question text
            echo '<input type="hidden" name="correct_option_' . $row["question_id"] . '" value="' . $row["correct_option"] . '">'; // Hidden input for correct answer

            echo '<input type="hidden" name="option_a_text_' . $row["question_id"] . '" value="' . htmlspecialchars($row["option_a"], ENT_QUOTES, 'UTF-8') . '">';
            echo '<input type="hidden" name="option_b_text_' . $row["question_id"] . '" value="' . htmlspecialchars($row["option_b"], ENT_QUOTES, 'UTF-8') . '">';
            echo '<input type="hidden" name="option_c_text_' . $row["question_id"] . '" value="' . htmlspecialchars($row["option_c"], ENT_QUOTES, 'UTF-8') . '">';
            echo '<input type="hidden" name="option_d_text_' . $row["question_id"] . '" value="' . htmlspecialchars($row["option_d"], ENT_QUOTES, 'UTF-8') . '">';
               
            echo '<input type="radio" name="answer_' . $row["question_id"] . '" value="a"> ' . $row["option_a"] . '<br>';
            echo '<input type="radio" name="answer_' . $row["question_id"] . '" value="b"> ' . $row["option_b"] . '<br>';
            echo '<input type="radio" name="answer_' . $row["question_id"] . '" value="c"> ' . $row["option_c"] . '<br>';
            echo '<input type="radio" name="answer_' . $row["question_id"] . '" value="d"> ' . $row["option_d"] . '<br><br>';
            $question_number++; // Increment question number counter
        }
        ?>
        <input type="submit" value="Submit Quiz">
    </form>
</body>

</html>
