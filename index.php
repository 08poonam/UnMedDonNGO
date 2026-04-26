<!DOCTYPE html>
<html>
<head>
	<title>Unused Medicine Donation For Ngo</title>
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="stylesheet" type="text/css" href="CSS/stindex.css">
	
	<link href="https://fonts.googleapis.com/css2?family=Josefin+Sans&display=swap" rel="stylesheet">
	
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.0/animate.min.css"/>

	<link rel="stylesheet" type="text/css" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">

	<style type="text/css">

		.active, .a1:hover {border-bottom: 2px solid #bf55ec;
	color: #bf55ec;
		}
		.content-box{
			background: #f4f3ff;
			height: 100%;
			width: 100%;
			margin-bottom: 90px;
		}
		h1{
			text-align: center;
			padding-top: 100px;
			font-size: 40px;
		}
		h1::after{
			content: '';
			background: #ff4d73;
			display: block;
			height: 3px;
			width: 170px;
			margin: 20px auto 50px;
		}
		/* Float four columns side by side */
		.column {
			float: left;
  			width: 25%;
  			padding: 0 6px;
  			margin-left:100px;
		}

		/* Remove extra left and right margins, due to padding */
		.row {margin: 0 -10px;}

		/* Clear floats after the columns */
		.row:after {
			content: "";
  			display: table;
  			clear: both;
		}
		#about{
			font-size: 20px;
		}

		/* Responsive columns */
		@media screen and (max-width: 600px) {
			.column {
    			width: 100%;
    			display: block;
    			margin-bottom: 40px;
  			}
		}

		/* Style the counter cards */
		.card {
  			box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2);
  			padding: 30px;
  			text-align: center;
  			background-color: #f1f1f1;
		}
		#c1{
  			padding: 60px;
  			background-color: #f1f1f1;
		}
	</style>




</head>
<body>

<header>
	<div class="main-header">
		<div class="logo">
			<img src="images/logo.png">
		</div>
		<div>
			<nav id="myDIV">
				<a class="a1 active" href="index.php">Home</a>
				<a class="a1" href="Adminlog.php">Admin</a>
				<a class="a1" href="Ngolog.php">NGO</a>
				<a class="a1" href="Userlog.php">Users</a>
				<a class="a1" href="#about">About</a>
			</nav>
		</div>
	</div>

	<main>
		<section class="left-sec">
			<figure>
				<img src="images/med.png" class="text1">
				<p style="padding-top: 33px;"><b><i>Share Medicine Share Life</i></b></p>
			</figure>
		</section>

		<section class="right-sec">
			<figure>
				<img src="images/backg1.jpg">
			</figure>
		</section>
	</main>
	<!------------About---------------->
	<section class="about" id="about">
		<div class="content-box">
			<div class="container">
				<h1>About</h1>
				<div class="row about">
					<div class="row">
  						<div class="column">
						    <div class="card" id="c1">
						      <h3>Why Medicine?</h3><br>
						      <br>
						      <p>Our Health Is A Fundamental Part Of Being Human. Without It, We Have Nothing.</p>
						    </div>
						</div>

  						<div class="column">
    						<div class="card">
    						  <h3>Our Vision</h3>
    						  <br>
    						  <br>
    						  <p>Medicine-Donation.org Drives The Future Of Healthcare By Connecting People With Surplus Medications. Our System Is Built To Ensure Compliance And Provide Full Liability Protection.
    						  </p>
    						</div>
  						</div>
  	
  						<div class="column">
    						<div class="card">
    						  <h3>Join Us</h3>
    						  <br>
    						  <br>
    						  <p>You Can Join Us Easily With Different Aspects To Become A Part Of The Impact. You Can Be A Donator,Volunteer,Executive,Pharmacist Or Any Non Governmental Organizations.</p>
    						</div>
    					</div>
    				</div>
				</div>
				<br><br><br><br><br><br><br><br><br><br><br><br>
				
			</div>
		</div>
	</section>
</header>
<script>
// Add active class to the current button (highlight it)
var header = document.getElementById("myDIV");
var an = header.getElementsByClassName("a1");
for (var i = 0; i < an.length; i++) {
  an[i].addEventListener("click", function() {
  var current = document.getElementsByClassName("active");
  current[0].className = current[0].className.replace(" active", "");
  this.className += " active";
  });
}
</script>


</body>
</html>