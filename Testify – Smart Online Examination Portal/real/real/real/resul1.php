<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Score</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid black;
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
        #chart-container {
            width: 80%;
            margin: auto;
            display: none; /* Initially hidden */
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <h1>Quiz Results</h1>

    <!-- Form for date selection -->
    <form method="POST" action="">
        <label for="date">Select Date:</label>
        <input type="date" id="date" name="date">
        <input type="submit" value="View Results">
    </form>

    <h1>Python Result</h1>
    <table>
        <thead>
            <tr>
                <th>Enrollment Number</th>
                <th>Date</th>
                <th>Score</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php
                include_once 'dbConnection.php';

                $totalStudents = 80; // Total number of students
                $studentsTakenExam = 0; // Counter for students who have taken the exam

                $scores = [];
                $dates = [];
                $emails = [];

                if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['date'])) {
                    $selectedDate = $_POST['date'];
                    $startDate = $selectedDate . " 00:00:00";
                    $endDate = $selectedDate . " 23:59:59";

                    // Use prepared statements to prevent SQL injection
                    $stmt = $con->prepare("SELECT * FROM score1 WHERE date BETWEEN ? AND ? ORDER BY score DESC");
                    $stmt->bind_param("ss", $startDate, $endDate);
                    $stmt->execute();
                    $result = $stmt->get_result();

                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            $studentsTakenExam++; // Increment the counter
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['date']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['score']) . "</td>";

                            // Determine pass/fail status
                            $status = ($score >= 60) ? 'Pass' : 'Fail';
                            echo "<td>" . $status . "</td>";

                            echo "</tr>";

                            // Collect data for the chart
                            $emails[] = $row['email'];
                            $dates[] = $row['date'];
                            $scores[] = $row['score'];
                        }
                    } else {
                        echo "<tr><td colspan='4'>No results found for the selected date.</td></tr>";
                    }
                    
                    $stmt->close();
                } else {
                    $query = "SELECT * FROM score1 ORDER BY score DESC";
                    $result = mysqli_query($con, $query);

                    if ($result->num_rows > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            $studentsTakenExam++; // Increment the counter
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['date']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['score']) . "</td>";

                            // Determine pass/fail status
                            $status = ($score >= 60) ? 'Pass' : 'Fail';
                            echo "<td>" . $status . "</td>";

                            echo "</tr>";

                            // Collect data for the chart
                            $emails[] = $row['email'];
                            $dates[] = $row['date'];
                            $scores[] = $row['score'];
                        }
                    } else {
                        echo "<tr><td colspan='4'>No results found.</td></tr>";
                    }
                }

                // Calculate the number of students left to take the exam
                $studentsLeft = $totalStudents - $studentsTakenExam;

                $con->close();
            ?>
        </tbody>
    </table>

    <!-- Display the number of students left to take the exam -->
    <p>Students left to take the exam: <?php echo $studentsLeft; ?></p>

    <button id="showGraphBtn">Show Graph</button>

    <div id="chart-container">
        <canvas id="scoreChart"></canvas>
    </div>

    <script>
