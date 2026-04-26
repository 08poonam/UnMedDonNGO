<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
	<title></title>
	<link rel="stylesheet" type="text/css" href="CSS/stindex.css">

	<link href="https://fonts.googleapis.com/css2?family=Josefin+Sans&display=swap" rel="stylesheet">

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
			opacity: 2.0;
		}
		.menu{
			list-style: none;
			display: inline-block;
			padding: 0 15px;
		}
		.menu button{
			text-decoration: none;
			background:lightblue;
			font-size: 25px;
			font-weight: bold;
			color: blue;
			padding: 8px 10px;
			margin-right: 100px;
			border-color: none;
			border-style: none;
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
			font-style: 20px;
			font-weight:bold;
			border:1px solid transparent;
			text-decoration: none;
			font-size: 20px;
			color: white;
		}
		.logout a:hover{
			background: linear-gradient(to bottom , #ff3333 0%, #ff8080 100%);
		}
		.Uname h1{
			padding-top: 27%;
			font-size: 50px;
			text-align: center;
			text-shadow: 1px 1px 2px black, 0 0 25px blue, 0 0 5px darkblue;
			color: #fff;
		}
		.menu button.active{
			background-color: grey;
		}	
		.dropbtn {
			background-color: #4CAF50;
  			color: white;
  			padding: 16px;
  			font-size: 16px;
  			border: none;
		}

		.dropdown {
  			position: relative;
  			display: inline-block;
		}

		.dropdown-content {
  			display: none;
  			position: absolute;
  			background-color: #f1f1f1;
  			min-width: 130px;
  			height: 150px;
  			padding: 6px;
  			box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
  			z-index: 1;
  			padding-top: 30px;
		}

		.dropdown-content a {
  			color: black;
  			padding: 12px 16px;
  			text-decoration: none;
  			display: block;
  			color: darkblue; 	
		}	

		.dropdown-content a:hover {background-color: #ddd;}

		.dropdown:hover .dropdown-content {display: block;}

		.dropdown:hover .dropbtn {background-color: #3e8e41;}

	</style>

	<?php
	include 'dbcon.php';
	?>

</head>
<body>
	<nav class="navbar">
		<div class="logo">
			<img src="images/logo.png">
		</div>

		<div class="menu">
			<div class="dropdown">
 				 <button class="dropbtn">View</button>
 					 <div class="dropdown-content">
    					<a href="vuser.php">USER'S</a>
   						<a href="ngo.php">NGO's</a>
   						<a href="Approval.php">Records</a>
  					</div>
			</div>
		<a href="user.php">
			<button>Donation</button>
		</a>
		<a href="ngoreq.php">
			<button>Ngo Request</button>
		</a>

		</div>
		<div class="logout">
			<a href="Adminlog.php" ><?php include 'Session_files.php' ; ?>SignOut</a>
		</div>

		</nav>
	<div class="Uname">
	<h1>
		<?php
		include 'Session_files.php';
		echo "Welcome ". $adName;
		
		?>
		</h1>
	</div>



</body>
</html>