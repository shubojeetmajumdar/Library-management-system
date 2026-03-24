<?php
session_start();

// DATABASE CONNECTION
$conn = mysqli_connect("localhost", "root", "", "library");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// LOGIN LOGIC
if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $_SESSION['user'] = $email;
        header("Location: dashboard.php"); // next page
    } else {
        echo "<script>alert('Invalid Email or Password');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family: Arial;
        }

        body{
            height:100vh;
            background: url('https://i.pinimg.com/1200x/45/d5/91/45d59165b9abbbf88c67d8288986a810.jpg') no-repeat center center/cover;
        }

        .overlay{
            height:100vh;
            width:100%;
            background: rgba(0,0,0,0.6);
            display:flex;
            justify-content:center;
            align-items:center;
        }

        .box{
            background:white;
            padding:30px;
            border-radius:10px;
            width:300px;
            text-align:center;
        }

        input{
            width:100%;
            padding:10px;
            margin:10px 0;
        }

        button{
            width:100%;
            padding:10px;
            background:#3742fa;
            color:white;
            border:none;
            cursor:pointer;
        }

        button:hover{
            background:#2f3542;
        }
    </style>
</head>

<body>

<div class="overlay">
    <div class="box">
        <h2>Login</h2>

        <form method="POST">
            <input type="email" name="email" placeholder="Enter Email" required>
            <input type="password" name="password" placeholder="Enter Password" required>

            <button type="submit" name="login">Login</button>
        </form>
    </div>
</div>

</body>
</html>