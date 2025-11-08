<?php
include 'dbConnection.php';
echo"<br>";
if($_SERVER['REQUEST_METHOD']=='POST'){
  $question = $_POST['question'];
  $option1 = $_POST['option1'];
  $option2 = $_POST['option2'];
  $option3 = $_POST['option3'];
  $option4 = $_POST['option4'];
  $correct_option = $_POST['correctAnswer'];
  $sql = "INSERT INTO mcq_questions3 (`question_text` , `option_a` , `option_b` , `option_c` , `option_d` , `correct_option`) VALUES('$question' , '$option1' , '$option2' , '$option3' , '$option4' ,'$correct_option' )";
  $result = mysqli_query($con  , $sql);
if($result){
  ?> 
  <script>
      alert("Data insertion Success!");
      </script>
  <?php
 }
 else{
  ?> 
  <script>
      alert("Data insertion UnSuccess!");
      </script>
  <?php
}
}
?>