<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
	<title>Unused Medicine Donation For Ngo</title>
	<link rel="stylesheet" type="text/css" href="CSS/stindex.css">
	<link href="https://fonts.googleapis.com/css2?family=Josefin+Sans&display=swap" rel="stylesheet">

	<style type="text/css">
		.form-box{
			width:400px;
			height: 500px;
			position: relative;
			margin:2% auto;
			background:#fff;
			border-style:solid;
			padding: 10px;
			overflow: hidden;
		}
		
		.button-box{
			width: 200px;
			margin: 40px auto;
			position: relative;
			box-shadow: 0 0 20px 10px #e6ffff;
			border-radius: 100px;
			text-align: center;
		}
		.toggle-btn{
			padding: 15px 22px;
			cursor: pointer;
			background: transparent;
			border:0;
			outline: none;
			position: relative;
			font-size: 15px;
			font-weight: bold;

		}
		#btn{
			top :0;
			left: 0;
			position: absolute;
			width: 110px;
			height: 100%;
			background: linear-gradient(to left,#a445b2,#66ffff );
			border-radius:30px;

		}

		.input-field{
			top: 150px;
			position: absolute;
			width: 280px;
			transition: .5s;
		}

		.input-field .inputBox{
			position: relative;
		}
		.input-field .inputBox input{
			width: 90%;
			padding: 5px;
			font-size: 18px;
			color: black;
			letter-spacing: 1px;
			margin-bottom: 27px;
			border: none;
			border-bottom: 1px solid black;
			background: transparent;
			outline: none;
		}
		.input-field .inputBox label{
			position: absolute;
			top: 0;
			left: 0;
			letter-spacing: 1px;
			padding: 10px 0;
			font-size: 16px;
			color: black;
			transition:0.5s;
		}
		.input-field .inputBox input:focus ~ label,
		.input-field .inputBox input:valid ~ label{
			top: -20px;
			left:0;
			color:#e600e6 ;
			font-size: 13px;
		}

		.submit-btn{
			width: 85%;
			padding: 10px 30px;
			cursor: pointer;
			display: block;
			margin:auto;
			background: linear-gradient(to left,#a445b2,#66ffff );
			border:0;
			outline: none;
			font-size: 18px;
			border-radius: 30px;
		}
		button[type="submit"]:hover{
			color: #fff;
			background: linear-gradient(to right,#a445b2,#66ffff );
		}
		.linking {
			text-align: center;
			margin-top: 10px;
		}
		.linking a:hover{
			color: #1a75ff;

		}
		#Login{
			left: 50px;
		}
		#Register{
			left: 450px;
		}

		.error p{
			color: #FF0000;
			font-weight: bold;
			margin-bottom: 8%;
		}
		.active, .a1:hover {
 			border-bottom: 2px solid #bf55ec;
			color: #bf55ec;
		}
	</style>


	<?php

	include 'dbcon.php';

	$emailsErr = $CpassErr =  $emailErr = $passErr = "";
	$name1 = $emails = $Cpass = $Rpass = $email = $pass = "";
	function test_input($data){
		$data = trim($data);
		$data = stripslashes($data);
		$data = htmlspecialchars($data);
		return $data;
	}

//Registration-->Rsubmit

	if(isset($_POST['Rsubmit'])){		

		$name1 = $_POST["name1"];
		$emails = $_POST["emails"];
		$Cpass = $_POST["Cpass"];

		$emails1 = "select * from login_det where email_id='$emails'";
		$query1 = mysqli_query($con , $emails1);
		$emails_Count = mysqli_num_rows($query1);
		if ($emails_Count > 0) {
			$emailsErr = "Email Already Exists!";
			?>
			<script>
				alert("Email Already Exists! Please Try Again..")
			</script>

			<?php
		}
		else{
			//Email verification:
			if ($_SERVER["REQUEST_METHOD"] == "POST") {
		
				if (empty($_POST["emails"])) {
					$emailErr = "";
				}
				else{
					$email = test_input($_POST["emails"]);
					//checking email format
					if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
						$emailsErr = "Invalid email formate !";
						?>
						<script type="text/javascript">
							alert("Invalid email formate !");
						</script>
						<?php
					}
					else{
						//insert code.....
						$sql1 = "INSERT INTO login_det (f_name, User_type,mobile_num, email_id, C_pass,U_add) VALUES ('$name1','NGO','--','$emails','$Cpass','--')";
						$insert = mysqli_query($con,$sql1);
						if ($insert) {
							?>
							<script type="text/javascript">
								alert("Record Inserted Successfully.")
							</script>
							<?php
						}
						else{
							?>
							<script type="text/javascript">
								alert("Record Not Inserted! Please Try Again..")
							</script>
							<?php
						}
					}
				}
			}
		}
	}

	//Login Databse:
	if (isset($_POST['Lsubmit'])) {
		$email = $_POST['email'];
		$pass = $_POST['pass'];

		$email_search = "select* from login_det where email_id = '$email' and User_type = 'NGO'";

		$query = mysqli_query($con , $email_search);
		$email_s = mysqli_num_rows($query);

		$email_pass = mysqli_fetch_assoc($query);
		if($email_pass){
			$US_pass = $email_pass['C_pass'];
			$US_email = $email_pass['email_id'];
			$US_name = $email_pass['f_name'];
			//$US_add = $email_pass['U_add'];
			$_SESSION['Ngname1']  = $US_name;
			//echo $US_email . $US_name;
			  
			$_SESSION['Ngemail'] = $US_email;
			//$_SESSION['Uadd'] = $US_add;

			//Checking :
			if ($email == $US_email && $pass == $US_pass) {
				?>
				<script type="text/javascript">
					alert("Login Successful");
					location.replace("NgoPage.php");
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
		else {
  		echo "<script>alert('Invalid email or user not found.');</script>";
		}	
	}	
	
	
	
	?>
</head>
<body>
<header>
	<div class="main-header">
		<div class="logo">
			<img src="images/logo.png">
		</div>

		<nav id="myDIV">
				<a class="a1" href="index.php">Home</a>
				<a class="a1" href="Adminlog.php">Admin</a>
				<a class="a1 active" href="Ngolog.php">NGO</a>
				<a class="a1" href="Userlog.php">Users</a>
				<a class="a1" href="#">About</a>
			</nav>
	</div>

	<div class="form-box">
		<div class="button-box">
			<div id="btn"></div>
			<button type="button" class="toggle-btn" onclick="login()">Log In</button>
			<button type="button" class="toggle-btn" onclick="register()">Register</button>
		</div>
		
		<!-- Login Page-->

		<form id="Login" class="input-field" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="POST">
			
			<div class="inputBox">
				<input type="text" name="email" value="<?php echo($email);?>" autocomplete="off" required  >
   				<label>Email</label>
        
  					<span class="error"><p><?php echo $emailErr;?></p></span>
        		
            </div>

            <div class="inputBox">
           		<input type="password" name="pass" value="<?php echo $pass;?>" autocomplete="off" required  >
           		<label>Password</label>
          		
              		<span class="error"><?php echo $passErr;?></span>
              	
            </div>

            <button type="submit" name="Lsubmit" class="submit-btn">Login</button>
              	<br>
           		<br>
              	<br>
              	<div class="linking">
              		<a href="recover_email.php">Forgot Password?</a>
					<br>
              		<br>
              		<br>
              		<p style="color:#a445b2;" onclick="register()"> Don't have an Account? &nbsp<a href="#">Register</a></p>
              	</div>
        </form>

        <!-- Register page-->

        <form onsubmit="return myfun()" id="Register" class="input-field" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="POST">

          		<div class="inputBox">
        			<input type="text" id="N_name" name="name1" autocomplete="off" required  >
        			<label>Ngo Name</label>
            	</div>
            	<div>
        				<span id="error" class="error"><p></span>
        			</div>
            	<div class="inputBox">
        			<input type="text" id="Nemail" name="emails" value="<?php echo($emails);?>" autocomplete="off" required  >
        			<label>Email</label>
        			<div>
        				<span class="error"><p><?php echo $emailsErr;?></p></span>
        			</div>
            	</div>
            	<div class="inputBox">
        			<input type="password" id="Npass" name="Cpass" value="<?php echo($Cpass);?>" autocomplete="off" required  >
        			<label>Create Password</label>
            	</div>
            	<button type="submit" name="Rsubmit" class="submit-btn">Register</button>
              		
              		<br>
              		<div class="linking">
              			<p style="color:#a445b2;" onclick="login()">Have an Account? &nbsp<a href="#">Login</a></p>
              		</div>
        </form>
    </div>

    <script>
		var x = document.getElementById("Login");
		var y = document.getElementById("Register");
		var z = document.getElementById("btn");

		function register(){
			x.style.left = "-400px";
			y.style.left = "50px";
			z.style.left = "110px";
		}
		function login(){
			x.style.left = "50px";
			y.style.left = "450px";
			z.style.left = "0px";
		}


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

function myfun(){
	var a = document.getElementById("N_name").value;

	if (a.length<3){
		alert("Invalid Name!");
		return false;
	}

	var b = document.getElementById("Nemail").value;
	if((b.charAt(b.length-4)!='.') && (b.charAt(b.length-3)!='.')){
		alert("Invalid Email!");
		return false;
	}

	var c = document.getElementById("Npass").value;

	if(c.length<5){
		alert("Password must be Greater Than 5");
		return false;
	}
}
		
	</script>
</header>
</body>
</html>