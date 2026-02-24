<?php



// USER DEFINED FUNCTIONS 

// function to compute subtotal
function subtotal($price, $qty) {
  return $price * $qty;
}

// function to compute discount (10% if subtotal is greater than 1000)
function discount($sub) {
  if ($sub > 1000) {
    return $sub * 0.10;
  } else {
    return 0;
  }
}

// function to compute tax (12%)
function tax($amount) {
  return $amount * 0.12;
}

// function to compute final amount
function finalAmount($sub, $disc, $tax) {
  return $sub - $disc + $tax;
}

// function to format money
function formatMoney($value) {
  return "₱" . number_format(round($value, 2), 2);
}

// GETTING FORM DATA 
$item = strtoupper($_POST['item_name']); // built-in function
$price = (float) $_POST['price'];
$qty = (int) $_POST['quantity'];
$length = strlen($item); // built-in function

// COMPUTATION 
$sub = subtotal($price, $qty);
$disc = discount($sub);
$taxAmount = tax($sub - $disc);
$total = finalAmount($sub, $disc, $taxAmount);

?>

<!DOCTYPE html>
<html>

<head>

  <title>Transaction Result</title>
  <link rel="stylesheet" href="style.css">

</head>
<body>

<h2>Transaction Summary</h2>
<p>Item Name: <?php echo $item; ?></p>
<p>Number of Characters in Item Name: <?php echo $length; ?></p>
<p>Price: <?php echo formatMoney($price); ?></p>
<p>Quantity: <?php echo $qty; ?></p>
<hr>

<p>Subtotal: <?php echo formatMoney($sub); ?></p>
<p>Discount: <?php echo formatMoney($disc); ?></p>
<p>Tax (12%): <?php echo formatMoney($taxAmount); ?></p>
<hr>
<h3>Final Amount to Pay: <?php echo formatMoney($total); ?></h3>

</body>
</html>