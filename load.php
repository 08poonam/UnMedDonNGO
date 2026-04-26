<!--<style type="text/css">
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
-->
<?php
//include 'dbcon.php';

/*$output = '';

if (isset($_POST["don_id"])) {
	
	if ($_POST["don_id"]!= '') {
		
		$sql = "SELECT * FROM donation WHERE id = '".$_POST["don_id"]."' ";
	}
	else{
		$sql = "SELECT * FROM donation";
	}
	$result = mysqli_query($con,$sql);

	while ($row = mysqli_fetch_array($result)) {
		$output .= '<input type="text" value ="'.$row["f_name"].'" required>';
	}
	echo $output;
}*/
$mysqli = new mysqli("localhost", "root", "", "medicine1");
if($mysqli->connect_error) {
  exit('Could not connect');
}
session_start();

$sql = "SELECT * FROM ((donation
INNER JOIN request ON donation.med_name = request.med_name)INNER JOIN login_det ON donation.email_id = login_det.email_id) 
WHERE donation.id = ? AND donation.U_status ='waiting for Ngo' ORDER BY donation.id ASC LIMIT 1";

$stmt = $mysqli->prepare($sql);
$stmt->bind_param("s", $_GET['q']);
$stmt->execute();
$stmt->store_result();
$stmt->bind_result($email_id);
$stmt->fetch();
$stmt->close();

echo "<table>";
echo "<tr>";
echo "<th>CustomerID</th>";
echo "<td>" . $id . "</td>";
echo "<th>CompanyName</th>";*/
echo "<td>" . $email_id . "</td>";
echo "<th>ContactName</th>";
echo "<td>" . $med_name . "</td>";
echo "<th>Address</th>";
echo "<td>" . $m_quantity . "</td>";
echo "<th>City</th>";
echo "<td>" . $mfg_date . "</td>";
echo "<th>PostalCode</th>";
echo "<td>" . $exp_date . "</td>";
echo "</tr>";
echo "</table>";











/*
if (isset($_POST["m_name"])) {
	
	$op = '';
	$connect = mysqli_connect("localhost","root","","medicine1");

	$query = "SELECT * FROM ((donation
INNER JOIN request ON donation.med_name = request.med_name)INNER JOIN login_det ON donation.email_id = login_det.email_id) 
WHERE request.med_name='".$_POST["m_name"]."' AND donation.U_status ='waiting for Ngo' ORDER BY donation.id ASC LIMIT 1";

	//$query = "select * from donation where id = '".$_POST["med_id"]."'";
	$result = mysqli_query($connect,$query);
	

	$op .= '
	<div class="table-responsive">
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
					<td width="70%" id="scldate"><input type="date" required></td>
				</tr>
				';
			}
			$op .= "</table></div>";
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
*/

?>