<?php

namespace App\Models;

use App\Config\Database;
use PDO;

class Invitation {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }
    
    // Create new invitation
    public function create($invitingChurchId, $invitedChurchId, $preacherId, $date, $purpose, $createdBy) {
        $query = "INSERT INTO invitations 
                  (inviting_church_id, invited_church_id, preacher_id, invitation_date, purpose, created_by, status) 
                  VALUES (:inviting, :invited, :preacher, :date, :purpose, :created_by, 'pending')";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":inviting", $invitingChurchId);
        $stmt->bindParam(":invited", $invitedChurchId);
        $stmt->bindParam(":preacher", $preacherId);
        $stmt->bindParam(":date", $date);
        $stmt->bindParam(":purpose", $purpose);
        $stmt->bindParam(":created_by", $createdBy);
        return $stmt->execute();
    }

    // Get invitations SENT BY churches in this district (where inviting church belongs to district?)
    // Or simplified: Get invitations created by this user?
    // Requirement: "View invitations sent by his church."
    // A pastor manages a District. A District has multiple Local Churches.
    // Use District ID to filter.
    
    public function getSentByDistrict($districtId) {
        $query = "SELECT i.*, 
                         ic_inviting.name as inviting_church_name, 
                         ic_invited.name as invited_church_name,
                         p.name as preacher_name
                  FROM invitations i
                  JOIN local_churches ic_inviting ON i.inviting_church_id = ic_inviting.id
                  JOIN local_churches ic_invited ON i.invited_church_id = ic_invited.id
                  JOIN preachers p ON i.preacher_id = p.id
                  WHERE ic_inviting.district_id = :district_id
                  ORDER BY i.created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":district_id", $districtId);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get invitations RECEIVED BY churches in this district
    public function getReceivedByDistrict($districtId) {
        $query = "SELECT i.*, 
                         ic_inviting.name as inviting_church_name, 
                         ic_invited.name as invited_church_name,
                         p.name as preacher_name
                  FROM invitations i
                  JOIN local_churches ic_inviting ON i.inviting_church_id = ic_inviting.id
                  JOIN local_churches ic_invited ON i.invited_church_id = ic_invited.id
                  JOIN preachers p ON i.preacher_id = p.id
                  WHERE ic_invited.district_id = :district_id
                  ORDER BY i.created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":district_id", $districtId);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getByPreacher($preacherId) {
        $query = "SELECT i.*, 
                         ic_inviting.name as inviting_church_name, 
                         ic_invited.name as invited_church_name
                  FROM invitations i
                  JOIN local_churches ic_inviting ON i.inviting_church_id = ic_inviting.id
                  JOIN local_churches ic_invited ON i.invited_church_id = ic_invited.id
                  WHERE i.preacher_id = :preacher_id
                  ORDER BY i.invitation_date DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":preacher_id", $preacherId);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateStatus($id, $status, $reason = null) {
        $query = "UPDATE invitations SET status = :status, rejection_reason = :reason WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":status", $status);
        $stmt->bindParam(":reason", $reason);
        $stmt->bindParam(":id", $id);
        return $stmt->execute();
    }
    
    public function checkAvailability($preacherId, $date) {
        $query = "SELECT COUNT(*) as count FROM invitations 
                  WHERE preacher_id = :preacher_id 
                  AND invitation_date = :date 
                  AND status = 'approved'";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":preacher_id", $preacherId);
        $stmt->bindParam(":date", $date);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['count'] == 0;
    }

    public function getById($id) {
        $query = "SELECT * FROM invitations WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
