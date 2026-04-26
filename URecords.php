<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
	<title>User Records</title>
	<link rel="stylesheet" type="text/css" href="CSS/stindex.css">
	<!-- Latest compiled and minified CSS -->
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">

<!-- jQuery library -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

<!-- Latest compiled JavaScript -->
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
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
			width: 40%;
			margin-right: auto;
			margin-left: auto;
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
		.details{
			width: 500px;
			height: 350px;
			padding: 10px;
			display: none;
			border:2px solid black;
			//position: relative;
			//overflow: scroll;
			margin-left: auto;margin-right: auto;
			background: radial-gradient(  #b3ffe6 30%, lightblue 70%);
		}
		.container{
			padding-top : 30px;
			text-align: center;
		}
		.container button{
			background-color: blue;
			color: #fff;
			padding: 10px 25px;
			border-style: none;
		}
		.details tr,td{
			font-size: 22px;
			font-weight: bold;
			padding-top: 15px;
			//border:5px solid aqua;
			//padding: 29px;

		}
		
	</style>

	<?php
	include 'dbcon.php';
	include 'Session_files.php';
	$sql = "Select * from donation where email_id = '$Uemail'";
	$sql1 = "Select * from login_det where email_id = '$Uemail'";
	$result = mysqli_query($con,$sql);
	$result1 = mysqli_query($con,$sql1);
	
	$email_pass = mysqli_fetch_assoc($result1);
	$Uadd = $email_pass['U_add'];
	
	$_SESSION['Uadds'] = $Uadd;
	
	?>
</head>
<body>
<nav>
	<div>
		<h1>Donation Made By You:-</h1>
	</div>
</nav>
<div class="table1">
<table>
	<tr>
		<td style="font-size: 27px; color: purple;">Medicine Name</td>
		<td style="font-size: 30px; color: purple;">Status</td>
		<td ><a style="font-size: 30px; color: purple;">Details</a></td>
	</tr>
	<?php
	while ($row=mysqli_fetch_assoc($result)){
		?>
		<tr>
		<td><?php echo $row['med_name']; ?></td>
		<td style="color: green; font-weight: normal;"><i><?php echo $row['U_status'];?></i></td>
		<td><button name="view" value="view" class="view_data" id="<?php echo $row["id"];?>">Details</button></td>
	</tr>
		<?php
	}
	?>
	
</table>
</div>

</body>
</html>
<div id="datamodal" class="modal fade">
	<div  class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" style="color: red;" class="close" data-dismiss="modal">&times;
				</button>
				<h3 style="color: blue; font-weight: bold;" class="modal-title">Medicine Details</h3>
			</div>
			<div  class="modal-body" id="med_details">
				
			</div>
			<div class="modal-footer">
				<button type="button" style="color: white; background-color: red;" class="btn btn-default" data-dismiss="modal">close
				</button>
			</div>
		</div>
	</div>
</div>


<script type="text/javascript">
	$(document).ready(function(){
		$('.view_data').click(function(){
			var med_id = $(this).attr("id");

			$.ajax({
				url:"details.php",
				method:"post",
				data:{med_id:med_id},
				success:function(data){
					$('#med_details').html(data);
					$('#datamodal').modal("show");
				}
			});
		});
	});
</script>