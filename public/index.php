<?php

// Basic Autoloader
// Define BASE_URL for views
if (!defined('BASE_URL')) {
    $scriptDir = dirname($_SERVER['SCRIPT_NAME']);
    $scriptDir = str_replace('\\', '/', $scriptDir);
    $baseUrl = $scriptDir === '/' ? '' : $scriptDir;
    define('BASE_URL', $baseUrl);
}

spl_autoload_register(function ($class) {
    // Project-specific namespace prefix
    $prefix = 'App\\';

    // Base directory for the namespace prefix
    $base_dir = __DIR__ . '/../src/';

    // Does the class use the namespace prefix?
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        // no, move to the next registered autoloader
        return;
    }

    // Get the relative class name
    $relative_class = substr($class, $len);

    // Replace the namespace prefix with the base directory, replace namespace
    // separators with directory separators in the relative class name, append
    // with .php
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';

    // If the file exists, require it
    if (file_exists($file)) {
        require $file;
    }
});

use App\Core\Router;
use App\Controllers\AuthController;
use App\Controllers\AdminController;
use App\Controllers\PastorController;

session_start();

$router = new Router();

// Routes
$router->get('/', 'AuthController@login'); // Redirect to login or dashboard
$router->get('/login', 'AuthController@login');
$router->post('/login', 'AuthController@processLogin');
$router->get('/logout', 'AuthController@logout');

// Admin Routes
$router->get('/admin/dashboard', 'AdminController@dashboard');
$router->get('/admin/districts', 'AdminController@manageDistricts');
$router->post('/admin/districts/create', 'AdminController@createDistrict');
$router->get('/admin/districts/edit', 'AdminController@editDistrict');
$router->post('/admin/districts/update', 'AdminController@updateDistrict');
$router->post('/admin/districts/delete', 'AdminController@deleteDistrict');

$router->get('/admin/local-churches', 'AdminController@manageChurches');
$router->post('/admin/local-churches/create', 'AdminController@createChurch');
$router->get('/admin/local-churches/edit', 'AdminController@editChurch');
$router->post('/admin/local-churches/update', 'AdminController@updateChurch');
$router->post('/admin/local-churches/delete', 'AdminController@deleteChurch');
$router->get('/admin/pastors', 'AdminController@managePastors');
$router->post('/admin/pastors/create', 'AdminController@createPastor');
$router->get('/admin/pastors/edit', 'AdminController@editPastor');
$router->post('/admin/pastors/update', 'AdminController@updatePastor'); // POST for update
$router->post('/admin/pastors/delete', 'AdminController@deletePastor');

// Admin Management Routes
$router->get('/admin/admins', 'AdminController@manageAdmins');
$router->post('/admin/admins/create', 'AdminController@createAdmin');
$router->get('/admin/admins/edit', 'AdminController@editAdmin');
$router->post('/admin/admins/update', 'AdminController@updateAdmin');
$router->post('/admin/admins/delete', 'AdminController@deleteAdmin');

// Pastor Routes
$router->get('/pastor/dashboard', 'PastorController@dashboard');
$router->get('/pastor/preachers', 'PastorController@managePreachers');
$router->post('/pastor/preachers/create', 'PastorController@createPreacher');
$router->get('/pastor/preachers/edit', 'PastorController@editPreacher');
$router->post('/pastor/preachers/update', 'PastorController@updatePreacher');
$router->post('/pastor/preachers/delete', 'PastorController@deletePreacher');
$router->get('/pastor/invitations', 'PastorController@manageInvitations');
$router->get('/pastor/invitations/create', 'PastorController@createInvitationForm'); // Show form
$router->post('/pastor/invitations/create', 'PastorController@createInvitation'); // Process form
$router->post('/pastor/invitations/approve', 'PastorController@approveInvitation');
$router->post('/pastor/invitations/reject', 'PastorController@rejectInvitation');

// Preacher Routes
use App\Controllers\PreacherController; // Ensure checking if namespace usage is fine at top, or use Fully Qualified Class Name if dynamic instantiation logic supports it. 
// The router logic (lines 56-60) does: $controllerName = "App\\Controllers\\" . $parts[0];
// So we just need:
$router->get('/preacher/dashboard', 'PreacherController@dashboard');

$router->resolve();
