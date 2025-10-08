<?php
interface payable{
    public function calculateTotal(): float;
}
class PhysicalProduct implements payable {
    private $name;
    private $baseprice;
    private $shippingcost;

    public function __construct ($name, $baseprice, $shippingcost){
        $this->name = $name;
        $this->baseprice = $baseprice;
        $this->shippingcost = $shippingcost;

    }
    public function calculateTotal(): float {
        return $this->baseprice + $this->shippingcost;
    }
}
?>