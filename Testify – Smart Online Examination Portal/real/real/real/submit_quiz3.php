<?php
session_start();
include_once 'dbConnection.php';

// Check if the start time is set in session
if (!isset($_SESSION['start_time'])) {
    header("Location: ayush.php"); // Redirect to test page if start time is not set
    exit();
}

// Calculate time remaining
$test_duration = 60 * 30; // 30 minutes
$elapsed_time = time() - $_SESSION['start_time'];
$time_remaining = max(0, $test_duration - $elapsed_time); // Ensure time remaining is not negative

// Initialize variables to count correct and wrong answers
$correct_answers = 0;
$wrong_answers = 0;
$questions = [];

// Loop through submitted answers to check correctness
foreach ($_POST as $key => $value) {
    if (strpos($key, 'answer_') !== false) { // Check if the input is an answer
        $question_id = str_replace('answer_', '', $key);
        $correct_option_key = 'correct_option_' . $question_id;
        $question_text_key = 'question_text_' . $question_id;
        $option_a_text_key = 'option_a_text_' . $question_id;
        $option_b_text_key = 'option_b_text_' . $question_id;
        $option_c_text_key = 'option_c_text_' . $question_id;
        $option_d_text_key = 'option_d_text_' . $question_id;

        $correct_option = $_POST[$correct_option_key];
        $question_text = $_POST[$question_text_key];
        $option_a_text = $_POST[$option_a_text_key];
        $option_b_text = $_POST[$option_b_text_key];
        $option_c_text = $_POST[$option_c_text_key];
        $option_d_text = $_POST[$option_d_text_key];

        $questions[$question_id] = [
            'text' => $question_text,
            'submitted_answer' => $value,
            'correct_answer' => $correct_option,
            'options' => [
                'a' => $option_a_text,
                'b' => $option_b_text,
                'c' => $option_c_text,
                'd' => $option_d_text
            ]
        ];

        if ($value == $correct_option) {
            $correct_answers++; // Increment correct answers count
        } else {
            $wrong_answers++; // Increment wrong answers count
        }
    }
}

// Calculate the score based on correct and wrong answers (if needed)
$score = $correct_answers; // For example, you might want to assign 1 point for each correct answer

// Store the scores and detailed answers in the database
if (isset($_SESSION['email'])) {
    $email = $_SESSION['email']; // Retrieve the email from the session

    // Check if the user has already submitted the test
    $check_query = "SELECT * FROM score3 WHERE email = '$email'";
    $result = mysqli_query($con, $check_query);

    if (mysqli_num_rows($result) > 0) {
        // If the user has already submitted the test, show an alert and redirect
        echo "<script>alert('You have already submitted the test.');
        window.location.href = 'account.php';
        </script>";
        exit();
    } else {
        // Insert detailed answers into the database
        foreach ($questions as $question_id => $question_data) {
            $is_correct = ($question_data['submitted_answer'] == $question_data['correct_answer']) ? 1 : 0;
            $submitted_answer_text = $question_data['options'][$question_data['submitted_answer']];
            $correct_answer_text = $question_data['options'][$question_data['correct_answer']];
            
            $sql = "INSERT INTO detailed_score3 (email, question_text, submitted_answer_text, correct_answer_text, option_a_text, option_b_text, option_c_text, option_d_text, is_correct) VALUES (
                '$email',
                '" . mysqli_real_escape_string($con, $question_data['text']) . "',
                '" . mysqli_real_escape_string($con, $submitted_answer_text) . "',
                '" . mysqli_real_escape_string($con, $correct_answer_text) . "',
                '" . mysqli_real_escape_string($con, $question_data['options']['a']) . "',
                '" . mysqli_real_escape_string($con, $question_data['options']['b']) . "',
                '" . mysqli_real_escape_string($con, $question_data['options']['c']) . "',
                '" . mysqli_real_escape_string($con, $question_data['options']['d']) . "',
                $is_correct
            )";

            mysqli_query($con, $sql);
        }

        // Store summary score in the main score table
        $sql = "INSERT INTO score3 (email, correct_answers, wrong_answers, score) VALUES ('$email', $correct_answers, $wrong_answers, $score)";

        if (mysqli_query($con, $sql)) {
            echo "<script>
                alert('Test Submitted Successfully!!');
                window.location.href = 'account.php';
            </script>";
        } else {
            echo "Error: " . $sql . "<br>" . mysqli_error($con);
        }
    }

    // Close connection
    mysqli_close($con);
} else {
    // Redirect the user to the login page if they are not logged in
    header("Location: login.php"); // Adjust the login page URL as needed
    exit();
}

// Clear session variables
unset($_SESSION['start_time']);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Review Answers</title>
</head>

<body>
    <h1>Review Your Answers:</h1>
    <?php
    // Display questions with submitted answers and correct answers
    foreach ($questions as $question_id => $question_data) {
        echo '<p><strong>Question:</strong> ' . $question_data['text'] . '</p>';
        echo '<p><strong>Your Answer:</strong> ' . $question_data['options'][$question_data['submitted_answer']] . '</p>';
        echo '<p><strong>Correct Answer:</strong> ' . $question_data['options'][$question_data['correct_answer']] . '</p>';
        echo '<p><strong>Option A:</strong> ' . $question_data['options']['a'] . '</p>';
        echo '<p><strong>Option B:</strong> ' . $question_data['options']['b'] . '</p>';
        echo '<p><strong>Option C:</strong> ' . $question_data['options']['c'] . '</p>';
        echo '<p><strong>Option D:</strong> ' . $question_data['options']['d'] . '</p><br>';
    }
    ?>
    <p>Email: <?php echo $email; ?></p>
</body>

</html>
