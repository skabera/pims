<?php

namespace App\Models;

use App\Config\Database;
use PDO;

class Church {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function getAll() {
        $query = "SELECT lc.*, d.name as district_name 
                  FROM local_churches lc 
                  JOIN districts d ON lc.district_id = d.id 
                  ORDER BY lc.name ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getByDistrict($districtId) {
        $query = "SELECT * FROM local_churches WHERE district_id = :district_id ORDER BY name ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":district_id", $districtId);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($name, $districtId) {
        $query = "INSERT INTO local_churches (name, district_id) VALUES (:name, :district_id)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":name", $name);
        $stmt->bindParam(":district_id", $districtId);
        return $stmt->execute();
    }

    public function getById($id) {
        $query = "SELECT * FROM local_churches WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($id, $name, $districtId) {
        $query = "UPDATE local_churches SET name = :name, district_id = :district_id WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":name", $name);
        $stmt->bindParam(":district_id", $districtId);
        $stmt->bindParam(":id", $id);
        return $stmt->execute();
    }

    public function delete($id) {
        $query = "DELETE FROM local_churches WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        return $stmt->execute();
    }
}
