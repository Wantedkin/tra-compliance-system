<?php

session_start();

include 'db.php';


$error = "";


if(isset($_POST['login'])){

    $email = mysqli_real_escape_string(
        $conn,
        $_POST['email']
    );

    $password = mysqli_real_escape_string(
        $conn,
        $_POST['password']
    );


    $query = "SELECT * FROM users
              WHERE email='$email'
              AND password='$password'";


    $result = mysqli_query($conn, $query);


    if(mysqli_num_rows($result) > 0){

        $user = mysqli_fetch_assoc($result);


        $_SESSION['user_id'] = $user['user_id'];

        $_SESSION['fullname'] = $user['fullname'];

        $_SESSION['email'] = $user['email'];


        header("Location: dashboard.php");
        exit();

    } else {

        $error = "Invalid email or password";

    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>

        Login - TRA Compliance System

    </title>


    <!-- Bootstrap -->

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">


    <!-- Font Awesome -->

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">


    <!-- CSS -->

    <link rel="stylesheet"
          href="style.css">

</head>

<body>


<div class="login-container">

    <div class="login-box">

        <h2>

            TRA Compliance System

        </h2>



        <?php if($error != ""){ ?>

            <div class="alert alert-danger">

                <?php echo $error; ?>

            </div>

        <?php } ?>



        <form method="POST">


            <div class="mb-4">

                <label class="mb-2">

                    Email Address

                </label>

                <input type="email"
                       name="email"
                       class="form-control"
                       required>

            </div>



            <div class="mb-4">

                <label class="mb-2">

                    Password

                </label>

                <input type="password"
                       name="password"
                       class="form-control"
                       required>

            </div>



            <button type="submit"
                    name="login"
                    class="btn btn-custom w-100">

                <i class="fa fa-sign-in"></i>

                Login

            </button>

        </form>

    </div>

</div>

</body>

</html>