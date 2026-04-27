<?php
session_start();
header('Content-Type: application/json');

// Sanitize input function
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$action = isset($_POST['action']) ? sanitize($_POST['action']) : '';

switch ($action) {
    case 'add':
        $productId = isset($_POST['productId']) ? intval($_POST['productId']) : 0;
        $productName = isset($_POST['productName']) ? sanitize($_POST['productName']) : '';
        $productPrice = isset($_POST['productPrice']) ? floatval($_POST['productPrice']) : 0;
        
        if ($productId > 0 && $productPrice > 0) {
            // Check if product already in cart
            $found = false;
            foreach ($_SESSION['cart'] as &$item) {
                if ($item['id'] == $productId) {
                    $item['quantity']++;
                    $found = true;
                    break;
                }
            }
            
            // Add new item if not found
            if (!$found) {
                $_SESSION['cart'][] = [
                    'id' => $productId,
                    'name' => $productName,
                    'price' => $productPrice,
                    'quantity' => 1
                ];
            }
            
            echo json_encode([
                'success' => true,
                'message' => 'Product added to cart!',
                'cartCount' => array_sum(array_column($_SESSION['cart'], 'quantity'))
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid product data']);
        }
        break;
        
    case 'remove':
        $productId = isset($_POST['productId']) ? intval($_POST['productId']) : 0;
        
        foreach ($_SESSION['cart'] as $key => $item) {
            if ($item['id'] == $productId) {
                unset($_SESSION['cart'][$key]);
                $_SESSION['cart'] = array_values($_SESSION['cart']); // Re-index array
                break;
            }
        }
        
        echo json_encode([
            'success' => true,
            'message' => 'Product removed from cart',
            'cartCount' => array_sum(array_column($_SESSION['cart'], 'quantity'))
        ]);
        break;
        
    case 'update':
        $productId = isset($_POST['productId']) ? intval($_POST['productId']) : 0;
        $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;
        
        if ($quantity < 1) {
            $quantity = 1;
        }
        
        foreach ($_SESSION['cart'] as &$item) {
            if ($item['id'] == $productId) {
                $item['quantity'] = $quantity;
                break;
            }
        }
        
        echo json_encode([
            'success' => true,
            'cartCount' => array_sum(array_column($_SESSION['cart'], 'quantity'))
        ]);
        break;
        
    case 'get':
        $total = 0;
        foreach ($_SESSION['cart'] as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        
        echo json_encode([
            'success' => true,
            'cart' => $_SESSION['cart'],
            'total' => number_format($total, 2),
            'cartCount' => array_sum(array_column($_SESSION['cart'], 'quantity'))
        ]);
        break;
        
    case 'clear':
        $_SESSION['cart'] = [];
        echo json_encode([
            'success' => true,
            'message' => 'Cart cleared',
            'cartCount' => 0
        ]);
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}
?>
