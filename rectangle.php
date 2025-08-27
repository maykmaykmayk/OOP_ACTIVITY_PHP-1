<?php

class Rectangle {
    private $width;
    private $height;
    
    public function __construct($width = 1.0, $height = 1.0) {
        $this->width = (double)$width;
        $this->height = (double)$height;
    }
    
    public function getWidth() {
        return $this->width;
    }
    
    public function getHeight() {
        return $this->height;
    }
    
    public function setWidth($width) {
        $this->width = (double)$width;
    }
    
    public function setHeight($height) {
        $this->height = (double)$height;
    }
    
    public function getArea() {
        return $this->width * $this->height;
    }
    
    public function getPerimeter() {
        return 2 * ($this->width + $this->height);
    }
    
    public function displayInfo() {
        echo "Rectangle Information:\n";
        echo "Width: " . $this->width . "\n";
        echo "Height: " . $this->height . "\n";
        echo "Area: " . $this->getArea() . "\n";
        echo "Perimeter: " . $this->getPerimeter() . "\n";
    }
}

if (basename(__FILE__) == basename($_SERVER['SCRIPT_NAME'])) {
    echo "Testing Rectangle Class:\n\n";
    
    $rect1 = new Rectangle();
    echo "Rectangle 1 (default):\n";
    $rect1->displayInfo();
    echo "\n";
    
    $rect2 = new Rectangle(5.0, 3.0);
    echo "Rectangle 2 (5.0 x 3.0):\n";
    $rect2->displayInfo();
    echo "\n";
    
    $rect3 = new Rectangle(7.5, 4.2);
    echo "Rectangle 3 (7.5 x 4.2):\n";
    $rect3->displayInfo();
}
?>