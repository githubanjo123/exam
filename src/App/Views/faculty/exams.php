<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Exams - Faculty Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
        }
        
        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        }
        
        .exam-card {
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
        }
        
        .exam-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.12);
        }
        
        .header-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header-gradient text-white py-8 mb-8">
        <div class="container mx-auto px-6">
            <div class="flex justify-between items-center">
                <div class="flex items-center">
                    <a href="<?= dirname($_SERVER['SCRIPT_NAME']) ?>/faculty/dashboard" 
                       class="mr-6 p-2 rounded-full hover:bg-white/20 transition-all duration-300 group">
                        <i class="fas fa-arrow-left text-xl group-hover:transform group-hover:-translate-x-1 transition-transform"></i>
                    </a>
                    <div>
                        <h1 class="text-3xl font-bold mb-2 tracking-tight">
                            <i class="fas fa-file-alt mr-3 text-white/90"></i>
                            My Exams
                        </h1>
                        <p class="text-white/80 text-lg">Manage and view your created exams</p>
                    </div>
                </div>
                <div class="flex space-x-4">
                    <a href="<?= dirname($_SERVER['SCRIPT_NAME']) ?>/faculty/create-exam" 
                       class="btn-primary text-white px-8 py-3 rounded-xl font-semibold flex items-center">
                        <i class="fas fa-plus mr-2"></i>Create New Exam
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="container mx-auto px-6 max-w-6xl">
        <?php if (empty($exams)): ?>
            <!-- No Exams State -->
            <div class="glass-card rounded-2xl p-12 text-center">
                <div class="w-24 h-24 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-file-alt text-4xl text-blue-600"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-4">No Exams Created Yet</h3>
                <p class="text-gray-600 mb-8 max-w-md mx-auto">
                    Start creating your first exam to assess your students' knowledge and track their progress.
                </p>
                <a href="<?= dirname($_SERVER['SCRIPT_NAME']) ?>/faculty/create-exam" 
                   class="btn-primary text-white px-8 py-4 rounded-xl font-semibold inline-flex items-center">
                    <i class="fas fa-plus mr-2"></i>Create Your First Exam
                </a>
            </div>
        <?php else: ?>
            <!-- Exams Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($exams as $exam): ?>
                    <div class="exam-card rounded-2xl p-6 border border-gray-200">
                        <div class="flex justify-between items-start mb-4">
                            <div class="flex-1">
                                <h3 class="text-xl font-bold text-gray-800 mb-2 line-clamp-2">
                                    <?= htmlspecialchars($exam->getTitle()) ?>
                                </h3>
                                <div class="flex items-center space-x-2 mb-2">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        <?= ucfirst(htmlspecialchars($exam->getExamType())) ?>
                                    </span>
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium <?= $exam->getIsActive() ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' ?>">
                                        <?= $exam->getIsActive() ? 'Active' : 'Inactive' ?>
                                    </span>
                                </div>
                            </div>
                            <div class="relative">
                                <button class="text-gray-400 hover:text-gray-600 p-2" onclick="toggleDropdown('<?= $exam->getId() ?>')">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <div id="dropdown-<?= $exam->getId() ?>" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border z-10">
                                    <a href="<?= dirname($_SERVER['SCRIPT_NAME']) ?>/faculty/exam/<?= $exam->getId() ?>" 
                                       class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 rounded-t-lg">
                                        <i class="fas fa-eye mr-2"></i>View Details
                                    </a>
                                    <a href="<?= dirname($_SERVER['SCRIPT_NAME']) ?>/faculty/exam/<?= $exam->getId() ?>/edit" 
                                       class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                        <i class="fas fa-edit mr-2"></i>Edit Exam
                                    </a>
                                    <button onclick="deleteExam('<?= $exam->getId() ?>')" 
                                            class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 rounded-b-lg">
                                        <i class="fas fa-trash mr-2"></i>Delete Exam
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <?php if ($exam->getDescription()): ?>
                            <p class="text-gray-600 text-sm mb-4 line-clamp-2">
                                <?= htmlspecialchars($exam->getDescription()) ?>
                            </p>
                        <?php endif; ?>
                        
                        <div class="space-y-2 mb-4">
                            <div class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-clock mr-2 text-blue-500"></i>
                                <?= $exam->getTimeLimit() ?> minutes
                            </div>
                            <?php if ($exam->getStartDate()): ?>
                                <div class="flex items-center text-sm text-gray-600">
                                    <i class="fas fa-calendar mr-2 text-green-500"></i>
                                    <?= date('M j, Y g:i A', strtotime($exam->getStartDate())) ?>
                                </div>
                            <?php endif; ?>
                            <div class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-question-circle mr-2 text-purple-500"></i>
                                <?php 
                                $questionCount = 0;
                                try {
                                    $questionCount = count($exam->getQuestions() ?? []);
                                } catch (Exception $e) {
                                    $questionCount = 0;
                                }
                                echo $questionCount;
                                ?> questions
                            </div>
                        </div>
                        
                        <div class="flex space-x-2">
                            <a href="<?= dirname($_SERVER['SCRIPT_NAME']) ?>/faculty/exam/<?= $exam->getId() ?>" 
                               class="flex-1 bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors text-center">
                                View Details
                            </a>
                            <a href="<?= dirname($_SERVER['SCRIPT_NAME']) ?>/faculty/exam/<?= $exam->getId() ?>/edit" 
                               class="flex-1 bg-gray-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-700 transition-colors text-center">
                                Edit
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <script>
        function toggleDropdown(examId) {
            const dropdown = document.getElementById(`dropdown-${examId}`);
            // Close all other dropdowns
            document.querySelectorAll('[id^="dropdown-"]').forEach(d => {
                if (d.id !== `dropdown-${examId}`) {
                    d.classList.add('hidden');
                }
            });
            dropdown.classList.toggle('hidden');
        }

        function deleteExam(examId) {
            if (confirm('Are you sure you want to delete this exam? This action cannot be undone.')) {
                fetch(`<?= dirname($_SERVER['SCRIPT_NAME']) ?>/faculty/exam/${examId}/delete`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert('Failed to delete exam: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred while deleting the exam');
                });
            }
        }

        // Close dropdowns when clicking outside
        document.addEventListener('click', function(e) {
            if (!e.target.closest('[onclick^="toggleDropdown"]')) {
                document.querySelectorAll('[id^="dropdown-"]').forEach(d => {
                    d.classList.add('hidden');
                });
            }
        });
    </script>
</body>
</html>
