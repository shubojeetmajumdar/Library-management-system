<?php
session_start();

// CHECK LOGIN
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

// DATABASE CONNECTION
$conn = mysqli_connect("localhost", "root", "", "library");

// RETURN BOOK
if (isset($_POST['return'])) {
    $id = $_POST['id'];
    $book_id = $_POST['book_id'];

    // DELETE FROM issued_books
    mysqli_query($conn, "DELETE FROM issued_books WHERE id='$id'");

    // INCREASE BOOK QUANTITY
    mysqli_query($conn, "UPDATE books SET quantity = quantity + 1 WHERE id='$book_id'");

    echo "<script>alert('Book Returned Successfully');</script>";
}

// FETCH ISSUED BOOKS (only for logged-in user)
$user = $_SESSION['user'];

$sql = "SELECT issued_books.id, books.title, books.author, books.id AS book_id
        FROM issued_books
        JOIN books ON issued_books.book_id = books.id
        WHERE issued_books.user_email = '$user'";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Return Book</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family: Arial;
        }

        body{
            height:100vh;
            background: url('https://i.pinimg.com/1200x/28/00/e2/2800e261001eec0af937107f5bb617d8.jpg') no-repeat center center/cover;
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
    <h2>Return Book</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Author</th>
            <th>Action</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['title']; ?></td>
            <td><?php echo $row['author']; ?></td>
            <td>
                <form method="POST">
                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                    <input type="hidden" name="book_id" value="<?php echo $row['book_id']; ?>">
                    <button name="return">Return</button>
                </form>
            </td>
        </tr>
        <?php } ?>

    </table>
</div>

</body>
</html>