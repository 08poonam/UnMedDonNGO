<style type="text/css">
	label{
		color: #008f99;font-weight: bold;
	}

	tr{
		border-style:solid;
    border-width:5px;  
    border-color:transparent;
	}
	td{
		color: #000;
	}
</style>

<?php
include 'dbcon.php';

session_start();
if (isset($_POST["m_name"])) {
	
	$op = '';
	$connect = mysqli_connect("localhost","root","","medicine1");

	$query = "SELECT * FROM ((donation
INNER JOIN request ON donation.med_name = request.med_name)INNER JOIN login_det ON donation.email_id = login_det.email_id) 
WHERE request.med_name='".$_POST["m_name"]."' AND donation.U_status ='waiting for Ngo' ORDER BY donation.id ASC LIMIT 1";

	$result = mysqli_query($connect,$query);
	

	$op .= '
	<div class="table-responsive"><form method="POST">
		<table class="table tsble-bordered">';
	if(mysqli_num_rows($result)>0){
			while ($row = mysqli_fetch_array($result)) {
				$op .= '
				<tr>
					<td width="30%"><label>Name:</label></td>
					<td width="70%" id="medname">'.$row["med_name"].'</td>
				</tr>
				<tr>
					<td width="30%"><label>Quantity:</label></td>
					<td width="70%" id="mquantity">'.$row["m_quantity"].'</td>
				</tr>
				<tr>
					<td width="30%"><label>MFG.Date: </label></td>
					<td width="70%" id="mfgdate">'.$row["mfg_date"].'</td>
				</tr>
				<tr>
					<td width="30%"><label>EXP.Date: </label></td>
					<td width="70%" id="expdate">'.$row["exp_date"].'</td>
				</tr>
				<tr>
					<td width="30%"><label>Ngo Name:</label></td>
					<td width="70%" id="ngoname">'.$row["Ngo_name"].'</td>
				</tr>
				<tr>
					<td width="30%"><label>Ngo emailId:</label></td>
					<td width="70%" id="ngoemail">'.$row["nemail_id"].'</td>
				</tr>
				<tr>
					<td width="30%"><label>Donor Name:</label></td>
					<td width="70%" id="donorname">'.$row["f_name"].'</td>
				</tr>
				<tr>
					<td width="30%"><label>Donor Address:</label></td>
					<td width="70%" id="donoradd">'.$row["U_add"].'</td>
				</tr>
				<tr>
					<td width="30%"><label>Donor Mobile number:</label></td>
					<td width="70%" id="donormobile">'.$row["mobile_num"].'</td>
				</tr>
				<tr>
					<td width="30%"><label>Donor Email id:</label></td>
					<td width="70%" id="donoremail">'.$row["email_id"].'</td>
				</tr>
				<tr>
					<td width="30%"><label>schedule Donation date:</label></td>
					<td width="70%" ><input type="date" name="scldate" required></td>
				</tr></table>
				<button type="submit" name="approve" style="color: white; background-color: red;" class="btn btn-default" >Approve
				</button>
				';
			}
			$op .= "</form></div>";
			echo $op;

		}
		else{
			$op .='
			<tr>
				<td width="70%"><label  style="color:red;">No Donor Found!</label></td>
			</tr>

			';
			$op .= "</table></div>";
			echo $op;
		}

	}

	if (isset($_POST["approve"])) {

		$Scldate = $_POST['scldate'];
		echo $Scldate;

	}


?>