<?php
$age = 17;
$member = true;
$counter = 1;
$limit = 4;

if ($age < 18){
    $age_message = "You are eligible for a student discount!";
} else {
    $age_message = "Regular pricing applies.";    
}

if ($member){
    $member_message = "Thankyou for being a loyal member!";
} else {    
    $member_message = "Join our membership for more benefits!";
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

    $discount_message = $is_discounted ? "You qualify for a discount!" : "No discount available";
    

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
    
    <h1>Items</h1>
    <ul>
        <?php while ($counter <= $limit): ?><li>
             Item Number <?= $counter ?>: <?= $discounted_items[$counter - 1] ?>
            <?php $counter++; ?>
        <?php endwhile; ?>    
    </ul>    
    
    <h2>Customer Information</h2>
    <ul>
        <li><?= $age_message ?></li>
        <li><?= $member_message ?></li>
        <li><?= $discount_message ?></li>
    </ul> 

<?php include 'footer.php';?>       
    
</body>
</html>