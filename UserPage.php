<?php
session_start();

?>
<!DOCTYPE html>
<html>
<head>
	<title>User Page</title>
	
	<link rel="stylesheet" type="text/css" href="CSS/stindex.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

	<style type="text/css">
		nav{
			width: 100%;
			height: 20vh;
			display: flex;
			justify-content: space-around;
			align-items: center;
			position: absolute;

			background: radial-gradient(  #b3ffe6 30%, #00e699 70%);
		}
		.logo img{
			width: 250px;
			height: 110px;
			padding-right: 400px;
			cursor: pointer;
		}
		.menu{
			list-style: none;
			display: inline-block;
			padding: 0 15px;
		}
		.menu button{
			text-decoration: none;
			background:lightblue;
			font-size: 30px;
			font-weight: bold;
			color: blue;
			padding: 8px 10px;
			margin-right: 100px;
			border-color: none;
			border-style: none;
			cursor: pointer;
			background: radial-gradient(white 30%,#33ffbb 70%);
		}
		
		.menu button:hover{
			opacity: 0.7;
			color: darkblue;
		}
		.icons{
			padding-right: 50px;
			margin-right: 40px;
		}
		.icons:hover{
			opacity: 0.7;
		}

		.logout a{
			background-color: red;
			padding: 8px 10px;	
			font-style: 30px;
			font-weight: bold;
			border:1px solid transparent;
			text-decoration: none;
			font-size: 28px;
			color: white;
		}
		.logout a:hover{
			background: linear-gradient(to bottom , #ff3333 0%, #ff8080 100%);
		}
		.menu button.active{
			background-color: grey;
		}	

		/*Medicine details page*/
		
		input[type=text], input[type=number],input[type=date]{
			width: 100%;
			padding: 12px 20px;
			margin:8px 0;
			display: inline-block;
			border:1px solid #ccc;
			box-sizing: border-box;
			font-weight: bold;
		}

		
		.container1 button{
			color: white;
			padding: 15px 20px;
			margin-right: 30px;
			margin-left: 50px;
			border:none;
			cursor: pointer;
		}

		
		/*details background*/
		.details{
			display: none;
			position: fixed;
			z-index: 1;
			left: 0;
			top: 0;
			width: 100%;
			height: 100%;
			overflow: auto;
			background-color: rgb(0,0,0);
			background-color: rgb(0,0,0,0.4);
			padding-top: 60px;
		}
		.modal{
			background-color: #fefefe;
			margin: 8% auto 20% auto;
			border:1px solid #888;
			width: 50%;
		}
		.imgcont{
			text-align: center;
			margin: 24px 0 12px 0;
			position: relative;
		}
		.container{
			padding: 16px;


		}
		.container1{
			padding: 16px;
			text-align: center;

		}
		.h1content h1{
			text-align: center;
			color:green;
		}
		.close{
			position: relative;
			right: auto;
			top: 0;
			color: #000;
			font-size: 35px;
			font-weight: bold;
			margin-left: 700px;
		}
		.close:hover,
		.close:focus{
			color: red;
			cursor: pointer;
		}
		button:hover{
			opacity: 0.8;
		}

		/*Animation on donate form*/
		.animate{
			-webkit-animation:animatezoom 0.6s;
			animation:animatezoom 0.6s;
		}
		@-webkit-keyframes animatezoom{
			from{-webkit-transform:scale(0)}
			to{-webkit-transform:scale(1);}
		}

		@keyframes animatezoom{
			from{transform:scale(0)}
			to{transform: scale(1)}
		}
		body{
			background-color: #b3b3b3;
		}
		.Uname h1{
			padding-top: 27%;
			font-size: 50px;
			text-align: center;
			text-shadow: 1px 1px 2px black, 0 0 25px blue, 0 0 5px darkblue;
			color: #fff;
		}

		.error p{
			color: #FF0000;
			font-weight: bold;
			margin-bottom: 1%;
		}
	</style>
<?php

	include 'dbcon.php';
	include 'Session_files.php';

	$expErr="";

	if(isset($_POST['Donat1'])){

		$medname = $_POST['Medname'];
		$quantity = $_POST['Qunatity'];
		$Mfg = $_POST['MFG_date'];
		$exp = $_POST['EXP_date'];

		$date ="SELECT CURDATE() as date";
		$result=mysqli_query($con,$date);
		$R = mysqli_fetch_assoc($result);
		$today_Date =$R['date'];

		//convert into strtotime
		$exp1 = strtotime($exp);
		$td = strtotime($today_Date);
		$diff = $td - $exp1 ;
		$X = abs(floor($diff / (60 * 60 * 24)));

		if($td >= $exp1 or $X <= 30){
			$expErr = "Product is Expire!!"
			;
			?>
			<script type="text/javascript">
				alert("Product is Expire!!");
			</script>

			<script type="text/javascript">
				alert("Record Not Inserted! Please Try Again..")
			</script>
				
			
			<?php
		}
		else{
			$sql = "insert into donation(email_id,med_name,m_quantity,mfg_date,exp_date,U_status)values('$Uemail' ,'$medname','$quantity','$Mfg','$exp','Waiting for NGO')";
			$insert = mysqli_query($con, $sql);

			if ($insert) {
				?>
				<script type="text/javascript">
					alert("Record Inserted Successfully.")
				</script>

				<script type="text/javascript">
					alert("Thank You For Danation.")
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
	?>
	
</head>
<body style="background: none;">

	<nav class="navbar" style="height: fit-content;">
		<div class="logo">
			<img src="images/logo.png">
		</div>

		<div class="menu">
			<button  style="background: none;"onclick="document.getElementById('id01').style.display='block'">Donate</button>
			<a href="URecords.php">
				<button style="background: none;" onclick="records()" >Records</button>
			</a>


		</div>
		<div class="logout">

			<a style="background: none;color:red;" href="Userlog.php" <?php include 'Session_files.php' ; ?> >SignOut</a>
		</div>
	</nav>
	<div class="Uname" >
	<h1>
		<?php
		include 'Session_files.php';
		echo "Welcome ". $names;
		
		?>
		</h1>
	</div>

	<div id="id01" class="details">
		<form class="modal animate" name="myform" action="" method="POST">
			<div class="imgcont">
				<span onclick="document.getElementById('id01').style.display='none'" class="close">&times;
				</span>
				
			</div>
			<div class="h1content">
				<h1>Medicine Details</h1>
			</div>

			<div class="container">
				<label><b>Medicine Name: </b></label>
				<input type="text" name="Medname" placeholder="Enter Medicine Name" required>

				<label><b>Quantity: </b></label>
				<input type="number" name="Qunatity" placeholder="Enter Qunatity" required>

				<label><b>MFG.Date: </b></label>
				<input type="Date" name="MFG_date" placeholder="Enter Manufacture Date" required>

				<label><b>EXP.Date: </b></label>
				<input type="Date" name="EXP_date" placeholder="Enter Expiry Date" required>
				<div>
        				<span class="error"><p><?php echo $expErr;?></p></span>
        			</div>
			</div>

			<div class="container1" >
				<button type="submit" onclick="document.getElementById('id01').style.display='none'" class="cancel_btn" style="background-color: red">Cancel</button>

				<button type="submit" name="Donat1" class="Don_btn" style="background-color: blue">Donate</button>

	
			</div>			
		</form>		
	</div>
	

	<script>
		//get details page
		var details = document.getElementById('id01');

		//When the user clicks anywhere outside of the modal, close it

		window.onclick = function(event){
			if (event.target == details) {
				details.style.display = "none";
			}
		}

		//Open record page:

		function records(){
			window.Open("URecords.php");
		}

	</script>
</body>
</html>