<?php
require_once 'physicalProduct.php';

class DigitalProduct implements payable{
    private $name;
    private $baseprice;

    public function __construct($name, $baseprice){ // Constructor to initialize product properties
        $this->name = $name;
        $this->baseprice = $baseprice;
    }

    public function calculateTotal(): float { // No shipping cost for digital products
        return $this->baseprice;
    }
}

function printTotalCost(payable $item){ // Accepts any object implementing the payable interface
    echo "Total Cost: $" . number_format($item->calculateTotal(), 2, '.', ',') . "\n";
}

$phiysicalProduct = new PhysicalProduct("Laptop", 799.99, 20.00);
$digitalProduct = new DigitalProduct("E-book", 19.99);

printTotalCost($physicalProduct);
printTotalCost($digitalProduct);