<?php
require_once 'config.php';

header('Content-Type: application/json');

$action = $_REQUEST['action'] ?? '';

switch ($action) {
    case 'get':
        getBook();
        break;
    case 'create':
        createBook();
        break;
    case 'update':
        updateBook();
        break;
    case 'delete':
        deleteBook();
        break;
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}

function getBook() {
    global $conn;
    
    $id = (int)$_GET['id'];
    
    $query = "SELECT * FROM books WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $book = $result->fetch_assoc();
        echo json_encode(['success' => true, 'book' => $book]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Book not found']);
    }
}

function createBook() {
    global $conn;
    
    $title = trim($_POST['title']);
    $isbn = trim($_POST['isbn']);
    $category = trim($_POST['category']);
    $page_number = (int)$_POST['page_number'];
    $unit_price = (float)$_POST['unit_price'];
    
    // Validate inputs
    if (empty($title) || empty($isbn) || empty($category) || $page_number <= 0 || $unit_price < 0) {
        echo json_encode(['success' => false, 'message' => 'All fields are required and must be valid']);
        return;
    }
    
    // Check if ISBN already exists
    $check_query = "SELECT id FROM books WHERE isbn = ?";
    $check_stmt = $conn->prepare($check_query);
    $check_stmt->bind_param("s", $isbn);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    
    if ($check_result->num_rows > 0) {
        echo json_encode(['success' => false, 'message' => 'ISBN already exists']);
        return;
    }
    
    $query = "INSERT INTO books (title, isbn, category, page_number, unit_price) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sssid", $title, $isbn, $category, $page_number, $unit_price);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Book added successfully', 'id' => $conn->insert_id]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error adding book: ' . $conn->error]);
    }
}

function updateBook() {
    global $conn;
    
    $id = (int)$_POST['id'];
    $title = trim($_POST['title']);
    $isbn = trim($_POST['isbn']);
    $category = trim($_POST['category']);
    $page_number = (int)$_POST['page_number'];
    $unit_price = (float)$_POST['unit_price'];
    
    // Validate inputs
    if (empty($title) || empty($isbn) || empty($category) || $page_number <= 0 || $unit_price < 0) {
        echo json_encode(['success' => false, 'message' => 'All fields are required and must be valid']);
        return;
    }
    
    // Check if ISBN already exists for another book
    $check_query = "SELECT id FROM books WHERE isbn = ? AND id != ?";
    $check_stmt = $conn->prepare($check_query);
    $check_stmt->bind_param("si", $isbn, $id);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    
    if ($check_result->num_rows > 0) {
        echo json_encode(['success' => false, 'message' => 'ISBN already exists for another book']);
        return;
    }
    
    $query = "UPDATE books SET title = ?, isbn = ?, category = ?, page_number = ?, unit_price = ? WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sssidi", $title, $isbn, $category, $page_number, $unit_price, $id);
    
    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo json_encode(['success' => true, 'message' => 'Book updated successfully']);
        } else {
            echo json_encode(['success' => true, 'message' => 'No changes made']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Error updating book: ' . $conn->error]);
    }
}

function deleteBook() {
    global $conn;
    
    $id = (int)$_POST['id'];
    
    $query = "DELETE FROM books WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo json_encode(['success' => true, 'message' => 'Book deleted successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Book not found']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Error deleting book: ' . $conn->error]);
    }
}

$conn->close();
?>
