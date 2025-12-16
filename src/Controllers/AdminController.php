<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\District;
use App\Models\Church;
use App\Models\User;

class AdminController extends Controller {
    
    private function checkAuth() {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
            $this->redirect('/login');
        }
    }

    public function dashboard() {
        $this->checkAuth();
        // Get some stats? (Optional for now)
        $this->view('admin/dashboard');
    }

    public function manageDistricts() {
        $this->checkAuth();
        $districtModel = new District();
        $districts = $districtModel->getAll();
        $this->view('admin/districts', ['districts' => $districts]);
    }

    public function createDistrict() {
        $this->checkAuth();
        if ($this->isPost()) {
            $name = $_POST['name'] ?? '';
            if ($name) {
                $districtModel = new District();
                $districtModel->create($name);
            }
        }
        $this->redirect('/admin/districts');
    }

    public function editDistrict() {
        $this->checkAuth();
        $id = $_GET['id'] ?? null;
        if (!$id) $this->redirect('/admin/districts');
        
        $districtModel = new District();
        $district = $districtModel->getById($id);
        $this->view('admin/edit_district', ['district' => $district]);
    }

    public function updateDistrict() {
        $this->checkAuth();
        if ($this->isPost()) {
            $id = $_POST['id'];
            $name = $_POST['name'];
            $districtModel = new District();
            $districtModel->update($id, $name);
        }
        $this->redirect('/admin/districts');
    }

    public function deleteDistrict() {
        $this->checkAuth();
        if ($this->isPost()) {
            $id = $_POST['id'];
            $districtModel = new District();
            $districtModel->delete($id);
        }
        $this->redirect('/admin/districts');
    }

    public function manageChurches() {
        $this->checkAuth();
        $churchModel = new Church();
        $districtModel = new District();
        
        $churches = $churchModel->getAll();
        $districts = $districtModel->getAll();
        
        $this->view('admin/local_churches', ['churches' => $churches, 'districts' => $districts]);
    }

    public function createChurch() {
        $this->checkAuth();
        if ($this->isPost()) {
            $name = $_POST['name'] ?? '';
            $districtId = $_POST['district_id'] ?? '';
            
            if ($name && $districtId) {
                $churchModel = new Church();
                $churchModel->create($name, $districtId);
            }
        }
        $this->redirect('/admin/local-churches');
    }

    public function editChurch() {
        $this->checkAuth();
        $id = $_GET['id'] ?? null;
        if (!$id) $this->redirect('/admin/local-churches');
        
        $churchModel = new Church();
        $districtModel = new District();
        
        $church = $churchModel->getById($id);
        $districts = $districtModel->getAll();
        
        $this->view('admin/edit_church', ['church' => $church, 'districts' => $districts]);
    }

    public function updateChurch() {
        $this->checkAuth();
        if ($this->isPost()) {
            $id = $_POST['id'];
            $name = $_POST['name'];
            $districtId = $_POST['district_id'];
            
            $churchModel = new Church();
            $churchModel->update($id, $name, $districtId);
        }
        $this->redirect('/admin/local-churches');
    }

    public function deleteChurch() {
        $this->checkAuth();
        if ($this->isPost()) {
            $id = $_POST['id'];
            $churchModel = new Church();
            $churchModel->delete($id);
        }
        $this->redirect('/admin/local-churches');
    }

    public function managePastors() {
        $this->checkAuth();
        $userModel = new User();
        $districtModel = new District();
        
        $pastors = $userModel->getAllPastors();
        $districts = $districtModel->getAll(); // For assigning district
        
        $this->view('admin/pastors', ['pastors' => $pastors, 'districts' => $districts]);
    }

    public function createPastor() {
        $this->checkAuth();
        if ($this->isPost()) {
            $fullName = $_POST['full_name'] ?? '';
            $email = $_POST['email'] ?? '';
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';
            $districtId = $_POST['district_id'] ?? '';

            if ($username && $password && $districtId) {
                $userModel = new User();
                // Create User
                $userId = $userModel->create($username, $password, 'pastor', $fullName, $email);
                
                if ($userId) {
                    // Assign District
                    $userModel->assignDistrict($userId, $districtId);
                }
            }
        }
        $this->redirect('/admin/pastors');
        $this->redirect('/admin/pastors');
    }

    public function editPastor() {
        $this->checkAuth();
        $id = $_GET['id'] ?? null;
        if (!$id) {
            $this->redirect('/admin/pastors');
        }
        
        $userModel = new User();
        $districtModel = new District();
        
        $pastor = $userModel->getUserById($id);
        if (!$pastor) {
             $this->redirect('/admin/pastors');
        }
        
        $districts = $districtModel->getAll();
        
        $this->view('admin/edit_pastor', ['pastor' => $pastor, 'districts' => $districts]);
    }

    public function updatePastor() {
        $this->checkAuth();
        if ($this->isPost()) {
            $id = $_POST['id'];
            $username = $_POST['username'];
            $fullName = $_POST['full_name'];
            $email = $_POST['email'];
            $password = $_POST['password'] ?? null; // Optional
            
            $userModel = new User();
            $userModel->update($id, $username, $fullName, $email, $password);
            
            // Update District?
            // Current assignment logic is insert-only in Model. Ideally update:
            // For now, let's skip district update or add it to User model if critical.
            // Assumption: District update requires more Model logic.
            
            $this->redirect('/admin/pastors');
        }
    }

    public function deletePastor() {
        $this->checkAuth();
        if ($this->isPost()) {
            $id = $_POST['id'];
            $userModel = new User();
            $userModel->delete($id);
        }
        $this->redirect('/admin/pastors');
    }

    // --- Admin Management ---

    public function manageAdmins() {
        $this->checkAuth();
        $userModel = new User();
        $admins = $userModel->getAllByRole('admin');
        $this->view('admin/admins', ['admins' => $admins]);
    }

    public function createAdmin() {
        $this->checkAuth();
        if ($this->isPost()) {
            $username = $_POST['username'];
            $password = $_POST['password'];
            $fullName = $_POST['full_name'];
            $email = $_POST['email'];
            
            $userModel = new User();
            $userModel->create($username, $password, 'admin', $fullName, $email);
        }
        $this->redirect('/admin/admins');
    }

    public function editAdmin() {
        $this->checkAuth();
        $id = $_GET['id'] ?? null;
        if (!$id) {
            $this->redirect('/admin/admins');
        }
        
        $userModel = new User();
        $admin = $userModel->getUserById($id);
        
        $this->view('admin/edit_admin', ['admin' => $admin]);
    }

    public function updateAdmin() {
        $this->checkAuth();
        if ($this->isPost()) {
            $id = $_POST['id'];
            $username = $_POST['username'];
            $fullName = $_POST['full_name'];
            $email = $_POST['email'];
            $password = $_POST['password'] ?? null;
            
            $userModel = new User();
            $userModel->update($id, $username, $fullName, $email, $password);
            
            $this->redirect('/admin/admins');
        }
    }

    public function deleteAdmin() {
        $this->checkAuth();
        if ($this->isPost()) {
            $id = $_POST['id'];
            // Prevent self-delete?
            if ($id == $_SESSION['user_id']) {
                // Error: Cannot delete yourself
            } else {
                $userModel = new User();
                $userModel->delete($id);
            }
        }
        $this->redirect('/admin/admins');
    }
}
