<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>CWIT</title>
<link  rel="stylesheet" href="css/bootstrap.min.css"/>
 <link  rel="stylesheet" href="css/bootstrap-theme.min.css"/>    
 <link rel="stylesheet" href="css/main.css">
 <link  rel="stylesheet" href="css/font.css">
 <script src="js/jquery.js" type="text/javascript"></script>

  <script src="js/bootstrap.min.js"  type="text/javascript"></script>
    <link href='http://fonts.googleapis.com/css?family=Roboto:400,700,300' rel='stylesheet' type='text/css'>

<script>
$(function () {
    $(document).on( 'scroll', function(){
        console.log('scroll top : ' + $(window).scrollTop());
        if($(window).scrollTop()>=$(".logo").height())
        {
             $(".navbar").addClass("navbar-fixed-top");
        }

        if($(window).scrollTop()<$(".logo").height())
        {
             $(".navbar").removeClass("navbar-fixed-top");
        }
    });
});</script>
</head>

<body  style="background:#eee;">
<div class="header">
<div class="row">
<div class="col-lg-6">
<span class="logo">Cusrow Wadia Institute Of Technology</span></div>
<?php
 include_once 'dbConnection.php';
session_start();
$email=$_SESSION['email'];
  if(!(isset($_SESSION['email']))){
header("location:index.php");

}
else
{
$name = $_SESSION['name'];;

include_once 'dbConnection.php';
echo '<span class="pull-right top title1" ><span class="log1"><span class="glyphicon glyphicon-user" aria-hidden="true"></span>&nbsp;&nbsp;&nbsp;&nbsp;Hello,</span> <a href="account.php" class="log log1">'.$name.'</a>&nbsp;|&nbsp;<a href="logout.php?q=account.php" class="log"><span class="glyphicon glyphicon-log-out" aria-hidden="true"></span>&nbsp;Signout</button></a></span>';
}?>

</div></div>
<!-- admin start-->

<!--navigation menu-->
<nav class="navbar navbar-default title1">
  <div class="container-fluid">
    <!-- Brand and toggle get grouped for better mobile display -->
    <div class="navbar-header">
      <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1" aria-expanded="false">
        <span class="sr-only">Toggle navigation</span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
      </button>
  <!--    <a class="navbar-brand" href="dash.php?q=0"><b>CWIT</b></a>-->
    </div>
    <!-- Collect the nav links, forms, and other content for toggling -->
    <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
      <ul class="nav navbar-nav">
    
        <li <?php if(@$_GET['q']==1) echo'class="active"'; ?>><a href="dash.php?q=1">User</a></li>
        <li <?php if(@$_GET['q']==2) echo'class="active"'; ?>><a href="dash.php?q=2">Question Bank Java</a></li>
        <li <?php if(@$_GET['q']==3) echo'class="active"'; ?>><a href="dash.php?q=3">Question Bank linux</a></li>
        <li <?php if(@$_GET['q']==4) echo'class="active"'; ?>><a href="dash.php?q=4">Question Bank python</a></li>
        <li <?php if(@$_GET['q']==5) echo'class="active"'; ?>><a href="dash.php?q=5">Question Bank iom</a></li>
        <li <?php if(@$_GET['q']==10) echo'class="active"'; ?>><a href="dash.php?q=10">Rankings</a></li>
        <br>
        <li><a href="question_java.php">Add Q for  Java</a> </li>  
        <li><a href="question_python.php">Add Q for Python</a> </li> 
        <li><a href="question_linux.php">Add Q for Linux</a> </li> 
        <li><a href="question_IOM.php">Add Q for IOM</a> </li> 
        <li class="dropdown <?php if(@$_GET['q']==4 || @$_GET['q']==5) echo'active"'; ?>">
          
        </li>  <!--  <li class="pull-right"> <a href="logout.php?q=account.php"><span class="glyphicon glyphicon-log-out" aria-hidden="true"></span>&nbsp;&nbsp;&nbsp;&nbsp;Signout</a></li>  -->
        
      </ul>
          </div><!-- /.navbar-collapse -->
  </div><!-- /.container-fluid -->
</nav>
<!--navigation menu closed-->
<div class="container"><!--container start-->
<div class="row">
<div class="col-md-12">
<!--home start-->

<?php if(@$_GET['q']==9) {

$result = mysqli_query($con,"SELECT * FROM quiz ORDER BY date DESC") or die('Error');
echo  '<div class="panel"><div class="table-responsive"><table class="table table-striped title1">
<tr><td><b>S.N.</b></td><td><b>Topic</b></td><td><b>Total question</b></td><td><b>Marks</b></td><td><b>Time limit</b></td><td></td></tr>';
$c=1;
while($row = mysqli_fetch_array($result)) {
    $title = $row['title'];
    $total = $row['total'];
    $sahi = $row['sahi'];
    $time = $row['time'];
    $eid = $row['eid'];
$q12=mysqli_query($con,"SELECT score FROM history WHERE eid='$eid' AND email='$email'" )or die('Error98');
$rowcount=mysqli_num_rows($q12);    
if($rowcount == 0){
    echo '<tr><td>'.$c++.'</td><td>'.$title.'</td><td>'.$total.'</td><td>'.$sahi*$total.'</td><td>'.$time.'&nbsp;sec</td>
    <td><b><a href="account.php?q=quiz&step=2&eid='.$eid.'&n=1&t='.$total.'" class="pull-right btn sub1" style="margin:0px;background:#99cc32"><span class="glyphicon glyphicon-new-window" aria-hidden="true"></span>&nbsp;<span class="title1"><b>Start</b></span></a></b></td></tr>';
}
else
{
echo '<tr style="color:#99cc32"><td>'.$c++.'</td><td>'.$title.'&nbsp;<span title="This quiz is already solve by you" class="glyphicon glyphicon-ok" aria-hidden="true"></span></td><td>'.$total.'</td><td>'.$sahi*$total.'</td><td>'.$time.'&nbsp;min</td>
    <td><b><a href="update.php?q=quizre&step=25&eid='.$eid.'&n=1&t='.$total.'" class="pull-right btn sub1" style="margin:0px;background:red"><span class="glyphicon glyphicon-repeat" aria-hidden="true"></span>&nbsp;<span class="title1"><b>Restart</b></span></a></b></td></tr>';
}
}
$c=0;
echo '</table></div></div>';

}

//ranking start
if(@$_GET['q']== 2) 
{
            // Query to retrieve MCQs from the database
            $result = mysqli_query($con, "SELECT * FROM mcq_questions") or die('Error');
            $question_number = 1; // Initialize question number counter

            // Loop through each MCQ and display it
            while ($row = mysqli_fetch_array($result)) {
                echo '<p><strong>Question ' . $question_number . ': </strong>' . $row["question_text"] . '</p>';
                echo '<form>';
                echo '<input type="hidden" name="correct_option_' . $row["question_id"] . '" value="' . $row["correct_option"] . '">'; // Hidden input for correct answer
                 // Display correct option label
                echo '<input type="radio" name="answer_' . $row["question_id"] . '" value="a"> ' . $row["option_a"] . '<br>';
                echo '<input type="radio" name="answer_' . $row["question_id"] . '" value="b"> ' . $row["option_b"] . '<br>';
                echo '<input type="radio" name="answer_' . $row["question_id"] . '" value="c"> ' . $row["option_c"] . '<br>';
                echo '<input type="radio" name="answer_' . $row["question_id"] . '" value="d"> ' . $row["option_d"] . '<br>';
                
                echo 'Correct Answer:-'.$row["correct_option"];
                echo '</form><br>';
                $question_number++; // Increment question number counter
            }

            // Function to get the correct option label
            function getCorrectOptionLabel($row) {
                $correctOption = $row["correct_"];
                switch ($correctOption) {
                    case 'a':
                        return $row["option_a"];
                    case 'b':
                        return $row["option_b"];
                    case 'c':
                        return $row["option_c"];
                    case 'd':
                        return $row["option_d"];
                    case 'e':
                         return $row["correct_option"];
                    default:
                        return 'Unknown';
                }
            }
}            
            ?>
<?php
if(@$_GET['q']== 3) 
{
            // Query to retrieve MCQs from the database
            $result = mysqli_query($con, "SELECT * FROM mcq_questions2") or die('Error');
            $question_number = 1; // Initialize question number counter

            // Loop through each MCQ and display it
            while ($row = mysqli_fetch_array($result)) {
                echo '<p><strong>Question ' . $question_number . ': </strong>' . $row["question_text"] . '</p>';
                echo '<form>';
                echo '<input type="hidden" name="correct_option_' . $row["question_id"] . '" value="' . $row["correct_option"] . '">'; // Hidden input for correct answer
                 // Display correct option label
                echo '<input type="radio" name="answer_' . $row["question_id"] . '" value="a"> ' . $row["option_a"] . '<br>';
                echo '<input type="radio" name="answer_' . $row["question_id"] . '" value="b"> ' . $row["option_b"] . '<br>';
                echo '<input type="radio" name="answer_' . $row["question_id"] . '" value="c"> ' . $row["option_c"] . '<br>';
                echo '<input type="radio" name="answer_' . $row["question_id"] . '" value="d"> ' . $row["option_d"] . '<br>';
                echo 'Correct Answer:-'.$row["correct_option"];
                echo '</form><br>';
                $question_number++; // Increment question number counter
            }

            // Function to get the correct option label
            function getCorrectOptionLabel($row) {
                $correctOption = $row["correct_"];
                switch ($correctOption) {
                    case 'a':
                        return $row["option_a"];
                    case 'b':
                        return $row["option_b"];
                    case 'c':
                        return $row["option_c"];
                    case 'd':
                        return $row["option_d"];
                        case 'e':
                          return $row["correct_option"];
                    default:
                        return 'Unknown';
                }
            }
}            
            ?>
<?php
if(@$_GET['q']== 4) 
{
            // Query to retrieve MCQs from the database
            $result = mysqli_query($con, "SELECT * FROM mcq_questions1") or die('Error');
            $question_number = 1; // Initialize question number counter

            // Loop through each MCQ and display it
            while ($row = mysqli_fetch_array($result)) {
                echo '<p><strong>Question ' . $question_number . ': </strong>' . $row["question_text"] . '</p>';
                echo '<form>';
                echo '<input type="hidden" name="correct_option_' . $row["question_id"] . '" value="' . $row["correct_option"] . '">'; // Hidden input for correct answer
                 // Display correct option label
                echo '<input type="radio" name="answer_' . $row["question_id"] . '" value="a"> ' . $row["option_a"] . '<br>';
                echo '<input type="radio" name="answer_' . $row["question_id"] . '" value="b"> ' . $row["option_b"] . '<br>';
                echo '<input type="radio" name="answer_' . $row["question_id"] . '" value="c"> ' . $row["option_c"] . '<br>';
                echo '<input type="radio" name="answer_' . $row["question_id"] . '" value="d"> ' . $row["option_d"] . '<br>';
                echo 'Correct Answer:-'.$row["correct_option"];
                echo '</form><br>';
                $question_number++; // Increment question number counter
            }

            // Function to get the correct option label
            function getCorrectOptionLabel($row) {
                $correctOption = $row["correct_"];
                switch ($correctOption) {
                    case 'a':
                        return $row["option_a"];
                    case 'b':
                        return $row["option_b"];
                    case 'c':
                        return $row["option_c"];
                    case 'd':
                        return $row["option_d"];
                        case 'e':
                          return $row["correct_option"];
                    default:
                        return 'Unknown';
                }
            }
}            
            ?>
<?php
if(@$_GET['q']== 5) 
{
            // Query to retrieve MCQs from the database
            $result = mysqli_query($con, "SELECT * FROM mcq_questions3") or die('Error');
            $question_number = 1; // Initialize question number counter

            // Loop through each MCQ and display it
            while ($row = mysqli_fetch_array($result)) {
                echo '<p><strong>Question ' . $question_number . ': </strong>' . $row["question_text"] . '</p>';
                echo '<form>';
                echo '<input type="hidden" name="correct_option_' . $row["question_id"] . '" value="' . $row["correct_option"] . '">'; // Hidden input for correct answer
                 // Display correct option label
                echo '<input type="radio" name="answer_' . $row["question_id"] . '" value="a"> ' . $row["option_a"] . '<br>';
                echo '<input type="radio" name="answer_' . $row["question_id"] . '" value="b"> ' . $row["option_b"] . '<br>';
                echo '<input type="radio" name="answer_' . $row["question_id"] . '" value="c"> ' . $row["option_c"] . '<br>';
                echo '<input type="radio" name="answer_' . $row["question_id"] . '" value="d"> ' . $row["option_d"] . '<br>';
                echo 'Correct Answer:-'.$row["correct_option"];
                echo '</form><br>';
                $question_number++; // Increment question number counter
            }

            // Function to get the correct option label
            function getCorrectOptionLabel($row) {
                $correctOption = $row["correct_"];
                switch ($correctOption) {
                    case 'a':
                        return $row["option_a"];
                    case 'b':
                        return $row["option_b"];
                    case 'c':
                        return $row["option_c"];
                    case 'd':
                        return $row["option_d"];
                        case 'e':
                          return $row["correct_option"];
                    default:
                        return 'Unknown';
                }
            }
}            
            ?>




<!--home closed-->
<!--users start-->
<?php if(@$_GET['q']==1) {

    $result = mysqli_query($con,"SELECT * FROM user") or die('Error');
    echo  '<div class="panel"><div class="table-responsive"><table class="table table-striped title1">
    <tr><td><b>S.N.</b></td><td><b>Name</b></td><td><b>Gender</b></td><td><b>College</b></td><td><b>Enrollment Number:</b></td><td><b>Score</b></td><td></td></tr>';
    $c=1;
    while($row = mysqli_fetch_array($result)) {
        $name = $row['name'];
        $mob = $row['mob'];
        $gender = $row['gender'];
        $email = $row['email'];
        $college = $row['college'];
     //   $score = $row['score']; // Assuming 'score' is the column name for storing the score

        echo '<tr><td>'.$c++.'</td><td>'.$name.'</td><td>'.$gender.'</td><td>'.$college.'</td><td>'.$email.'</td>
        <td><a title="View Score" href="view_score.php?email='.$email.'"><b>View Score java</b></a></td>
        <td><a title="View Score" href="view_score1.php?email='.$email.'"><b>View Score python</b></a></td>
        <td><a title="View Score" href="view_score2.php?email='.$email.'"><b>View Score linux</b></a></td>
        <td><a title="View Score" href="view_score3.php?email='.$email.'"><b>View Score iom</b></a></td>
    </tr>';

    }
    $c=0;
    echo '</table></div></div>';
    
}?>

<!--user end-->
<?php
if (@$_GET['q'] == 10) {
    echo '<!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Max Values</title>
        <style>
            .container {
                width: 100%;
                margin: 0 auto;
                text-align: center;
                padding: 20px;
            }
            table {
                width: 100%;
                border-collapse: collapse;
                margin-bottom: 20px;
            }
            table, th, td {
                border: 1px solid black;
            }
            th, td {
                padding: 10px;
                text-align: center;
            }
            .btn {
                display: inline-block;
                padding: 10px 20px;
                font-size: 16px;
                cursor: pointer;
                text-align: center;
                text-decoration: none;
                outline: none;
                color: #fff;
                background-color: #4CAF50;
                border: none;
                border-radius: 15px;
                box-shadow: 0 4px #999;
            }
            .btn:hover {background-color: #3e8e41}
            .btn:active {
                background-color: #3e8e41;
                box-shadow: 0 2px #666;
                transform: translateY(2px);
            }
        </style>
    </head>
    <body>
        <div class="container">
            <table>
                <tr>
                    <td><a class="btn" href="resul.php"><b>Java</b></a></td>
                    <td><a class="btn" href="resul1.php"><b>Python</b></a></td>
                    <td><a class="btn" href="resul2.php"><b>Linux</b></a></td>
                    <td><a class="btn" href="resul3.php"><b>IOM</b></a></td>
                </tr>
            </table>
        </div>
    </body>
    </html>';
}
?>





<!--add quiz start-->
<?php
if(@$_GET['q']==8 && !(@$_GET['step']) ) {
echo ' 
<div class="row">
<span class="title1" style="margin-left:40%;font-size:30px;"><b>Enter Quiz Details</b></span><br /><br />
 <div class="col-md-3"></div><div class="col-md-6">   <form class="form-horizontal title1" name="form" action="update.php?q=addquiz"  method="POST">
<fieldset>


<!-- Text input-->
<div class="form-group">
  <label class="col-md-12 control-label" for="name"></label>  
  <div class="col-md-12">
  <input id="name" name="name" placeholder="Enter Quiz title" class="form-control input-md" type="text">
    
  </div>
</div>



<!-- Text input-->
<div class="form-group">
  <label class="col-md-12 control-label" for="total"></label>  
  <div class="col-md-12">
  <input id="total" name="total" placeholder="Enter total number of questions" class="form-control input-md" type="number">
    
  </div>
</div>

<!-- Text input-->
<div class="form-group">
  <label class="col-md-12 control-label" for="right"></label>  
  <div class="col-md-12">
  <input id="right" name="right" placeholder="Enter marks on right answer" class="form-control input-md" min="0" type="number">
    
  </div>
</div>

<!-- Text input-->
<div class="form-group">
  <label class="col-md-12 control-label" for="wrong"></label>  
  <div class="col-md-12">
  <input id="wrong" name="wrong" placeholder="Enter minus marks on wrong answer without sign" class="form-control input-md" min="0" type="number">
    
  </div>
</div>

<!-- Text input-->
<div class="form-group">
  <label class="col-md-12 control-label" for="time"></label>  
  <div class="col-md-12">
  <input id="time" name="time" placeholder="Enter time limit for test in Seconds" class="form-control input-md" sec="1" type="number">
    
  </div>
</div>

<!-- Text input-->
<div class="form-group">
  <label class="col-md-12 control-label" for="tag"></label>  
  <div class="col-md-12">
  <input id="tag" name="tag" placeholder="Enter #tag which is used for searching" class="form-control input-md" type="text">
    
  </div>
</div>


<!-- Text input-->
<div class="form-group">
  <label class="col-md-12 control-label" for="desc"></label>  
  <div class="col-md-12">
  <textarea rows="8" cols="8" name="desc" class="form-control" placeholder="Write description here..."></textarea>  
  </div>
</div>


<div class="form-group">
  <label class="col-md-12 control-label" for=""></label>
  <div class="col-md-12"> 
    <input  type="submit" style="margin-left:45%" class="btn btn-primary" value="Submit" class="btn btn-primary"/>
  </div>
</div>

</fieldset>
</form></div>';



}
?>
<!--add quiz end-->

<!--add quiz step2 start-->
<?php
if(@$_GET['q']==8 && (@$_GET['step'])==2 ) {
echo ' 
<div class="row">
<span class="title1" style="margin-left:40%;font-size:30px;"><b>Enter Question Details</b></span><br /><br />
 <div class="col-md-3"></div><div class="col-md-6"><form class="form-horizontal title1" name="form" action="update.php?q=addqns&n='.@$_GET['n'].'&eid='.@$_GET['eid'].'&ch=4 "  method="POST">
<fieldset>
';
 
 for($i=1;$i<=@$_GET['n'];$i++)
 {
echo '<b>Question number&nbsp;'.$i.'&nbsp;:</><br /><!-- Text input-->
<div class="form-group">
  <label class="col-md-12 control-label" for="qns'.$i.' "></label>  
  <div class="col-md-12">
  <textarea rows="3" cols="5" name="qns'.$i.'" class="form-control" placeholder="Write question number '.$i.' here..."></textarea>  
  </div>
</div>
<!-- Text input-->
<div class="form-group">
  <label class="col-md-12 control-label" for="'.$i.'1"></label>  
  <div class="col-md-12">
  <input id="'.$i.'1" name="'.$i.'1" placeholder="Enter option a" class="form-control input-md" type="text">
    
  </div>
</div>
<!-- Text input-->
<div class="form-group">
  <label class="col-md-12 control-label" for="'.$i.'2"></label>  
  <div class="col-md-12">
  <input id="'.$i.'2" name="'.$i.'2" placeholder="Enter option b" class="form-control input-md" type="text">
    
  </div>
</div>
<!-- Text input-->
<div class="form-group">
  <label class="col-md-12 control-label" for="'.$i.'3"></label>  
  <div class="col-md-12">
  <input id="'.$i.'3" name="'.$i.'3" placeholder="Enter option c" class="form-control input-md" type="text">
    
  </div>
</div>
<!-- Text input-->
<div class="form-group">
  <label class="col-md-12 control-label" for="'.$i.'4"></label>  
  <div class="col-md-12">
  <input id="'.$i.'4" name="'.$i.'4" placeholder="Enter option d" class="form-control input-md" type="text">
    
  </div>
</div>
<br />
<b>Correct answer</b>:<br />
<select id="ans'.$i.'" name="ans'.$i.'" placeholder="Choose correct answer " class="form-control input-md" >
   <option value="a">Select answer for question '.$i.'</option>
  <option value="a">option a</option>
  <option value="b">option b</option>
  <option value="c">option c</option>
  <option value="d">option d</option> </select><br /><br />'; 
 }
    
echo '<div class="form-group">
  <label class="col-md-12 control-label" for=""></label>
  <div class="col-md-12"> 
    <input  type="submit" style="margin-left:45%" class="btn btn-primary" value="Submit" class="btn btn-primary"/>
  </div>
</div>

</fieldset>
</form></div>';



}
?><!--add quiz step 2 end-->

<!--remove quiz-->
<?php if(@$_GET['q']==8) {

$result = mysqli_query($con,"SELECT * FROM quiz ORDER BY date DESC") or die('Error');
echo  '<div class="panel"><div class="table-responsive"><table class="table table-striped title1">
<tr><td><b>S.N.</b></td><td><b>Topic</b></td><td><b>Total question</b></td><td><b>Marks</b></td><td><b>Time limit</b></td><td></td></tr>';
$c=1;
while($row = mysqli_fetch_array($result)) {
    $title = $row['title'];
    $total = $row['total'];
    $sahi = $row['sahi'];
    $time = $row['time'];
    $eid = $row['eid'];
    echo '<tr><td>'.$c++.'</td><td>'.$title.'</td><td>'.$total.'</td><td>'.$sahi*$total.'</td><td>'.$time.'&nbsp;sec</td>
    <td><b><a href="update.php?q=rmquiz&eid='.$eid.'" class="pull-right btn sub1" style="margin:0px;background:red"><span class="glyphicon glyphicon-trash" aria-hidden="true"></span>&nbsp;<span class="title1"><b>Remove</b></span></a></b></td></tr>';
}
$c=0;
echo '</table></div></div>';

}
?>
<!-- Add this section within your HTML structure where you want to display the MCQs -->


        </div>
    </div>
</div>

          <!--  ?> -->
        </div>
    </div>
</div>

        </div>
    </div>
</div>


</div><!--container closed-->
</div></div>
</body>
</html>