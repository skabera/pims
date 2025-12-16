<?php

namespace App\Models;

use App\Config\Database;
use PDO;

class Preacher {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function getByDistrict($districtId) {
        $query = "SELECT p.*, lc.name as local_church_name 
                  FROM preachers p
                  LEFT JOIN local_churches lc ON p.local_church_id = lc.id
                  WHERE p.district_id = :district_id 
                  ORDER BY p.name ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":district_id", $districtId);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAll() {
        $query = "SELECT p.*, lc.name as local_church_name 
                  FROM preachers p
                  LEFT JOIN local_churches lc ON p.local_church_id = lc.id 
                  ORDER BY p.name ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Get all preachers for selection in invitation (from any district? or specific? 
    // Requirement says: "Assign preachers to specific local churches."
    // Requirement says: "Create a Preacher Invitation to another church... Select Preacher"
    // Usually you invite a preacher FROM another place TO your place.
    // Or you send YOUR preacher TO another place?
    // "Pastor from Church A creates an invitation for a preacher."
    // "The invitation is sent to Church B".
    // "Invitation Example: Church A -> invites preacher to Church B" -> wait, "invites preacher to Church B" ambiguous.
    // Let's assume: Pastor at Church A wants to invite Preacher X (who is at Church A or elsewhere?) to preach at Church B?
    // Or Pastor at Church A invites Preacher X (from Church B) to preach at Church A?
    // "Invitation Example: Church A -> invites preacher to Church B" implies Church A is sending the preacher?
    // Let's look at "3.2 B. Select: Inviting Church, Invited Church, Preacher".
    // If Pastor is at District D, he can see Local Churches under his District.
    // Let's implement getting a specific preacher by ID first.
    
    public function getById($id) {
         $query = "SELECT * FROM preachers WHERE id = :id LIMIT 1";
         $stmt = $this->conn->prepare($query);
         $stmt->bindParam(":id", $id);
         $stmt->execute();
         return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getByUserId($userId) {
         $query = "SELECT * FROM preachers WHERE user_id = :user_id LIMIT 1";
         $stmt = $this->conn->prepare($query);
         $stmt->bindParam(":user_id", $userId);
         $stmt->execute();
         return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($name, $districtId, $localChurchId, $phone, $email, $userId = null) {
        $query = "INSERT INTO preachers (name, district_id, local_church_id, phone, email, user_id) 
                  VALUES (:name, :district_id, :local_church_id, :phone, :email, :user_id)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":name", $name);
        $stmt->bindParam(":district_id", $districtId);
        $stmt->bindParam(":local_church_id", $localChurchId);
        $stmt->bindParam(":phone", $phone);
        $stmt->bindParam(":email", $email);
        $stmt->bindParam(":user_id", $userId);
        return $stmt->execute();
    }

    public function update($id, $name, $localChurchId, $phone, $email) {
        $query = "UPDATE preachers SET name = :name, local_church_id = :local_church_id, phone = :phone, email = :email WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":name", $name);
        $stmt->bindParam(":local_church_id", $localChurchId);
        $stmt->bindParam(":phone", $phone);
        $stmt->bindParam(":email", $email);
        $stmt->bindParam(":id", $id);
        return $stmt->execute();
    }

    public function delete($id) {
        // Find linked user to delete as well?
        // Ideally yes, but let's stick to preacher table from Model perspective.
        // Controller can handle user deletion if needed.
        $query = "DELETE FROM preachers WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        return $stmt->execute();
    }
}
