<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$userId = $_SESSION['user_id'];
$con = mysqli_connect("localhost", "root", "", "todo");
if (!$con) {
    die("DB Connection failed");
}

$id = $_GET['id'];

/* FETCH TASK */
$stmt = $con->prepare("SELECT * FROM content WHERE cont_id = ? AND user_id = ?");
$stmt->bind_param("ii", $id, $userId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Task not found");
}

$task = $result->fetch_assoc();
$stmt->close();

/* UPDATE TASK */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $work = $_POST['work'];
    $date = $_POST['work_date'];
    $time = $_POST['work_time'];

    $stmt = $con->prepare("UPDATE content SET work = ?, work_date = ?, work_time = ? WHERE cont_id = ? AND user_id = ?");
    $stmt->bind_param("sssii", $work, $date, $time, $id, $userId);
    $stmt->execute();
    $stmt->close();

    header("Location: main.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Task - Todo App</title>
    <link rel="icon" type="image/png" href="logo.png">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&family=Roboto+Condensed:wght@700&display=swap" rel="stylesheet"> 
    <style>
        body, html { height: 100%; margin: 0; font-family: 'Inter', sans-serif; }
        
        .bg {
            width: 100%;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: -1;
            object-fit: cover;
            filter: brightness(0.4);
        }

        .edit-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
            color: white;
            max-width: 600px;
            margin: 100px auto;
        }

        h2 { font-family: 'Roboto Condensed', sans-serif; text-transform: uppercase; margin-bottom: 25px; text-align: center; }

        .form-control {
            background: rgba(255, 255, 255, 0.9);
            border: none;
            border-radius: 10px;
            padding: 12px;
        }

        label { font-weight: 600; color: rgba(255, 255, 255, 0.8); margin-top: 10px; }
        
        .btn-update { background: #4f46e5; border: none; color: white; font-weight: 600; padding: 10px 25px; border-radius: 8px; transition: 0.3s; }
        .btn-update:hover { background: #4338ca; transform: translateY(-2px); }
    </style>
</head>
<body>

<img src="lan.jpg" alt="Background" class="bg">

<div class="container">
    <div class="edit-card shadow-lg">
        <h2>Update Your Task</h2>

        <form method="post">
            <div class="form-group">
                <label>Work Description</label>
                <textarea name="work" class="form-control" rows="3" required><?php echo htmlspecialchars($task['work']); ?></textarea>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Date</label>
                    <input type="date" name="work_date" class="form-control" value="<?php echo $task['work_date']; ?>" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Time</label>
                    <input type="time" name="work_time" class="form-control" value="<?php echo $task['work_time']; ?>" required>
                </div>
            </div>

            <div class="text-center mt-4">
                <button type="submit" class="btn btn-update">Save Changes</button>
                <a href="main.php" class="btn btn-outline-light ml-2" style="border-radius: 8px; padding: 10px 25px;">Cancel</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>