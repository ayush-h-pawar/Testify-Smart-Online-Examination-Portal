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

    <h1>Java Result</h1>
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
                $statuses = [];

                function getStatus($score) {
                    return $score >= 8 ? 'Pass' : 'Fail';
                }

                if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['date'])) {
                    $selectedDate = $_POST['date'];
                    $startDate = $selectedDate . " 00:00:00";
                    $endDate = $selectedDate . " 23:59:59";

                    // Use prepared statements to prevent SQL injection
                    $stmt = $con->prepare("SELECT * FROM score WHERE date BETWEEN ? AND ? ORDER BY score DESC");
                    $stmt->bind_param("ss", $startDate, $endDate);
                    $stmt->execute();
                    $result = $stmt->get_result();

                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            $studentsTakenExam++;
                            $status = getStatus($row['score']);
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['date']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['score']) . "</td>";
                            echo "<td>" . htmlspecialchars($status) . "</td>";
                            echo "</tr>";

                            // Collect data for the chart
                            $emails[] = $row['email'];
                            $dates[] = $row['date'];
                            $scores[] = $row['score'];
                            $statuses[] = $status;
                        }
                    } else {
                        echo "<tr><td colspan='4'>No results found for the selected date.</td></tr>";
                    }
                    
                    $stmt->close();
                } else {
                    $query = "SELECT * FROM score ORDER BY score DESC";
                    $result = mysqli_query($con, $query);

                    if ($result->num_rows > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            $studentsTakenExam++;
                            $status = getStatus($row['score']);
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['date']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['score']) . "</td>";
                            echo "<td>" . htmlspecialchars($status) . "</td>";
                            echo "</tr>";

                            // Collect data for the chart
                            $emails[] = $row['email'];
                            $dates[] = $row['date'];
                            $scores[] = $row['score'];
                            $statuses[] = $status;
                        }
                    } else {
                        echo "<tr><td colspan='4'>No results found.</td></tr>";
                    }
                }

                $studentsLeft = $totalStudents - $studentsTakenExam;

                $con->close();
            ?>
        </tbody>
    </table>

    <p>Total students: <?php echo $totalStudents; ?></p>
    <p>Students taken exam: <?php echo $studentsTakenExam; ?></p>
    <p>Students left to take the exam: <?php echo $studentsLeft; ?></p>

    <button id="showGraphBtn">Show Graph</button>

    <div id="chart-container">
        <canvas id="scoreChart"></canvas>
    </div>

    <script>
        document.getElementById('showGraphBtn').addEventListener('click', function() {
            var chartContainer = document.getElementById('chart-container');
            if (chartContainer.style.display === 'none' || chartContainer.style.display === '') {
                chartContainer.style.display = 'block';
                this.textContent = 'Hide Graph';
                drawChart();
            } else {
                chartContainer.style.display = 'none';
                this.textContent = 'Show Graph';
            }
        });

        function drawChart() {
            var ctx = document.getElementById('scoreChart').getContext('2d');
            var scoreChart = new Chart(ctx, {
                type: 'bar', // You can change the chart type to 'line', 'pie', etc.
                data: {
                    labels: <?php echo json_encode($emails); ?>, // X-axis labels
                    datasets: [{
                        label: 'Scores',
                        data: <?php echo json_encode($scores); ?>, // Data for the chart
                        backgroundColor: 'rgba(75, 192, 192, 0.2)',
                        borderColor: 'rgba(75, 192, 192, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        }
    </script>
</body>
</html>
