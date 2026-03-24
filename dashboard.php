<?php
session_start();

// CHECK LOGIN
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family: Arial;
        }

        body{
            height:100vh;
            background: url('https://i.pinimg.com/1200x/f7/24/9a/f7249ad37f17039c1c05c1bf16e3eb4c.jpg') no-repeat center center/cover;
        }

        .overlay{
            height:100vh;
            width:100%;
            background: rgba(0,0,0,0.7);
            display:flex;
            justify-content:center;
            align-items:center;
            flex-direction:column;
            color:white;
            text-align:center;
        }

        h1{
            margin-bottom:20px;
        }

        .btn{
            padding:12px 25px;
            margin:10px;
            border:none;
            background:#ff4757;
            color:white;
            font-size:16px;
            border-radius:5px;
            cursor:pointer;
            text-decoration:none;
        }

        .btn:hover{
            background:#e84118;
        }
    </style>
</head>

<body>

<div class="overlay">
    <h1>Welcome, <?php echo $_SESSION['user']; ?> 🎉</h1>

    <a href="books.php" class="btn">View Books</a>
    <a href="issue.php" class="btn">Issue Book</a>
    <a href="return.php" class="btn">Return Book</a>
    <a href="logout.php" class="btn">Logout</a>
</div>

</body>
</html>