<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Quiz Form</title>
  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>

<div class="container">
  <h1>Quiz Form</h1>
  <form action  = "create_question_python.php" method = "post">
    <div class="form-group">
      <label for="question">Question:</label>
      <input type="text" class="form-control" name = "question" id="question" placeholder="Enter your question" required>
    </div>
    <div class="form-group">
      <label for="option1">Option 1:</label>
      <input type="text" class="form-control" name = "option1" id="option1" placeholder="Option 1" required>
    </div>
    <div class="form-group">
      <label for="option2">Option 2:</label>
      <input type="text" class="form-control" name = "option2" id="option2" placeholder="Option 2" required>
    </div>
    <div class="form-group">
      <label for="option3">Option 3:</label>
      <input type="text" class="form-control" name = "option3" id="option3" placeholder="Option 3" required>
    </div>
    <div class="form-group">
      <label for="option4">Option 4:</label>
      <input type="text" class="form-control" name = "option4" id="option4" placeholder="Option 4" required>
    </div>
    <div class="form-group">
    <label for="option4">Option 4:</label>
      <input type="text" class="form-control" name = "correctAnswer" id="correctAnswer" placeholder="Enter the correct answer" required>
    </div>
    <button type="submit" class="btn btn-primary">Submit</button>
  </form>
</div>

<!-- Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>
</html>
