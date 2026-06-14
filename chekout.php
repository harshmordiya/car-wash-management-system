<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - CAR Wash </title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-image: url('pic6.jpeg'); 
            background-size: cover;
            background-repeat: no-repeat;
            background-color:silver;
            background-size: cover;
            margin: 0;
            padding: 0;
        }

        .checkout-container {
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background-color:white;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        
        p {
            font-size: 1.2em;
            color: #333;
        }

        a {
            display: inline-block;
            padding: 10px 20px;
            background-color: red;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
        }

        a:hover {
            background-color: #f1948a;
        }

    </style>
</head>
<body>

    <div class="checkout-container">
        <h2>Thank You for selcting your plan!</h2>
        <p>Your Plan has been successfully.</p>
        <p>We appreciate your business.</p>
        <a href="home.php">Continue</a>
    </div>

</body>
</html>

<?php
// Clear the cart after successful checkout
unset($_SESSION['cart']);
?>