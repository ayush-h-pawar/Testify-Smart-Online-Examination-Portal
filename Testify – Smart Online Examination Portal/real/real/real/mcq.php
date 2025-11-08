<?php
// Database connection parameters
$servername = "localhost";
$username = "your_username";
$password = "your_password";
$database = "your_database";

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Query to retrieve questions from the database
$sql = "SELECT * FROM java_mcq";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // Output data of each row
    while($row = $result->fetch_assoc()) {
        echo "<p><strong>Question: </strong>" . $row["question_text"] . "</p>";
        echo "<form>";
        echo "<input type='radio' name='answer_" . $row["question_id"] . "' value='a'> " . $row["option_a"] . "<br>";
        echo "<input type='radio' name='answer_" . $row["question_id"] . "' value='b'> " . $row["option_b"] . "<br>";
        echo "<input type='radio' name='answer_" . $row["question_id"] . "' value='c'> " . $row["option_c"] . "<br>";
        echo "<input type='radio' name='answer_" . $row["question_id"] . "' value='d'> " . $row["option_d"] . "<br>";
        echo "</form><br>";
    }
} else {
    echo "No questions found.";
}
$conn->close();
?>
