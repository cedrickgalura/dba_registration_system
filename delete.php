<?php
require_once 'config/db_connection.php';
require_once 'functions.php';


$id = $_GET['id'] ?? null;

if ($id && is_numeric($id)) {
    try {
        
        deleteAdmin($pdo, $id);
        
        
        header("Location: index.php?status=deleted");
        exit;
    } catch (\PDOException $e) {
        
        header("Location: index.php?status=error&msg=" . urlencode("Could not delete record."));
        exit;
    }
} else {
    
    header("Location: index.php?status=error&msg=" . urlencode("Invalid ID provided for deletion."));
    exit;
}
?>