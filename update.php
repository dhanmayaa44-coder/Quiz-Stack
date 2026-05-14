<?php
include_once 'database.php';
session_start();

// Ensure user is logged in
if(!isset($_SESSION['email'])) {
    header("location:login.php");
    exit;
}

$email = $_SESSION['email'];
$key = $_SESSION['key'] ?? '';

// -------------------- DELETE USER --------------------
if(isset($_GET['demail']) && $key == 'admin') {
    $demail = mysqli_real_escape_string($con, $_GET['demail']);

    mysqli_query($con,"DELETE FROM rank WHERE email='$demail'") or die('Error deleting rank');
    mysqli_query($con,"DELETE FROM history WHERE email='$demail'") or die('Error deleting history');
    mysqli_query($con,"DELETE FROM user WHERE email='$demail'") or die('Error deleting user');

    header("location:dashboard.php?q=1");
    exit;
}

// -------------------- REMOVE QUIZ --------------------
if(isset($_GET['q']) && $_GET['q'] == 'rmquiz' && $key == 'admin') {
    $eid = mysqli_real_escape_string($con, $_GET['eid']);

    $questions = mysqli_query($con, "SELECT * FROM questions WHERE eid='$eid'") or die('Error fetching questions');

    while($row = mysqli_fetch_assoc($questions)) {
        $qid = $row['qid'];
        mysqli_query($con, "DELETE FROM options WHERE qid='$qid'") or die('Error deleting options');
        mysqli_query($con, "DELETE FROM answer WHERE qid='$qid'") or die('Error deleting answer');
    }

    mysqli_query($con, "DELETE FROM questions WHERE eid='$eid'") or die('Error deleting questions');
    mysqli_query($con, "DELETE FROM quiz WHERE eid='$eid'") or die('Error deleting quiz');
    mysqli_query($con, "DELETE FROM history WHERE eid='$eid'") or die('Error deleting quiz history');

    header("location:dashboard.php?q=5");
    exit;
}

// -------------------- ADD QUIZ --------------------
if(isset($_GET['q']) && $_GET['q'] == 'addquiz' && $key == 'admin') {
    $name = ucwords(strtolower(mysqli_real_escape_string($con, $_POST['name'])));
    $total = (int)$_POST['total'];
    $sahi = (float)$_POST['right'];
    $wrong = (float)($_POST['wrong'] ?? 0);
    $eid = uniqid();

    mysqli_query($con, "INSERT INTO quiz VALUES ('$eid', '$name', '$sahi', '$wrong', '$total', NOW())") or die('Error adding quiz');

    header("location:dashboard.php?q=4&step=2&eid=$eid&n=$total");
    exit;
}

// -------------------- ADD QUESTIONS --------------------
if(isset($_GET['q']) && $_GET['q'] == 'addqns' && $key == 'admin') {
    $n = (int)$_GET['n'];
    $eid = mysqli_real_escape_string($con, $_GET['eid']);

    for($i = 1; $i <= $n; $i++) {
        $qid = uniqid();
        $qns = mysqli_real_escape_string($con, $_POST['qns'.$i]);

        mysqli_query($con, "INSERT INTO questions VALUES ('$eid', '$qid', '$qns', 4, '$i')") or die('Error adding question');

        // Option IDs
        $oaid = uniqid();
        $obid = uniqid();
        $ocid = uniqid();
        $odid = uniqid();

        // Corrected option keys to match dashboard input names (a-d)
        $a = mysqli_real_escape_string($con, $_POST[$i.'a']);
        $b = mysqli_real_escape_string($con, $_POST[$i.'b']);
        $c = mysqli_real_escape_string($con, $_POST[$i.'c']);
        $d = mysqli_real_escape_string($con, $_POST[$i.'d']);

        mysqli_query($con, "INSERT INTO options VALUES ('$qid', '$a', '$oaid')") or die('Error61');
        mysqli_query($con, "INSERT INTO options VALUES ('$qid', '$b', '$obid')") or die('Error62');
        mysqli_query($con, "INSERT INTO options VALUES ('$qid', '$c', '$ocid')") or die('Error63');
        mysqli_query($con, "INSERT INTO options VALUES ('$qid', '$d', '$odid')") or die('Error64');

        // Correct answer mapping
        $correct = $_POST['ans'.$i];
        $ansid = match($correct) {
            'a' => $oaid,
            'b' => $obid,
            'c' => $ocid,
            'd' => $odid,
            default => $oaid,
        };

        mysqli_query($con, "INSERT INTO answer VALUES ('$qid', '$ansid')") or die('Error adding answer');
    }

    header("location:dashboard.php?q=0");
    exit;
}

// -------------------- SUBMIT QUIZ ATTEMPT --------------------
if(isset($_GET['q'], $_GET['step']) && $_GET['q'] == 'quiz' && $_GET['step'] == 2) {
    $eid = mysqli_real_escape_string($con, $_GET['eid']);
    $qid = mysqli_real_escape_string($con, $_GET['qid']);
    $selected = $_POST['ans'] ?? '';

    $res = mysqli_query($con, "SELECT ansid FROM answer WHERE qid='$qid'") or die('Error fetching answer');
    $row = mysqli_fetch_assoc($res);
    $correct_ansid = $row['ansid'];

    $quiz = mysqli_query($con, "SELECT sahi, wrong FROM quiz WHERE eid='$eid'") or die('Error fetching quiz');
    $qrow = mysqli_fetch_assoc($quiz);
    $sahi = $qrow['sahi'];
    $wrong = $qrow['wrong'];

    $score = ($selected === $correct_ansid) ? $sahi : -$wrong;

    // Save attempt
    mysqli_query($con, "INSERT INTO history (email, eid, score, date) VALUES ('$email', '$eid', '$score', NOW())") or die('Error saving attempt');

    header("location:quiz.php?q=score&eid=$eid");
    exit;
}
?>
