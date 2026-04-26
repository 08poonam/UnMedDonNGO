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
		.form-box{
			width:420px;
			height: 620px;
			position: relative;
			margin:2% auto;
			background:#fff;
			border-style:solid;
			padding: 10px;
			overflow: hidden;
		}
		
		.button-box{
			width: 200px;
			margin: 20px auto;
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

		.input-field1{
			top: 150px;
			position: absolute;
			width: 280px;
			transition: .5s;
		}
		.input-field{
			top: 130px;
			position: absolute;
			width: 300px;
			transition: .5s;
		}

		.input-field .inputBox,
		.input-field1 .inputBox{
			position: relative;
		}
		.input-field .inputBox input,
		.input-field1 .inputBox input{
			width: 90%;
			padding: 5px;
			font-size: 18px;
			color: black;
			letter-spacing: 1px;
			margin-bottom: 27px;
			border: none;
			border-bottom: 1px solid black;
			background: transparent;
			font-weight: bold;
			outline:none;
		}
		.input-field .inputBox label,
		.input-field1 .inputBox label{
			position: absolute;
			top: 0;
			left: 0;
			font-weight: bold;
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
		.input-field1 .inputBox input:focus ~ label,
		.input-field1 .inputBox input:valid ~ label{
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
			font-size: 15px;
			outline: none;
			border-radius: 30px;
		}
		button[type="submit"]:hover{
			color: #fff;
			font-weight: bold;
			background: linear-gradient(to right,#a445b2,#66ffff );
		}
		.linking {
			text-align: center;
			margin-top: 10px;
		}
		.linking a{
			font-size: 20px;
		}
		.linking a:hover{
			color: #1a75ff;
			font-weight: bold;

		}
		#Login{
			left: 20%;
		}
		#Register{
			left: 100%;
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
		.input-field .add label{
			font-size: 18px;
			font-weight: bold;
		}
		.input-field .inputBox textarea{
			font-weight: bold;
			font-size: 15px;
		}

	</style>


<?php

	include 'dbcon.php';
	$nameErr = $emailsErr = $CpassErr = $RpassErr =  $emailErr = $passErr = $mobErr = "";
	$name = $emails = $Cpass = $Rpass = $email = $pass = $mobile = "";

	function test_input($data){
		$data = trim($data);
		$data = stripslashes($data);
		$data = htmlspecialchars($data);
		return $data;
	}
//Registration Database:
	if(isset($_POST['submit'])){

		$name = $_POST["name"];
		$mobile = $_POST["mobile"];
		$emails = $_POST["email"];
		$Cpass = $_POST["Cpass"];
		$Address = $_POST["address"];

		$emails1 = "select * from login_det where email_id='$emails'";
		$query1 = mysqli_query($con , $emails1);
		$emails_Count = mysqli_num_rows($query1);
		if ($emails_Count > 0) {
			$emailErr = "Email Already Exists!";
			?>
			<script>
				alert("Email Already Exists! Please Try Again..")
			</script>

			<?php
		}
		else{
			if ($_SERVER["REQUEST_METHOD"] == "POST") {
		
				if (empty($_POST["email"])) {
					$emailErr = "";
				}
				else{
					$email1 = test_input($_POST["email"]);
				//checking email format
					if(!filter_var($email1, FILTER_VALIDATE_EMAIL)){
						$emailErr = "Invalid email formate !";
						?>
						<script type="text/javascript">
							alert("Invalid email formate !");
						</script>
						<?php
					}
					else{
						if($_SERVER["REQUEST_METHOD"] == "POST"){
							if(empty($_POST["name"])){
								$nameErr ="";
							}
							else{
								$name = test_input($_POST["name"]);
								if(!preg_match("/^[a-zA-Z-' ]*$/",$name)){
									$nameErr = "Invalid Name!";
									?>
									<script type="text/javascript">
										alert("Invalid Name! Please Try Again..")
									</script>

									<?php
								}
								else{
									$sql = "insert into login_det(f_name,user_type,mobile_num,email_id,C_pass,U_add) values('$name','User','$mobile','$emails','$Cpass','$Address')" ;

									$insert = mysqli_query($con , $sql);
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
			}
		}
	}

	//Login Databse:
	if (isset($_POST['submit1'])) {
		$email = $_POST['emails'];
		$pass = $_POST['pass'];

		$email_search = "select* from login_det where email_id = '$email' and User_type = 'USER'";

		$query = mysqli_query($con , $email_search);
		$email_s = mysqli_num_rows($query);

		$email_pass = mysqli_fetch_assoc($query);
		$US_pass="";$US_email="";$US_name="";
		if ($email_pass) {
			$US_pass = $email_pass['C_pass'];
			$US_email = $email_pass['email_id'];
			$US_name = $email_pass['f_name'];
			$_SESSION['Uname']  = $US_name; 
			$_SESSION['Uemail'] = $US_email;
		}
		else {
    		echo "<script>alert('Invalid email or user not found.');</script>";
		}	
		//Email Formate:
		if ($email == $US_email && $pass == $US_pass) {
			?>
			<script type="text/javascript">
				alert("Login Successful");
				location.replace("UserPage.php");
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
				<a class="a1" href="Ngolog.php">NGO</a>
				<a class="a1 active" href="Userlog.php">Users</a>
				<a class="a1" href="#">About</a>
			</nav>
	</div>

	<div class="form-box">
		<div class="button-box">
			<div id="btn"></div>
			<button type="button" class="toggle-btn" onclick="login()"><b>Log In</b></button>
			<button type="button" class="toggle-btn" onclick="register()"><b>Register</b></button>
		</div>
		<!-- Login Page-->
		<form id="Login" class="input-field1" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="POST">
			
			<div class="inputBox">
				<input type="text" name="emails" value="<?php echo($emails);?>" autocomplete="off" required  >
   				<label>Email</label>
        
  					<span class="error"><p><?php echo $emailsErr;?></p></span>
        		
            </div>

            <div class="inputBox">
           		<input type="password" name="pass" value="<?php echo $pass;?>" autocomplete="off" required  >
           		<label>Password</label>
          		
              		<span class="error"><?php echo $passErr;?></span>
              	
            </div>

            <button type="submit" name="submit1" class="submit-btn"><b>Login</b></button>
              	<br>
           		<br>
              	<br>
              	<div class="linking">
              		<a href="recover_email.php"><b>Forgot Password?</b></a>
					<br>
              		<br>
              		<br>
              		<p style="color:#a445b2;" onclick="register()"> <b>Don't have an Account?</b> &nbsp<a href="#"><b>Register</b></a></p>
              	</div>
        </form>

        <!-- Register page-->
        <form id="Register" onsubmit="return myfun()" class="input-field" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="POST">

          		<div class="inputBox">
        			<input type="text" id="U_name" name="name" value="<?php echo($name);?>" autocomplete="off" required  >
        			<label>Full Name</label>
        			<div>
        				<span class="error"><p><?php echo $nameErr;?></p></span>
        			</div>
            	</div>
            	<div class="inputBox">
        			<input type="text" id="Umobile" name="mobile" value="<?php echo($mobile);?>" autocomplete="off" required  >
        			<label>Mobile Number</label>
        			<div>
        				<span class="error"><p><?php echo $mobErr;?></p></span>
        			</div>
            	</div>
            	<div class="inputBox">
        			<input type="text" id="Usemail" name="email" value="<?php echo($email);?>" autocomplete="off" required  >
        			<label>Email</label>
        			<div>
        				<span class="error"><p><?php echo $emailErr;?></p></span>
        			</div>
            	</div>
            	<div class="inputBox">
        			<input type="password" id="Uspass" name="Cpass" value="<?php echo($Cpass);?>" autocomplete="off" required  >
        			<label>Create Password</label>
        			            	</div>
            	<div class="add">
            		<label>Address:</label>
            	</div>
            	<div class="inputBox">
            		<textarea rows="2" cols="40" name="address" placeholder="Enter Address"></textarea>
            	</div>
            	<br>


            	<button type="submit" name="submit" class="submit-btn"><b>Register</b></button>
              		
              		<br>
              		<div class="linking">
              			<p style="color:#a445b2;" onclick="login()"><b>Have an Account?</b> &nbsp<a href="#"><b>Login</b></a></p>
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
	var a = document.getElementById("U_name").value;

	if (a.length<3){
		alert("Invalid Name!");
		return false;
	}

	var b = document.getElementById("Usemail").value;
	if((b.charAt(b.length-4)!='.') && (b.charAt(b.length-3)!='.')){
		alert("Invalid Email!");
		return false;
	}

	var c = document.getElementById("Uspass").value;

	if(c.length<5){
		alert("Password must be Greater Than 5");
		return false;
	}

	var d = document.getElementById("Umobile").value;
	if (isNaN(d)) {
		alert("Invalid Mobile Number!");
		return false;
	}
	if (d.length<10) {

		alert("Invalid Mobile Number!");
		return false;
	}
	if(d.length>10){

		alert("Invalid Mobile Number!");
		return false;
	}
	if ((d.charAt(0)!=9)&&(d.charAt(0)!=8)&&(d.charAt(0)!=7)) {

		alert("Invalid Mobile munb!");
		return false;
	}

}


		
	</script>
</header>

</body>
</html>