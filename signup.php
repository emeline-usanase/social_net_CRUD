<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="social.css">
</head>
<body>
    
    <div class="top-btn">
        <h5>Book <br> publish</h5>
        <p><a href="">Home</a></p>
        <p><a href="">What People Say</a></p>
        <p><a href="">Our story</a></p>
        <p><a href="">Support</a></p>
    </div>
    <hr>

    <center>
    <h3>Sign up</h3>
    <br>
   <div class="form">     
    <form action="#" method="POST">
        <table><tr><td>
      <label for="">First Name</label> </td><td><label for="">Last Name</label></td></tr>
      <tr><td><input type="text" name="fname" required> <br></td><td>
     <input type="text" name="lname" required>   <br></td>
      </tr></table>
      <label for="email" id="email">Email</label><br><input type="email" name="email" id="email" required> <br>
     <br>
     <label for="">Password</label> <br><input type="password" name="password" id="" required> <br> <br>
     <input type="submit" value="Sign Up">
      <div class="or-separator">______________or________________</div>
        <button type="button" class="google-login-btn">
            <img src="https://img.icons8.com/color/48/000000/google-logo.png" alt="Google Logo"/> 
        </button><p>Login with google</p>
     </form>
   <div class="top-btn">
        <h5>Book <br> publish</h5>
        <p><a href="">Home</a></p>
        <p><a href="">What People Say</a></p>
        <p><a href="">Our story</a></p>
        <p><a href="">Support</a></p>
    </div>
</center>
  <?php
include("connection.php");
if(isset($_POST['Sign Up'])) {
    $fname=$_POST['fname'];
    $lname=$_POST['lname'];
    $email=$_POST['email'];
    $password=$_POST['password'];
    
$query="INSERT INTO users(fname,lname,email,password) VALUES ('$fname','$lname','$email','$password')";
$data= mysqli_query ($conn,$query);
if($data){
 header("location:login.php");
}else{
    echo"No";
}
}
?>
</body>
</html>
