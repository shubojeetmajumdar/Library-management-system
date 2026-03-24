<?php
// DATABASE CONNECTION
$conn = mysqli_connect("localhost", "root", "", "library");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// REGISTER LOGIC
if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "INSERT INTO users (name, email, password) 
            VALUES ('$name', '$email', '$password')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Registered Successfully');</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>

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
            background:#ff4757;
            color:white;
            border:none;
            cursor:pointer;
        }

        button:hover{
            background:#e84118;
        }
    </style>
</head>

<body>

<div class="overlay">
    <div class="box">
        <h2>Register</h2>

        <form method="POST">
            <input type="text" name="name" placeholder="Enter Name" required>
            <input type="email" name="email" placeholder="Enter Email" required>
            <input type="password" name="password" placeholder="Enter Password" required>

            <button type="submit" name="register">Register</button>
        </form>
    </div>
</div>

</body>
</html>