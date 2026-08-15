<?php
// Include database connection
require_once 'database/database.php';
$conn = dbcon();

// Get category ID from request
$category_id = isset($_GET['category_id']) ? intval($_GET['category_id']) : 0;

// Prepare response array
$response = [
    'category_name' => '',
    'products' => []
];

// Get category name
$sql_category = "SELECT category_name FROM category WHERE category_id = $category_id";
$category_result = $conn->query($sql_category);

if ($category_result->num_rows > 0) {
    $category = $category_result->fetch_assoc();
    $response['category_name'] = $category['category_name'];
    
    // Get products for this category
    $sql_products = "SELECT * FROM products WHERE category_id = $category_id ORDER BY product_name";
    $products_result = $conn->query($sql_products);
    
    if ($products_result->num_rows > 0) {
        while ($product = $products_result->fetch_assoc()) {
            $response['products'][] = $product;
        }
    }
}

// Return JSON response
header('Content-Type: application/json');
echo json_encode($response);
?>