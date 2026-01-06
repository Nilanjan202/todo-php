<?php
session_start();

/* SESSION CHECK */
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$userId = $_SESSION['user_id'];
$name = $_SESSION['name'] ?? 'User';

/* DB CONNECTION */
$con = mysqli_connect("localhost", "root", "", "todo");
if (!$con) {
    die("DB Connection failed");
}

/* INSERT TASK */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['work'])) {

    $work = $_POST['work'];
    $date = $_POST['work_date'];
    $time = $_POST['work_time'];

    $stmt = $con->prepare("INSERT INTO content (user_id, work, work_date, work_time) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $userId, $work, $date, $time);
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
    <title>My Tasks - Todo App</title>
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

        .main-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
            color: white;
            margin-top: 50px;
            margin-bottom: 50px;
        }

        h3, h4 { font-family: 'Roboto Condensed', sans-serif; text-transform: uppercase; }
        
        /* Table Styling */
        .table { background: rgba(0, 0, 0, 0.3); color: white; border-radius: 15px; overflow: hidden; }
        .table thead { background: rgba(79, 70, 229, 0.6); }
        .table-bordered td, .table-bordered th { border: 1px solid rgba(255,255,255,0.1); }

        .form-control {
            background: rgba(255, 255, 255, 0.9);
            border: none;
            border-radius: 8px;
        }

        label { font-weight: 600; color: rgba(255, 255, 255, 0.8); }
    </style>
</head>
<body>

<img src="lan.jpg" alt="Background" class="bg">

<div class="container">
    <div class="main-card shadow-lg">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3>Welcome, <?php echo htmlspecialchars($name); ?></h3>
            <a href="logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
        </div>

        <form method="post" class="mb-5 p-3" style="background: rgba(255,255,255,0.05); border-radius: 15px;">
            <h4 class="mb-3">Add New Task</h4>
            <div class="form-group">
                <label>What needs to be done?</label>
                <textarea name="work" class="form-control" rows="2" placeholder="Describe your task..." required></textarea>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Date</label>
                    <input type="date" name="work_date" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Time</label>
                    <input type="time" name="work_time" class="form-control" required>
                </div>
            </div>
            <button class="btn btn-primary btn-block font-weight-bold">ADD TO LIST</button>
        </form>

        <h4 class="mb-3">Your Schedule</h4>
        <div class="table-responsive">
            <table class="table table-bordered text-center">
                <thead>
                    <tr>
                        <th>Task</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $stmt = $con->prepare("SELECT cont_id, work, work_date, work_time FROM content WHERE user_id = ? ORDER BY cont_id DESC");
                    $stmt->bind_param("i", $userId);
                    $stmt->execute();
                    $result = $stmt->get_result();

                    if ($result->num_rows == 0) {
                        echo "<tr><td colspan='4'>No tasks found. Start by adding one!</td></tr>";
                    } else {
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>
                                    <td class='text-left'>" . htmlspecialchars($row['work']) . "</td>
                                    <td>{$row['work_date']}</td>
                                    <td>{$row['work_time']}</td>
                                    <td>
                                        <div class='btn-group'>
                                            <a href='edit.php?id={$row['cont_id']}' class='btn btn-warning btn-sm'>Edit</a>
                                            <a href='delete.php?id={$row['cont_id']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                                        </div>
                                    </td>
                                  </tr>";
                        }
                    }
                    $stmt->close();
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>