<?php
declare(strict_types=1);
// Name: Patrick Kwakye | Student ID: 22477158 | Question 2: Inheritance test
require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

$expiredFood = new FoodItem('Yoghurt 500ml', 18.50, 'FD-001', '2025-11-30');
$freshFood = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-002', '2027-06-30');
$electronic = new ElectronicItem('Wireless Headphones', 350.00, 'EL-001', 12);
$phone = new SmartPhone('Android Smartphone', 2400.00, 'PH-001', 24, 256);

echo "CAMPUS SHOP PRODUCTS\n====================\n";
foreach ([$expiredFood, $freshFood, $electronic, $phone] as $item) {
    echo $item->getSummary() . "\n";
}
echo 'Yoghurt expired on 2026-12-21: ' . ($expiredFood->isExpired('2026-12-21') ? 'Yes' : 'No') . "\n";
echo 'Rice expired on 2026-12-21: ' . ($freshFood->isExpired('2026-12-21') ? 'Yes' : 'No') . "\n";
$phone->applyDiscount(10.0);
echo "Smartphone after 10% discount: " . $phone->getSummary() . "\n";
echo 'SmartPhone is a Product: ' . ($phone instanceof Product ? 'Yes' : 'No') . "\n";
echo 'SmartPhone direct parent: ' . get_parent_class($phone) . "\n";
