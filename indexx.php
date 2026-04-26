<?php
    
    include("dbconnect.php");
 
?>

<?php
// define variables and set to empty values
$nameErr = $emailErr = $countryErr = "";
$name = $email = $message = $country = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  if (empty($_POST["name"])) {
    $nameErr = "Name is required";
  } else {
    $name = test_input($_POST["name"]);
    // check if name only contains letters and whitespace
    if (!preg_match("/^[a-zA-Z-' ]*$/",$name)) {
      $nameErr = "Only letters and white space allowed";
    }
  }
  
  if (empty($_POST["email"])) {
    $emailErr = "Email is required";
  } else {
    $email = test_input($_POST["email"]);
    // check if e-mail address is well-formed
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      $emailErr = "Invalid email format";
    }
  }
    
  if (empty($_POST["country"])) {
    $countryErr = "Name is required";
  } else {
    $country = test_input($_POST["country"]);
    // check if name only contains letters and whitespace
    if (!preg_match("/^[a-zA-Z-' ]*$/",$country)) {
      $countryErr = "Only letters and white space allowed";
    }
  }

  if (empty($_POST["message"])) {
    $message = "";
  } else {
    $message = test_input($_POST["message"]);
  }

  
}

function test_input($data) {
  $data = trim($data);
  $data = stripslashes($data);
  
  return $data;
}
?>
 
<html>
<head>
    <title></title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
    
 
    <style>
        
 
    .form-container{
        position: absolute;
        top: 15vh;
           background: #fff;
           padding: 50px;
        border-radius: 19px;
        box-shadow: 0px 0px 10px 0px #000;
        background: transparent;
        }
    input[type="text"],
    textarea[name="message"],
    input[type="email"]{
        
        padding: 10px;
    }
    .buttonholder{
        text-align: center;
        margin-top: 10px;
 
    }
    .bg{
    background-image: url("images/corona5.jpg");
    width: 100%;
    height: 100vh;
    background-size: 200%;
}
    .form-container{
        opacity: 0.5;
    }
    .form-container:hover{
        opacity: 1.0;
        
    }
    .form-group{
        font-style: italic;
        font-weight: bold;
    }
    
    </style>
    
</head>
<body>
    <div class="container-fluid bg">
        <div class="row justify-content-center">
            <div class="col-12 col-sm-6 col-md-3">
                <div class="forms">
                    <form class="form-container"  action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="post" name="user">
                        <div class="form-group">
                        Name: <input type="text" name="name" value="" placeholder="Enter name"><span class="error">* <?php echo $nameErr;?></span><br><br>
                        </div>
                        <div class="form-group">
                        Country: <input type="text" name="country" value="" placeholder="Enter country"><span class="error"><?php echo $countryErr;?></span><br><br>
                        </div>
                        <div class="form-group">
                        Email: <input type="email" name="email" value="" placeholder="Enter email"><span class="error">* <?php echo $emailErr;?></span><br><br>
                        </div>
                        <div class="form-group">
                        Feedback: <textarea name="message" placeholder="Please give feedback"></textarea><br>
                        </div>
                        <div class="buttonholder">
                        <button type="submit" class="btn btn-danger btn-block">Submit</button>
                        </div>
                </form>
            </div>
        </div>
    </div>
    </div>
 
    <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js" integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6" crossorigin="anonymous"></script>
 
</body>
</html>
<?php
    
    include("dbconnect.php");
 
?>
 
<html>
<head>
    <title></title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
    
 
    <style>
        
 
    .form-container{
        position: absolute;
        top: 15vh;
           background: #fff;
           padding: 50px;
        border-radius: 19px;
        box-shadow: 0px 0px 10px 0px #000;
        background: transparent;
        }
    input[type="text"],
    textarea[name="message"],
    input[type="email"]{
        
        padding: 10px;
    }
    .buttonholder{
        text-align: center;
        margin-top: 10px;
 
    }
    .bg{
    background-image: url("images/corona5.jpg");
    width: 100%;
    height: 100vh;
    background-size: 200%;
}
    .form-container{
        opacity: 0.5;
    }
    .form-container:hover{
        opacity: 1.0;
        
    }
    .form-group{
        font-style: italic;
        font-weight: bold;
    }
    
    </style>
    
</head>
<body>
    <div class="container-fluid bg">
        <div class="row justify-content-center">
            <div class="col-12 col-sm-6 col-md-3">
                <div class="forms">
                    <form class="form-container" action="users_team.php" method="post" name="user">
                        <div class="form-group">
                        Name: <input type="text" name="name" value="" placeholder="Enter name"><br><br>
                        </div>
                        <div class="form-group">
                        Country: <input type="text" name="country" value="" placeholder="Enter country"><br><br>
                        </div>
                        <div class="form-group">
                        Email: <input type="email" name="email" value="" placeholder="Enter email"><br><br>
                        </div>
                        <div class="form-group">
                        Feedback: <textarea name="message" placeholder="Please give feedback"></textarea><br>
                        </div>
                        <div class="buttonholder">
                        <button type="submit" class="btn btn-danger btn-block">Submit</button>
                        </div>
                </form>
            </div>
        </div>
    </div>
    </div>
 
    <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js" integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6" crossorigin="anonymous"></script>
 
</body>
</html>
