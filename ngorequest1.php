<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
	<title>User's</title>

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
			width: 100%;
			margin-right: auto;
			margin-left: auto;
		}
		.table1 th{
			text-align: center;
			padding: 20px;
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
			text-align: center;
			font-size: 20px;
			font-weight: bold;
			padding: 10px;
			color: black;
		}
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


	</style>
	<?php
	include 'dbcon.php';
	include 'Session_files.php';
	
	$sql = "SELECT * FROM request";	
	$result = mysqli_query($con,$sql);

	if (isset($_POST["approve"])) {

		$Scldate = $_POST['Scldate'];
		echo $Scldate;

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

				<td><button name="view" value="view" class="view_data" id="<?php echo $row["med_name"]?>">Approve</button></td>
			</tr>
			<?php
		}
	}
	?>
</table>
</div>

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
				<button type="submit" onclick="send_mail()" style="color: white; background-color: red;" class="btn btn-default" >Approve
				</button>
			</div>
		</div>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function(){
		$('.view_data').click(function(){
			var m_name = $(this).attr("id");

			$.ajax({
				url:"load_data.php",
				method:"post",
				data:{m_name:m_name},
				success:function(data){
					$('#med_details').html(data);
			
			$('#datamodal').modal("show");
		}
				
			});
	});
});

	function send_mail(){
		var name = document.getElementById("Scldate").value;

		
	}

</script>

</body>
</html>
