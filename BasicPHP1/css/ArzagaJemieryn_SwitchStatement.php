<?php
$category = "makeup";

switch ($category){
    case "skincare":
        $message= "You selected: Skincare products.";
        break;
    case "makeup":
        $message= "You selected: Makeup products.";
        break;
    case "hair":
        $message= "You selected: Hair products.";
        break;
    default:
        $message = "Unknown category";    
        break;
}


    $greet = "Thank you for buying";
    $items = 3;
    $cost = 500;

    $subtotal = $cost * $items;
    $tax = ($subtotal / 100) * 12;
    $total = $subtotal + $tax;

    $discounted_items =['Blush', 'Concealer', 'Mascara', 'Bronzer'];

    $tax_rate_str = "12";
    $tax_juggle= ($subtotal / 100) * $tax_rate_str;
    $is_discounted = $total > 1500;

    $discount_message = $is_discounted ? "You qualify for a discount!" : "No discount available"
    

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conditional Statements</title>
    <link rel="stylesheet" type="text/css" href="styles.css">
</head>
<body>
    <nav>
        <a href= "ArzagaJemieryn-ConditionalStatements.php">If else Statements</a>
        <a href= "ArzagaJemieryn_IFStatement.php">If Statements</a>
        <a href= "ArzagaJemieryn_SwitchStatement.php">Switch Statements</a>
        <a href= "ArzagaJemieryn_WhileLOOP.php">While Loop</a>
        <a href= "ArzagaJemieryn_ForLOOP.php">For Loop</a>
        <a href= "ArzagaJemieryn_ForeachLOOP.php">For Each Loop</a>
    </nav>    

    <h1>The Beauty Store</h1>
    <h2>Discounted Items!</h2>
    <ul>
        <?php foreach ($discounted_items as $item): ?>
            <li><?= $item ?></li>
        <?php endforeach; ?>
    </ul>
    
    <h2>Shopping Cart</h2>
    <table>
        <tr>
            <th>Items</th>
            <th>Cost per Item</th>
            <th>Subtotal</th>
            <th>Tax (12%)</th>
            <th>Total</th>
        </tr>
        <tr>
            <td><?= $items ?></td>
            <td><?= $cost ?></td>
            <td><?= $subtotal ?></td>
            <td><?= $tax_juggle ?></td>
            <td><strong><?= $total ?></strong></td>
        </tr>        
    </table> 

    <h2>Category Result</h2>
    <p><strong><?= $message ?></strong></p>

<?php include 'footer.php';?>       
    
</body>
</html>