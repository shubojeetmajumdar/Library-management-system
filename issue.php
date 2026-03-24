<?php
session_start();

// CHECK LOGIN
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

// DATABASE CONNECTION
$conn = mysqli_connect("localhost", "root", "", "library");

// ISSUE BOOK
if (isset($_POST['issue'])) {
    $book_id = $_POST['book_id'];
    $user_email = $_SESSION['user'];
    $date = date("Y-m-d");

    // INSERT INTO issued_books
    $sql1 = "INSERT INTO issued_books (user_email, book_id, issue_date)
             VALUES ('$user_email', '$book_id', '$date')";
    mysqli_query($conn, $sql1);

    // REDUCE BOOK QUANTITY
    $sql2 = "UPDATE books SET quantity = quantity - 1 WHERE id='$book_id' AND quantity > 0";
    mysqli_query($conn, $sql2);

    echo "<script>alert('Book Issued Successfully');</script>";
}

// FETCH BOOKS
$result = mysqli_query($conn, "SELECT * FROM books");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Issue Book</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family: Arial;
        }

        body{
            height:100vh;
            background: url('https://i.pinimg.com/736x/0f/25/32/0f253205a2f95d2063172a97d206bede.jpg') no-repeat center center/cover;
        }

        .overlay{
            background: rgba(0,0,0,0.7);
            height:100%;
            width:100%;
            padding:30px;
            color:white;
            text-align:center;
        }

        h2{
            margin-bottom:20px;
        }

        table{
            width:80%;
            margin:20px auto;
            border-collapse:collapse;
            background:white;
            color:black;
        }

        th, td{
            padding:10px;
            border:1px solid #ccc;
        }

        button{
            padding:5px 10px;
            background:#1e90ff;
            color:white;
            border:none;
            cursor:pointer;
        }

        button:hover{
            background:#3742fa;
        }
    </style>
</head>

<body>

<div class="overlay">
    <h2>Issue Book</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Author</th>
            <th>Quantity</th>
            <th>Action</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['title']; ?></td>
            <td><?php echo $row['author']; ?></td>
            <td><?php echo $row['quantity']; ?></td>
            <td>
                <form method="POST">
                    <input type="hidden" name="book_id" value="<?php echo $row['id']; ?>">
                    <button name="issue">Issue</button>
                </form>
            </td>
        </tr>
        <?php } ?>

    </table>
</div>

</body>
</html>