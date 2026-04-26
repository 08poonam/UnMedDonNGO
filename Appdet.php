<style type="text/css">
	label{
		color: #008f99;font-weight: bold;
		width: 100%;
	}
	

	tr{
		border-style:solid;
    border-width:10px;  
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
	$query = "SELECT * FROM ((donation INNER JOIN request ON donation.med_name = request.med_name)INNER JOIN login_det ON donation.email_id = login_det.email_id) WHERE donation.id = '".$_POST["med_id"]."' AND donation.U_status ='Donated' AND request.U_status='receive'";
	$result = mysqli_query($connect,$query);
	

	$op .= '
	<div class="table-responsive">
		<table class="table tsble-bordered" style="width:100%;">';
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
					<td width="30%"><label>Ngo Email-id: </label></td>
					<td width="70%">'.$row["nemail_id"].'</td>
				</tr>
				<tr>
					<td width="30%"><label>Donor Name : </label></td>
					<td width="70%">'.$row['f_name'].'</td>
				</tr>
				<tr>
					<td width="30%"><label>Donor Email-id : </label></td>
					<td width="70%">'.$row['email_id'].'</td>
				</tr>
				<tr>
					<td width="30%"><label>Donor Contact : </label></td>
					<td width="70%">'.$row['mobile_num'].'</td>
				</tr>
				<tr>
					<td width="30%"><label>Address : </label></td>
					<td width="70%">'.$row['U_add'].'</td>
				</tr>
				<tr>
					<td width="30%"><label>Donation date: </label></td>
					<td width="70%">'.$row["scl_date"].'</td>
				</tr>
				
				';
			}
			$op .= "</table></div>";
			echo $op;
		}
		
}
?>