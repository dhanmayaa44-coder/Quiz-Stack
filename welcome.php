<?php
include_once 'database.php';
session_start();

// Ensure user is logged in
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

$name = $_SESSION['name'];
$email = $_SESSION['email'];

/* -------------------------------
   HANDLE QUIZ SUBMISSION
--------------------------------*/
if(isset($_GET['q'], $_GET['step']) && $_GET['q']=="quiz" && $_GET['step']==2 && $_SERVER['REQUEST_METHOD']=="POST"){
    $eid = mysqli_real_escape_string($con, $_GET['eid']);
    $qid = mysqli_real_escape_string($con, $_GET['qid']);
    $selected = $_POST['ans'] ?? '';

    // Get correct answer
    $res = mysqli_query($con, "SELECT ansid FROM answer WHERE qid='$qid'") or die('Error fetching answer');
    $row = mysqli_fetch_assoc($res);
    $correct_ansid = $row['ansid'];

    // Get marks
    $quiz = mysqli_query($con, "SELECT sahi FROM quiz WHERE eid='$eid'") or die('Error fetching quiz');
    $qrow = mysqli_fetch_assoc($quiz);
    $sahi = (float)$qrow['sahi'];
    

    $score = 0;
    $is_correct = 0;
    if($selected == $correct_ansid){
        $score = $sahi;
        $is_correct = 1;
    } 

    // Insert or update history per question
    $check = mysqli_query($con, "SELECT * FROM history WHERE email='$email' AND eid='$eid'");
    if(mysqli_num_rows($check)){
        mysqli_query($con, "UPDATE history SET score='$score', sahi='$is_correct', date=NOW() WHERE email='$email' AND eid='$eid'");
    } else {
        mysqli_query($con, "INSERT INTO history(email, eid, score, sahi, date) VALUES('$email','$eid','$score','$is_correct',NOW())");
    }

    // Go to next question or results
    $next = (int)$_GET['n'] + 1;
    $total = (int)$_GET['t'];
    if($next <= $total){
        header("Location: welcome.php?q=quiz&step=2&eid=$eid&n=$next&t=$total");
    } else {
        // Calculate cumulative score
        $total_score = mysqli_fetch_assoc(mysqli_query($con,"SELECT SUM(score) as total_score FROM history WHERE eid='$eid' AND email='$email'"))['total_score'];
        // Update rank table
        $rank_check = mysqli_query($con,"SELECT * FROM rank WHERE email='$email'");
        if(mysqli_num_rows($rank_check)){
            mysqli_query($con,"UPDATE rank SET score=score+$total_score WHERE email='$email'");
        } else {
            mysqli_query($con,"INSERT INTO `rank` (email, score) VALUES('$email', '$total_score')");
        }
        header("Location: welcome.php?q=result&eid=$eid");
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Welcome | Online Quiz System</title>
<!-- Bootstrap & Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet">
<style>
body { font-family: "Inter", sans-serif; background: #f4f6f9; margin: 0; }
.navbar-modern { background: #1976d2; padding: 12px 20px; } .navbar-modern a { color: #fff !important; font-weight: 500; } .navbar-modern a:hover { opacity: 0.85; }
.page { padding: 30px; animation: fadeSlide .5s ease; }
@keyframes fadeSlide { from {opacity:0; transform: translateY(15px);} to {opacity:1; transform: translateY(0);} }
.card-soft { border-radius: 16px; padding: 25px; background: #fff; box-shadow: 0 6px 20px rgba(0,0,0,.08); transition: .3s; } .card-soft:hover { transform: translateY(-5px); }
.table-modern { background: #fff; border-radius: 16px; overflow: hidden; box-shadow: 0 5px 16px rgba(0,0,0,.08); } .table-modern table thead { background: #1976d2; color: #fff; }
.btn-primary { background: #1976d2 !important; border: none; } .btn-success-modern { background: #43a047 !important; color: #fff !important; } .btn-danger-modern { background: #e53935 !important; color: #fff !important; }
.quiz-box { background: #fff; padding: 30px; border-radius: 16px; box-shadow: 0 5px 20px rgba(0,0,0,.1); } 
.quiz-option { padding: 12px; background: #f1f5f9; border-radius: 8px; margin-bottom: 12px; cursor: pointer; transition: .2s; } .quiz-option:hover { background: #e8eef5; }
.result-card { background: #fff; padding: 30px; border-radius: 16px; box-shadow: 0 6px 20px rgba(0,0,0,.1); }
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-modern">
    <a class="navbar-brand text-white fw-bold" href="#">Online Quiz System</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
        <span class="material-icons-outlined text-white">menu</span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
        <ul class="navbar-nav me-auto ms-3">
            <li class="nav-item"><a class="nav-link <?=(@$_GET['q']==1?'fw-bold text-warning':'')?>" href="welcome.php?q=1"><span class="material-icons-outlined">home</span> Home</a></li>
            <li class="nav-item"><a class="nav-link <?=(@$_GET['q']==2?'fw-bold text-warning':'')?>" href="welcome.php?q=2"><span class="material-icons-outlined">history</span> History</a></li>
            <li class="nav-item"><a class="nav-link <?=(@$_GET['q']==3?'fw-bold text-warning':'')?>" href="welcome.php?q=3"><span class="material-icons-outlined">leaderboard</span> Ranking</a></li>
        </ul>
        <ul class="navbar-nav">
            <li class="nav-item"><a class="nav-link text-white" href="logout.php?q=welcome.php"><span class="material-icons-outlined">logout</span> Logout</a></li>
        </ul>
    </div>
</nav>

<div class="page">
<?php
/* ----------------------------
   HOME PAGE
-----------------------------*/
if(@$_GET['q']==1){
    $result = mysqli_query($con, "SELECT * FROM quiz ORDER BY date DESC");
    echo '<div class="table-modern p-3"><h3 class="mb-3">📘 Available Quizzes</h3><table class="table table-hover text-center align-middle"><thead><tr><th>#</th><th>Topic</th><th>Total Questions</th><th>Marks</th><th>Status</th><th>Action</th></tr></thead><tbody>';
    $count=1;
    while($row=mysqli_fetch_assoc($result)){
        $eid = $row['eid'];
        $title = $row['title'];
        $total = $row['total'];
        $marks = $row['sahi']*$total;
        $attempt = mysqli_num_rows(mysqli_query($con, "SELECT * FROM history WHERE eid='$eid' AND email='$email'"));
        echo '<tr><td>'.$count++.'</td><td><b>'.$title.'</b></td><td>'.$total.'</td><td>'.$marks.'</td><td>'.($attempt? '<span class="badge rounded-pill bg-success">Completed</span>':'<span class="badge rounded-pill bg-secondary">Not Attempted</span>').'</td><td>';
        echo '<a href="welcome.php?q=quiz&step=2&eid='.$eid.'&n=1&t='.$total.'" class="btn '.($attempt?'btn-danger-modern':'btn-success-modern').' btn-sm">'.($attempt?'Restart':'Start').'</a>';
        echo '</td></tr>';
    }
    echo '</tbody></table></div>';
}

/* ----------------------------
   QUIZ PAGE
-----------------------------*/
if(@$_GET['q']=="quiz" && $_GET['step']==2){
    $eid = mysqli_real_escape_string($con, $_GET['eid']);
    $n = (int)$_GET['n'];
    $t = (int)$_GET['t'];

    $qFetch = mysqli_query($con, "SELECT * FROM questions WHERE eid='$eid' AND sn='$n'") or die('Error fetching question');
    $row = mysqli_fetch_assoc($qFetch);

    $qid = $row['qid'];
    $qns = $row['qns'];

    echo '<div class="quiz-box mx-auto" style="max-width:700px;">
            <h4><b>Question '.$n.' of '.$t.'</b></h4>
            <hr>
            <p class="fs-5">'.$qns.'</p>
            <form action="welcome.php?q=quiz&step=2&eid='.$eid.'&n='.$n.'&t='.$t.'&qid='.$qid.'" method="POST">';

    $opts = mysqli_query($con,"SELECT * FROM options WHERE qid='$qid'");
    while($opt = mysqli_fetch_assoc($opts)){
        echo '<label class="quiz-option">
                <input type="radio" name="ans" value="'.$opt['optionid'].'"> '.$opt['option'].'
              </label>';
    }
    echo '<button class="btn btn-primary w-100 mt-3">Submit Answer</button></form></div>';
}

/* ----------------------------
   RESULT PAGE
-----------------------------*/
if(@$_GET['q']=="result"){
    $eid = mysqli_real_escape_string($con, $_GET['eid']);
    $totalQuestions = mysqli_num_rows(mysqli_query($con, "SELECT * FROM questions WHERE eid='$eid'"));
    $correct = mysqli_num_rows(mysqli_query($con, "SELECT * FROM history WHERE eid='$eid' AND email='$email' AND sahi=1"));
    $score = mysqli_fetch_assoc(mysqli_query($con,"SELECT SUM(score) as total_score FROM history WHERE eid='$eid' AND email='$email'"))['total_score'];

    echo '<div class="result-card mx-auto" style="max-width:650px;">
            <h2 class="text-center mb-3 text-primary">Quiz Result</h2>
            <hr>
            <p><b>Total Questions:</b> '.$totalQuestions.'</p>
            <p><b>Right Answers:</b> <span class="text-success">'.$correct.'</span></p
            <p><b>Your Score:</b> <span class="text-primary">'.$score.'</span></p>';

    $rank = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM rank WHERE email='$email'"));
    echo '<p><b>Overall Score:</b> '.$rank['score'].'</p></div>';
}

/* ----------------------------
   HISTORY PAGE
-----------------------------*/
if(@$_GET['q']==2){
    $result = mysqli_query($con, "SELECT eid, COUNT(*) as level, SUM(sahi) as sahi,  SUM(score) as score 
                                  FROM history WHERE email='$email' GROUP BY eid ORDER BY date DESC");
    echo '<div class="table-modern p-3"><h3 class="mb-3">🕘 Your Quiz History</h3><table class="table table-hover text-center align-middle"><thead><tr><th>#</th><th>Quiz</th><th>Solved</th><th>Right</th><th>Wrong</th><th>Score</th></tr></thead><tbody>';
    $i=1;
    while($row=mysqli_fetch_assoc($result)){
        $eid=$row['eid'];
        $title = mysqli_fetch_assoc(mysqli_query($con,"SELECT title FROM quiz WHERE eid='$eid'"))['title'];
        echo '<tr><td>'.$i++.'</td><td>'.$title.'</td><td>'.$row['level'].'</td><td>'.$row['sahi'].'</td><td><b>'.$row['score'].'</b></td></tr>';
    }
    echo '</tbody></table></div>';
}

/* ----------------------------
   LEADERBOARD
-----------------------------*/
if(@$_GET['q']==3){
    $result = mysqli_query($con,"SELECT * FROM rank ORDER BY score DESC");
    echo '<div class="table-modern p-3"><h3 class="mb-3">🏆 Leaderboard</h3><table class="table table-hover text-center align-middle"><thead><tr><th>Rank</th><th>Name</th><th>Email</th><th>Score</th></tr></thead><tbody>';
    $i=1;
    while($row=mysqli_fetch_assoc($result)){
        $emailUser=$row['email'];
        $nameUser=mysqli_fetch_assoc(mysqli_query($con,"SELECT name FROM user WHERE email='$emailUser'"))['name'];
        echo '<tr><td>'.$i++.'</td><td>'.$nameUser.'</td><td>'.$emailUser.'</td><td><b>'.$row['score'].'</b></td></tr>';
    }
    echo '</tbody></table></div>';
}
?>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
