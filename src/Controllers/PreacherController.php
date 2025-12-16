<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Invitation;
use App\Models\Preacher;

class PreacherController extends Controller {

    private $preacherId;

    private function checkAuth() {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'preacher') {
            $this->redirect('/login');
        }
        
        // Get Preacher ID associated with this User
        $preacherModel = new Preacher();
        $preacher = $preacherModel->getByUserId($_SESSION['user_id']);
        
        if ($preacher) {
            $this->preacherId = $preacher['id'];
        } else {
            echo "Error: No preacher profile associated with this account.";
            exit;
        }
    }

    public function dashboard() {
        $this->checkAuth();
        $invitationModel = new Invitation();
        
        // Requirement: "View invitations sent to him/her"
        // We need a method in Invitation model to get invitations BY PREACHER ID
        // The current methods are getSentByDistrict and getReceivedByDistrict.
        // We'll add getByPreacher($preacherId) to Invitation model (next step).
        
        // Assuming we add it:
        $invitations = $invitationModel->getByPreacher($this->preacherId);
        
        $this->view('preacher/dashboard', ['invitations' => $invitations]);
    }
}
