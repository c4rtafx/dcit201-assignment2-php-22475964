<?php
declare(strict_types=1);
// Kofi Acheampong | 22475964 | Question 2

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/SmartPhone.php';

$today = '2026-12-20';
$rice = new FoodItem('Jasmine Rice 5kg', 120.0, 'FD-001', '2027-03-01');
$milk = new FoodItem('Fresh Milk', 25.0, 'FD-002', '2026-12-01');
$headphones = new ElectronicItem('Headphones', 180.0, 'EL-001', 12);
$phone = new SmartPhone('Smartphone', 2500.0, 'PH-001', 24, 128);

foreach ([$rice, $milk, $headphones, $phone] as $product) {
    echo $product->getSummary() . "\n";
}
echo 'Rice expired? ' . ($rice->isExpired($today) ? 'yes' : 'no') . "\n";
echo 'Milk expired? ' . ($milk->isExpired($today) ? 'yes' : 'no') . "\n";
$phone->applyDiscount(10.0);
echo 'Phone after 10% discount: ' . $phone->getSummary() . "\n";
echo 'Phone instanceof Product: ' . ($phone instanceof Product ? 'yes' : 'no') . "\n";

// get_parent_class() only gives the direct parent, so walk up the chain.
$chain = [];
for ($parent = get_parent_class($phone); $parent !== false; $parent = get_parent_class($parent)) {
    $chain[] = $parent;
}
echo 'Parent chain of SmartPhone: ' . implode(' -> ', $chain) . "\n";
echo 'Product is in the chain: ' . (in_array('Product', $chain, true) ? 'yes' : 'no') . "\n";

if (abs($phone->getPrice() - 2250.0) > 0.001) {
    throw new RuntimeException('Discount calculation failed.');
}
if (!$milk->isExpired($today) || $rice->isExpired($today)) {
    throw new RuntimeException('Expiry check failed.');
}
try {
    $phone->applyDiscount(101.0);
    throw new RuntimeException('Invalid discount was accepted.');
} catch (InvalidArgumentException $e) {
    echo "PASS: invalid discount rejected\n";
}

// Constructor validation prevents impossible product details entering the hierarchy.
$invalidFactories = [
    static fn () => new Product('Invalid', -1.0, 'SKU-1'),
    static fn () => new ElectronicItem('Invalid warranty', 10.0, 'SKU-2', -1),
    static fn () => new SmartPhone('Invalid storage', 10.0, 'SKU-3', 12, 0),
];
foreach ($invalidFactories as $factory) {
    try {
        $factory();
        throw new RuntimeException('Invalid product data was accepted.');
    } catch (InvalidArgumentException) {
        // Expected: invalid constructor data is rejected.
    }
}
try {
    new FoodItem('Bad date', 10.0, 'FD-003', '2026-02-30');
    throw new RuntimeException('An impossible expiry date was accepted.');
} catch (InvalidArgumentException) {
    // Expected: the calendar date does not exist.
}
try {
    $milk->isExpired('20-12-2026');
    throw new RuntimeException('An incorrectly formatted comparison date was accepted.');
} catch (InvalidArgumentException) {
    // Expected: comparison dates must use Y-m-d.
}
echo "PASS: product, warranty, storage and date validation\n";

if ($milk->isExpired('2026-12-01') || !$milk->isExpired('2026-12-02')) {
    throw new RuntimeException('Expiry boundary behaviour is incorrect.');
}
echo "PASS: expiry boundary dates\n";
