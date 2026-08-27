<?php
$host = 'db';
$user = 'rapidcode';
$pass = 'rapidcode123';
$db   = 'ecomdb';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM products";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<!DOCTYPE html>
    <html lang='en'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>E-Commerce Store</title>
        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }
            body {
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                min-height: 100vh;
                padding: 20px;
            }
            .container {
                max-width: 1200px;
                margin: 0 auto;
            }
            h1 {
                text-align: center;
                color: white;
                margin-bottom: 30px;
                font-size: 2.5rem;
                text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
            }
            .products {
                display: grid;
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
                gap: 20px;
            }
            .product-card {
                background: white;
                border-radius: 15px;
                padding: 20px;
                box-shadow: 0 10px 30px rgba(0,0,0,0.2);
                transition: transform 0.3s ease, box-shadow 0.3s ease;
            }
            .product-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 15px 40px rgba(0,0,0,0.3);
            }
            .product-image {
                width: 100%;
                height: 200px;
                background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
                border-radius: 10px;
                display: flex;
                align-items: center;
                justify-content: center;
                margin-bottom: 15px;
                font-size: 3rem;
            }
            .product-name {
                font-size: 1.3rem;
                font-weight: bold;
                color: #333;
                margin-bottom: 10px;
            }
            .product-price {
                font-size: 1.5rem;
                color: #667eea;
                font-weight: bold;
            }
            .footer {
                text-align: center;
                color: white;
                margin-top: 40px;
                padding: 20px;
                background: rgba(255,255,255,0.1);
                border-radius: 10px;
            }
        </style>
    </head>
    <body>
        <div class='container'>
            <h1>🛒 E-Commerce Store</h1>
            <div class='products'>";
    
    while($row = $result->fetch_assoc()) {
        echo "<div class='product-card'>
                <div class='product-image'>📦</div>
                <div class='product-name'>" . htmlspecialchars($row["Name"]) . "</div>
                <div class='product-price'>$" . htmlspecialchars($row["Price"]) . "</div>
              </div>";
    }
    
    echo "  </div>
            <div class='footer'>
                <p>Powered by Docker Compose, Nginx, PHP 8.2, and MariaDB</p>
                <p>© 2024 E-Commerce Demo</p>
            </div>
        </div>
    </body>
    </html>";
} else {
    echo "<!DOCTYPE html>
    <html lang='en'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>No Products</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                display: flex;
                justify-content: center;
                align-items: center;
                min-height: 100vh;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                margin: 0;
            }
            .message {
                background: white;
                padding: 40px;
                border-radius: 15px;
                box-shadow: 0 10px 30px rgba(0,0,0,0.2);
                text-align: center;
            }
            h1 { color: #333; }
        </style>
    </head>
    <body>
        <div class='message'>
            <h1>No products found in database</h1>
        </div>
    </body>
    </html>";
}

$conn->close();
?>
