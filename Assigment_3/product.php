<?php
// Product.php
abstract class Product{
    private $name;
    private $price;

    public function __construct($name, $price){
        $this->name = $name;
        $this->price = $price;
    }
    abstract public function getProductType();

    public function getProductInfo(){
        return "Product: {this.name}, Price: {this.price}";
    }
}
// PhysicalProduct.php
class PhysicalProduct extends Product{
    private $shippingcost;

    public function __construct($name, $price, $shippingcost){
        parent::__construct($name, $price);
        $this->shippingcost = $shippingcost;
    }
    public function calculateTotalPrice(){
        // Use getter for price since $price is private in Product
        return $this->getPrice() + $this->shippingcost;
    }
}

// DigitalProduct.php
class digitalProduct extends Product{
    private $price;
    public function __construct($name, $price){
        parent::__construct($name, $price);
        $this->price = $price;
    }
    public function getProductType(){
        return "Digital Product";
    }
    public function calculateTotalPrice(){
        return $this->price;
    }
}
?>