<?php
$packs = 5;
$price = 3.99;
?>

<h1>Dew's Necklaces</h1>
<h2>Prices for Multiple Necklaces</h2>
<p>
<?php
    do {

echo $packs;
echo "necklace cost $";
echo $price * $packs;
echo '<br>';
$packs --;
} while ($packs > 0);

?>
</p>

<!DOCTYPE html>
<html>
<link rel="stylesheet" href="css/styles.css">
</html>