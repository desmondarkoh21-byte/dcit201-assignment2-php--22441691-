<?php

require_once "Product.php";

echo "<h2>FOOD ITEMS</h2>";

$food1 = new FoodItem(
    "Jasmine Rice 5kg",
    120.00,
    "FD-001",
    "2025-10-15"
);

$food2 = new FoodItem(
    "Milk 1L",
    25.00,
    "FD-002",
    "2027-08-20"
);

echo $food1->getSummary() . "<br><br>";

echo $food2->getSummary() . "<br><br>";

echo "<h3>EXPIRY CHECK</h3>";

$today = "2026-12-28";

echo "Jasmine Rice expired: ";

var_dump($food1->isExpired($today));

echo "<br>Milk expired: ";

var_dump($food2->isExpired($today));

echo "<h2>ELECTRONIC ITEM</h2>";

$electronic = new ElectronicItem(
    "HP Laptop",
    4500.00,
    "EL-001",
    24
);

echo $electronic->getSummary() . "<br><br>";



echo "<h2>SMARTPHONE</h2>";

$phone = new SmartPhone(
    "Samsung Galaxy S25",
    8000.00,
    "SP-001",
    12,
    256
);

echo "Before Discount:<br>";

echo $phone->getSummary() . "<br><br>";

echo "After 10% Discount:<br>";

$phone->applyDiscount(10);

echo $phone->getSummary() . "<br><br>";

echo "<h2>INHERITANCE TEST</h2>";

if ($phone instanceof Product) {
    echo "SmartPhone is an instance of Product.<br>";
} else {
    echo "SmartPhone is not an instance of Product.<br>";
}

echo "Direct Parent Class: ";

echo get_parent_class($phone) . "<br>";

