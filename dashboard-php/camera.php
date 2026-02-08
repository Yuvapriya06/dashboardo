<?php
session_start();
if(!isset($_SESSION['loggedin'])){
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Onion Damage Camera</title>
<style>
body{
  margin:0;
  font-family:Poppins;
  background:#000;
  display:flex;
  flex-direction:column;
  height:100vh;
}

header{
  background:#111;
  color:#fff;
  padding:15px;
  text-align:center;
  font-weight:600;
}

iframe{
  flex:1;
  width:100%;
  border:none;
}
</style>
</head>
<body>

<header>📷 Onion Damage Monitoring Camera</header>

<!-- CHANGE THIS URL TO YOUR CAMERA STREAM -->
<iframe src="http://192.168.1.100:81/stream"></iframe>

</body>
</html>
