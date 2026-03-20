<?php
$db = mysqli_connect('localhost', 'root', '', 'blog_admin_db') or die("Database is not connected !");

error_reporting(0);

session_start();

if (isset($_SESSION['Name'])) {
    header("Location: index.php");
}

if (isset($_POST['submit'])) {
    $Name = $_POST['Name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $query = "SELECT * FROM user WHERE email='$email'";
    $result = mysqli_query($db, $query);
    if (!$result->num_rows > 0) {
        $query = "INSERT INTO user (Name, email, password)VALUES ('$Name', '$email', '$password')";
        $result = mysqli_query($db, $query);
        if ($result) {
            echo "<script>alert('Wow! User Registration Completed.')</script>";
            $Name = "";
            $email = "";
            $_POST['password'] = "";
            header("Location: index.php");
        } else {
            echo "<script>alert('Woops! Something Wrong Went.')</script>";
        }
    } else {
        echo "<script>alert('Woops! Email Already Exists.')</script>";
    }
}

?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="blogadmin/images/logo.png" type="image/x-icon">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="style2.css">

    <title>Blog</title>

</head>

<body>

    <div class="container">

        <form action="" method="POST" class="login-email">

            <p class="login-text" style="font-size: 2rem; font-weight: 800;">Register</p>

            <div class="input-group">

                <input type="text" placeholder="Name" name="Name" value="<?php echo $username; ?>" />
            </div>

            <div class="input-group">
                <input type="email" placeholder="Email" name="email" value="<?php echo $email; ?>" required />
            </div>

            <div class="input-group"><input type="password" placeholder="Password" name="password"
                    value="<?php echo $_POST['password']; ?>" required />


            </div>
            <div class="input-group">
                <button name="submit" class="btn">Register</button>
            </div>
            <p class="login-register-text">Have an account? <a href="login.php">Login Here</a>.</p>
        </form>
    </div>
</body>

</html>