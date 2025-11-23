<?php
include('connection.php');

if(isset($_POST['save'])){
    $id = $_POST['productId'];
    $name = $_POST['productName'];
    $cat = $_POST['productCategory'];
    $price = $_POST['productPrice'];
    $ex = $_POST['productExDate'];

    $insert = "INSERT INTO products (productId, productName, productCategory, productPrice, productExDate)
               VALUES ('$id', '$name', '$cat', '$price', '$ex')";

    $result = mysqli_query($dbconn, $insert);

    if($result){
        header("Location: home.php");
        exit;
    } else {
        echo "Insert failed";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product</title>
    <style>
        /* General body styling */
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #6a11cb, #2575fc);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
        }

        /* Form container */
        .form-container {
            background: #fff;
            padding: 30px 40px;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
            width: 380px;
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #333;
        }

        /* Labels */
        label {
            font-weight: bold;
            margin-top: 10px;
            display: block;
            color: #555;
        }

        /* Input fields */
        input {
            width: 100%;
            padding: 12px;
            margin-top: 5px;
            margin-bottom: 15px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 14px;
        }

        /* Button styling */
        button {
            width: 100%;
            padding: 14px;
            background-color: #2575fc;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        button:hover {
            background-color: #6a11cb;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Add New Product</h2>

    <form method="POST" action="">
        <label>Product ID:</label>
        <input type="text" name="productId" required>

        <label>Product Name:</label>
        <input type="text" name="productName" required>

        <label>Category:</label>
        <input type="text" name="productCategory" required>

        <label>Price:</label>
        <input type="number" name="productPrice" required>

        <label>Expire Date:</label>
        <input type="date" name="productExDate" required>

        <button type="submit" name="save">Save</button>
    </form>
</div>

</body>
</html>
