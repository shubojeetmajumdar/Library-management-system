<?php
session_start();

// CHECK LOGIN
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

// DATABASE CONNECTION
$conn = mysqli_connect("localhost", "root", "", "library");

if (!$conn) {
    die("Connection failed");
}

// ADD BOOK
if (isset($_POST['add'])) {
    $title = $_POST['title'];
    $author = $_POST['author'];
    $quantity = $_POST['quantity'];

    $sql = "INSERT INTO books (title, author, quantity) 
            VALUES ('$title', '$author', '$quantity')";
    mysqli_query($conn, $sql);
}

// FETCH BOOKS
$result = mysqli_query($conn, "SELECT * FROM books");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Books</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family: Arial;
        }

        body{
            height:100vh;
            background: url('https://i.pinimg.com/1200x/43/51/14/435114cf0b0c9c80197f1ece7125d2c0.jpg') no-repeat center center/cover;
        }

        .overlay{
            background: rgba(0,0,0,0.7);
            min-height:100vh;
            padding:30px;
            color:white;
        }

        h2{
            text-align:center;
            margin-bottom:20px;
        }

        .form-box{
            background:white;
            padding:20px;
            width:300px;
            margin:auto;
            border-radius:10px;
            color:black;
        }

        input{
            width:100%;
            padding:10px;
            margin:10px 0;
        }

        button{
            width:100%;
            padding:10px;
            background:#2ed573;
            color:white;
            border:none;
            cursor:pointer;
        }

        table{
            width:80%;
            margin:30px auto;
            border-collapse:collapse;
            background:white;
            color:black;
        }

        th, td{
            padding:10px;
            border:1px solid #ccc;
            text-align:center;
        }
    </style>
</head>

<body>

<div class="overlay">

    <h2>Books Management</h2>

    <!-- ADD BOOK FORM -->
    <div class="form-box">
        <form method="POST">
            <input type="text" name="title" placeholder="Book Title" required>
            <input type="text" name="author" placeholder="Author" required>
            <input type="number" name="quantity" placeholder="Quantity" required>

            <button type="submit" name="add">Add Book</button>
        </form>
    </div>

    <!-- BOOK TABLE -->
    <table>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Author</th>
            <th>Quantity</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['title']; ?></td>
            <td><?php echo $row['author']; ?></td>
            <td><?php echo $row['quantity']; ?></td>
        </tr>
        <?php } ?>

    </table>

</div>

</body>
</html>