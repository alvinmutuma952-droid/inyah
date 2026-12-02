<?php

session_start();

require_once "includes/db.php";


$message = "";


if(isset($_POST['register'])){


    $fullname = mysqli_real_escape_string($conn,$_POST['fullname']);

    $email = mysqli_real_escape_string($conn,$_POST['email']);

    $phone = mysqli_real_escape_string($conn,$_POST['phone']);

    $password = $_POST['password'];

    $confirm = $_POST['confirm_password'];



    // Check passwords

    if($password != $confirm){

        $message = "Passwords do not match";


    }else{


        // Check existing email

        $check = $conn->query("
        SELECT * FROM users 
        WHERE email='$email'
        ");


        if($check->num_rows > 0){


            $message = "Email already exists";


        }else{


            $hashed_password = password_hash(
                $password,
                PASSWORD_DEFAULT
            );


            $insert = $conn->query("

            INSERT INTO users
            (
            fullname,
            email,
            phone,
            password
            )

            VALUES

            (
            '$fullname',
            '$email',
            '$phone',
            '$hashed_password'
            )

            ");


            if($insert){


                header("Location: login.php");

                exit();


            }else{

                $message="Registration failed";

            }


        }


    }


}

?>


<!DOCTYPE html>

<html>

<head><meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Create Account | INYAH Solutions</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


<link rel="stylesheet" href="css/style.css">


</head>


<body>


<div class="auth-container">

    <div class="auth-card">

        <div class="auth-image">

<img src="images/login-bg.jpg">


<div class="overlay">


<h1>
INYAH SOLUTIONS
</h1>


<p>
Financial • Energy • Mobility Solutions
</p>


</div>


</div>



<div class="auth-form">


<h2>
Create Your Account
</h2>


<p class="text-muted">
Join INYAH Solutions today
</p>



<?php if($message): ?>

<div class="alert alert-danger">

<?= $message; ?>

</div>

<?php endif; ?>



<form method="POST">


<div class="mb-3">

<label>
Full Name
</label>

<input 
type="text"
name="fullname"
class="form-control"
required>

</div>



<div class="mb-3">

<label>
Email Address
</label>

<input 
type="email"
name="email"
class="form-control"
required>

</div>



<div class="mb-3">

<label>
Phone Number
</label>

<input 
type="text"
name="phone"
class="form-control"
required>

</div>



<div class="mb-3">

<label>
Password
</label>

<input 
type="password"
name="password"
class="form-control"
required>

</div>



<div class="mb-3">

<label>
Confirm Password
</label>

<input 
type="password"
name="confirm_password"
class="form-control"
required>

</div>



<button 
name="register"
class="btn btn-primary w-100">

Create Account

</button>



<p class="mt-3 text-center">

Already have an account?

<a href="login.php">
Login
</a>

</p>


</form>


        </div> <!-- auth-form -->

    </div> <!-- auth-card -->

</div> <!-- auth-container -->

</body>

</html>