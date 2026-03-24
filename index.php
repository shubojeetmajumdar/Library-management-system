<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Library Management System</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family: Arial, sans-serif;
        }

        body{
            height:100vh;
            background: url('https://i.pinimg.com/1200x/45/ed/16/45ed162e7d39742907b4747b301ae1aa.jpg') no-repeat center center/cover;
        }

        .overlay{
            height:100vh;
            width:100%;
            background: rgba(0,0,0,0.6);
            display:flex;
            justify-content:center;
            align-items:center;
            flex-direction:column;
            color:white;
            text-align:center;
        }

        h1{
            font-size:50px;
            margin-bottom:20px;
        }

        p{
            font-size:18px;
            margin-bottom:30px;
        }

        .btn{
            padding:12px 25px;
            margin:10px;
            border:none;
            background:#ff6b6b;
            color:white;
            font-size:16px;
            border-radius:5px;
            cursor:pointer;
            text-decoration:none;
        }

        .btn:hover{
            background:#ff4757;
        }
    </style>
</head>
<body>

<div class="overlay">
    <h1>Library Management System</h1>
    <p>Manage your books easily and efficiently</p>

    <a href="login.php" class="btn">Login</a>
    <a href="register.php" class="btn">Register</a>
</div>

</body>
</html>