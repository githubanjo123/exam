<?php

session_start();

require_once '../vendor/autoload.php';

use App\Core\Router;
use App\Controllers\Auth\AuthController;
use App\Controllers\Admin\AdminController;
use App\Controllers\Admin\SubjectController;
use App\Controllers\Admin\AssignmentController;
use App\Controllers\Faculty\FacultyController;
use App\Controllers\Faculty\ExamController;

// Initialize router
$router = new Router();

// Create controllers
$authController = new AuthController();
// Protected controllers are instantiated lazily inside route handlers

// Debug information (remove this later)
$currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
error_log("Requested path: " . $currentPath);

// Root route - redirect to login
$router->get('/', function() {
    header('Location: /login');
    exit;
});

// Login page
$router->get('/login', function() use ($authController) {
    $authController->showLogin();
});

// API routes for authentication
$router->post('/api/auth/login', function() use ($authController) {
    $authController->login();
});

$router->post('/api/auth/logout', function() use ($authController) {
    $authController->logout();
});

// Admin Dashboard Routes
$router->get('/admin/dashboard', function() {
    (new AdminController())->dashboard();
});

$router->get('/admin/logout', function() {
    (new AdminController())->logout();
});

// Admin Subject Management Routes (redirect to dashboard for now)
$router->get('/admin/subjects', function() {
    header('Location: ' . dirname($_SERVER['SCRIPT_NAME']) . '/admin/dashboard');
    exit;
});

// Admin Assignment Management Routes (redirect to dashboard for now)
$router->get('/admin/assignments', function() {
    header('Location: ' . dirname($_SERVER['SCRIPT_NAME']) . '/admin/dashboard');
    exit;
});

// Faculty Dashboard Routes
$router->get('/faculty/dashboard', function() {
    (new FacultyController())->dashboard();
});

$router->get('/faculty/logout', function() {
    (new FacultyController())->logout();
});

// Faculty Exam Management Routes
$router->get('/faculty/create-exam', function() {
    (new ExamController())->createExam();
});

$router->post('/faculty/save-exam', function() {
    (new ExamController())->saveExam();
});

$router->get('/faculty/exams', function() {
    (new ExamController())->listExams();
});

$router->get('/faculty/exam/{id}', function($id) {
    (new ExamController())->viewExam($id);
});

$router->get('/faculty/exam/{id}/edit', function($id) {
    (new ExamController())->editExam($id);
});

$router->post('/faculty/exam/{id}/update', function($id) {
    (new ExamController())->updateExam($id);
});

$router->post('/faculty/exam/{id}/delete', function($id) {
    (new ExamController())->deleteExam($id);
});

// Faculty Student Management Routes
$router->get('/faculty/students', function() {
    (new \App\Controllers\Faculty\StudentController())->listStudents();
});

$router->get('/faculty/students/subject/{id}', function($id) {
    (new \App\Controllers\Faculty\StudentController())->getStudentsForSubject($id);
});

// Faculty Student Data API Routes
$router->get('/faculty/api/student/{id}/details', function($id) {
    (new \App\Controllers\Faculty\StudentDataController())->getStudentDetails($id);
});

$router->get('/faculty/api/student/{id}/progress', function($id) {
    (new \App\Controllers\Faculty\StudentDataController())->getStudentProgress($id);
});

// Student Dashboard Routes
$router->get('/student/dashboard', function() {
    (new \App\Controllers\Student\StudentDashboardController())->dashboard();
});

$router->get('/student/logout', function() {
    (new \App\Controllers\Student\StudentDashboardController())->logout();
});

// Student Exam Taking Routes
$router->get('/student/exam/start/{id}', function($id) {
    (new \App\Controllers\Student\ExamTakingController())->startExam($id);
});

$router->post('/student/exam/submit', function() {
    (new \App\Controllers\Student\ExamTakingController())->submitExam();
});

$router->post('/student/exam/save-answer', function() {
    (new \App\Controllers\Student\ExamTakingController())->saveAnswer();
});

$router->get('/student/exam-result/{id}', function($id) {
    (new \App\Controllers\Student\ExamTakingController())->viewResult($id);
});

// Student success placeholder (redirect to dashboard)
$router->get('/student-success', function() {
    header('Location: ' . dirname($_SERVER['SCRIPT_NAME']) . '/student/dashboard');
    exit;
});

// Admin User Management Routes
$router->post('/admin/users/add', function() {
    (new AdminController())->addUser();
});

$router->post('/admin/users/add-student', function() {
    (new AdminController())->addStudent();
});

$router->post('/admin/users/edit-student', function() {
    (new AdminController())->editStudent();
});

$router->post('/admin/users/edit/{id}', function($id) {
    (new AdminController())->editUser($id);
});

$router->post('/admin/users/delete-student', function() {
    (new AdminController())->deleteStudent();
});

// Admin Faculty Management Routes
$router->post('/admin/users/add-faculty', function() {
    (new AdminController())->addFaculty();
});

$router->post('/admin/users/edit-faculty', function() {
    (new AdminController())->editFaculty();
});

$router->post('/admin/users/delete-faculty', function() {
    (new AdminController())->deleteFaculty();
});

$router->post('/admin/users/delete/{id}', function($id) {
    (new AdminController())->deleteUser($id);
});

// Subject Management Routes (AJAX only - embedded in dashboard)

$router->post('/admin/subjects/add', function() {
    (new SubjectController())->addSubject();
});

$router->post('/admin/subjects/edit', function() {
    (new SubjectController())->editSubject();
});

$router->post('/admin/subjects/delete', function() {
    (new SubjectController())->deleteSubject();
});

$router->get('/admin/subjects/{id}', function($id) {
    (new SubjectController())->getSubject($id);
});

$router->get('/admin/subjects/search', function() {
    (new SubjectController())->searchSubjects();
});

$router->get('/admin/subjects/filter/year-level', function() {
    (new SubjectController())->getSubjectsByYearLevel();
});

$router->get('/admin/subjects/filter/semester', function() {
    (new SubjectController())->getSubjectsBySemester();
});

$router->get('/admin/subjects/refresh', function() {
    (new SubjectController())->refreshSubjects();
});

// Assignment Management Routes (AJAX only - embedded in dashboard)
$router->post('/admin/assignments/add', function() {
    (new AssignmentController())->addAssignment();
});

$router->post('/admin/assignments/edit', function() {
    (new AssignmentController())->editAssignment();
});

$router->post('/admin/assignments/delete', function() {
    (new AssignmentController())->deleteAssignment();
});

$router->get('/admin/assignments/{id}', function($id) {
    (new AssignmentController())->getAssignment($id);
});

$router->get('/admin/assignments/filter', function() {
    (new AssignmentController())->getAssignmentsByFilters();
});

$router->get('/admin/assignments/workload', function() {
    (new AssignmentController())->getFacultyWorkload();
});

$router->get('/admin/assignments/unassigned', function() {
    (new AssignmentController())->getUnassignedSubjects();
});

$router->get('/admin/assignments/refresh', function() {
    (new AssignmentController())->refreshAssignments();
});

$router->get('/admin/assignments/stats', function() {
    (new AssignmentController())->getAssignmentStats();
});

// Handle the request
$router->handleRequest();
?>