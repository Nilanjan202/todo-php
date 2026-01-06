<?php
$hi = null;

$server = 'localhost';
$username = 'root';
$password = '';
$database = 'todo';

$con = mysqli_connect($server, $username, $password, $database);

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name  = $_POST['n1'];
    $email = $_POST['e1'];
    $phone = $_POST['phone'];
    $pass  = $_POST['p1'];

    $hashedPassword = password_hash($pass, PASSWORD_DEFAULT);

    $stmt = $con->prepare(
        "INSERT INTO USERS (Name, Email, Phone, Password) VALUES (?, ?, ?, ?)"
    );

    $stmt->bind_param("ssss", $name, $email, $phone, $hashedPassword);

    if ($stmt->execute()) {
        $hi = true;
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
    <link rel="icon" type="image/png" href="logo.png">
    <title>Signup - Todo App</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&family=Roboto+Condensed:wght@700&display=swap" rel="stylesheet"> 
    <style>
        body, html {
            height: 100%;
            margin: 0;
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
        }

        .bg {
            fixed: top;
            width: 100%;
            height: 100vh;
            position: fixed;
            z-index: -1;
            object-fit: cover;
            filter: brightness(0.5); /* Darkens background for readability */
        }

        .container-fluid {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
        }

        .signup-card {
            background: rgba(255, 255, 255, 0.1); /* Semi-transparent */
            backdrop-filter: blur(15px); /* Glass effect */
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
            max-width: 500px;
            width: 100%;
            color: white;
        }

        h1 {
            font-family: 'Roboto Condensed', sans-serif;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            font-size: 28px;
            margin-bottom: 10px;
        }

        p a {
            color: #4f46e5;
            font-weight: 600;
            text-decoration: none;
            transition: 0.3s;
        }

        p a:hover {
            color: #818cf8;
            text-decoration: underline;
        }

        label {
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 5px;
            color: rgba(255, 255, 255, 0.8);
        }

        .form-control {
            background: rgba(255, 255, 255, 0.9);
            border: none;
            border-radius: 10px;
            padding: 12px;
            height: auto;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.5);
            background: #fff;
        }

        .btn-submit {
            background: #4f46e5;
            border: none;
            padding: 12px;
            border-radius: 10px;
            font-weight: 600;
            text-transform: uppercase;
            width: 100%;
            margin-top: 20px;
            transition: 0.3s;
            color: white;
        }

        .btn-submit:hover {
            background: #4338ca;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        }
    </style>
</head>
<body>

<img src="lan.jpg" alt="Background" class="bg">

<div class="container-fluid">
    <div class="signup-card">
        <h1>GET STARTED</h1> 
        <p>Join us today! Already have an account? <a href="login.php">Login</a></p>

        <?php
        if ($hi === true) {
            echo "<div class='alert alert-success py-2'>Signup successful!</div>";
        } elseif ($hi === false) {
            echo "<div class='alert alert-danger py-2'>Error: Email might already exist.</div>";
        }
        ?>

        <form action="signup.php" method='POST'>
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="n1" class='form-control' placeholder="Enter your name" required>
            </div>

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="e1" class='form-control' placeholder="name@example.com" required>
            </div>

            <div class="form-group">
                <label>Phone Number</label>
                <input type="tel" name="phone" class='form-control' placeholder="0123456789" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="p1" class='form-control' placeholder="••••••••" required>
            </div>

            <button type="submit" class='btn btn-submit'>Create Account</button>
        </form>
    </div>
</div>
    
</body>
</html>