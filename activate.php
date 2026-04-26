<!DOCTYPE html>
<html>
<head>
	<title></title>
	<style type="text/css">
		*{
			margin:0;padding: 0;
			box-sizing: border-box;
		}
		.main_div{
			width:100%;
			height: 100vh;
			position: relative;
		}
		.box{
			background:transparent;
			width: 400px;
			position: absolute;
			top: 30%;
			left: 50%;
			transform: translate(-50%,-50%);
			padding: 50px;
			border-style: solid;
			border-color: grey;
			border-radius: 10px;
		}
		.box h1{
			font-size: 25px;
			margin-bottom: 30px;
			color: blue;
			text-align: center;
			text-transform: capitalize;
		}

		.box .inputBox{
			position: relative;
		}

		.box .inputBox input{
			width: 100%;
			padding: 10px;
			font-size: 16px;
			color: #000000;
			letter-spacing: 1px;
			margin-bottom: 30px;
			border: none;
			border-bottom: 1px solid #000000;
			background: transparent;
			outline: none;
		}

		.box .inputBox label{
			position: absolute;
			top: 0;
			left: 0;
			letter-spacing: 1px;
			padding: 10px 0;
			font-size: 16px;
			color: blue;
			transition:0.5s;
		}

		.box .inputBox input:focus ~ label,
		.box .inputBox input:valid ~ label{
			top: -20px;
			left:0;
			color: #03a9f4;
			font-size: 12px;
		}

		.box input[type="submit"]{
			background: transparent;
			border:none;
			outline: none;
			color: #fff;
			background:#03a9f4;
			padding: 9px 20px;
			border-radius: 5px;
			font-size: 20px;
			cursor: pointer;
		}
		.buttonholder{
			text-align: center;
			margin-top: 10px;
		}

		input[type="submit"]:hover{
			color: #fff;
			background-color:#4ec6fd;
		}

		.buttonholder a{
			color:#3333ff;
		}
		.buttonholder a:hover{
			color:#9999ff;
		}
	</style>

</head>
<body>
	<div class="main_div">
        <div class="box">
          <h1>Set Your Password</h1>
          <form action="" method="POST">

            <div class="inputBox">
              <input type="password" name="newpass" class="form-control" autocomplete="off" required  >
              <label>New Password</label>
            
            </div>

            <div class="inputBox">
              <input type="password" name="Rppass" class="form-control" autocomplete="off" required  >
              <label>Repeat Password</label>
          </div>

            <div class="buttonholder">
              <input type="Submit" name="submit" value="Send Mail">
              <br>
              <br>
              <br>
          	</div>
          </form>
      </div>
  </div>
</body>
</html>