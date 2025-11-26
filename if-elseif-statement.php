<?php
$stock = 5;
$ordered = 3;

if ($stock > 0) {
    $message = 'In stock';

} elseif ($ordered > 0) {
$message = 'Coming soon';
} else {
$message = 'Sold out';
}
?>

<!DOCTYPE html>
<html>
<link rel="stylesheet" href="css/styles.css">
<body>
<h1>Dew's Necklaces</h1>
<p> <?= $message ?></p>
</body>
</html>