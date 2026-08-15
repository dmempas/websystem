<?php
/**
 * This file defines the mapping between category IDs and their image paths.
 * Using actual images from the codebase context.
 */

// Define category image mappings
$categoryImages = [
    // Format: category_id => image_path
    1 => 'chocolate/amuldc.jpg',           // Dark Chocolate
    2 => 'chocolate/hersheysmc.png',       // Milk Chocolate
    3 => 'chocolate/helbertwc.jpg',        // White Chocolate
    4 => 'chocolate/bakerbsc.jpg',         // Bittersweet Chocolate
    5 => 'chocolate/bakerssc.jpg',         // Semisweet Chocolate
    6 => 'chocolate/bakerunsc.jpg',        // Unsweetened Chocolate
    7 => 'chocolate/galaxyvec.jpg',        // Vegan Chocolate
    8 => 'chocolate/cadburydarc.jpg'       // Ruby Chocolate (using Cadbury as fallback)
];

// Default image if category image is not found
$defaultCategoryImage = 'chocolate/logo1.jpg';

/**
 * Get the image path for a category
 * 
 * @param int $categoryId The category ID
 * @return string The image path
 */
function getCategoryImagePath($categoryId) {
    global $categoryImages, $defaultCategoryImage;
    
    if (isset($categoryImages[$categoryId])) {
        return $categoryImages[$categoryId];
    }
    
    return $defaultCategoryImage;
}
?>