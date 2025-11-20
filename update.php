<?php
require_once 'config/db_connection.php';
require_once 'functions.php';

$error = '';


$id = $_GET['id'] ?? null;
if (!$id || !is_numeric($id)) {
    header("Location: index.php");
    exit;
}


$admin = getAdminById($pdo, $id);

if (!$admin) {

    header("Location: index.php?status=notfound");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $data = [
        'first_name' => trim($_POST['first_name'] ?? ''),
        'last_name'  => trim($_POST['last_name'] ?? ''),
        'email'  => trim($_POST['email'] ?? ''),
        'expertise_level' => $_POST['expertise_level'] ?? '',
        'preferred_db'  => trim($_POST['preferred_db'] ?? ''),
        'certifications' => trim($_POST['certifications'] ?? '')
    ];
    
    
    if (empty($data['first_name']) || empty($data['email']) || empty($data['expertise_level'])) {
        $error = "Please fill in all required fields.";
    } else {
        try {
            
            if (updateAdmin($pdo, $id, $data)) {
                
                header("Location: index.php?status=updated");
                exit;
            } else {
                $error = "Could not update record. Check if the email is already used by another admin.";
            }
        } catch (\PDOException $e) {
             if ($e->getCode() == '23000') { 
                 $error = "Error: The email address is already registered to another user.";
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
    <title>Edit DBA (CRUD - UPDATE)</title>
</head>
<body>
    <h1>✏️ Edit Database Administrator Record (ID: <?php echo $id; ?>)</h1>
    <p><a href="index.php">⬅️ Back to List</a></p>

    <?php if ($error): ?>
        <p style="color: red; border: 1px solid red; padding: 10px;"><?php echo $error; ?></p>
    <?php endif; ?>

    <form method="POST" style="border: 1px solid #ccc; padding: 20px; width: 400px;">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($admin['id']); ?>">
        
        <label for="first_name">* First Name:</label><br>
        <input type="text" id="first_name" name="first_name" value="<?php echo htmlspecialchars($admin['first_name']); ?>" required><br><br>

        <label for="last_name">* Last Name:</label><br>
        <input type="text" id="last_name" name="last_name" value="<?php echo htmlspecialchars($admin['last_name']); ?>" required><br><br>

        <label for="email">* Email:</label><br>
        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($admin['email']); ?>" required><br><br>

        <label for="expertise_level">* Expertise Level:</label><br>
        <select id="expertise_level" name="expertise_level" required>
            <option value="Junior" <?php if ($admin['expertise_level'] == 'Junior') echo 'selected'; ?>>Junior</option>
            <option value="Mid" <?php if ($admin['expertise_level'] == 'Mid') echo 'selected'; ?>>Mid</option>
            <option value="Senior" <?php if ($admin['expertise_level'] == 'Senior') echo 'selected'; ?>>Senior</option>
        </select><br><br>

        <label for="preferred_db">* Preferred Database:</label><br>
        <input type="text" id="preferred_db" name="preferred_db" value="<?php echo htmlspecialchars($admin['preferred_db']); ?>" required><br><br>

        <label for="certifications">Certifications (Optional):</label><br>
        <textarea id="certifications" name="certifications" rows="4"><?php echo htmlspecialchars($admin['certifications']); ?></textarea><br><br>

        <button type="submit" style="padding: 10px; background-color: orange; color: white;">Update DBA Record</button>
    </form>
</body>
</html>