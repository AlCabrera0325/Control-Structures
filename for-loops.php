<?php include 'header.php'; ?>
<?php
$price = 3.99;
?>
<h1> Dew's Necklaces</h1>

<h2>Prices for Multiple Necklaces</h2>
<p>
    <?php
    for ($i = 1; $i <= 10; $i++) {
        echo $i;
        echo ' necklace  cost $';
        echo $price * $i;
        echo '<br>';

    }
    ?>
    <?php include 'header.php'; ?>

</p>
<!DOCTYPE html>
<html>
<link rel="stylesheet" href="css/styles.css">
</html>
