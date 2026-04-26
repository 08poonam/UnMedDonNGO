<?php
session_start();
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
			text-align: center;
			width: 0%;
			margin-right: auto;
			margin-left: auto;
		}
		.table1 th{
			padding: 20px;
		}
		.table1 button{
			text-decoration: none;
			background-color:#fff ;
			font-size: 25px;
			font-weight: bold;
			color: blue;
			padding: 8px 10px;
			border-style: none;
		}
		.table1 td{
			font-size: 20px;
			font-weight: bold;
			padding: 10px;
			color: black;
		}
	</style>
	<?php
	include 'dbcon.php';
	include 'Session_files.php';
	
	$sql = "SELECT * FROM login_det where user_type='User'";	
	$result = mysqli_query($con,$sql);
	?>
</head>
<body>
<nav>
	<div>
		<h1>Donor's:-</h1>
	</div>
</nav>

<div class="table1">
<table>
	<tr>
		<th style="font-size: 27px; color: purple;">Donar Name</th>
		<th style="font-size: 30px; color: purple;">Mobile num</th>
		<th style="font-size: 30px; color: purple;">Email Id</th>
		<th style="font-size: 30px; color: purple;">Donar Address</th>
		
		
	</tr>
	<?php
	if(mysqli_num_rows($result)>0){
		while ($row=mysqli_fetch_assoc($result)){
			?>
			<tr>
				<td><?php echo $row['f_name']?></td>
				<td><?php echo $row['mobile_num']?></td>
				<td><?php echo $row['email_id']?></td>
				<td><?php echo $row['U_add']?></td>
			</tr>
			<?php
		}
	}
	?>
</table>
</div>

</body>
</html>