<?php
session_start();
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

?>
<!DOCTYPE html>
<html>
<head>
	<title>User's</title>

	<link rel="stylesheet" type="text/css" href="CSS/stindex.css">



	<style type="text/css">
		nav{
			width: 100%;
			height: 18vh;
			display: flex;
			justify-content: space-around;
			align-items: center;
			position: absolute;

			background: radial-gradient(  #b3ffe6 30%, lightblue 70%);
		}


		nav h1{
			color: purple;
			text-align: center;
			font-size: 30px;
		}
		.table1{
			width: 100%;
			//height: 20vh;
			position:relative;
			padding-top: 200px;
			align-items: center;
		}
		.table1 table{
			width: 100%;
			margin-right: auto;
			margin-left: auto;
		}
		.table1 th{
			//padding: 20px;
			text-align: left;
		}
		.table1 button{
			background-color:#fff ;
			font-size: 25px;
			font-weight: bold;
			color: red;
			padding: 8px 10px;
			border-radius: 5px;
		}
		.table1 button:hover{
			background: linear-gradient(to bottom , #ff3333 8%, #fff 100%);
		}
		.table1 td{
			font-size: 20px;
			font-weight: bold;
			padding: 10px;
			color: black;
			text-align: left;
		}

		/*Medicine details page*/
		
		input[type=text], input[type=number],input[type=date],select{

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
			right: 20px;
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
		.det1 label{
		color: #008f99;font-weight: bold;
		margin-left: 6px;
	}
	.det1{
		border: 3px outset black;
	}

	.det1 tr{
		border-style:solid;
    border-width:5px;  
    border-color:transparent;
	}
	.det1 td{
		color: #000;
	}
	.det1 h1{
		text-align: center;
			color:green; 
	}


	</style>
	<?php
	include 'dbcon.php';
	include 'Session_files.php';


	
	$sql = "SELECT * FROM request where U_status='waiting for user' ORDER BY till_date ASC";	
	$result = mysqli_query($con,$sql);

	if (isset($_POST['sub1'])) {
		# code...

		$sql1 = "SELECT * FROM ((donation
INNER JOIN request ON donation.med_name = request.med_name)INNER JOIN login_det ON donation.email_id = login_det.email_id) 
WHERE request.med_name='".$_POST["rmed"]."' AND donation.U_status ='waiting for Ngo' AND login_det.user_type='User' ORDER BY donation.id ASC LIMIT 1";	
	$res = mysqli_query($con,$sql1);

	$op = '
	<form class="modal animate det1 det" method="POST"><h1>Medicine Details</h1>
		<table class="table tsble-bordered"><div class="container">';
	if(mysqli_num_rows($res)>0){
			while ($row = mysqli_fetch_array($res)) {
				$op .= '
				<tr>
					<td width="30%"><label>Medicine Name:</label></td>
					<td width="70%"><input type="text" name="medname" value="'.$row["med_name"].'" readonly></td>
				</tr>
				<tr>
					<td width="30%"><label>Quantity:</label></td>
					<td width="70%"><input type="text"  name="mquantity" value="'.$row["m_quantity"].'" readonly></td>
				</tr>
				<tr>
					<td width="30%"><label>MFG.Date: </label></td>
					<td width="70%" ><input type="text"  name="mfgdate" value="'.$row["mfg_date"].'" readonly></td>
				</tr>
				<tr>
					<td width="30%"><label>EXP.Date: </label></td>
					<td width="70%" ><input type="text"  name="expdate" value="'.$row["exp_date"].'" readonly></td>
				</tr>
				<tr>
					<td width="30%"><label>Ngo Name:</label></td>
					<td width="70%" ><input type="text"  name="ngoname" value="'.$row["Ngo_name"].'" readonly></td>
				</tr>
				<tr>
					<td width="30%"><label>Ngo emailId:</label></td>
					<td width="70%" ><input type="text"  name="ngoemail" value="'.$row["nemail_id"].'" readonly></td>
				</tr>
				<tr>
					<td width="30%"><label>Donor Name:</label></td>
					<td width="70%" ><input type="text"  name="donorname" value="'.$row["f_name"].'" readonly></td>
				</tr>
				<tr>
					<td width="30%"><label>Donor Address:</label></td>
					<td width="70%" ><input type="text"  name="donoradd" value="'.$row["U_add"].'" readonly></td>
				</tr>
				<tr>
					<td width="30%"><label>Donor Mobile number:</label></td>
					<td width="70%" ><input type="text"  name="donormobile" value="'.$row["mobile_num"].'" readonly></td>
				</tr>
				<tr>
					<td width="30%"><label>Donor Email id:</label></td>
					<td width="70%" ><input type="text"  name="donoremail" value="'.$row["email_id"].'" readonly></td>
				</tr>
				<tr>
					<td width="30%"><label>Ngo want medicine till date:</label></td>
					<td width="70%" ><input type="text"  name="tilldate" value="'.$row["till_date"].'" readonly></td>
				</tr>
				<tr>
					<td width="30%"><label>schedule Donation date:</label></td>
					<td width="70%"><input type="date" name="scd" required></td>
				</tr></table><br></br>
				<div style="margin-left:340px;">
				<input style="color:white;padding:5px; background-color:green;font-size:20px;" type="submit" name="app" value="Approve"></div>
				';

				
			}
			$op .= "</form></div>";
			echo $op;

		}
		else{
			$op .='<form class="modal animate det1 " method="POST">
		<table class="table tsble-bordered"><div class="container">
			<tr>
				<td width="70%" ><label  style="color:red;margin-left:300px;font-size:20px;">No Donor Found!</label></td>
			</tr>

			';
			$op .= "</div></table></form>";
			echo $op;
		}


	}
	if (isset($_POST['app'])) {

		$ngoemail = $_POST['ngoemail'];
		$donoremail = $_POST['donoremail'];

		$medname = $_POST['medname'];
		$mquantity = $_POST['mquantity'];
		$ngoname = $_POST['ngoname'];
		$donorname = $_POST['donorname'];
		$donoradd = $_POST['donoradd'];
		$donormobile = $_POST['donormobile'];



		//echo $ngoemail. $donoremail;

		$date ="SELECT CURDATE() as date";
		$result=mysqli_query($con,$date);
		$R = mysqli_fetch_assoc($result);
		
		$today_Date =$R['date'];
		$exp = $_POST['expdate'];
		$tilldate = $_POST['tilldate'];
		
		$scldate = $_POST['scd'];
		$d = date_create($scldate);
		$scd1 = date_format($d,"l jS \of F Y ");

		$mfgdate = $_POST['mfgdate'];
		$d1 = date_create($mfgdate);
		$mfgdate1 = date_format($d1," j F Y ");

		$expdate = $_POST['expdate'];
		$d3 = date_create($expdate);
		$expdate1 = date_format($d3," j F Y ");


		//convert into strtotime
		$exp1 = strtotime($exp);
		$td = strtotime($today_Date);
		$tildate1 = strtotime($tilldate);
		$scldate1= strtotime($scldate);

		$diff = $td - $exp1;

		$XE = abs(floor($diff / (60 * 60 * 24)));



		if ($today_Date == $exp or $XE <=30) {
			
			?>
			<script type="text/javascript">
				alert("Product is on Expire!! or else Donation not possible because Schedule date and Ngo want medicine date is equal!!");
			</script>
			<?php
		}
		else{
			if ($tilldate == $scldate) {
				# code...
				?>
			<script type="text/javascript">
				alert("Donation not possible because Schedule date and Ngo want medicine date is equal!!");
			</script>
			<?php
			}
			else{

				$subject = "Regarding Medicine Donation";
				$body = "Hello, $donorname donation form is successfully processed. Ngo will visit your home on $scd1.\nMedicine name: $medname\nQuantity: $mquantity\nNgo Name: $ngoname\nNgo Email-Id: $ngoemail\n";
				$header = "From: meddonation888@gmail.com";

				if (mail($donoremail, $subject, $body, $header)) {
					?>
					<script type="text/javascript">
						alert("Email send to donor successfully");
					</script>
					<?php
					$Usql = "UPDATE donation set U_status='Donated' , scl_date='".$scldate."' WHERE med_name='".$medname."' and U_status='waiting for Ngo' ORDER BY id ASC LIMIT 1";
					$Ures = mysqli_query($con,$Usql);
					if ($Ures) {
							?>
							<script type="text/javascript">
								alert("Record Updated Successfully.")
							</script>
							<?php
						}
						else{
							?>
							<script type="text/javascript">
								alert("Record Not Updated! Please Try Again..")
							</script>
							<?php
						}
					}
				else{
					?>
					<script type="text/javascript">
						alert("Email Not send to donor");
					</script>
					<?php
				}
				$subject1 = "Regarding Medicine Donation";
				$body1 = "Hello, $ngoname Medicine Request form is successfully processed. you have to visit Donor home on $scd1.\nMedicine name: $medname\nQuantity: $mquantity\nMFG.Date: $mfgdate\nExpiry Date: $expdate\nDonor Name: $donorname\nDonor Address: $donoradd\nDonor Contact: $donormobile\nDonor Email-Id: $donoremail\n";
				$header1 = "From: meddonation888@gmail.com";

				if (mail($ngoemail, $subject1, $body1, $header1)) {
					?>
					<script type="text/javascript">
						alert("Email send to NGO successfully");
					</script>
					<?php

					$Usql = "UPDATE request set U_status='Receive' , scl_date='".$scldate."' WHERE med_name='".$medname."' and U_status='waiting for User' ORDER BY id ASC LIMIT 1";
					$Ures = mysqli_query($con,$Usql);
					if ($Ures) {
							?>
							<script type="text/javascript">
								alert("Record Updated Successfully.")
							</script>
							<?php
						}
						else{
							?>
							<script type="text/javascript">
								alert("Record Not Updated! Please Try Again..")
							</script>
							<?php
						}
					}
					else{
						?>
						<script type="text/javascript">
							alert("Email Not send to NGO");
						</script>
						<?php
					}
				}
			}
		}
	?>
</head>
<body>
<nav>
	<div>
		<h1>Donee's:-</h1>
	</div>
</nav>

<div class="table1">
<table>
	<tr>
		<th style="font-size: 27px; color: purple;">NGO Name</th>
		<th style="font-size: 27px; color: purple;">Email Id</th>
		<th style="font-size: 27px; color: purple;">Medicine Name</th>
		<th style="font-size: 27px; color: purple;">Till Date</th>
		<th style="font-size: 27px; color: purple;">Give Apprval</th>
	</tr>
	<?php
	if(mysqli_num_rows($result)>0){
		while ($row=mysqli_fetch_assoc($result)){
			?>
			<tr>
				<td><?php echo $row['Ngo_name']?></td>
				<td><?php echo $row['nemail_id']?></td>

				<td><?php echo $row['med_name']?></td>

				<td><?php echo $row['till_date']?></td>

				<td><button onclick="document.getElementById('id02').style.display='block'" class="viewmed">Approve</button></td>
			</tr>
			<?php
		}
	}
	?>
</table>
</div>



	<div id="id02" class="details">
		<form class="modal animate" action="" method="POST">
			<div class="imgcont">
				<span onclick="document.getElementById('id02').style.display='none'" class="close">&times;
				</span>
				
			</div>
			<div class="h1content">
				<h1>Medicine Details</h1>
			</div>

			<div class="container" id="show_det">
				<label for="Medname"><b>Medicine Name: </b></label>
				<input type="text" name="rmed" placeholder="Enter Medicine Name" required>
				<input class="giveApp" type="submit" name="sub1" value="Give Approval">
				
						
		</form>	

	</div>

	<script>
		//get details page
		var details = document.getElementById('id02');

		//When the user clicks anywhere outside of the modal, close it

		window.onclick = function(event){
			if (event.target == details) {
				details.style.display = "none";
			}
		}

	</script>

</body>
</html>

