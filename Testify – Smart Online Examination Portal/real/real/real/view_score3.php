<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Score</title>
    <style>
        .question-details {
            border: 1px solid #ccc;
            padding: 10px;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>
    <h1>Quiz Results</h1>
    <?php
    include_once 'dbConnection.php';
    ?>
    <p>Enrollment Number: <?php echo $_GET['email']; ?></p>

    <?php
    if (isset($_GET['email'])) {
        $email = $_GET['email'];
        $query = "SELECT * FROM score3 WHERE Email = '$email'";
        $result = mysqli_query($con, $query);
        while ($row = mysqli_fetch_assoc($result)) {
            ?>
            <p>Total Correct Answers: <?php echo $row['correct_answers']; ?></p>
            <p>Total Wrong Answers: <?php echo $row['wrong_answers']; ?></p>
            <p>Your Score: <?php echo $row['score']; ?></p>
            <p>Your Time: <?php echo $row['date']; ?></p>
            <?php
        }

        // Query to fetch detailed answers from the detailed_score table
        $detailed_query = "SELECT * FROM detailed_score3 WHERE email = '$email'";
        $detailed_result = mysqli_query($con, $detailed_query);
        while ($detailed_row = mysqli_fetch_assoc($detailed_result)) {
            ?>
            <div class="question-details">
                <p><strong>Question:</strong> <?php echo $detailed_row['question_text']; ?></p>
                <p><strong>Option A:</strong> <?php echo $detailed_row['option_a_text']; ?></p>
                <p><strong>Option B:</strong> <?php echo $detailed_row['option_b_text']; ?></p>
                <p><strong>Option C:</strong> <?php echo $detailed_row['option_c_text']; ?></p>
                <p><strong>Option D:</strong> <?php echo $detailed_row['option_d_text']; ?></p>
                <p><strong>Your Answer:</strong> <?php echo $detailed_row['submitted_answer_text']; ?></p>
                <p><strong>Correct Answer:</strong> <?php echo $detailed_row['correct_answer_text']; ?></p>
                <p><strong>Correct:</strong> <?php echo $detailed_row['is_correct'] ? 'Yes' : 'No'; ?></p>
            </div>
            <?php
        }
    }
    ?>
    <!-- Your other page content goes here -->
</body>

</html>
