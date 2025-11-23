<?php
include('connection.php');

// Get old values
$editData = null;
if(isset($_GET['edit'])){
    $id = $_GET['edit'];
    $query = mysqli_query($dbconn, "SELECT * FROM products WHERE productId='$id'");
    $editData = mysqli_fetch_assoc($query);
}

// UPDATE
if(isset($_POST['update'])){
    $id = $_POST['productId'];
    $name = $_POST['productName'];
    $cat = $_POST['productCategory'];
    $price = $_POST['productPrice'];
    $ex = $_POST['productExDate'];

    $update = "UPDATE products SET
        productName='$name',
        productCategory='$cat',
        productPrice='$price',
        productExDate='$ex'
        WHERE productId='$id'";

    $result = mysqli_query($dbconn, $update);

    if($result){
        header("Location: home.php");
        exit;
    } else {
        echo "Failed to update";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>

<style>
    body {
        font-family: Arial, sans-serif;
        background: #f5f7fa;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
    }

    .form-container {
        background: #fff;
        padding: 30px;
        width: 380px;
        border-radius: 10px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }

    h2 {
        text-align: center;
        margin-bottom: 15px;
        color: #333;
    }

    label {
        font-weight: bold;
        margin-top: 10px;
        display: block;
        color: #555;
    }

    input {
        width: 100%;
        padding: 10px;
        margin-top: 5px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 14px;
    }

    button {
        width: 100%;
        padding: 12px;
        background: #007bff;
        color: white;
        border: none;
        font-size: 16px;
        border-radius: 6px;
        margin-top: 20px;
        cursor: pointer;
        transition: 0.3s;
    }

    button:hover {
        background: #0056b3;
    }
</style>

</head>
<body>

<div class="form-container">
<h2>Edit Product</h2>

<form method="POST" action="">
    <label>Product ID:</label>
    <input type="number" name="productId"
        value="<?php echo $editData['productId']; ?>" readonly>

    <label>Product Name:</label>
    <input type="text" name="productName"
        value="<?php echo $editData['productName']?>" required>

    <label>Category:</label>
    <input type="text" name="productCategory"
        value="<?php echo $editData['productCategory']; ?>" required>

    <label>Price:</label>
    <input type="number" name="productPrice"
        value="<?php echo $editData['productPrice']; ?>" required>

    <label>Expire Date:</label>
    <input type="date" name="productExDate"
        value="<?php echo $editData['productExDate']; ?>" required>

    <button type="submit" name="update">Update</button>
</form>
</div>

</body>
</html>
