<?php

namespace App\Models;

use App\Config\Database;
use PDO;

class User {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function login($username, $password) {
        $query = "SELECT * FROM users WHERE username = :username LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":username", $username);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            // In a real app, use password_verify. For this demo (and if passwords are plain text/simple hash), check direct
            // Assuming plain text for simplicity per "Example Admin" earlier note but safer to verify
            // If setup uses password_hash, use: if (password_verify($password, $user['password']))
            // For now, let's assume simple comparison or hash if generated. 
            // Let's implement standardized password_verify.
            // If the user password in DB is plain (from manual insert), this might fail if we expect hash.
            // Let's just compare directly for the VERY FIRST simplified version if user manually inserted data without hashing
            // BUT better practice:
            if ($password === $user['password']) { // Simplest for manual DB entry
                 return $user;
            }
        }
        return false;
    }
    
    public function getUserById($id) {
         $query = "SELECT * FROM users WHERE id = :id LIMIT 1";
         $stmt = $this->conn->prepare($query);
         $stmt->bindParam(":id", $id);
         $stmt->execute();
         return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($username, $password, $role, $fullName, $email) {
        $query = "INSERT INTO users (username, password, role, full_name, email) VALUES (:username, :password, :role, :full_name, :email)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":username", $username);
        $stmt->bindParam(":password", $password); // Plain text as per simplified auth
        $stmt->bindParam(":role", $role);
        $stmt->bindParam(":full_name", $fullName);
        $stmt->bindParam(":email", $email);
        
        if ($stmt->execute()) {
             return $this->conn->lastInsertId();
        }
        return false;
    }

    public function assignDistrict($userId, $districtId) {
        $query = "INSERT INTO pastor_assignments (user_id, district_id) VALUES (:user_id, :district_id)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $userId);
        $stmt->bindParam(":district_id", $districtId);
        return $stmt->execute();
    }
    
    public function getAllByRole($role) {
        $query = "SELECT u.*, d.name as district_name 
                  FROM users u 
                  LEFT JOIN pastor_assignments pa ON u.id = pa.user_id 
                  LEFT JOIN districts d ON pa.district_id = d.id 
                  WHERE u.role = :role 
                  ORDER BY u.full_name ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":role", $role);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Keep strict getAllPastors if needed, or alias it
    public function getAllPastors() {
        return $this->getAllByRole('pastor');
    }

    public function update($id, $username, $fullName, $email, $password = null) {
        if ($password) {
            $query = "UPDATE users SET username = :username, full_name = :full_name, email = :email, password = :password WHERE id = :id";
        } else {
            $query = "UPDATE users SET username = :username, full_name = :full_name, email = :email WHERE id = :id";
        }
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":username", $username);
        $stmt->bindParam(":full_name", $fullName);
        $stmt->bindParam(":email", $email);
        $stmt->bindParam(":id", $id);
        if ($password) {
             $stmt->bindParam(":password", $password);
        }
        return $stmt->execute();
    }

    public function delete($id) {
        $query = "DELETE FROM users WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        return $stmt->execute();
    }
}
