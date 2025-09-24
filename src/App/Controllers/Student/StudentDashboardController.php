<?php

namespace App\Controllers\Student;

use App\Services\Auth\AuthService;
use App\Services\Exam\ExamService;
use App\Services\Student\StudentService;
use App\Core\View;
use Exception;

class StudentDashboardController
{
    private AuthService $authService;
    private ExamService $examService;
    private StudentService $studentService;
    private View $view;

    public function __construct(
        AuthService $authService = null,
        ExamService $examService = null,
        StudentService $studentService = null,
        View $view = null
    ) {
        $this->authService = $authService ?? new AuthService();
        $this->examService = $examService ?? new ExamService();
        $this->studentService = $studentService ?? new StudentService();
        $this->view = $view ?? new View();
    }

    public function dashboard(): void
    {
        $this->ensureStudent();
        $currentUser = $this->authService->getCurrentUserModel();
        
        // Check if user is properly authenticated
        if (!$currentUser) {
            header('Location: ' . dirname($_SERVER['SCRIPT_NAME']) . '/login');
            exit;
        }
        
        // Get available exams for this student based on year level and section
        $studentYearLevel = $currentUser->getYearLevel();
        $studentSection = $currentUser->getSection();
        
        // Debug: Log student details
        error_log("Student Year Level: " . $studentYearLevel);
        error_log("Student Section: " . $studentSection);
        
        $availableExams = $this->examService->getExamsForStudent(
            $studentYearLevel,
            $studentSection
        );
        
        // Debug: Log available exams count
        error_log("Available exams for student: " . count($availableExams));
        
        // Get student's exam attempts/history
        $examHistory = $this->examService->getStudentExamHistory($currentUser->getUserId());
        
        // Get student statistics
        $studentStats = [
            'total_exams_available' => count($availableExams),
            'exams_completed' => count(array_filter($examHistory, fn($attempt) => $attempt['status'] === 'completed')),
            'exams_pending' => count(array_filter($availableExams, function($exam) use ($examHistory) {
                return !in_array($exam['id'], array_column($examHistory, 'exam_id'));
            })),
            'average_score' => $this->calculateAverageScore($examHistory)
        ];
        
        $this->view->display('student.dashboard', [
            'student' => $currentUser,
            'availableExams' => $availableExams,
            'examHistory' => $examHistory,
            'studentStats' => $studentStats
        ]);
    }

    public function logout(): void
    {
        $basePath = dirname($_SERVER['SCRIPT_NAME']);

        try {
            // Ensure session is started
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }

            // If confirmed, perform logout and go to login
            if (isset($_GET['confirm']) && $_GET['confirm'] === 'true') {
                $this->authService->logout();
                header('Location: ' . $basePath . '/login');
                exit;
            }

            // Debug: Log logout attempt
            error_log("Student logout attempt - User ID: " . ($_SESSION['user_id'] ?? 'none'));
            
            // Direct logout - clear session and redirect
            $logoutResult = $this->authService->logout();
            
            // Debug: Log logout result
            error_log("Logout result: " . json_encode($logoutResult));
            
            // Start new session for success message
            session_start();
            $_SESSION['success'] = 'You have been logged out successfully.';
            
            // Debug: Confirm redirect
            error_log("Redirecting to login page");
            
            header('Location: ' . $basePath . '/login');
            exit;
            
        } catch (Exception $e) {
            error_log("Logout error: " . $e->getMessage());
            
            // Fallback - manually clear session
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
            $_SESSION = [];
            session_destroy();
            
            header('Location: ' . $basePath . '/login');
            exit;
        }
    }

    private function ensureStudent(): void
    {
        $this->authService->requireAuth();
        $this->authService->requireRole('student');
    }

    private function calculateAverageScore(array $examHistory): float
    {
        if (empty($examHistory)) {
            return 0.0;
        }

        $completedExams = array_filter($examHistory, fn($attempt) => $attempt['status'] === 'completed');
        
        if (empty($completedExams)) {
            return 0.0;
        }

        $totalScore = array_sum(array_column($completedExams, 'score'));
        return round($totalScore / count($completedExams), 1);
    }
}
