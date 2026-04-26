<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
	<title>Unused Medicine Donation For Ngo</title>
	<link rel="stylesheet" type="text/css" href="CSS/stindex.css">
	<link href="https://fonts.googleapis.com/css2?family=Josefin+Sans&display=swap" rel="stylesheet">

</head>
<body>

	<style type="text/css">
		.main_div{
			width:100%;
			height: 80vh;
			position: relative;
		}
		.box{
			width: 400px;
			position: absolute;
			top: 50%;
			left: 50%;
			transform: translate(-50%,-50%);
			padding: 40px;
			background: rgba(0,0,0,0.9);
			border-radius: 10px;
		}
		.box h1{
			margin-bottom: 30px;
			color: #fff;
			text-align: center;
			text-transform: capitalize;
		}

		.box .inputBox{
			position: relative;
		}

		.box .inputBox input{
			width: 100%;
			padding: 10px;
			font-size: 16px;
			color: #fff;
			letter-spacing: 1px;
			margin-bottom: 30px;
			border: none;
			border-bottom: 1px solid #fff;
			background: transparent;
			outline: none;
		}

		.box .inputBox label{
			position: absolute;
			top: 0;
			left: 0;
			letter-spacing: 1px;
			padding: 10px 0;
			font-size: 16px;
			color: #fff;
			transition:0.5s;
		}

		.box .inputBox input:focus ~ label,
		.box .inputBox input:valid ~ label{
			top: -20px;
			left:0;
			color: #03a9f4;
			font-size: 12px;
		}
		.box input[type="submit"]{
			background: transparent;
			border:none;
			outline: none;
			color: #fff;
			background:#03a9f4;
			padding: 9px 20px;
			border-radius: 5px;
			font-size: 20px;
			cursor: pointer;
		}
		.buttonholder{
			text-align: center;
			margin-top: 10px;
		}

		input[type="submit"]:hover{
			color: #fff;
			background-color:#4ec6fd;
		}

		.buttonholder a{
			color:#3333ff;
		}
		.buttonholder a:hover{
			color:#9999ff;
		}

		.error p{
			color: #FF0000;
			padding-bottom: 20px;

		}
		.active, .a1:hover {
 			border-bottom: 2px solid #bf55ec;
			color: #bf55ec;
		}


	</style>

	<?php
	include 'dbcon.php';

	$emailErr = $passErr = "";
	$email = $pass = "";


	//Login Databse:
	if (isset($_POST['submit'])) {
		$email = $_POST['email'];
		$pass = $_POST['pass'];

		$email_search = "select* from login_det where email_id = '$email' and user_type='admin'";

		$query = mysqli_query($con , $email_search);
		$email_s = mysqli_num_rows($query);

		$email_pass = mysqli_fetch_assoc($query);
		$Ad_pass = $email_pass['C_pass'];
		$Ad_email = $email_pass['email_id'];
		$Ad_name = $email_pass['f_name'];
		//$US_add = $email_pass['U_add'];
		$_SESSION['Adname']  = $Ad_name;
		//echo $US_email . $US_name;
		  
		$_SESSION['Ademail'] = $Ad_email;
		//$_SESSION['Uadd'] = $US_add;

		//Checking :
		if ($email == $Ad_email && $pass == $Ad_pass) {
			?>
			<script type="text/javascript">
				alert("Login Successful");
				location.replace("admin.php");
			</script>
			<?php
		}
		else{
			?>
			<script type="text/javascript">
				alert("Invalid Email And Password !!! Please Try Again");
			</script>
			<?php
		}
	}	
	
	?>

<header>
	<div class="main-header">
		<div class="logo">
			<img src="images/logo.png">
		</div>

		<nav id="myDIV">
				<a class="a1" href="index.php">Home</a>
				<a class="a1 active" href="Adminlog.php">Admin</a>
				<a class="a1" href="Ngolog.php">NGO</a>
				<a class="a1" href="Userlog.php">Users</a>
				<a class="a1" href="#">About</a>
			</nav>
	</div>

	<div class="main_div">
        <div class="box">
        	<h1>Admin Login Page</h1>

        	<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="POST">
        		<div class="inputBox">
        			<input type="text" name="email" value="<?php echo($email);?>" autocomplete="off" required  >
        			<label>Email</label>
        			<div>
        				<span class="error"><p><?php echo $emailErr;?></p></span>
        			</div>
            	</div>

            	<div class="inputBox">
            		<input type="password" name="pass" value="<?php echo $pass;?>" autocomplete="off" required  >
              		<label>Password</label>
              		
            	</div>

            	<div class="buttonholder">
              		<input type="Submit" name="submit" value="login">
              		
              		<br>
              		<br>
              		<br>
              
              		<a href="recover_email.php">Forgot Password?</a>
            	</div>
          	</form>
        </div>
    </div>
</header>
<script>
// Add active class to the current button (highlight it)
var header = document.getElementById("myDIV");
var an = header.getElementsByClassName("a1");
for (var i = 0; i < an.length; i++) {
  an[i].addEventListener("click", function() {
  var current = document.getElementsByClassName("active");
  current[0].className = current[0].className.replace(" active", "");
  this.className += " active";
  });
}
</script>


</body>
</html>