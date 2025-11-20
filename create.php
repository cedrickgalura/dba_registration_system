<?php
require_once 'config/db_connection.php';
require_once 'functions.php';

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $data = [
        'first_name'=> trim($_POST['first_name'] ?? ''),
        'last_name'=> trim($_POST['last_name'] ?? ''),
        'email' => trim($_POST['email'] ?? ''),
        'expertise_level' => $_POST['expertise_level'] ?? '',
        'preferred_db'=> trim($_POST['preferred_db'] ?? ''),
        'certifications' => trim($_POST['certifications'] ?? '')
    ];

    
    if (empty($data['first_name']) || empty($data['email']) || empty($data['expertise_level'])) {
        $error = "Please fill in all required fields (Name, Email, Expertise Level).";
    } else {
        try {
            
            if (createAdmin($pdo, $data)) {
                
                header("Location: index.php?status=created");
                exit;
            } else {
                $error = "Could not insert record. An unknown error occurred.";
            }
        } catch (\PDOException $e) {
             
             if ($e->getCode() == '23000') { 
                 $error = "Error: The email address is already registered.";
             } else {
                 $error = "Database Error: " . $e->getMessage();
             }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add New DBA (CRUD - CREATE)</title>
</head>
<body>
    <h1>➕ Register New Database Administrator</h1>
    <p><a href="index.php">⬅️ Back to List</a></p>

    <?php if ($error): ?>
        <p style="color: red; border: 1px solid red; padding: 10px;"><?php echo $error; ?></p>
    <?php endif; ?>

    <form method="POST" style="border: 1px solid #ccc; padding: 20px; width: 400px;">
        <p><strong>Required Fields are marked with *</strong></p>
        
        <label for="first_name">* First Name:</label><br>
        <input type="text" id="first_name" name="first_name" required><br><br>

        <label for="last_name">* Last Name:</label><br>
        <input type="text" id="last_name" name="last_name" required><br><br>

        <label for="email">* Email:</label><br>
        <input type="email" id="email" name="email" required><br><br>

        <label for="expertise_level">* Expertise Level:</label><br>
        <select id="expertise_level" name="expertise_level" required>
            <option value="">-- Select --</option>
            <option value="Junior">Junior</option>
            <option value="Mid">Mid</option>
            <option value="Senior">Senior</option>
        </select><br><br>

        <label for="preferred_db">* Preferred Database:</label><br>
        <input type="text" id="preferred_db" name="preferred_db" required placeholder="e.g., PostgreSQL, Oracle, SQL Server"><br><br>

        <label for="certifications">Certifications (Optional):</label><br>
        <textarea id="certifications" name="certifications" rows="4"></textarea><br><br>

        <button type="submit" style="padding: 10px; background-color: blue; color: white;">Save DBA Record</button>
    </form>
</body>
</html>