<?php
$day = 'Tuesday';

switch ($day) {

case 'Monday':
$offer = '20% off necklaces';


break;

case 'Tuesday':
    $offer = '20% off silver';
    break;

default:
    $offer = 'Buy three packs, get one free';
}
?>

<!DOCTYPE html>
<html>
<link rel="stylesheet" href="css/styles.css">
<body>
<h1>Dew's Necklaces</h1>
<h2>Offers on <?= $day; ?></h2>
<p> <?= $offer ?></p>
</body>
</html>