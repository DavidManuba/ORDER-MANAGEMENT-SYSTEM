<?php
session_start();

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: index.php");
    exit;
}

$username = $_SESSION['username'];
$order_message = "";
$message_class = "";
$receipt_content = ""; // New variable to hold the HTML content of the receipt

// Canteen Menu and Prices (UPDATED MENU)
$menu = [
    "Kikiam" => 40,
    "Fishball" => 50,
    "Corndog" => 50,
    "Fried Tofu" => 60,
    "Hotdog" => 35
];

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_order'])) {
    $item = $_POST['order_item'];
    $quantity = (int)$_POST['quantity'];
    $cash = (float)$_POST['cash'];

    if (isset($menu[$item]) && $quantity > 0) {
        $price = $menu[$item];
        $total_cost = $price * $quantity;
        $change = 0;

        if ($cash >= $total_cost) {
            $change = $cash - $total_cost;
            $order_message = "✅ Order successful! See your receipt below.";
            $message_class = "success";

            // --- RECEIPT GENERATION LOGIC ---
            $receipt_content = "
                <div class='receipt-box'>
                    <h3>💰 OFFICIAL RECEIPT</h3>
                    <p>Customer: <strong>" . htmlspecialchars($username) . "</strong></p>
                    <hr>
                    <table class='receipt-table'>
                        <tr>
                            <td>Item:</td>
                            <td><strong>" . htmlspecialchars($item) . "</strong></td>
                        </tr>
                        <tr>
                            <td>Price/Unit:</td>
                            <td>" . number_format($price, 2) . " PHP</td>
                        </tr>
                        <tr>
                            <td>Quantity:</td>
                            <td>" . $quantity . "</td>
                        </tr>
                        <tr>
                            <td><strong style='font-size: 1.1em;'>TOTAL:</strong></td>
                            <td><strong style='font-size: 1.1em;'>" . number_format($total_cost, 2) . " PHP</strong></td>
                        </tr>
                        <tr>
                            <td>Cash Tendered:</td>
                            <td>" . number_format($cash, 2) . " PHP</td>
                        </tr>
                        <tr>
                            <td><strong style='font-size: 1.1em; color: green;'>CHANGE:</strong></td>
                            <td><strong style='font-size: 1.1em; color: green;'>" . number_format($change, 2) . " PHP</strong></td>
                        </tr>
                    </table>
                    <hr>
                    <p class='thank-you'>Thank you for ordering!</p>
                </div>
            ";
            // ---------------------------------

        } else {
            $order_message = "❌ Cash is insufficient. Total cost is " . $total_cost . " PHP.";
            $message_class = "error";
        }
    } else {
        $order_message = "❌ Please select an item and enter a valid quantity.";
        $message_class = "error";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Canteen Order</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .username-highlight { color: #007bff; font-weight: bold; }
        .order-form {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 10px;
            align-items: center;
            margin-top: 15px;
        }
        .order-form label { text-align: right; }
        .order-form input, .order-form select { grid-column: 2 / 3; }
        .order-form button { grid-column: 1 / 3; }
        .menu-list { list-style: disc; margin-left: 20px; padding: 0; }
        .order-header { text-align: center; }

        /* --- New Receipt Styles --- */
        .receipt-box {
            border: 2px dashed #333;
            padding: 15px;
            margin-bottom: 20px;
            background-color: #f9f9f9;
            text-align: center;
        }
        .receipt-table {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0;
            text-align: left;
        }
        .receipt-table td {
            padding: 5px 0;
        }
        .receipt-table td:last-child {
            text-align: right;
        }
        .thank-you {
            font-style: italic;
            margin-top: 10px;
        }
        /* -------------------------- */
    </style>
</head>
<body>
    <div class="container">
        <h2 class="order-header">Welcome to the Canteen, <span class="username-highlight"><?php echo htmlspecialchars($username); ?></span></h2>
        
        <a href="logout.php" style="margin-bottom: 20px;">Logout</a>

        <?php echo $receipt_content; ?>

        <?php if ($order_message): ?>
            <div class="message <?php echo $message_class; ?>"><?php echo $order_message; ?></div>
        <?php endif; ?>

        <h3>Menu & Prices:</h3>
        <ul class="menu-list">
            <?php foreach ($menu as $item => $price): ?>
                <li><?php echo $item; ?> - **<?php echo $price; ?> PHP**</li>
            <?php endforeach; ?>
        </ul>
        
        <hr>
        
        <form method="post" action="order.php" class="order-form">
            <label for="order_item">Choose Order:</label>
            <select id="order_item" name="order_item" required>
                <?php foreach (array_keys($menu) as $item): ?>
                    <option value="<?php echo $item; ?>"><?php echo $item; ?></option>
                <?php endforeach; ?>
            </select>
            
            <label for="quantity">Quantity:</label>
            <input type="number" id="quantity" name="quantity" min="1" value="1" required>
            
            <label for="cash">Cash Tendered:</label>
            <input type="text" id="cash" name="cash" placeholder="Enter cash amount" required>
            
            <button type="submit" name="submit_order">Submit Order</button>
        </form>
        
    </div>
</body>
</html>