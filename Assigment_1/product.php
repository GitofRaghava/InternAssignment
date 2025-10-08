<?php
class Product {
    private $name;
    private $price;
    private $description;
    public function __construct($name, $price, $description){ // Constructor to initialize product properties
        $this->name = $name;
        $this->price = $price;
        $this->description = $description;
    } 
    public function getName(){
        return $this->name;
    }
    public function getPrice(){
        return $this->price;
    }
    public function getDescription(){
        return $this->description;
    }

    public function getFormattedPrice(){
        return "$" . number_format((float)$this->price, 2, '.', ','); // Format price to 2 decimal places
    }

    public function __tostring(){
        return "Name: " . $this->name . "\n" .
               "Price: " . $this->getFormattedPrice() . "\n" .
               "Description: " . $this->description . "\n";
    }


}