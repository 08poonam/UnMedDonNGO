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
session_start();
if (isset($_POST["med_id"])) {
	
	$op = '';
	$connect = mysqli_connect("localhost","root","","medicine1");
	$query = "SELECT * FROM ((donation
INNER JOIN request ON donation.med_name = request.med_name)INNER JOIN login_det ON donation.email_id = login_det.email_id) 
WHERE donation.id='".$_POST["med_id"]."' and request.U_status='Receive'";
	$result = mysqli_query($connect,$query);
	

	$op .= '
	<div class="table-responsive">
		<table class="table tsble-bordered">';
		if(mysqli_num_rows($result)>0){
			while ($row = mysqli_fetch_array($result)) {
				$op .= '
				<tr>
					<td width="30%"><label>Name:</label></td>
					<td width="70%">'.$row["med_name"].'</td>
				</tr>

				<tr>
					<td width="30%"><label>Quantity:</label></td>
					<td width="70%">'.$row["m_quantity"].'</td>
				</tr>
				<tr>
					<td width="30%"><label>MFG.Date: </label></td>
					<td width="70%">'.$row["mfg_date"].'</td>
				</tr>
				<tr>
					<td width="30%"><label>EXP.Date: </label></td>
					<td width="70%">'.$row["exp_date"].'</td>
				</tr>
				<tr>
					<td width="30%"><label>Ngo Name: </label></td>
					<td width="70%">'.$row["Ngo_name"].'</td>
				</tr>
				<tr>
					<td width="30%"><label>Donation date: </label></td>
					<td width="70%">'.$row["scl_date"].'</td>
				</tr>
				<tr>
					<td width="30%"><label>Address : </label></td>
					<td width="70%">'.$_SESSION['Uadds'].'</td>
				</tr>
				';
			}
			$op .= "</table></div>";
			echo $op;
		}
		else{
			$query1 = "select * from donation where id = '".$_POST["med_id"]."'";
			$result1 = mysqli_query($connect,$query1);
			while ($row = mysqli_fetch_array($result1)) {
			$op .= '
			<tr>
					<td width="30%"><label>Name:</label></td>
					<td width="70%">'.$row["med_name"].'</td>
				</tr>

				<tr>
					<td width="30%"><label>Quantity:</label></td>
					<td width="70%">'.$row["m_quantity"].'</td>
				</tr>
				<tr>
					<td width="30%"><label>MFG.Date: </label></td>
					<td width="70%">'.$row["mfg_date"].'</td>
				</tr>
				<tr>
					<td width="30%"><label>EXP.Date: </label></td>
					<td width="70%">'.$row["exp_date"].'</td>
				</tr>
				
					<tr>
					<td width="30%" style="color:red;">In a Waiting</td>
					</tr>
				';
			}
			$op .= "</table></div>";
			echo $op;;
		}
}
?>