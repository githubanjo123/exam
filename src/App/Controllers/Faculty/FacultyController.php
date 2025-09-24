<?php

namespace App\Controllers\Faculty;

use App\Services\Auth\AuthService;
use App\Services\Assignment\AssignmentService;
use App\Services\Exam\ExamService;
use App\Services\Student\StudentService;
use App\Core\View;

class FacultyController
{
    private AuthService $authService;
    private AssignmentService $assignmentService;
    private ExamService $examService;
    private StudentService $studentService;
    private View $view;

    public function __construct(
        AuthService $authService = null,
        AssignmentService $assignmentService = null,
        ExamService $examService = null,
        StudentService $studentService = null,
        View $view = null
    ) {
        $this->authService = $authService ?? new AuthService();
        $this->assignmentService = $assignmentService ?? new AssignmentService();
        $this->examService = $examService ?? new ExamService();
        $this->studentService = $studentService ?? new StudentService();
        $this->view = $view ?? new View();
        // NOTE: authentication checks moved to per-action helper
    }

    public function dashboard(): void
    {
        $this->ensureFaculty();
        $currentUser = $this->authService->getCurrentUserModel();
        
        // Check if user is properly authenticated
        if (!$currentUser) {
            // Redirect to login if user is not found
            header('Location: ' . dirname($_SERVER['SCRIPT_NAME']) . '/login');
            exit;
        }
        
        // Get current academic year (you might want to make this configurable)
        $currentYear = date('Y');
        $academicYear = $currentYear . '-' . ($currentYear + 1);
        
        // Get assignments for this faculty member
        $assignments = $this->assignmentService->getAssignmentsByFilters([
            'faculty_id' => $currentUser->getUserId(),
            'status' => 'active'
        ]);
        
        // Get all subjects assigned to this faculty
        $assignedSubjects = [];
        foreach ($assignments as $assignment) {
            $assignedSubjects[] = [
                'assignment' => $assignment,
                'subject_id' => $assignment->getSubjectId(),
                'year_level' => $assignment->getYearLevel(),
                'section' => $assignment->getSection(),
                'academic_year' => $assignment->getAcademicYear(),
                'semester' => $assignment->getSemester()
            ];
        }

        // Get exam statistics for this faculty
        $examStats = $this->examService->getExamStats($currentUser->getUserId());
        
        // Get student statistics for this faculty
        $studentStats = $this->studentService->getStudentStats($currentUser->getUserId());
        
        $this->view->display('faculty.dashboard', [
            'faculty' => $currentUser,
            'assignments' => $assignments,
            'assignedSubjects' => $assignedSubjects,
            'academicYear' => $academicYear,
            'examStats' => $examStats,
            'studentStats' => $studentStats
        ]);
    }

    public function logout(): void
    {
        $basePath = dirname($_SERVER['SCRIPT_NAME']);

        // If confirmed, perform logout and go to login
        if (isset($_GET['confirm']) && $_GET['confirm'] === 'true') {
            $this->authService->logout();
            header('Location: ' . $basePath . '/login');
            return;
        }

        // Otherwise, ensure user is faculty and trigger the modal on dashboard
        $this->ensureFaculty();
        $_SESSION['show_logout_modal'] = true;
        header('Location: ' . $basePath . '/faculty/dashboard');
        exit;
    }

    private function ensureFaculty(): void
    {
        $this->authService->requireAuth();
        $this->authService->requireRole('faculty');
    }
}