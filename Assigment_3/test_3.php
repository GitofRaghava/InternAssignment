<?php
$phiysicalProduct = new PhysicalProduct("Laptop", 799.99, 20.00);
echo $phiysicalProduct->getProductInfo() . "\n";
echo "Total Price: $" . number_format($phiysicalProduct->calculateTotalPrice(), 2, '.', ',') . "\n";

$digitalProduct = new DigitalProduct("E-book", 19.99);
echo $digitalProduct->getProductInfo() . "\n";
echo "Total Price: $" . number_format($digitalProduct->calculateTotalPrice(), 2, '.', ',') . "\n";