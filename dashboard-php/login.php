<?php
session_start();

$error = "";

if($_SERVER["REQUEST_METHOD"] === "POST"){
    $username = $_POST['username'];
    $password = $_POST['password'];

    if($username === "admin" && $password === "1234"){
        $_SESSION['loggedin'] = true;
        $_SESSION['username'] = $username;
        header("Location: index.php");
        exit;
    } else {
        $error = "Invalid username or password";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Login | Onion Storage</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
body{
  margin:0;
  font-family:Poppins;
  height:100vh;
  background:linear-gradient(135deg,#1f3c88,#2b5876,#4e4376);
  display:flex;
  align-items:center;
  justify-content:center;
}
.login-box{
  background:#fff;
  padding:40px;
  width:350px;
  border-radius:20px;
  box-shadow:0 20px 50px rgba(0,0,0,.3);
  text-align:center;
}
.login-box h2{margin-bottom:20px;color:#1f3c88;}
input{
  width:100%;
  padding:12px;
  margin:10px 0;
  border-radius:10px;
  border:1px solid #ccc;
}
button{
  width:100%;
  padding:12px;
  background:linear-gradient(135deg,#36d1dc,#5b86e5);
  border:none;
  color:white;
  border-radius:10px;
  font-weight:600;
  cursor:pointer;
}
.error{color:red;margin-top:10px;}
</style>
</head>
<body>

<div class="login-box">
  <h2>🧅 Onion Storage Login</h2>
  <form method="POST">
    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Login</button>
  </form>
  <?php if($error) echo "<p class='error'>$error</p>"; ?>
</div>

</body>
</html>
