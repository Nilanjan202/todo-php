<?php
    session_start();

    $hi = null; 
    $con = mysqli_connect("localhost", "root", "", "todo");
    if (!$con) {
        die("Connection failed: " . mysqli_connect_error());
    }

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $email = $_POST['e1'];
        $password = $_POST['p1'];

        // 1. Corrected Query to include Name
        $stmt = $con->prepare("SELECT id, Name, Password FROM USERS WHERE Email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows == 1) {
            // 2. Corrected Bind Result (3 columns = 3 variables)
            $stmt->bind_result($id, $db_name, $hashedPassword);
            $stmt->fetch();

            if (password_verify($password, $hashedPassword)) {
                $hi = true;
                $_SESSION['user_id'] = $id;
                $_SESSION['name'] = $db_name; // Now properly set from DB
                
                // 3. Redirect before HTML output
                header("Location: main.php");
                exit(); 
            } else {
                $hi = false;
            }
        } else {
            $hi = false;
        }
        $stmt->close();
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Todo App</title>
    <link rel="icon" type="image/png" href="logo.png">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <style>
        /* Keeping your requested design */
        * { margin: 0px; padding: 0px; box-sizing: border-box; }
        body { overflow-x: hidden; }
        .container { 
            max-width: 500px; 
            padding: 40px; 
            margin-top: 100px; 
            background: rgba(0, 0, 0, 0.6); /* Semi-transparent background for readability */
            border-radius: 15px;
            position: relative; 
        }
        .bg { 
            width: 100%; 
            height: 100vh; 
            position: fixed; 
            top: 0; 
            left: 0; 
            z-index: -1; 
            object-fit: cover; 
            opacity: 0.8;
        }
        .container h1 { font-family: 'Roboto Condensed', sans-serif; color: white; margin-bottom: 20px; text-align: center; }
        .container p { font-family: 'Inter', sans-serif; color: white; text-align: center; }
        label { color: white; font-weight: 500; }
        .form-control { border-radius: 8px; border: none; }
    </style>
</head>
<body>
    <img src="lan.jpg" alt="welcome" class="bg">    
    
    <div class="container shadow-lg">
        <h1>LOGIN</h1>
        <p>New here? <a href="signup.php" class="text-warning">Create an account</a></p>
        
        <?php
            if ($hi === false) {
                echo "<div class='alert alert-danger'>Invalid email or password.</div>";
            }
        ?>

        <form action="login.php" method="POST">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="e1" class='form-control' placeholder="Enter your email" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="p1" class='form-control' placeholder="Enter password" required>
            </div>
            <button type="submit" class="btn btn-primary btn-block mt-4">Login</button>
        </form>    
    </div>
</body>
</html>