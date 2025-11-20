<?php

require_once 'config/db_connection.php';
require_once 'functions.php';

$admins = [];
try {
    
    $admins = getAllAdmins($pdo);
} catch (\PDOException $e) {
    
    
    die("Database Read Error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>DBA Registration List (CRUD - READ)</title>
    <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h1>📋 Registered Database Administrators</h1>
    <p><a href="create.php" style="padding: 5px 10px; background-color: #28a745; color: white; text-decoration: none;">➕ Add New DBA</a></p>
    
    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Preferred DB</th>
                <th>Expertise</th>
                <th>Certifications</th> 
                <th>Date Added</th> 
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php if (count($admins) > 0): ?>
            <?php foreach ($admins as $admin): ?>
            <tr>
                <td><?php echo htmlspecialchars($admin['id']); ?></td>
                <td><?php echo htmlspecialchars($admin['first_name'] . ' ' . $admin['last_name']); ?></td>
                <td><?php echo htmlspecialchars($admin['email']); ?></td>
                <td><?php echo htmlspecialchars($admin['preferred_db']); ?></td>
                <td><?php echo htmlspecialchars($admin['expertise_level']); ?></td>
                <td><?php echo nl2br(htmlspecialchars($admin['certifications'])); ?></td>
                <td><?php echo htmlspecialchars($admin['date_added']); ?></td>
                
                <td>
                    <a href="update.php?id=<?php echo $admin['id']; ?>">Edit</a> | 
                    <a href="delete.php?id=<?php echo $admin['id']; ?>" onclick="return confirm('Are you sure you want to delete this record?')">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="8" style="text-align: center; color: gray;">
                    No DBA records found. Please click 'Add New DBA' to create the first record.
                </td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>
</body>
</html>