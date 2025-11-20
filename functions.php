<?php


function createAdmin($pdo, $data) {
    $sql = "INSERT INTO db_admins (first_name, last_name, email, expertise_level, preferred_db, certifications) 
             VALUES (:fn, :ln, :email, :level, :db, :cert)";
    $stmt = $pdo->prepare($sql);
    
    
    return $stmt->execute([
        ':fn' => $data['first_name'],
        ':ln' => $data['last_name'],
        ':email' => $data['email'],
        ':level' => $data['expertise_level'],
        ':db' => $data['preferred_db'],
        ':cert' => $data['certifications']
    ]);
}


function getAllAdmins($pdo) {
    
    $sql = "SELECT * FROM db_admins ORDER BY date_added DESC";
    $stmt = $pdo->query($sql);
    return $stmt->fetchAll();
}


function getAdminById($pdo, $id) {
    
    $sql = "SELECT * FROM db_admins WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->fetch();
}


function updateAdmin($pdo, $id, $data) {
    $sql = "UPDATE db_admins SET 
             first_name = :fn, 
             last_name = :ln, 
             email = :email, 
             expertise_level = :level, 
             preferred_db = :db, 
             certifications = :cert 
             WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    
    
    return $stmt->execute([
        ':fn' => $data['first_name'],
        ':ln' => $data['last_name'],
        ':email' => $data['email'],
        ':level' => $data['expertise_level'],
        ':db' => $data['preferred_db'],
        ':cert' => $data['certifications'],
        ':id' => $id 
    ]);
}


function deleteAdmin($pdo, $id) {
    $sql = "DELETE FROM db_admins WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$id]);
}
?>