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
			width: 100%;
			margin-right: auto;
			margin-left: auto;
		}
		.table1 th{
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
			font-size: 20px;
			font-weight: bold;
			padding: 10px;
			color: black;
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


	</style>
	<script type="text/javascript" src="jquery-3.5.1.js"></script>
	<?php
	include 'dbcon.php';
	include 'Session_files.php';


	
	$sql = "SELECT * FROM request";	
	$result = mysqli_query($con,$sql);


	$sql1 = "SELECT * FROM donation";	
	$res = mysqli_query($con,$sql1);

		function changestatus(){
			$medid = $_POST['med1'];

		}


	if (isset($_POST['searchdata'])) {
		
	 changestatus();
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
		<th style="font-size: 27px; color: purple;">Medicine Quantity</th>
		<th style="font-size: 27px; color: purple;">Till Date</th>
		<th style="font-size: 27px; color: purple;">Give Apprval</th>
	</tr>
	<?php
	if(mysqli_num_rows($result)>0){
		while ($row=mysqli_fetch_assoc($result)){
			?>
			<tr>
				<td><?php echo $row['Ngo_name']?></td>
				<td><?php echo $row['email_id']?></td>

				<td><?php echo $row['med_name']?></td>

				<td><?php echo $row['med_quantity']?></td>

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
				<!--<input type="text" name="id" id="id" placeholder="Enter Medicine Name" required="">-->
				<select name="med1" id="medstatus" onchange="changestatus()">
					<option>Select Medicine</option>
					<?php
					while ($row = mysqli_fetch_assoc($res)) {
						?>
						<option value="<?php echo $row["id"]?>"><?php echo $row['med_name']; ?></option>
						<?php
					}
					?>
				</select>
				<button style="padding: 5px; color: blue;" type="submit" name="searchdata">Search</button>

<!--
				<label for="Qunatity"><b>Quantity: </b></label>
				<input type="number" name="Quantity"  required>

				<label for="Ngo_Name"><b>NGO Name: </b></label>
				<input type="text" name="NGO_Name" placeholder="Auto"  required>

				<label ><b>NGO Email Id: </b></label>
				<input type="text" name="NGO_email" placeholder="Auto" required>

				<label><b>Donor Name: </b></label>
				<?php echo fill_donation($con) ;?>

				<label><b>Donor Address: </b></label>
				<input type="text" name="donor_add" placeholder="Auto" required>

				<label><b>Donor Mobile Number: </b></label>
				<input type="text" name="donor_mobile" placeholder="Auto" required>

				<label for="Till_Date"><b>Donation Date: </b></label>
				<input type="Date" name="donationdate" placeholder="Donation Date" required>

			</div>

			<div class="container1" >
				<button type="button" onclick="document.getElementById('id02').style.display='none'" class="cancel_btn" style="background-color: red">Reject</button>

				<button type="submit" name="Send1" class="send_btn" style="background-color: blue">Send</button>
			</div>	-->		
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

		

		/*$(document).ready(function(){
			$('#searchdata').click(function(e){
				e.preventDefault();

				var id = $('input[name=id]').val();

			});
		});
*/

	</script>

-->

</body>
</html>

<!--<script type="text/javascript">
	$(document).ready(function(){
		$('#donation1').change(function(){
			var don_id = $(this).val();

			$.ajax({
				url:"load_data.php",
				method:"POST",
				data:{don_id:don_id},
				success:function(data){
					$('#show_det').html(data);
				}
			});
		});
	});
</script>-->