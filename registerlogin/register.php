<?php
session_start();
include("connect.php");
//echo ($_SESSION["registererror"]["email"]);
function checkerror($input)
{
    if (isset($_SESSION["registererror"][$input])) {
        return $_SESSION["registererror"][$input];
    }
    return false;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f5f7fa;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .register-box {
            width: 100%;
            max-width: 380px;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .register-box h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        .register-box input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 15px;
        }

        .register-box input:focus {
            border-color: #3498db;
            outline: none;
        }

        .register-box button {
            width: 100%;
            padding: 12px;
            background: #3498db;
            border: none;
            border-radius: 6px;
            color: white;
            font-size: 16px;
            cursor: pointer;
            margin-top: 10px;
        }

        .register-box button:hover {
            background: #2980b9;
        }

        .login-link {
            text-align: center;
            margin-top: 15px;
            color: #555;
        }

        .login-link a {
            color: #3498db;
            text-decoration: none;
        }
    </style>
</head>

<body>
    <?php
    $email = $_SESSION["old_data"]["email"] ?? null;

    $data=mysqli_query($conn,"select email from users where email='$email'");
    if(mysqli_num_rows($data)>0){
        echo "<script>alert('Email already exists!');</script>";
    }
    ?>

    <form class="register-box" action="handlerregister.php" method="POST">
        <h2>Register</h2>


        <input type="text" name="username" placeholder="Username"
            value="<?php
                    if (isset($_SESSION['old_data']['username'])) {
                        echo $_SESSION['old_data']['username'];
                    }  ?>">

        <small style="color:red"><?php echo checkerror("username") ? checkerror("username") : "" ?></small>


        <input type="text" name="email" placeholder="Email"
            value="<?php
                    if (isset($_SESSION['old_data']['email'])) {
                        echo $_SESSION['old_data']['email'];
                    }  ?>">
        <small style="color:red"><?php echo checkerror("email") ? checkerror("email") : "" ?></small>


        <input type="password" name="password" placeholder="Password">
        <small style="color:red"><?php echo checkerror("password") ? checkerror("password") : "" ?></small>


        <input type="password" name="confirmpassword" placeholder="Password">
        <small style="color:red"><?php echo checkerror("confirmpassword") ? checkerror("confirmpassword") : "" ?></small>


        <button type="submit">Create Account</button>

        <p class="login-link">Already have an account? <a href="login.php">Login</a></p>
    </form>

</body>

</html>


<?php unset($_SESSION["registererror"]) ?>
<?php unset($_SESSION["old_data"]) ?>


