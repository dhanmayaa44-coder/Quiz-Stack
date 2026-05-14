<?php
include_once 'database.php';
session_start();
if (!isset($_SESSION['email'])) {
    header("location:login.php");
    exit;
}
$name = $_SESSION['name'];
$email = $_SESSION['email'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin Dashboard | Online Quiz System</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

<!-- Material Icons -->
<link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet">

<!-- DataTables -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" />

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
:root {
    --primary: #1976d2;
    --light: #f4f6f8;
    --dark: #1e293b;
    --card-radius: 14px;
    --sidebar-width: 250px;
}

body {
    font-family: "Inter", sans-serif;
    background: var(--light);
    margin: 0;
    padding: 0;
}

/* Sidebar */
.sidebar {
    width: var(--sidebar-width);
    background: var(--dark);
    min-height: 100vh;
    color: #fff;
    position: fixed;
    top: 0;
    left: 0;
    padding: 25px 15px;
}
.sidebar .brand {
    font-size: 22px;
    font-weight: 700;
    text-align: center;
    margin-bottom: 40px;
}
.sidebar a {
    color: #cbd5e1;
    padding: 12px 18px;
    display: block;
    margin-bottom: 8px;
    border-radius: 8px;
    transition: .2s;
    text-decoration: none;
    font-size: 15px;
}
.sidebar a:hover, .sidebar .active {
    background: var(--primary);
    color: #fff !important;
}

/* Main */
.main {
    margin-left: var(--sidebar-width);
    padding: 30px;
}

/* Topbar */
.topbar {
    background: white;
    border-radius: 12px;
    padding: 15px 25px;
    margin-bottom: 30px;
    box-shadow: 0 4px 20px rgba(0,0,0,.09);
    display: flex;
    justify-content: space-between;
    align-items: center;
}

/* Widgets */
.widget {
    background: white;
    padding: 25px;
    border-radius: var(--card-radius);
    box-shadow: 0 4px 16px rgba(0,0,0,.08);
    transition: 0.3s;
}
.widget:hover {
    transform: translateY(-3px);
}

/* Tables */
.table-container {
    background: white;
    padding: 25px;
    border-radius: var(--card-radius);
    box-shadow: 0 4px 16px rgba(0,0,0,.08);
}

/* Stepper */
.stepper {
    display: flex;
    justify-content: space-between;
    margin-bottom: 30px;
}
.stepper .step {
    text-align: center;
    width: 100%;
}
.stepper .circle {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #cfd8dc;
    color: #000;
    display: flex;
    justify-content: center;
    align-items: center;
    margin: auto;
    font-weight: 600;
}
.step.active .circle {
    background: var(--primary);
    color: #fff;
}
.step-title {
    margin-top: 8px;
    font-size: 14px;
}

/* Smooth page transition */
.fade-slide {
    animation: fadeSlide .5s ease;
}
@keyframes fadeSlide {
    from {opacity:0; transform: translateY(15px);}
    to {opacity:1; transform: translateY(0);}
}

/* Responsive */
@media (max-width: 768px) {
    .sidebar {
        width: 100%;
        position: relative;
    }
    .main {
        margin-left: 0;
        margin-top: 20px;
    }
}
</style>
</head>

<body>

<!-- ================= Sidebar ================ -->
<div class="sidebar">
    <div class="brand">Quiz Admin</div>

    <a href="dashboard.php?q=0" class="<?= (@$_GET['q']==0)?'active':'' ?>">
        <span class="material-icons-outlined">dashboard</span> Dashboard
    </a>

    <a href="dashboard.php?q=1" class="<?= (@$_GET['q']==1)?'active':'' ?>">
        <span class="material-icons-outlined">people</span> Users
    </a>

    <a href="dashboard.php?q=2" class="<?= (@$_GET['q']==2)?'active':'' ?>">
        <span class="material-icons-outlined">leaderboard</span> Ranking
    </a>

    <a href="dashboard.php?q=4" class="<?= (@$_GET['q']==4)?'active':'' ?>">
        <span class="material-icons-outlined">playlist_add</span> Create Quiz
    </a>

    <a href="dashboard.php?q=5" class="<?= (@$_GET['q']==5)?'active':'' ?>">
        <span class="material-icons-outlined">delete</span> Remove Quiz
    </a>

    <a href="logout1.php?q=dashboard.php">
        <span class="material-icons-outlined">logout</span> Logout
    </a>
</div>

<!-- ================= Main Content ================ -->
<div class="main fade-slide">

<!-- Topbar -->
<div class="topbar">
    <h4>Welcome, <b><?= $name ?></b> 👋</h4>
    <span class="material-icons-outlined" style="font-size:32px;color:var(--primary)">account_circle</span>
</div>


<!-- =================== HOME DASHBOARD =================== -->
<?php if(@$_GET['q']==0){ ?>

<!-- Stats Widgets -->
<div class="row g-4">

    <div class="col-lg-4">
        <div class="widget">
            <h6 class="text-muted">Total Users</h6>
            <h2>
                <?php $u = mysqli_num_rows(mysqli_query($con, "SELECT * FROM user")); echo $u; ?>
            </h2>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="widget">
            <h6 class="text-muted">Total Quizzes</h6>
            <h2>
                <?php $qz = mysqli_num_rows(mysqli_query($con, "SELECT * FROM quiz")); echo $qz; ?>
            </h2>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="widget">
            <h6 class="text-muted">Total Attempts</h6>
            <h2>
                <?php $att = mysqli_num_rows(mysqli_query($con, "SELECT * FROM history")); echo $att; ?>
            </h2>
        </div>
    </div>

</div>

<!-- Analytics Charts -->
<div class="row g-4 mt-2">
    <div class="col-lg-6">
        <div class="widget">
            <h5>System Overview</h5>
            <canvas id="overviewChart"></canvas>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="widget">
            <h5>Top 5 Scores</h5>
            <canvas id="topScoreChart"></canvas>
        </div>
    </div>
</div>

<?php
// Prepare statistics for charts
$usersCount = mysqli_num_rows(mysqli_query($con, "SELECT * FROM user"));
$quizCount = mysqli_num_rows(mysqli_query($con, "SELECT * FROM quiz"));
$tryCount  = mysqli_num_rows(mysqli_query($con, "SELECT * FROM history"));

// Top 5 scores
$lb = mysqli_query($con, "SELECT * FROM rank ORDER BY score DESC LIMIT 5");
$names = [];
$scores = [];
while($r=mysqli_fetch_array($lb)){
   $u = mysqli_fetch_array(mysqli_query($con, "SELECT name FROM user WHERE email='$r[email]'"));
   $names[] = $u['name'];
   $scores[] = $r['score'];
}
?>

<script>
// Overview chart
new Chart(document.getElementById("overviewChart"), {
    type: "doughnut",
    data: {
        labels: ["Users", "Quizzes", "Attempts"],
        datasets: [{
            data: [<?= $usersCount ?>, <?= $quizCount ?>, <?= $tryCount ?>],
            backgroundColor: ["#42a5f5", "#66bb6a", "#ef5350"]
        }]
    },
    options: {
        animation: {duration: 1500}
    }
});

// Top Score chart
new Chart(document.getElementById("topScoreChart"), {
    type: "bar",
    data: {
        labels: <?= json_encode($names) ?>,
        datasets: [{
            label: "Score",
            data: <?= json_encode($scores) ?>,
            backgroundColor: "#1976d2"
        }]
    },
    options: {
        scales: {
            y: {beginAtZero: true}
        },
        animation: {duration: 1500}
    }
});
</script>

<?php } ?>


<!-- =================== USERS (DATATABLE) =================== -->
<?php if(@$_GET['q']==1){ 
    $users = mysqli_query($con,"SELECT * FROM user"); ?>

<div class="table-container">
    <h4 class="mb-3">Users</h4>
    <table id="dataTable" class="table table-hover table-striped">
        <thead class="table-primary">
        <tr>
            <th>#</th><th>Name</th><th>College</th><th>Email</th><th>Action</th>
        </tr>
        </thead>

        <tbody>
        <?php $i=1; while($row=mysqli_fetch_array($users)){ ?>
        <tr>
            <td><?= $i++; ?></td>
            <td><?= $row['name']; ?></td>
            <td><?= $row['college']; ?></td>
            <td><?= $row['email']; ?></td>
            <td>
                <a href="update.php?demail=<?= $row['email'] ?>" 
                    onclick="return confirm('Delete this user?')" 
                    class="btn btn-danger btn-sm">
                    Delete
                </a>
            </td>
        </tr>
        <?php } ?>
        </tbody>
    </table>
</div>

<?php } ?>


<!-- =================== LEADERBOARD =================== -->
<?php if(@$_GET['q']==2){ 
    $rank = mysqli_query($con,"SELECT * FROM rank ORDER BY score DESC"); ?>

<div class="table-container">
    <h4 class="mb-3">Leaderboard</h4>

    <table id="dataTable" class="table table-hover table-striped">
        <thead class="table-primary">
            <tr><th>Rank</th><th>Name</th><th>Score</th></tr>
        </thead>

        <tbody>
        <?php $i=1; while($row=mysqli_fetch_array($rank)){
            $user=mysqli_fetch_array(mysqli_query($con,"SELECT name FROM user WHERE email='$row[email]'")); ?>
        <tr>
            <td><?= $i++; ?></td>
            <td><?= $user['name'] ?></td>
            <td><?= $row['score'] ?></td>
        </tr>
        <?php } ?>
        </tbody>
    </table>
</div>

<?php } ?>


<!-- =================== QUIZ CREATION WIZARD - STEP 1 =================== -->
<?php if(@$_GET['q']==4 && !isset($_GET['step'])){ ?>

<div class="table-container">

    <div class="stepper">
        <div class="step active"><div class="circle">1</div><div class="step-title">Quiz Details</div></div>
        <div class="step"><div class="circle">2</div><div class="step-title">Questions</div></div>
        <div class="step"><div class="circle">3</div><div class="step-title">Publish</div></div>
    </div>

    <form action="update.php?q=addquiz" method="POST" class="row g-3">

        <div class="col-md-6">
            <label>Quiz Title</label>
            <input name="name" class="form-control" required>
        </div>

        <div class="col-md-6">
            <label>Total Questions</label>
            <input name="total" type="number" min="1" class="form-control" required>
        </div>

        <div class="col-md-6">
            <label>Marks (Correct)</label>
            <input name="right" type="number" min="0" class="form-control" required>
        </div>

        <div class="col-12 mt-4">
            <button class="btn btn-primary w-100">Next</button>
        </div>
    </form>

</div>

<?php } ?>


<!-- =================== QUIZ CREATION WIZARD - STEP 2 =================== -->
<?php if(@$_GET['q']==4 && @$_GET['step']==2){
    $n = $_GET['n'];
    $eid = $_GET['eid'];
?>

<div class="table-container">

    <div class="stepper">
        <div class="step active"><div class="circle">1</div><div class="step-title">Quiz Details</div></div>
        <div class="step active"><div class="circle">2</div><div class="step-title">Questions</div></div>
        <div class="step"><div class="circle">3</div><div class="step-title">Publish</div></div>
    </div>

    <h4>Enter Questions</h4>

    <form action="update.php?q=addqns&n=<?= $n ?>&eid=<?= $eid ?>&ch=4" method="POST">

        <?php for($i=1;$i<=$n;$i++){ ?>
        <div class="widget mt-3">
            <h6>Question <?= $i ?></h6>
            <textarea name="qns<?= $i ?>" class="form-control mb-3" required></textarea>

            <div class="row g-3">
                <?php foreach(['a','b','c','d'] as $opt){ ?>
                <div class="col-md-6">
                    <input name="<?= $i.$opt ?>" class="form-control" 
                           placeholder="Option <?= strtoupper($opt) ?>" required>
                </div>
                <?php } ?>
            </div>

            <label class="mt-2">Correct Answer</label>
            <select class="form-select" name="ans<?= $i ?>" required>
                <option value="">Select</option>
                <option value="a">Option A</option>
                <option value="b">Option B</option>
                <option value="c">Option C</option>
                <option value="d">Option D</option>
            </select>
        </div>
        <?php } ?>

        <button class="btn btn-success w-100 mt-4">Publish Quiz</button>
    </form>

</div>

<?php } ?>


<!-- =================== REMOVE QUIZ PAGE =================== -->
<?php if(@$_GET['q']==5){
    $quiz=mysqli_query($con,"SELECT * FROM quiz ORDER BY date DESC"); ?>

<div class="table-container">
    <h4 class="mb-3">Remove Quiz</h4>

    <table id="dataTable" class="table table-hover table-striped">
        <thead class="table-primary">
            <tr><th>#</th><th>Title</th><th>Total</th><th>Marks</th><th>Action</th></tr>
        </thead>

        <tbody>
        <?php $i=1; while($row=mysqli_fetch_array($quiz)){ ?>
        <tr>
            <td><?= $i++; ?></td>
            <td><?= $row['title']; ?></td>
            <td><?= $row['total']; ?></td>
            <td><?= $row['sahi'] * $row['total']; ?></td>
            <td>
                <a href="update.php?q=rmquiz&eid=<?= $row['eid'] ?>" 
                    onclick="return confirm('Remove this quiz?')"
                    class="btn btn-danger btn-sm">
                    Remove
                </a>
            </td>
        </tr>
        <?php } ?>
        </tbody>
    </table>
</div>

<?php } ?>





<!-- jQuery + DataTables -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

<script>
// Initialize datatables for all tables
$(document).ready(function(){
    $('#dataTable').DataTable({
        pageLength: 8,
        lengthMenu: [5, 8, 10, 20],
        ordering: true
    });
});
</script>

</body>
</html>
