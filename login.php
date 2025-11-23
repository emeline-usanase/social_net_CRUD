<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title></title>
<link rel="stylesheet" href="social_s.css">
</head>
<body>

   
    <div class="navbar">
        <div class="nav-left">
            <h5>Book <br> publish</h5>
        </div>
        <div class="nav-right">
            <a href="#">Home</a>
            <a href="#">What People Say</a>
            <a href="#">Our Story</a>
            <a href="#">Support</a>
        </div>
    </div>

    
    <div class="container">
    <form action="#" method="POST">
        <div class="login-box">
            <h1>Login</h1>
            <p>Welcome back!</p>

            <div class="input-group">
                <label>Email Address</label>
                <input type="email" placeholder="Enter your email" />
            </div>

            <div class="input-group">
                <label>Password</label>
                <input type="password" placeholder="Enter your password"/>
            </div>

            <div class="options">
                <label><input type="checkbox" /> Remember Me</label>
                <a href="#">Forgot password</a>
            </div>

            <button class="login-btn">Login</button>
                <p>Are you new Please <a href="signup.php" class="social"> sign up </a> </p>
        </form>   
        </div>
    </div>
<div class="navbar">
        <div class="nav-left">
            <h5>Book <br> publish</h5>
        </div>
        <div class="nav-right">
            <a href="#">Home</a>
            <a href="#">What People Say</a>
            <a href="#">Our Story</a>
            <a href="#">Support</a>
        </div>
    </div>
    <?php
include("connection.php");
session_start();

if(isset($_POST['login-btn'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    
    $query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' AND password='$password'");
    $num = mysqli_num_rows($query);

    if($num > 0){
        $_SESSION['my_session'] = $_POST['email'];
        header("Location: insert.php");
        exit();
    } else {
        echo "Invalid username or password!";
    }
}
?>
</body>
</html>
