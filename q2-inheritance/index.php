<?php
// Name: Asantewaa Benedicta Addae | Student ID: 22457122 | Question 2
declare(strict_types=1);

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/SmartPhone.php';

$today = '2026-12-26';
$rice = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2027-06-30');
$milk = new FoodItem('Fresh Milk 1L', 25.00, 'FD-002', '2026-11-15');
$kettle = new ElectronicItem('Electric Kettle', 180.00, 'EL-001', 12);
$phone = new SmartPhone('Galaxy A15', 2000.00, 'PH-001', 24, 128);

foreach ([$rice, $milk, $kettle, $phone] as $product) {
    echo $product->getSummary() . PHP_EOL;
}

foreach ([$rice, $milk] as $food) {
    echo $food->getSku() . " expired on $today? " . ($food->isExpired($today) ? 'Yes' : 'No') . PHP_EOL;
}

$phone->applyDiscount(10);
echo 'After 10% discount: ' . $phone->getSummary() . PHP_EOL;

echo 'SmartPhone instanceof Product? ' . ($phone instanceof Product ? 'Yes' : 'No') . PHP_EOL;
$parent = get_parent_class($phone);
echo "Parent of SmartPhone: $parent" . PHP_EOL;
echo "Parent of $parent: " . get_parent_class($parent) . PHP_EOL;
