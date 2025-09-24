<?php

namespace App\Services\Exam;

use App\DAO\Exam\ExamDAO;
use App\DAO\Question\QuestionDAO;
use App\DAO\QuestionOption\QuestionOptionDAO;
use App\Models\Exam;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Interfaces\ExamServiceInterface;

class ExamService implements ExamServiceInterface
{
    private $examDAO;
    private $questionDAO;
    private $questionOptionDAO;

    public function __construct(
        ExamDAO $examDAO = null,
        QuestionDAO $questionDAO = null,
        QuestionOptionDAO $questionOptionDAO = null
    ) {
        $this->examDAO = $examDAO ?? new ExamDAO();
        $this->questionDAO = $questionDAO ?? new QuestionDAO();
        $this->questionOptionDAO = $questionOptionDAO ?? new QuestionOptionDAO();
    }

    /**
     * Create a new exam with questions
     */
    public function createExam($data)
    {
        try {
            // Create exam model
            $exam = new Exam($data);
            
            // Validate exam data
            $errors = $exam->validate();
            if (!empty($errors)) {
                return [
                    'success' => false,
                    'message' => 'Validation failed: ' . implode(', ', $errors)
                ];
            }

            // Create exam
            $createdExam = $this->examDAO->create($exam);
            if (!$createdExam) {
                return [
                    'success' => false,
                    'message' => 'Failed to create exam.'
                ];
            }

            $examId = $createdExam->getId();
            $totalPoints = 0;

            // Create questions
            if (!empty($data['questions'])) {
                foreach ($data['questions'] as $questionData) {
                    $questionData['exam_id'] = $examId;
                    $question = new Question($questionData);
                    
                    // Validate question
                    $questionErrors = $question->validate();
                    if (!empty($questionErrors)) {
                        // If question validation fails, delete the exam and return error
                        $this->examDAO->delete($examId);
                        return [
                            'success' => false,
                            'message' => 'Question validation failed: ' . implode(', ', $questionErrors)
                        ];
                    }

                    $createdQuestion = $this->questionDAO->create($question);
                    if (!$createdQuestion) {
                        // If question creation fails, delete the exam and return error
                        $this->examDAO->delete($examId);
                        return [
                            'success' => false,
                            'message' => 'Failed to create question.'
                        ];
                    }

                    $questionId = $createdQuestion->getId();
                    $totalPoints += $question->getPoints();

                    // Create options for multiple choice questions
                    if ($question->getQuestionType() === 'multiple_choice' && !empty($questionData['options'])) {
                        foreach ($questionData['options'] as $optionData) {
                            $optionData['question_id'] = $questionId;
                            $option = new QuestionOption($optionData);
                            
                            $optionErrors = $option->validate();
                            if (!empty($optionErrors)) {
                                // If option validation fails, delete the exam and return error
                                $this->examDAO->delete($examId);
                                return [
                                    'success' => false,
                                    'message' => 'Option validation failed: ' . implode(', ', $optionErrors)
                                ];
                            }

                            $this->questionOptionDAO->create($option);
                        }
                    }
                }
            }

            // Update exam with total points
            $createdExam->setTotalPoints($totalPoints);
            $this->examDAO->update($createdExam);

            return [
                'success' => true,
                'message' => 'Exam created successfully.',
                'data' => $createdExam->toArray()
            ];

        } catch (\Exception $e) {
            error_log("Error creating exam: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'An error occurred while creating the exam.'
            ];
        }
    }

    /**
     * Update an existing exam
     */
    public function updateExam($examId, $data)
    {
        try {
            // Get existing exam
            $existingExam = $this->examDAO->getById($examId);
            if (!$existingExam) {
                return [
                    'success' => false,
                    'message' => 'Exam not found.'
                ];
            }

            // Update exam data
            $exam = new Exam(array_merge($existingExam->toArray(), $data));
            $exam->setId($examId);

            // Validate exam data
            $errors = $exam->validate();
            if (!empty($errors)) {
                return [
                    'success' => false,
                    'message' => 'Validation failed: ' . implode(', ', $errors)
                ];
            }

            // Delete existing questions and options
            $this->questionDAO->deleteByExamId($examId);

            $totalPoints = 0;

            // Create new questions
            if (!empty($data['questions'])) {
                foreach ($data['questions'] as $questionData) {
                    $questionData['exam_id'] = $examId;
                    $question = new Question($questionData);
                    
                    $questionErrors = $question->validate();
                    if (!empty($questionErrors)) {
                        return [
                            'success' => false,
                            'message' => 'Question validation failed: ' . implode(', ', $questionErrors)
                        ];
                    }

                    $createdQuestion = $this->questionDAO->create($question);
                    if (!$createdQuestion) {
                        return [
                            'success' => false,
                            'message' => 'Failed to create question.'
                        ];
                    }

                    $questionId = $createdQuestion->getId();
                    $totalPoints += $question->getPoints();

                    // Create options for multiple choice questions
                    if ($question->getQuestionType() === 'multiple_choice' && !empty($questionData['options'])) {
                        foreach ($questionData['options'] as $optionData) {
                            $optionData['question_id'] = $questionId;
                            $option = new QuestionOption($optionData);
                            $this->questionOptionDAO->create($option);
                        }
                    }
                }
            }

            // Update exam with total points
            $exam->setTotalPoints($totalPoints);
            $result = $this->examDAO->update($exam);

            if ($result) {
                return [
                    'success' => true,
                    'message' => 'Exam updated successfully.',
                    'data' => $exam->toArray()
                ];
            }

            return [
                'success' => false,
                'message' => 'Failed to update exam.'
            ];

        } catch (\Exception $e) {
            error_log("Error updating exam: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'An error occurred while updating the exam.'
            ];
        }
    }

    /**
     * Delete an exam
     */
    public function deleteExam($examId)
    {
        try {
            $exam = $this->examDAO->getById($examId);
            if (!$exam) {
                return [
                    'success' => false,
                    'message' => 'Exam not found.'
                ];
            }

            // Delete questions and options (cascade)
            $this->questionDAO->deleteByExamId($examId);

            // Delete exam
            $result = $this->examDAO->delete($examId);
            if ($result) {
                return [
                    'success' => true,
                    'message' => 'Exam deleted successfully.'
                ];
            }

            return [
                'success' => false,
                'message' => 'Failed to delete exam.'
            ];

        } catch (\Exception $e) {
            error_log("Error deleting exam: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'An error occurred while deleting the exam.'
            ];
        }
    }

    /**
     * Get exam by ID
     */
    public function getExamById($examId)
    {
        return $this->examDAO->getById($examId);
    }

    /**
     * Get exams by faculty
     */
    public function getExamsByFaculty($facultyId)
    {
        return $this->examDAO->getByFaculty($facultyId);
    }

    /**
     * Get exam questions
     */
    public function getExamQuestions($examId)
    {
        return $this->questionDAO->getByExamId($examId);
    }

    /**
     * Get question options
     */
    public function getQuestionOptions($questionId)
    {
        return $this->questionOptionDAO->getByQuestionId($questionId);
    }

    /**
     * Get exams by filters
     */
    public function getExamsByFilters($filters = [])
    {
        return $this->examDAO->getByFilters($filters);
    }

    /**
     * Get exam statistics for a faculty member
     */
    public function getExamStats($facultyId = null): array
    {
        try {
            // This would typically involve complex queries
            // For now, return basic stats
            return [
                'total_exams' => count($this->examDAO->getByFilters(['faculty_id' => $facultyId])),
                'active_exams' => 0,
                'completed_exams' => 0,
                'average_score' => 0
            ];
        } catch (\Exception $e) {
            error_log("Error getting exam stats: " . $e->getMessage());
            return [
                'total_exams' => 0,
                'active_exams' => 0,
                'completed_exams' => 0,
                'average_score' => 0
            ];
        }
    }

    /**
     * Get exams available for a student based on year level and section
     */
    public function getExamsForStudent($yearLevel, $section): array
    {
        try {
            // Get all active exams
            $allExams = $this->examDAO->getAll();
            $availableExams = [];
            
            // Debug: Log all exams
            error_log("Total exams in database: " . count($allExams));
            error_log("Looking for exams with Year Level: " . $yearLevel . ", Section: " . $section);
            
            foreach ($allExams as $exam) {
                // Debug: Log each exam details
                error_log("Exam: " . $exam->getTitle() . " - Year: " . $exam->getYearLevel() . ", Section: " . $exam->getSection() . ", Active: " . ($exam->getIsActive() ? 'Yes' : 'No'));
                
                // Check if exam is active and matches student's year level and section
                $examYearLevel = $exam->getYearLevel();
                $examSection = $exam->getSection();
                
                // Normalize year level comparison (handle "1" vs "1st Year" formats)
                $yearLevelMatch = $this->compareYearLevels($yearLevel, $examYearLevel);
                
                if ($exam->getIsActive() && 
                    $yearLevelMatch && 
                    $examSection === $section) {
                    
                    // Also check if exam is within the date range
                    $currentDate = date('Y-m-d H:i:s');
                    $startDate = $exam->getStartDate();
                    $endDate = $exam->getEndDate();
                    
                    // If no start/end dates set, exam is always available
                    $isWithinDateRange = true;
                    
                    if ($startDate && $currentDate < $startDate) {
                        $isWithinDateRange = false; // Exam hasn't started yet
                    }
                    
                    if ($endDate && $currentDate > $endDate) {
                        $isWithinDateRange = false; // Exam has ended
                    }
                    
                    if ($isWithinDateRange) {
                        $examArray = $exam->toArray();
                        
                        // Add additional computed fields
                        $examArray['duration_minutes'] = $exam->getTimeLimit();
                        $examArray['total_questions'] = count($exam->getQuestions());
                        
                        $availableExams[] = $examArray;
                    }
                }
            }
            
            return $availableExams;
        } catch (\Exception $e) {
            error_log("Error getting exams for student: " . $e->getMessage());
            return [];
        }
    }

/**
 * Get student's exam history
 */
    public function getStudentExamHistory($studentId): array
    {
        try {
            // This would query exam_attempts table
            // For now, return empty array since we don't have exam attempts table yet
            // In a real implementation, this would query the database for actual exam attempts
            return [];
        } catch (\Exception $e) {
            error_log("Error getting student exam history: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Check if student is eligible for an exam
     */
    public function isStudentEligibleForExam($studentId, $examId): bool
    {
        try {
            // Get exam details
            $exam = $this->examDAO->getById($examId);
            if (!$exam) {
                return false;
            }
            
            // Get student details (you'll need to inject UserDAO or get from session)
            // For now, we'll get from the current user session
            $authService = new \App\Services\Auth\AuthService();
            $currentUser = $authService->getCurrentUserModel();
            
            if (!$currentUser || $currentUser->getUserId() != $studentId) {
                return false;
            }
            
            // Check if student's year level and section match exam requirements
            $studentYearLevel = $currentUser->getYearLevel();
            $studentSection = $currentUser->getSection();
            
            // Use normalized year level comparison
            $yearLevelMatch = $this->compareYearLevels($studentYearLevel, $exam->getYearLevel());
            
            if (!$yearLevelMatch || $exam->getSection() !== $studentSection) {
                return false;
            }
            
            // Check if exam is active
            if (!$exam->getIsActive()) {
                return false;
            }
            
            // Check date range
            $currentDate = date('Y-m-d H:i:s');
            $startDate = $exam->getStartDate();
            $endDate = $exam->getEndDate();
            
            if ($startDate && $currentDate < $startDate) {
                return false; // Exam hasn't started yet
            }
            
            if ($endDate && $currentDate > $endDate) {
                return false; // Exam has ended
            }
            
            return true;
        } catch (\Exception $e) {
            error_log("Error checking student eligibility: " . $e->getMessage());
            return false;
        }
    }

/**
 * Get student's exam attempt
 */
public function getStudentExamAttempt($studentId, $examId): ?array
{
    try {
        // Query exam_attempts table
        // For now, return null
        return null;
    } catch (\Exception $e) {
        error_log("Error getting student exam attempt: " . $e->getMessage());
        return null;
    }
}

/**
 * Create or get exam attempt
 */
public function createOrGetExamAttempt($studentId, $examId): int
{
    try {
        // Create new exam attempt or return existing one
        // For now, return a dummy ID
        return 1;
    } catch (\Exception $e) {
        error_log("Error creating exam attempt: " . $e->getMessage());
        throw $e;
    }
}

/**
 * Get student answers for an attempt
 */
public function getStudentAnswers($attemptId): array
{
    try {
        // Query student_answers table
        // For now, return empty array
        return [];
    } catch (\Exception $e) {
        error_log("Error getting student answers: " . $e->getMessage());
        return [];
    }
}

/**
 * Submit exam answers and calculate score
 */
public function submitExamAnswers($attemptId, $answers, $studentId): array
{
    try {
        // Save answers and calculate score
        // This would involve complex scoring logic
        
        $score = $this->calculateScore($answers, $attemptId);
        
        return [
            'success' => true,
            'score' => $score,
            'message' => 'Exam submitted successfully'
        ];
    } catch (\Exception $e) {
        error_log("Error submitting exam answers: " . $e->getMessage());
        return [
            'success' => false,
            'message' => 'Failed to submit exam'
        ];
    }
}

/**
 * Save individual student answer
 */
public function saveStudentAnswer($attemptId, $questionId, $answer): bool
{
    try {
        // Save answer to database
        // For now, return true
        return true;
    } catch (\Exception $e) {
        error_log("Error saving student answer: " . $e->getMessage());
        return false;
    }
}

    /**
     * Get exam attempt by ID
     */
    public function getExamAttemptById($attemptId): ?array
    {
        try {
            // Query exam_attempts table
            // For now, return dummy data based on attempt ID
            $attempts = [
                1 => [
                    'id' => 1,
                    'student_id' => 1,
                    'exam_id' => 1,
                    'score' => 85,
                    'status' => 'completed',
                    'completed_at' => '2024-09-20 14:30:00',
                    'duration' => 45
                ],
                2 => [
                    'id' => 2,
                    'student_id' => 1,
                    'exam_id' => 2,
                    'score' => 92,
                    'status' => 'completed',
                    'completed_at' => '2024-09-18 10:15:00',
                    'duration' => 60
                ],
                3 => [
                    'id' => 3,
                    'student_id' => 1,
                    'exam_id' => 3,
                    'score' => 78,
                    'status' => 'completed',
                    'completed_at' => '2024-09-15 16:45:00',
                    'duration' => 30
                ]
            ];
            
            return $attempts[$attemptId] ?? null;
        } catch (\Exception $e) {
            error_log("Error getting exam attempt: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Get detailed exam results
     */
    public function getDetailedExamResults($attemptId): array
    {
        try {
            // Get detailed results with question-by-question breakdown
            // For now, return dummy data
            return [
                'correct_answers' => 8,
                'incorrect_answers' => 2,
                'unanswered' => 0,
                'points_earned' => 85,
                'questions' => [
                    [
                        'question_text' => 'What is the capital of France?',
                        'student_answer' => 'Paris',
                        'correct_answer' => 'Paris',
                        'is_correct' => true,
                        'points' => 10,
                        'explanation' => 'Paris is indeed the capital city of France.'
                    ],
                    [
                        'question_text' => 'What is 2 + 2?',
                        'student_answer' => '5',
                        'correct_answer' => '4',
                        'is_correct' => false,
                        'points' => 10,
                        'explanation' => 'The correct answer is 4. Basic arithmetic: 2 + 2 = 4.'
                    ]
                ]
            ];
        } catch (\Exception $e) {
            error_log("Error getting detailed exam results: " . $e->getMessage());
            return [];
        }
    }

/**
 * Calculate exam score
 */
    private function calculateScore($answers, $attemptId): float
    {
        try {
            // Implement scoring logic based on question types
            // For now, return a dummy score
            return 85.0;
        } catch (\Exception $e) {
            error_log("Error calculating score: " . $e->getMessage());
            return 0.0;
        }
    }

    /**
     * Compare year levels handling different formats
     */
    private function compareYearLevels($studentYearLevel, $examYearLevel): bool
    {
        // Normalize both year levels to compare
        $normalizedStudent = $this->normalizeYearLevel($studentYearLevel);
        $normalizedExam = $this->normalizeYearLevel($examYearLevel);
        
        error_log("Comparing year levels - Student: '$studentYearLevel' (normalized: '$normalizedStudent') vs Exam: '$examYearLevel' (normalized: '$normalizedExam')");
        
        return $normalizedStudent === $normalizedExam;
    }

    /**
     * Normalize year level to a standard format
     */
    private function normalizeYearLevel($yearLevel): string
    {
        if (empty($yearLevel)) {
            return '';
        }
        
        $yearLevel = trim($yearLevel);
        
        // Handle numeric formats: "1", "2", "3", "4"
        if (is_numeric($yearLevel)) {
            $number = (int)$yearLevel;
            $suffix = 'th';
            
            if ($number == 1) $suffix = 'st';
            elseif ($number == 2) $suffix = 'nd';
            elseif ($number == 3) $suffix = 'rd';
            
            return $number . $suffix . ' Year';
        }
        
        // Handle ordinal formats: "1st", "2nd", "3rd", "4th"
        if (preg_match('/^(\d+)(st|nd|rd|th)$/', $yearLevel, $matches)) {
            return $yearLevel . ' Year';
        }
        
        // Handle full formats: "1st Year", "2nd Year", etc.
        if (preg_match('/^(\d+)(st|nd|rd|th)\s+Year$/i', $yearLevel)) {
            return $yearLevel;
        }
        
        // Try to extract number and convert to standard format
        if (preg_match('/(\d+)/', $yearLevel, $matches)) {
            $number = $matches[1];
            $suffix = 'th';
            
            if ($number == 1) $suffix = 'st';
            elseif ($number == 2) $suffix = 'nd';
            elseif ($number == 3) $suffix = 'rd';
            
            return $number . $suffix . ' Year';
        }
        
        // Return as-is if no pattern matches
        return $yearLevel;
    }
}
