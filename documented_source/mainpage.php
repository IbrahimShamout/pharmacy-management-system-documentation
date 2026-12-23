<?php /**
 * @file mainpage.php
 * @brief Admin login page
 *
 * Shows the admin login form and authenticates the administrator. The 'Pharmacist Login' button redirects to mainpage1.php.
 *
 * @param Input  POST: uname, pwd, submit, psubmit.
 * @return Redirect to adminmainpage.php on success; redirect to mainpage1.php on psubmit; message 'Invalid username or password!' on failure. Sets $_SESSION['user'] to the admin username.
 * @par Data used
 * Table admin (a_username, a_password).
 * @par Errors
 * Empty fields: no action. Wrong credentials: message shown.
 * @par Access
 * Public
 */ ?><!DOCTYPE html>
<html>

<link rel="stylesheet" type="text/css" href="login1.css">
<head>
<div class="header">
  <h1>PHARMACIA</h1>
 <p style="margin-top:-20px;line-height:1;font-size:30px;">Pharmacy Management System</p>
</div>
<title>
Pharmacia 
</title>
</head>

<body>

	<br><br><br><br>
	<div class="container">
		<form method="post" action="">
			<div id="div_login">
				<h1>Admin Login</h1>
				<center>
				<div>
					<input type="text" class="textbox" id="uname" name="uname" placeholder="Username" />
				</div>
				<div>
					<input type="password" class="textbox" id="pwd" name="pwd" placeholder="Password"/>
				</div>
				<div>
				
				<input type="submit" value="Submit" name="submit" id="submit" />
				<input type="submit" value="Click here for Pharmacist Login" name="psubmit" id="submit" />
				
	<?php
				
		include "config.php";

		if(isset($_POST['submit'])){

				$uname = mysqli_real_escape_string($conn,$_POST['uname']);
				$password = mysqli_real_escape_string($conn,$_POST['pwd']);

			if ($uname != "" && $password != ""){
		
					$sql="SELECT * FROM admin WHERE a_username='$uname' AND a_password='$password'";
					$result = $conn->query($sql);
					$row = $result->fetch_row();
					if(!$row) {
						echo "<p style='color:red;'>Invalid username or password!</p>";
					}
					else {
						session_start();
						$_SESSION['user']=$uname;
						header('location:adminmainpage.php');
					}
				}
			}
				
		if(isset($_POST['psubmit']))
		{
			header("location:mainpage1.php");
		}
	?>
			
				</div>
				</center>
			</div>
		</form>
	</div>

	<div class=footer>
	<br>
	Powered by VE Technologies. 
	<br><br>
	</div>
	
</body>

</html>