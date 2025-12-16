<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Preacher;
use App\Models\Invitation;
use App\Models\Church;
use App\Models\User;
use App\Models\District;

class PastorController extends Controller {
    
    private $userDistrictId;

    private function checkAuth() {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'pastor') {
            $this->redirect('/login');
        }
        
        // Get Pastor's District
        // We could cache this in session at login, but for safety let's fetch or use session if set.
        // In this simple app, let's fetch to be sure.
        // Or better, let's just query it.
        $db = new \App\Config\Database();
        $conn = $db->getConnection();
        $stmt = $conn->prepare("SELECT district_id FROM pastor_assignments WHERE user_id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        if ($result) {
            $this->userDistrictId = $result['district_id'];
        } else {
            // Pastor has no district assigned!
            echo "Error: You are not assigned to any district.";
            exit;
        }
    }

    public function dashboard() {
        $this->checkAuth();
        $invitationModel = new Invitation();
        $receivedPending = count(array_filter($invitationModel->getReceivedByDistrict($this->userDistrictId), function($i) { return $i['status'] == 'pending'; }));
        
        $this->view('pastor/dashboard', ['pending_count' => $receivedPending]);
    }

    public function managePreachers() {
        $this->checkAuth();
        $preacherModel = new Preacher();
        $churchModel = new Church();
        
        $preachers = $preacherModel->getByDistrict($this->userDistrictId);
        $localChurches = $churchModel->getByDistrict($this->userDistrictId);
        
        $this->view('pastor/preachers', ['preachers' => $preachers, 'localChurches' => $localChurches]);
    }

    public function createPreacher() {
        $this->checkAuth();
        if ($this->isPost()) {
            $name = $_POST['name'] ?? '';
            $churchId = $_POST['local_church_id'] ?? '';
            $phone = $_POST['phone'] ?? '';
            $email = $_POST['email'] ?? '';
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';
            
            if ($name && $churchId && $username && $password) {
                // Create User First
                $userModel = new User();
                $userId = $userModel->create($username, $password, 'preacher', $name, $email);
                
                if ($userId) {
                    $preacherModel = new Preacher();
                    $preacherModel->create($name, $this->userDistrictId, $churchId, $phone, $email, $userId);
                }
            }
        }
        $this->redirect('/pastor/preachers');
    }

    public function editPreacher() {
        $this->checkAuth();
        $id = $_GET['id'] ?? null;
        if (!$id) {
            $this->redirect('/pastor/preachers');
        }
        
        $preacherModel = new Preacher();
        $churchModel = new Church();
        
        $preacher = $preacherModel->getById($id);
        if (!$preacher) {
            $this->redirect('/pastor/preachers');
        }
        
        // Ensure Preacher belongs to my district (security check)
        if ($preacher['district_id'] != $this->userDistrictId) {
            // Unauthorized
            $this->redirect('/pastor/preachers');
        }
        
        $localChurches = $churchModel->getByDistrict($this->userDistrictId);
        
        $this->view('pastor/edit_preacher', ['preacher' => $preacher, 'localChurches' => $localChurches]);
    }

    public function updatePreacher() {
        $this->checkAuth();
        if ($this->isPost()) {
            $id = $_POST['id'];
            $name = $_POST['name'];
            $churchId = $_POST['local_church_id'];
            $phone = $_POST['phone'];
            $email = $_POST['email'];
            
            // Password update logic for preacher user account could go here if linking is deeper
            
            $preacherModel = new Preacher();
            // Verify ownership
            $preacher = $preacherModel->getById($id);
            if ($preacher && $preacher['district_id'] == $this->userDistrictId) {
                $preacherModel->update($id, $name, $churchId, $phone, $email);
            }
            
            $this->redirect('/pastor/preachers');
        }
    }

    public function deletePreacher() {
        $this->checkAuth();
        if ($this->isPost()) {
            $id = $_POST['id'];
            $preacherModel = new Preacher();
            $preacher = $preacherModel->getById($id);
            
            if ($preacher && $preacher['district_id'] == $this->userDistrictId) {
                // If linked to user, should we delete user?
                // For now, satisfy requirement of deleting preacher profile.
                if ($preacher['user_id']) {
                    $userModel = new User();
                    $userModel->delete($preacher['user_id']);
                }
                $preacherModel->delete($id);
            }
        }
        $this->redirect('/pastor/preachers');
    }

    public function manageInvitations() {
        $this->checkAuth();
        $invitationModel = new Invitation();
        
        $sent = $invitationModel->getSentByDistrict($this->userDistrictId);
        $received = $invitationModel->getReceivedByDistrict($this->userDistrictId);
        
        $this->view('pastor/invitations', ['sent' => $sent, 'received' => $received]);
    }
    
    public function createInvitationForm() {
        $this->checkAuth();
        $churchModel = new Church();
        $preacherModel = new Preacher();
        
        // Churches in my district (Inviting Church)
        $myChurches = $churchModel->getByDistrict($this->userDistrictId);
        
        // Preachers (Use All Preachers so we can invite from other districts)
        $allPreachers = $preacherModel->getAll();
        
        // All Churches (For Source selection)
        $allChurches = $churchModel->getAll();
        
        $this->view('pastor/create_invitation', [
            'myChurches' => $myChurches,
            'allPreachers' => $allPreachers,
            'allChurches' => $allChurches
        ]);
    }

    public function createInvitation() {
        $this->checkAuth();
        if ($this->isPost()) {
            $invitingId = $_POST['inviting_church_id'];
            $invitedId = $_POST['invited_church_id'];
            $preacherId = $_POST['preacher_id'];
            $date = $_POST['date'];
            $purpose = $_POST['purpose'];
            
            $invitationModel = new Invitation();
            
            // Check conflict
            if (!$invitationModel->checkAvailability($preacherId, $date)) {
                $error = "This preacher is already booked and approved for another event on this date.";
                
                // Reload data for view (Code duplication, could be refactored)
                $churchModel = new Church();
                $preacherModel = new Preacher();
                $myChurches = $churchModel->getByDistrict($this->userDistrictId);
                $allPreachers = $preacherModel->getAll();
                $allChurches = $churchModel->getAll();
                
                $this->view('pastor/create_invitation', [
                    'myChurches' => $myChurches,
                    'allPreachers' => $allPreachers,
                    'allChurches' => $allChurches,
                    'error' => $error,
                    'old' => $_POST // Pass back old input
                ]);
                return;
            }

            $invitationModel->create($invitingId, $invitedId, $preacherId, $date, $purpose, $_SESSION['user_id']);
            
            $this->redirect('/pastor/invitations');
        }
    }

    public function approveInvitation() {
        $this->checkAuth();
        if ($this->isPost()) {
            $id = $_POST['invitation_id'];
            // Verify ownership (the invited church must be in my district)
            $invitationModel = new Invitation();
            $invitation = $invitationModel->getById($id);
            
            // Check if invited church is in my district
            $churchModel = new Church();
            $myChurches = array_column($churchModel->getByDistrict($this->userDistrictId), 'id');
            
            if (in_array($invitation['invited_church_id'], $myChurches)) {
                $invitationModel->updateStatus($id, 'approved');
            }
        }
        $this->redirect('/pastor/invitations');
    }

    public function rejectInvitation() {
        $this->checkAuth();
        if ($this->isPost()) {
            $id = $_POST['invitation_id'];
            $reason = $_POST['reason'];
            
            $invitationModel = new Invitation();
            $invitation = $invitationModel->getById($id);
            
            $churchModel = new Church();
            $myChurches = array_column($churchModel->getByDistrict($this->userDistrictId), 'id');
            
            if (in_array($invitation['invited_church_id'], $myChurches)) {
                $invitationModel->updateStatus($id, 'rejected', $reason);
            }
        }
        $this->redirect('/pastor/invitations');
    }
}
