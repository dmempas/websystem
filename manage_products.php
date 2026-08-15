<?php
// Include database connection
require_once 'database/database.php';
$conn = dbcon();

// Handle product deletion if requested
if (isset($_GET['delete_id']) && !empty($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    $delete_sql = "DELETE FROM products WHERE product_id = ?";
    $delete_stmt = $conn->prepare($delete_sql);
    $delete_stmt->bind_param("i", $delete_id);
    
    if ($delete_stmt->execute()) {
        $success_message = "Product deleted successfully!";
    } else {
        $error_message = "Error deleting product: " . $conn->error;
    }
    $delete_stmt->close();
}

// Handle product update if form submitted
if (isset($_POST['update_product'])) {
    $product_id = intval($_POST['product_id']);
    $product_name = $_POST['product_name'];
    $price = floatval($_POST['price']);
    $description = $_POST['description'];
    $stock = intval($_POST['stock']);
    $category_id = intval($_POST['category_id']);
    
    // Handle image upload if a new image is provided
    $image_path = $_POST['current_image'];
    if (isset($_FILES['image']) && $_FILES['image']['size'] > 0) {
        $target_dir = "chocolate/";
        $file_extension = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
        $new_filename = uniqid() . '.' . $file_extension;
        $target_file = $target_dir . $new_filename;
        
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $image_path = $target_file;
        }
    }
    
    // Update product in database
    $update_sql = "UPDATE products SET 
                  product_name = ?, 
                  price = ?, 
                  description = ?, 
                  stock_quantity = ?, 
                  image_path = ?,
                  category_id = ? 
                  WHERE product_id = ?";
                  
    $update_stmt = $conn->prepare($update_sql);
    // Change the bind_param types - 's' for image_path instead of 'i'
    $update_stmt->bind_param("sdsissi", $product_name, $price, $description, $stock, $image_path, $category_id, $product_id);
    
    if ($update_stmt->execute()) {
        $success_message = "Product updated successfully!";
    } else {
        $error_message = "Error updating product: " . $conn->error;
    }
    $update_stmt->close();
}

// Fetch all products
$sql = "SELECT p.*, c.category_name 
        FROM products p 
        LEFT JOIN category c ON p.category_id = c.category_id 
        ORDER BY p.product_id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products</title>
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="./css/style.css">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f9f5f0;
            margin: 0;
            padding: 0;
            color: #5c3d2e;
        }
        
        h1 {
            color: #5c3d2e;
            text-align: center;
            margin-bottom: 30px;
        }
        
        .admin-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        
        .admin-table th, .admin-table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #e0d3c3;
        }
        
        .admin-table th {
            background-color: #f5efe6;
            color: #5c3d2e;
            font-weight: bold;
        }
        
        .admin-table tr:hover {
            background-color: #f8f9fa;
        }
        
        .product-image {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 4px;
        }
        
        .action-buttons {
            display: flex;
            gap: 10px;
        }
        
        .btn {
            padding: 8px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-edit {
            background-color: #ffc107;
            color: #212529;
        }
        
        .btn-delete {
            background-color: #dc3545;
            color: white;
        }
        
        .btn-add {
            background-color: #28a745;
            color: white;
            margin-bottom: 20px;
        }
        
        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0,0,0,0.4);
        }
        
        .modal-content {
            background-color: #fefefe;
            margin: 10% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 60%;
            border-radius: 8px;
        }
        
        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        
        .form-control {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 4px;
        }
        
        .alert-success {
            background-color: #d4edda;
            color: #155724;
        }
        
        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
        }
        
        .carousel {
            text-align: center;
            padding: 0px;
            margin-left: 0px;
        }
        
        .header {
            margin-left: 0px;
        }
        
        .content {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            width: 100%;
            margin-left: 0px;
        }
        
        .footer {
            text-align: center;
            margin-left: 0px;
            padding: 15px;
            color: white;
            border-radius: 15px 15px 0 0;
            margin-top: 20px;
        }
        
        .main-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .sidebar-cell {
            vertical-align: top;
            width: 250px;
            background-color: transparent;
            padding: 0;
        }
        
        .content-cell {
            vertical-align: top;
            padding: 0;
        }
    </style>
</head>
<body>
    <table class="main-table">
        <tr>
            <td class="sidebar-cell">
                <?php include 'includes/admin_sidebar.php'; ?>
            </td>
            <td class="content-cell">
                <div class="header">
                    <h1>
                        <img src="chocolate/logo1.jpg" alt="Logo" width="45px" height="45px">
                        <span style="color: darkgreen;">DM's Chocolate Shop</span>
                    </h1>
                </div>
                
                <div class="carousel">
                    <div class="image-container">
                        <div class="content" align="center">
                            <h1>Manage Products</h1>
                            
                            <?php if (isset($success_message)): ?>
                                <div class="alert alert-success"><?php echo $success_message; ?></div>
                            <?php endif; ?>
                            
                            <?php if (isset($error_message)): ?>
                                <div class="alert alert-danger"><?php echo $error_message; ?></div>
                            <?php endif; ?>
                            
                            <a href="add_product.php" class="btn btn-add">Add New Product</a>
                            
                            <table class="admin-table">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Image</th>
                                        <th>Product Name</th>
                                        <th>Category</th>
                                        <th>Price</th>
                                        <th>Stock</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    // Updated SQL query to join with category table
                                    $sql = "SELECT p.*, c.category_name 
                                            FROM products p 
                                            LEFT JOIN category c ON p.category_id = c.category_id 
                                            ORDER BY p.product_id DESC";
                                    $result = $conn->query($sql);
                                    
                                    if ($result && $result->num_rows > 0): 
                                    ?>
                                        <?php while($row = $result->fetch_assoc()): ?>
                                            <tr>
                                                <td><?php echo $row['product_id']; ?></td>
                                                <td>
                                                    <img src="<?php echo $row['image_path']; ?>" alt="<?php echo $row['product_name']; ?>" class="product-image">
                                                </td>
                                                <td><?php echo htmlspecialchars($row['product_name']); ?></td>
                                                <td><?php echo htmlspecialchars($row['category_name'] ?? 'Uncategorized'); ?></td>
                                                <td>₱<?php echo number_format($row['price'], 2); ?></td>
                                                <td><?php echo $row['stock_quantity']; ?></td>
                                                <td>
                                                    <button class="btn btn-edit" onclick='openEditModal(<?php echo json_encode($row); ?>)'>Edit</button>
                                                    <a href="manage_products.php?delete=<?php echo $row['product_id']; ?>" class="btn btn-delete" onclick="return confirm('Are you sure you want to delete this product?')">Delete</a>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="7">No products found</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
                <div class="footer" align="center">
                    <footer><pre>&copy; 2025 DM's Chocolate Shop. All rights reserved.</pre></footer>
                </div>
            </td>
        </tr>
    </table>
    
    <!-- Edit Product Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeEditModal()">&times;</span>
            <h2>Edit Product</h2>
            <form action="manage_products.php" method="post" enctype="multipart/form-data">
                <input type="hidden" id="edit_product_id" name="product_id">
                <input type="hidden" id="current_image" name="current_image">
                
                <div class="form-group">
                    <label for="product_name">Product Name</label>
                    <input type="text" id="edit_product_name" name="product_name" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="price">Price</label>
                    <input type="number" id="edit_price" name="price" step="0.01" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="category_id">Category</label>
                    <select id="edit_category_id" name="category_id" class="form-control" required>
                        <?php
                        // Fetch all categories
                        $category_sql = "SELECT * FROM category ORDER BY category_name";
                        $category_result = $conn->query($category_sql);
                        
                        if ($category_result && $category_result->num_rows > 0) {
                            while($category = $category_result->fetch_assoc()) {
                                echo '<option value="' . $category['category_id'] . '">' . htmlspecialchars($category['category_name']) . '</option>';
                            }
                        }
                        ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="edit_description" name="description" class="form-control" rows="4"></textarea>
                </div>
                
                <div class="form-group">
                    <label for="stock">Stock</label>
                    <input type="number" id="edit_stock" name="stock" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="image">Product Image</label>
                    <input type="file" id="edit_image" name="image" class="form-control">
                    <div id="current_image_preview" style="margin-top: 10px;">
                        <img id="image_preview" src="" alt="Current Image" style="max-width: 100px; max-height: 100px;">
                    </div>
                </div>
                
                <button type="submit" name="update_product" class="btn btn-edit" style="width: 100%;">Update Product</button>
            </form>
        </div>
    </div>
    
    <script>
        // Get the modal
        var modal = document.getElementById("editModal");
        
        // Function to open the edit modal and populate with product data
        function openEditModal(product) {
            document.getElementById("edit_product_id").value = product.product_id;
            document.getElementById("edit_product_name").value = product.product_name;
            document.getElementById("edit_price").value = product.price;
            document.getElementById("edit_description").value = product.description;
            document.getElementById("edit_stock").value = product.stock_quantity;
            document.getElementById("current_image").value = product.image_path;
            document.getElementById("image_preview").src = product.image_path;
            
            // Set the category dropdown to the product's category
            const categoryDropdown = document.getElementById("edit_category_id");
            if (product.category_id) {
                for (let i = 0; i < categoryDropdown.options.length; i++) {
                    if (categoryDropdown.options[i].value == product.category_id) {
                        categoryDropdown.selectedIndex = i;
                        break;
                    }
                }
            } else {
                categoryDropdown.selectedIndex = 0; // Select the first option if no category
            }
            
            modal.style.display = "block";
        }
        
        // Function to close the modal
        function closeEditModal() {
            modal.style.display = "none";
        }
        
        // Close the modal when clicking outside of it
        window.onclick = function(event) {
            if (event.target == modal) {
                closeEditModal();
            }
        }
    </script>
</body>
</html>