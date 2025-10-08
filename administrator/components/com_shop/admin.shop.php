<?php
defined('_VALID_MOS') or die('Direct Access to this location is not allowed.');

require_once($mosConfig_absolute_path.'/administrator/includes/pageNavigation.php');

$act = trim(strtolower(mosGetParam($_REQUEST, 'act', '')));
$task = trim(strtolower(mosGetParam($_REQUEST, 'task', '')));
$hidemainmenu = mosGetParam($_REQUEST, 'hidemainmenu', 0);
$id = intval(mosGetParam($_REQUEST, 'id', 0));
$cid = mosGetParam($_REQUEST, 'cid', array(0));
if (!is_array($cid)) {
    $cid = array(0);
}

switch ($task) {
    case 'new':
        editProduct($option, 0, $hidemainmenu);
        break;

    case 'edit':
        editProduct($option, $id, $hidemainmenu);
        break;

    case 'editA':
        editProduct($option, $cid[0], $hidemainmenu);
        break;

    case 'save':
        saveProduct($option);
        break;

    case 'cancel':
        cancelProduct($option);
        break;

    case 'publish':
        publishProduct($cid, 1, $option);
        break;

    case 'unpublish':
        publishProduct($cid, 0, $option);
        break;

    case 'remove':
        removeProduct($cid, $option);
        break;

    case 'categories':
        showCategories($option);
        break;

    case 'newcat':
        editCategory($option, 0, $hidemainmenu);
        break;

    case 'editcat':
        editCategory($option, $id, $hidemainmenu);
        break;

    case 'savecat':
        saveCategory($option);
        break;

    case 'cancelcat':
        cancelCategory($option);
        break;

    case 'removecat':
        removeCategory($cid, $option);
        break;

    default:
        showProducts($option);
        break;
}

function showProducts($option) {
    global $database, $mainframe, $mosConfig_list_limit;

    $limit = $mainframe->getUserStateFromRequest("viewlistlimit", 'limit', $mosConfig_list_limit);
    $limitstart = $mainframe->getUserStateFromRequest("view{$option}limitstart", 'limitstart', 0);

    $query = "SELECT p.*, c.name as category_name"
           . "\n FROM #__shop_products p"
           . "\n LEFT JOIN #__shop_categories c ON p.category_id = c.id"
           . "\n ORDER BY p.name";
    $database->setQuery($query);
    $products = $database->loadObjectList();

    $total = count($products);
    if ($limit > $total) {
        $limitstart = 0;
    }

    $pageNav = new mosPageNav($total, $limitstart, $limit);

    HTML_shop::showProducts($products, $pageNav, $option);
}

function editProduct($option, $id, $hidemainmenu) {
    global $database;

    $product = new mosEmpty();
    
    if ($id) {
        $query = "SELECT * FROM #__shop_products WHERE id = $id";
        $database->setQuery($query);
        $product = $database->loadObject();
    } else {
        $product->id = 0;
        $product->name = '';
        $product->sku = '';
        $product->description = '';
        $product->price = '0.00';
        $product->category_id = 0;
        $product->stock = 0;
        $product->published = 1;
    }

    // Get categories for dropdown
    $query = "SELECT id, name FROM #__shop_categories WHERE published = 1 ORDER BY name";
    $database->setQuery($query);
    $categories = $database->loadObjectList();

    HTML_shop::editProduct($product, $categories, $option, $hidemainmenu);
}

function saveProduct($option) {
    global $database;

    $id = intval(mosGetParam($_POST, 'id', 0));
    $name = $database->getEscaped(trim(mosGetParam($_POST, 'name', '')));
    $sku = $database->getEscaped(trim(mosGetParam($_POST, 'sku', '')));
    $description = $database->getEscaped(trim(mosGetParam($_POST, 'description', '')));
    $price = floatval(mosGetParam($_POST, 'price', 0));
    $category_id = intval(mosGetParam($_POST, 'category_id', 0));
    $stock = intval(mosGetParam($_POST, 'stock', 0));
    $published = intval(mosGetParam($_POST, 'published', 0));

    if ($id) {
        $query = "UPDATE #__shop_products SET"
               . "\n name = '$name',"
               . "\n sku = '$sku',"
               . "\n description = '$description',"
               . "\n price = $price,"
               . "\n category_id = $category_id,"
               . "\n stock = $stock,"
               . "\n published = $published"
               . "\n WHERE id = $id";
    } else {
        $query = "INSERT INTO #__shop_products (name, sku, description, price, category_id, stock, published, created_date)"
               . "\n VALUES ('$name', '$sku', '$description', $price, $category_id, $stock, $published, NOW())";
    }

    $database->setQuery($query);
    if (!$database->query()) {
        echo "<script> alert('".$database->getErrorMsg()."'); window.history.go(-1); </script>\n";
        exit();
    }

    $msg = $id ? 'Product Updated' : 'Product Created';
    mosRedirect("index2.php?option=$option", $msg);
}

function cancelProduct($option) {
    mosRedirect("index2.php?option=$option");
}

function publishProduct($cid, $publish, $option) {
    global $database;

    $cids = implode(',', $cid);
    $query = "UPDATE #__shop_products SET published = $publish WHERE id IN ($cids)";
    $database->setQuery($query);
    
    if (!$database->query()) {
        echo "<script> alert('".$database->getErrorMsg()."'); window.history.go(-1); </script>\n";
        exit();
    }

    $msg = $publish ? 'Product(s) Published' : 'Product(s) Unpublished';
    mosRedirect("index2.php?option=$option", $msg);
}

function removeProduct($cid, $option) {
    global $database;

    $cids = implode(',', $cid);
    $query = "DELETE FROM #__shop_products WHERE id IN ($cids)";
    $database->setQuery($query);
    
    if (!$database->query()) {
        echo "<script> alert('".$database->getErrorMsg()."'); window.history.go(-1); </script>\n";
        exit();
    }

    mosRedirect("index2.php?option=$option", 'Product(s) Deleted');
}

function showCategories($option) {
    global $database;

    $query = "SELECT * FROM #__shop_categories ORDER BY name";
    $database->setQuery($query);
    $categories = $database->loadObjectList();

    HTML_shop::showCategories($categories, $option);
}

function editCategory($option, $id, $hidemainmenu) {
    global $database;

    $category = new mosEmpty();
    
    if ($id) {
        $query = "SELECT * FROM #__shop_categories WHERE id = $id";
        $database->setQuery($query);
        $category = $database->loadObject();
    } else {
        $category->id = 0;
        $category->name = '';
        $category->description = '';
        $category->published = 1;
    }

    HTML_shop::editCategory($category, $option, $hidemainmenu);
}

function saveCategory($option) {
    global $database;

    $id = intval(mosGetParam($_POST, 'id', 0));
    $name = $database->getEscaped(trim(mosGetParam($_POST, 'name', '')));
    $description = $database->getEscaped(trim(mosGetParam($_POST, 'description', '')));
    $published = intval(mosGetParam($_POST, 'published', 0));

    if ($id) {
        $query = "UPDATE #__shop_categories SET"
               . "\n name = '$name',"
               . "\n description = '$description',"
               . "\n published = $published"
               . "\n WHERE id = $id";
    } else {
        $query = "INSERT INTO #__shop_categories (name, description, published)"
               . "\n VALUES ('$name', '$description', $published)";
    }

    $database->setQuery($query);
    if (!$database->query()) {
        echo "<script> alert('".$database->getErrorMsg()."'); window.history.go(-1); </script>\n";
        exit();
    }

    $msg = $id ? 'Category Updated' : 'Category Created';
    mosRedirect("index2.php?option=$option&task=categories", $msg);
}

function cancelCategory($option) {
    mosRedirect("index2.php?option=$option&task=categories");
}

function removeCategory($cid, $option) {
    global $database;

    $cids = implode(',', $cid);
    $query = "DELETE FROM #__shop_categories WHERE id IN ($cids)";
    $database->setQuery($query);
    
    if (!$database->query()) {
        echo "<script> alert('".$database->getErrorMsg()."'); window.history.go(-1); </script>\n";
        exit();
    }

    mosRedirect("index2.php?option=$option&task=categories", 'Category(s) Deleted');
}

class HTML_shop {

    function showProducts($products, $pageNav, $option) {
        global $my;
        
        mosCommonHTML::loadOverlib();
        ?>
        <form action="index2.php" method="post" name="adminForm">
        <table class="adminheading">
        <tr>
            <th class="sections">Shop Product Manager</th>
        </tr>
        </table>

        <table class="adminlist">
        <tr>
            <th width="20"><input type="checkbox" name="toggle" value="" onclick="checkAll(<?php echo count($products); ?>);" /></th>
            <th class="title">Product Name</th>
            <th width="10%">SKU</th>
            <th width="15%">Category</th>
            <th width="10%">Price</th>
            <th width="10%">Stock</th>
            <th width="10%">Published</th>
            <th width="10%">ID</th>
        </tr>
        <?php
        $k = 0;
        for ($i=0, $n=count($products); $i < $n; $i++) {
            $product = &$products[$i];
            $published = mosCommonHTML::PublishedProcessing($product, $i);
            $link = 'index2.php?option='.$option.'&task=edit&hidemainmenu=1&id='.$product->id;
            ?>
            <tr class="<?php echo "row$k"; ?>">
                <td><input type="checkbox" id="cb<?php echo $i;?>" name="cid[]" value="<?php echo $product->id; ?>" onclick="isChecked(this.checked);" /></td>
                <td><a href="<?php echo $link; ?>"><?php echo $product->name; ?></a></td>
                <td><?php echo $product->sku; ?></td>
                <td><?php echo $product->category_name; ?></td>
                <td>$<?php echo number_format($product->price, 2); ?></td>
                <td><?php echo $product->stock; ?></td>
                <td align="center"><?php echo $published; ?></td>
                <td align="center"><?php echo $product->id; ?></td>
            </tr>
            <?php
            $k = 1 - $k;
        }
        ?>
        </table>

        <?php echo $pageNav->getListFooter(); ?>

        <input type="hidden" name="option" value="<?php echo $option; ?>" />
        <input type="hidden" name="task" value="" />
        <input type="hidden" name="boxchecked" value="0" />
        <input type="hidden" name="hidemainmenu" value="0" />
        </form>
        <?php
    }

    function editProduct($product, $categories, $option, $hidemainmenu) {
        mosCommonHTML::loadOverlib();
        ?>
        <script language="javascript" type="text/javascript">
        function submitbutton(pressbutton) {
            var form = document.adminForm;
            if (pressbutton == 'cancel') {
                submitform(pressbutton);
                return;
            }

            if (form.name.value == '') {
                alert('Please enter the product name');
                form.name.focus();
                return;
            }

            if (form.price.value == '' || isNaN(form.price.value)) {
                alert('Please enter a valid price');
                form.price.focus();
                return;
            }

            submitform(pressbutton);
        }
        </script>

        <form action="index2.php" method="post" name="adminForm">
        <table class="adminheading">
        <tr>
            <th class="edit">Product: <small><?php echo $product->id ? 'Edit' : 'New'; ?></small></th>
        </tr>
        </table>

        <table class="adminform">
        <tr>
            <th colspan="2">Product Details</th>
        </tr>
        <tr>
            <td width="20%">Product Name:</td>
            <td><input class="inputbox" type="text" name="name" size="50" maxlength="255" value="<?php echo $product->name; ?>" /></td>
        </tr>
        <tr>
            <td>SKU:</td>
            <td><input class="inputbox" type="text" name="sku" size="30" maxlength="100" value="<?php echo $product->sku; ?>" /></td>
        </tr>
        <tr>
            <td>Category:</td>
            <td>
                <select name="category_id" class="inputbox">
                    <option value="0">- Select Category -</option>
                    <?php foreach ($categories as $category) { ?>
                    <option value="<?php echo $category->id; ?>" <?php echo ($product->category_id == $category->id) ? 'selected' : ''; ?>><?php echo $category->name; ?></option>
                    <?php } ?>
                </select>
            </td>
        </tr>
        <tr>
            <td>Price:</td>
            <td><input class="inputbox" type="text" name="price" size="20" value="<?php echo $product->price; ?>" /></td>
        </tr>
        <tr>
            <td>Stock:</td>
            <td><input class="inputbox" type="text" name="stock" size="20" value="<?php echo $product->stock; ?>" /></td>
        </tr>
        <tr>
            <td valign="top">Description:</td>
            <td><textarea class="inputbox" name="description" rows="10" cols="60"><?php echo $product->description; ?></textarea></td>
        </tr>
        <tr>
            <td>Published:</td>
            <td>
                <input type="radio" name="published" value="1" <?php echo $product->published ? 'checked' : ''; ?> /> Yes
                <input type="radio" name="published" value="0" <?php echo !$product->published ? 'checked' : ''; ?> /> No
            </td>
        </tr>
        </table>

        <input type="hidden" name="id" value="<?php echo $product->id; ?>" />
        <input type="hidden" name="option" value="<?php echo $option; ?>" />
        <input type="hidden" name="task" value="" />
        <input type="hidden" name="hidemainmenu" value="<?php echo $hidemainmenu; ?>" />
        </form>
        <?php
    }

    function showCategories($categories, $option) {
        ?>
        <form action="index2.php" method="post" name="adminForm">
        <table class="adminheading">
        <tr>
            <th class="sections">Shop Category Manager</th>
        </tr>
        </table>

        <table class="adminlist">
        <tr>
            <th width="20"><input type="checkbox" name="toggle" value="" onclick="checkAll(<?php echo count($categories); ?>);" /></th>
            <th class="title">Category Name</th>
            <th width="40%">Description</th>
            <th width="10%">Published</th>
            <th width="10%">ID</th>
        </tr>
        <?php
        $k = 0;
        for ($i=0, $n=count($categories); $i < $n; $i++) {
            $category = &$categories[$i];
            $published = $category->published ? 'Yes' : 'No';
            $link = 'index2.php?option='.$option.'&task=editcat&hidemainmenu=1&id='.$category->id;
            ?>
            <tr class="<?php echo "row$k"; ?>">
                <td><input type="checkbox" id="cb<?php echo $i;?>" name="cid[]" value="<?php echo $category->id; ?>" onclick="isChecked(this.checked);" /></td>
                <td><a href="<?php echo $link; ?>"><?php echo $category->name; ?></a></td>
                <td><?php echo substr($category->description, 0, 100); ?><?php echo strlen($category->description) > 100 ? '...' : ''; ?></td>
                <td align="center"><?php echo $published; ?></td>
                <td align="center"><?php echo $category->id; ?></td>
            </tr>
            <?php
            $k = 1 - $k;
        }
        ?>
        </table>

        <input type="hidden" name="option" value="<?php echo $option; ?>" />
        <input type="hidden" name="task" value="categories" />
        <input type="hidden" name="boxchecked" value="0" />
        <input type="hidden" name="hidemainmenu" value="0" />
        </form>

        <p><a href="index2.php?option=<?php echo $option; ?>">&laquo; Back to Products</a></p>
        <?php
    }

    function editCategory($category, $option, $hidemainmenu) {
        ?>
        <script language="javascript" type="text/javascript">
        function submitbutton(pressbutton) {
            var form = document.adminForm;
            if (pressbutton == 'cancelcat') {
                submitform(pressbutton);
                return;
            }

            if (form.name.value == '') {
                alert('Please enter the category name');
                form.name.focus();
                return;
            }

            submitform(pressbutton);
        }
        </script>

        <form action="index2.php" method="post" name="adminForm">
        <table class="adminheading">
        <tr>
            <th class="edit">Category: <small><?php echo $category->id ? 'Edit' : 'New'; ?></small></th>
        </tr>
        </table>

        <table class="adminform">
        <tr>
            <th colspan="2">Category Details</th>
        </tr>
        <tr>
            <td width="20%">Category Name:</td>
            <td><input class="inputbox" type="text" name="name" size="50" maxlength="255" value="<?php echo $category->name; ?>" /></td>
        </tr>
        <tr>
            <td valign="top">Description:</td>
            <td><textarea class="inputbox" name="description" rows="10" cols="60"><?php echo $category->description; ?></textarea></td>
        </tr>
        <tr>
            <td>Published:</td>
            <td>
                <input type="radio" name="published" value="1" <?php echo $category->published ? 'checked' : ''; ?> /> Yes
                <input type="radio" name="published" value="0" <?php echo !$category->published ? 'checked' : ''; ?> /> No
            </td>
        </tr>
        </table>

        <input type="hidden" name="id" value="<?php echo $category->id; ?>" />
        <input type="hidden" name="option" value="<?php echo $option; ?>" />
        <input type="hidden" name="task" value="" />
        <input type="hidden" name="hidemainmenu" value="<?php echo $hidemainmenu; ?>" />
        </form>
        <?php
    }

}
?>