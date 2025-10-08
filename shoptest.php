<?php
// Simple test to verify shop component is working
require_once('/var/www/html/joomla_1/configuration.php');

$database = mysql_connect($mosConfig_host, $mosConfig_user, $mosConfig_password);
mysql_select_db($mosConfig_db);

echo "<h2>Shop Component Test</h2>";

// Test database connection
echo "<h3>Database Connection:</h3>";
if ($database) {
    echo "✅ Connected to database successfully<br>";
} else {
    echo "❌ Database connection failed<br>";
    exit;
}

// Test categories
echo "<h3>Categories:</h3>";
$query = "SELECT * FROM jos_shop_categories";
$result = mysql_query($query);
if ($result && mysql_num_rows($result) > 0) {
    echo "✅ Categories table exists and has data:<br>";
    while ($row = mysql_fetch_assoc($result)) {
        echo "- {$row['name']}: {$row['description']}<br>";
    }
} else {
    echo "❌ No categories found<br>";
}

// Test products
echo "<h3>Products:</h3>";
$query = "SELECT p.*, c.name as category_name FROM jos_shop_products p LEFT JOIN jos_shop_categories c ON p.category_id = c.id";
$result = mysql_query($query);
if ($result && mysql_num_rows($result) > 0) {
    echo "✅ Products table exists and has data:<br>";
    while ($row = mysql_fetch_assoc($result)) {
        echo "- {$row['name']} (SKU: {$row['sku']}) - \${$row['price']} - Category: {$row['category_name']}<br>";
    }
} else {
    echo "❌ No products found<br>";
}

// Test component registration
echo "<h3>Component Registration:</h3>";
$query = "SELECT * FROM jos_components WHERE `option` = 'com_shop'";
$result = mysql_query($query);
if ($result && mysql_num_rows($result) > 0) {
    $component = mysql_fetch_assoc($result);
    echo "✅ Shop component is registered (ID: {$component['id']})<br>";
} else {
    echo "❌ Shop component not registered<br>";
}

echo "<h3>Frontend URLs:</h3>";
echo "Shop Home: <a href='http://localhost:8060/joomla_1/index.php?option=com_shop' target='_blank'>http://localhost:8060/joomla_1/index.php?option=com_shop</a><br>";
echo "Admin Panel: <a href='http://localhost:8060/joomla_1/administrator/index2.php?option=com_shop' target='_blank'>http://localhost:8060/joomla_1/administrator/index2.php?option=com_shop</a><br>";

mysql_close($database);
?>