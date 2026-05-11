<?php
include '../db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $food_items = [];
    foreach ($_POST['food_items'] as $key => $food_item) {
        $quantity = $_POST['quantity'][$key];
        $food_items[] = "$food_item (Quantity: $quantity)";
    }
    $food_items = implode(", ", $food_items);
    $table_number = $_POST['table_number'];

    $sql = "INSERT INTO orders (food_items, table_number) VALUES ('$food_items', '$table_number')";
    if (mysqli_query($conn, $sql)) {
        echo "Order placed successfully!";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MenuBot - Place Your Order</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background-color: #2c3e50; 
            color: #ecf0f1; 
        }
        .food-item {
            display: inline-block;
            width: 200px; 
            margin: 20px;
            text-align: center;
        }
        .food-image {
            width: 100%; 
            height: auto; 
            border-radius: 10px; 
            transition: transform 0.3s; 
        }
        .food-image:hover {
            transform: scale(1.1); 
        }
        .food-text {
            font-family: 'Arial', sans-serif; 
            font-size: 16px; 
            color: #ffffff; 
            margin-top: 5px; 
        }
        .food-price {
            font-weight: bold; 
            color: #e74c3c; 
        }
        .container {
            max-width: 800px; 
            margin: auto; 
            padding: 20px; 
        }
        h1 {
            text-align: center; 
            color: #f1c40f; 
        }
        h2 {
            text-align: center; 
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Welcome to Menubot Restaurant</h1> 
        <h2>Menu Items</h2>
        <form method="POST">
            <label>Select Food Items:</label><br> 
            <div class="food-item">
                <input type="checkbox" name="food_items[]" value="Pizza" id="pizza">
                <label for="pizza">
                    <img src="images/pissa.jpg" alt="Pizza" class="food-image">
                    <div class="food-text">Pizza</div>
                    <div class="food-price">Rs 10.00</div>
                </label>
                <input type="number" name="quantity[]" min="1" max="10" value="1" placeholder="Quantity">
            </div>
            <div class="food-item">
                <input type="checkbox" name="food_items[]" value="Burger" id="burger">
                <label for="burger">
                    <img src="images/burger.jpg" alt="Burger" class="food-image">
                    <div class="food-text">Burger</div>
                    <div class="food-price">Rs 8.00</div>
                </label>
                <input type="number" name="quantity[]" min="1" max="10" value="1" placeholder="Quantity">
            </div>
            
            <div class="food-item">
                <input type="checkbox" name="food_items[]" value="Pasta" id="pasta">
                <label for="pasta">
                    <img src="images/pasta.jpg" alt="Pasta" class="food-image">
                    <div class="food-text">Pasta</div>
                    <div class="food-price">Rs 12.00</div>
                </label>
                <input type="number" name="quantity[]" min="1" max="10" value="1" placeholder="Quantity">
            </div>
            <div class="food-item">
                <input type="checkbox" name="food_items[]" value="Sushi" id="sushi">
                <label for="sushi">
                    <img src="images/biriyani.jpg" alt="Sushi" class="food-image">
                    <div class="food-text">Sushi</div>
                    <div class="food-price">Rs 15.00</div>
                </label>
                <input type="number" name="quantity[]" min="1" max="10" value="1" placeholder="Quantity">
            </div>
            <div class="food-item">
                <input type="checkbox" name="food_items[]" value="Pizza" id="pizza">
                <label for="pizza">
                    <img src="images/juice.jpg" alt="Pizza" class="food-image">
                    <div class="food-text">Pizza</div>
                    <div class="food-price">Rs 10.00</div>
                </label>
                <input type="number" name="quantity[]" min="1" max="10" value="1" placeholder="Quantity">
            </div>
            <div class="food-item">
                <input type="checkbox" name="food_items[]" value="Pizza" id="pizza">
                <label for="pizza">
                    <img src="images/icecream.jpg" alt="Pizza" class="food-image">
                    <div class="food-text">Ice Cream</div>
                    <div class="food-price">Rs 10.00</div>
                </label>
                <input type="number" name="quantity[]" min="1" max="10" value="1" placeholder="Quantity">
            </div>
            <div class="food-item">
                <input type="checkbox" name="food_items[]" value="Pizza" id="pizza">
                <label for="pizza">
                    <img src="images/friedrice.jpg" alt="Pizza" class="food-image">
                    <div class="food-text">Fried Rice</div>
                    <div class="food-price">Rs 10.00</div>
                </label>
                <input type="number" name="quantity[]" min="1" max="10" value="1" placeholder="Quantity">
            </div>
            <div class="food-item">
                <input type="checkbox" name="food_items[]" value="Pizza" id="pizza">
                <label for="pizza">
                    <img src="images/pancake.jpg" alt="Pizza" class="food-image">
                    <div class="food-text">Pan Cake</div>
                    <div class="food-price">Rs 10.00</div>
                </label>
                <input type="number" name="quantity[]" min="1" max="10" value="1" placeholder="Quantity">
            </div>
            <div class="food-item">
                <input type="checkbox" name="food_items[]" value="Pizza" id="pizza">
                <label for="pizza">
                    <img src="images/coffe.jpg" alt="Pizza" class="food-image">
                    <div class="food-text">Coffe</div>
                    <div class="food-price">Rs 10.00</div>
                </label>
                <input type="number" name="quantity[]" min="1" max="10" value="1" placeholder="Quantity">
            </div>
           

            <br><br>

            <label for="table_number">Table Number:</label>
            <input type="number" name="table_number" required>

            <button type="submit">Place Order</button> 
        </form>

        <br>

        <a href="../admin/dashboard.php">
            <button>Go to Admin Panel</button>
        </a>
    </div>
</body>
</html>
