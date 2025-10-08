<?php
require_once 'product.php';
$product1 = new Product ("laptop", 799.99, "A high-performance laptop suitable for all your computing needs.");
$product2 = new Product ("smartphone ", 499.49, "A sleek smartphone with the latest features and a stunning display.");

echo $product1;
echo "\n"; // New line for better readability
echo $product2;
echo "\n"; // New line for better readability

//test getFormattedPrice method
echo "Laptop Price: " . $product1->getFormattedPrice() . "\n";
echo "Smartphone Price: " . $product2->getFormattedPrice() . "\n";
?>