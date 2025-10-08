<?php
defined('_VALID_MOS') or die('Direct Access to this location is not allowed.');

require_once($mosConfig_absolute_path.'/administrator/includes/pageNavigation.php');

$id = intval(mosGetParam($_REQUEST, 'id', 0));
$category_id = intval(mosGetParam($_REQUEST, 'category_id', 0));

switch($task) {
    case 'view':
        viewProduct($option, $id);
        break;
    
    case 'category':
        viewCategory($option, $category_id);
        break;
        
    default:
        showShop($option);
        break;
}

function showShop($option) {
    global $database, $mainframe, $mosConfig_list_limit;
    
    $limit = $mainframe->getUserStateFromRequest("viewlistlimit", 'limit', $mosConfig_list_limit);
    $limitstart = $mainframe->getUserStateFromRequest("view{$option}limitstart", 'limitstart', 0);
    
    // Get categories
    $query = "SELECT * FROM #__shop_categories WHERE published = 1 ORDER BY name";
    $database->setQuery($query);
    $categories = $database->loadObjectList();
    
    // Get featured products
    $query = "SELECT p.*, c.name as category_name"
           . "\n FROM #__shop_products p"
           . "\n LEFT JOIN #__shop_categories c ON p.category_id = c.id"
           . "\n WHERE p.published = 1"
           . "\n ORDER BY p.created_date DESC"
           . "\n LIMIT 8";
    $database->setQuery($query);
    $products = $database->loadObjectList();
    
    HTML_shop::showShop($categories, $products, $option);
}

function viewProduct($option, $id) {
    global $database;
    
    $id = intval($id);
    
    $query = "SELECT p.*, c.name as category_name"
           . "\n FROM #__shop_products p"
           . "\n LEFT JOIN #__shop_categories c ON p.category_id = c.id"
           . "\n WHERE p.id = $id AND p.published = 1";
    $database->setQuery($query);
    $product = $database->loadObject();
    
    if (!$product) {
        echo "Product not found.";
        return;
    }
    
    HTML_shop::viewProduct($product, $option);
}

function viewCategory($option, $category_id) {
    global $database, $mainframe, $mosConfig_list_limit;
    
    $category_id = intval($category_id);
    $limit = $mainframe->getUserStateFromRequest("viewlistlimit", 'limit', $mosConfig_list_limit);
    $limitstart = $mainframe->getUserStateFromRequest("view{$option}limitstart", 'limitstart', 0);
    
    // Get category info
    $query = "SELECT * FROM #__shop_categories WHERE id = $category_id AND published = 1";
    $database->setQuery($query);
    $category = $database->loadObject();
    
    if (!$category) {
        echo "Category not found.";
        return;
    }
    
    // Get products in category
    $query = "SELECT * FROM #__shop_products WHERE category_id = $category_id AND published = 1 ORDER BY name";
    $database->setQuery($query);
    $products = $database->loadObjectList();
    
    $total = count($products);
    $pageNav = new mosPageNav($total, $limitstart, $limit);
    
    HTML_shop::viewCategory($category, $products, $pageNav, $option);
}

class HTML_shop {
    
    function showShop($categories, $products, $option) {
        ?>
        <div class="shop-container">
            <h1>Online Shop</h1>
            
            <div class="shop-categories">
                <h2>Shop by Category</h2>
                <div class="category-grid">
                    <?php foreach ($categories as $category) { ?>
                    <div class="category-item">
                        <h3><a href="<?php echo sefRelToAbs("index.php?option=$option&task=category&category_id=$category->id"); ?>"><?php echo $category->name; ?></a></h3>
                        <p><?php echo $category->description; ?></p>
                    </div>
                    <?php } ?>
                </div>
            </div>
            
            <div class="featured-products">
                <h2>Featured Products</h2>
                <div class="product-grid">
                    <?php foreach ($products as $product) { ?>
                    <div class="product-item">
                        <h3><a href="<?php echo sefRelToAbs("index.php?option=$option&task=view&id=$product->id"); ?>"><?php echo $product->name; ?></a></h3>
                        <p class="product-price">$<?php echo number_format($product->price, 2); ?></p>
                        <p class="product-desc"><?php echo substr($product->description, 0, 100); ?>...</p>
                        <p class="product-category">Category: <?php echo $product->category_name; ?></p>
                        <p class="product-stock">In Stock: <?php echo $product->stock; ?></p>
                    </div>
                    <?php } ?>
                </div>
            </div>
        </div>
        
        <style>
        .shop-container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        .category-grid, .product-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 20px; margin: 20px 0; }
        .category-item, .product-item { border: 1px solid #ddd; padding: 15px; border-radius: 8px; background: #fff; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .category-item h3, .product-item h3 { margin-top: 0; color: #333; }
        .category-item h3 a, .product-item h3 a { text-decoration: none; color: #0066cc; }
        .category-item h3 a:hover, .product-item h3 a:hover { text-decoration: underline; }
        .product-price { font-size: 1.2em; font-weight: bold; color: #e74c3c; margin: 10px 0; }
        .product-desc { color: #666; font-size: 0.9em; margin: 10px 0; }
        .product-category, .product-stock { font-size: 0.8em; color: #888; margin: 5px 0; }
        .shop-categories { margin-bottom: 40px; }
        @media (max-width: 768px) {
            .category-grid, .product-grid { grid-template-columns: 1fr; }
        }
        </style>
        <?php
    }
    
    function viewProduct($product, $option) {
        ?>
        <div class="product-detail">
            <h1><?php echo $product->name; ?></h1>
            <div class="product-info">
                <div class="product-price-large">$<?php echo number_format($product->price, 2); ?></div>
                <div class="product-meta">
                    <p><strong>SKU:</strong> <?php echo $product->sku; ?></p>
                    <p><strong>Category:</strong> <?php echo $product->category_name; ?></p>
                    <p><strong>In Stock:</strong> <?php echo $product->stock; ?> units</p>
                </div>
                <div class="product-description">
                    <h3>Description</h3>
                    <p><?php echo $product->description; ?></p>
                </div>
                <div class="product-actions">
                    <button class="btn-add-cart" onclick="alert('Add to cart functionality would go here!')">Add to Cart</button>
                </div>
            </div>
            <p><a href="<?php echo sefRelToAbs("index.php?option=$option"); ?>">&laquo; Back to Shop</a></p>
        </div>
        
        <style>
        .product-detail { max-width: 800px; margin: 0 auto; padding: 20px; }
        .product-detail h1 { color: #333; border-bottom: 2px solid #0066cc; padding-bottom: 10px; }
        .product-price-large { font-size: 2em; font-weight: bold; color: #e74c3c; margin: 20px 0; }
        .product-meta { background: #f5f5f5; padding: 15px; border-radius: 5px; margin: 20px 0; }
        .product-description { margin: 20px 0; }
        .product-actions { margin: 30px 0; }
        .btn-add-cart { background: #27ae60; color: white; padding: 12px 24px; border: none; border-radius: 5px; font-size: 1.1em; cursor: pointer; }
        .btn-add-cart:hover { background: #219a52; }
        </style>
        <?php
    }
    
    function viewCategory($category, $products, $pageNav, $option) {
        ?>
        <div class="category-view">
            <h1><?php echo $category->name; ?></h1>
            <p><?php echo $category->description; ?></p>
            
            <?php if (count($products) > 0) { ?>
            <div class="product-grid">
                <?php foreach ($products as $product) { ?>
                <div class="product-item">
                    <h3><a href="<?php echo sefRelToAbs("index.php?option=$option&task=view&id=$product->id"); ?>"><?php echo $product->name; ?></a></h3>
                    <p class="product-price">$<?php echo number_format($product->price, 2); ?></p>
                    <p class="product-desc"><?php echo substr($product->description, 0, 100); ?>...</p>
                    <p class="product-stock">In Stock: <?php echo $product->stock; ?></p>
                </div>
                <?php } ?>
            </div>
            <?php } else { ?>
            <p>No products found in this category.</p>
            <?php } ?>
            
            <p><a href="<?php echo sefRelToAbs("index.php?option=$option"); ?>">&laquo; Back to Shop</a></p>
        </div>
        
        <style>
        .category-view { max-width: 1200px; margin: 0 auto; padding: 20px; }
        .product-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 20px; margin: 20px 0; }
        .product-item { border: 1px solid #ddd; padding: 15px; border-radius: 8px; background: #fff; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .product-item h3 { margin-top: 0; color: #333; }
        .product-item h3 a { text-decoration: none; color: #0066cc; }
        .product-item h3 a:hover { text-decoration: underline; }
        .product-price { font-size: 1.2em; font-weight: bold; color: #e74c3c; margin: 10px 0; }
        .product-desc { color: #666; font-size: 0.9em; margin: 10px 0; }
        .product-stock { font-size: 0.8em; color: #888; margin: 5px 0; }
        </style>
        <?php
    }
}
?>