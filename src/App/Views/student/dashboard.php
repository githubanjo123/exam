<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - Examination System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=SF+Pro+Display:wght@100;200;300;400;500;600;700;800;900&family=SF+Pro+Text:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --ios-blue: #007AFF;
            --ios-blue-light: #5AC8FA;
            --ios-blue-dark: #0051D5;
            --ios-gray: #F2F2F7;
            --ios-gray-dark: #8E8E93;
        }

        body {
            font-family: 'SF Pro Text', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: linear-gradient(135deg, #F0F4FF 0%, #E8F2FF 50%, #F0F8FF 100%);
            min-height: 100vh;
        }

        .sf-pro-display {
            font-family: 'SF Pro Display', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
        }

        .ios-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px) saturate(180%);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 20px;
            box-shadow: 0 8px 32px rgba(0, 122, 255, 0.08), 0 2px 16px rgba(0, 0, 0, 0.04);
            transition: all 0.3s ease;
        }

        .ios-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 40px rgba(0, 122, 255, 0.12), 0 4px 20px rgba(0, 0, 0, 0.06);
        }

        .header-gradient {
            background: linear-gradient(135deg, var(--ios-blue) 0%, var(--ios-blue-light) 50%, var(--ios-blue-dark) 100%);
        }

        .icon-container {
            width: 60px;
            height: 60px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: white;
        }

        .blue-gradient {
            background: linear-gradient(135deg, var(--ios-blue) 0%, var(--ios-blue-light) 100%);
        }

        .green-gradient {
            background: linear-gradient(135deg, #34C759 0%, #30D158 100%);
        }

        .orange-gradient {
            background: linear-gradient(135deg, #FF9500 0%, #FF9F0A 100%);
        }

        .purple-gradient {
            background: linear-gradient(135deg, #AF52DE 0%, #BF5AF2 100%);
        }

        .stats-card {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.9) 0%, rgba(255, 255, 255, 0.7) 100%);
            backdrop-filter: blur(20px) saturate(180%);
            border: 1px solid rgba(255, 255, 255, 0.4);
            border-radius: 16px;
            transition: all 0.3s ease;
        }

        .stats-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 48px rgba(0, 122, 255, 0.12);
        }

        .exam-card {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(226, 232, 240, 0.8);
            border-radius: 16px;
            transition: all 0.3s ease;
            border-top: 4px solid var(--ios-blue);
        }

        .exam-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 48px rgba(0, 122, 255, 0.12);
            border-top-color: var(--ios-blue-light);
        }

        .ios-button {
            background: linear-gradient(135deg, var(--ios-blue) 0%, var(--ios-blue-light) 100%);
            border: none;
            border-radius: 12px;
            padding: 12px 24px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 16px rgba(0, 122, 255, 0.3);
        }

        .ios-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(0, 122, 255, 0.4);
        }

        .ios-badge {
            background: linear-gradient(135deg, #34C759 0%, #30D158 100%);
            color: white;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .text-gradient {
            background: linear-gradient(135deg, var(--ios-blue) 0%, var(--ios-blue-light) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .animate-fade-in-up {
            animation: fadeInUp 0.6s ease-out;
        }

        .animate-delay-100 { animation-delay: 0.1s; }
        .animate-delay-200 { animation-delay: 0.2s; }
        .animate-delay-300 { animation-delay: 0.3s; }
        .animate-delay-400 { animation-delay: 0.4s; }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .modal-backdrop {
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(8px);
        }

        .modal-content {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(20px) saturate(180%);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 24px;
            box-shadow: 0 25px 80px rgba(0, 0, 0, 0.15), 0 8px 32px rgba(0, 0, 0, 0.1);
        }

        .modal-icon-container {
            background: linear-gradient(135deg, #FEF2F2 0%, #FEE2E2 100%);
            border: 2px solid rgba(239, 68, 68, 0.1);
        }

        .modal-button-cancel {
            background: rgba(107, 114, 128, 0.1);
            border: 1px solid rgba(107, 114, 128, 0.2);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .modal-button-cancel:hover {
            background: rgba(107, 114, 128, 0.15);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(107, 114, 128, 0.15);
        }

        .modal-button-logout {
            background: linear-gradient(135deg, #EF4444 0%, #DC2626 100%);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 16px rgba(239, 68, 68, 0.3);
        }

        .modal-button-logout:hover {
            background: linear-gradient(135deg, #DC2626 0%, #B91C1C 100%);
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(239, 68, 68, 0.4);
        }

        .modal-button-logout:disabled {
            opacity: 0.7;
            transform: none;
            cursor: not-allowed;
        }

        /* Modal animation classes */
        .scale-95 {
            transform: scale(0.95);
        }
        
        .scale-100 {
            transform: scale(1);
        }
        
        .opacity-0 {
            opacity: 0;
        }
        
        .opacity-100 {
            opacity: 1;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header-gradient text-white py-12 mb-8 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-r from-blue-600/20 to-purple-600/20"></div>
        <div class="container mx-auto px-8 relative z-10">
            <div class="flex justify-between items-center">
                <div class="animate-fade-in-up">
                    <div class="flex items-center mb-4">
                        <div class="icon-container blue-gradient mr-4">
                            <i class="fas fa-user-graduate"></i>
                        </div>
                        <div>
                            <h1 class="sf-pro-display text-4xl font-bold mb-2 tracking-tight">
                                Student Dashboard
                            </h1>
                            <p class="text-xl opacity-90 font-medium">
                                Welcome back, <?= htmlspecialchars($student->getFullName() ?? 'Student') ?>
                            </p>
                            <p class="text-lg opacity-80 font-medium">
                                <?= htmlspecialchars($student->getYearLevel()) ?> - Section <?= htmlspecialchars($student->getSection()) ?>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="animate-fade-in-up animate-delay-200">
                    <button onclick="showLogoutModal()" 
                            class="bg-white/10 backdrop-blur-sm border-2 border-white/30 text-white px-8 py-3 rounded-2xl hover:bg-white hover:text-blue-600 transition-all duration-300 font-semibold">
                        <i class="fas fa-sign-out-alt mr-2"></i>
                        Logout
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="container mx-auto px-8 max-w-7xl">
        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-16">
            <div class="stats-card p-8 animate-fade-in-up">
                <div class="flex items-center">
                    <div class="icon-container blue-gradient mr-6">
                        <i class="fas fa-clipboard-list"></i>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-1">Available Exams</p>
                        <p class="sf-pro-display text-3xl font-bold text-gradient"><?= $studentStats['total_exams_available'] ?></p>
                    </div>
                </div>
            </div>
            
            <div class="stats-card p-8 animate-fade-in-up animate-delay-100">
                <div class="flex items-center">
                    <div class="icon-container green-gradient mr-6">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-1">Completed</p>
                        <p class="sf-pro-display text-3xl font-bold text-gradient"><?= $studentStats['exams_completed'] ?></p>
                    </div>
                </div>
            </div>
            
            <div class="stats-card p-8 animate-fade-in-up animate-delay-200">
                <div class="flex items-center">
                    <div class="icon-container orange-gradient mr-6">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-1">Pending</p>
                        <p class="sf-pro-display text-3xl font-bold text-gradient"><?= $studentStats['exams_pending'] ?></p>
                    </div>
                </div>
            </div>
            
            <div class="stats-card p-8 animate-fade-in-up animate-delay-300">
                <div class="flex items-center">
                    <div class="icon-container purple-gradient mr-6">
                        <i class="fas fa-star"></i>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-1">Average Score</p>
                        <p class="sf-pro-display text-3xl font-bold text-gradient"><?= $studentStats['average_score'] ?>%</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Available Exams -->
        <div class="ios-card p-8 mb-12 animate-fade-in-up animate-delay-400">
            <div class="flex items-center mb-8">
                <div class="icon-container blue-gradient mr-4">
                    <i class="fas fa-clipboard-list"></i>
                </div>
                <div>
                    <h2 class="sf-pro-display text-2xl font-bold text-gray-800">
                        Available Exams
                    </h2>
                    <p class="text-gray-500 font-medium">Take your assigned examinations</p>
                </div>
            </div>

            <?php if (empty($availableExams)): ?>
                <div class="text-center py-16">
                    <i class="fas fa-clipboard-check text-6xl text-gray-400 mb-4"></i>
                    <h3 class="text-xl font-semibold text-gray-700 mb-2">No Exams Available</h3>
                    <p class="text-gray-500 mb-2">You don't have any pending exams for your year level and section at the moment.</p>
                    <div class="bg-blue-50 p-4 rounded-lg border border-blue-200 inline-block">
                        <p class="text-blue-800 text-sm">
                            <i class="fas fa-info-circle mr-2"></i>
                            <strong>Your Details:</strong> <?= htmlspecialchars($student->getYearLevel()) ?> - Section <?= htmlspecialchars($student->getSection()) ?>
                        </p>
                    </div>
                </div>
            <?php else: ?>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <?php foreach ($availableExams as $exam): ?>
                        <div class="exam-card p-6">
                            <div class="flex justify-between items-start mb-4">
                                <div>
                                    <h3 class="sf-pro-display text-xl font-bold text-gray-900 mb-1">
                                        <?= htmlspecialchars($exam['title']) ?>
                                    </h3>
                                    <p class="text-sm text-gray-600"><?= htmlspecialchars($exam['subject_name'] ?? 'Subject') ?></p>
                                </div>
                                <span class="ios-badge">
                                    Available
                                </span>
                            </div>
                            
                            <div class="space-y-3 mb-6">
                                <div class="flex items-center text-gray-600">
                                    <i class="fas fa-clock mr-3 text-blue-500"></i>
                                    <span class="font-medium"><?= $exam['duration_minutes'] ?? 60 ?> minutes</span>
                                </div>
                                <div class="flex items-center text-gray-600">
                                    <i class="fas fa-list-ol mr-3 text-green-500"></i>
                                    <span class="font-medium"><?= $exam['total_questions'] ?? 0 ?> questions</span>
                                </div>
                                <div class="flex items-center text-gray-600">
                                    <i class="fas fa-star mr-3 text-purple-500"></i>
                                    <span class="font-medium"><?= $exam['total_points'] ?? 0 ?> points</span>
                                </div>
                            </div>
                            
                            <div class="flex space-x-3">
                                <a href="<?= dirname($_SERVER['SCRIPT_NAME']) ?>/student/exam/start/<?= $exam['id'] ?>" 
                                   class="ios-button flex-1 text-center text-white font-semibold">
                                    <i class="fas fa-play mr-2"></i>
                                    Start Exam
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Exam History -->
        <div class="ios-card p-8 animate-fade-in-up animate-delay-500">
            <div class="flex items-center mb-8">
                <div class="icon-container purple-gradient mr-4">
                    <i class="fas fa-history"></i>
                </div>
                <div>
                    <h2 class="sf-pro-display text-2xl font-bold text-gray-800">
                        Exam History
                    </h2>
                    <p class="text-gray-500 font-medium">Your completed examinations</p>
                </div>
            </div>

            <?php if (empty($examHistory)): ?>
                <div class="text-center py-16">
                    <i class="fas fa-history text-6xl text-gray-400 mb-4"></i>
                    <h3 class="text-xl font-semibold text-gray-700 mb-2">No Exam History</h3>
                    <p class="text-gray-500">You haven't completed any exams yet.</p>
                </div>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="text-left py-4 px-6 font-semibold text-gray-700">Exam</th>
                                <th class="text-left py-4 px-6 font-semibold text-gray-700">Subject</th>
                                <th class="text-left py-4 px-6 font-semibold text-gray-700">Score</th>
                                <th class="text-left py-4 px-6 font-semibold text-gray-700">Date</th>
                                <th class="text-left py-4 px-6 font-semibold text-gray-700">Status</th>
                                <th class="text-left py-4 px-6 font-semibold text-gray-700">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($examHistory as $history): ?>
                                <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors">
                                    <td class="py-4 px-6">
                                        <p class="font-semibold text-gray-800"><?= htmlspecialchars($history['exam_title']) ?></p>
                                    </td>
                                    <td class="py-4 px-6">
                                        <p class="text-gray-600"><?= htmlspecialchars($history['subject_name']) ?></p>
                                    </td>
                                    <td class="py-4 px-6">
                                        <span class="sf-pro-display text-lg font-bold text-gradient">
                                            <?= $history['score'] ?>%
                                        </span>
                                    </td>
                                    <td class="py-4 px-6">
                                        <p class="text-gray-600"><?= date('M d, Y', strtotime($history['completed_at'])) ?></p>
                                    </td>
                                    <td class="py-4 px-6">
                                        <span class="ios-badge">
                                            <?= ucfirst($history['status']) ?>
                                        </span>
                                    </td>
                                    <td class="py-4 px-6">
                                        <a href="<?= dirname($_SERVER['SCRIPT_NAME']) ?>/student/exam-result/<?= $history['attempt_id'] ?>" 
                                           class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-700 transition-colors">
                                            <i class="fas fa-eye mr-1"></i>View Results
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Success/Error Messages -->
    <?php if (isset($_SESSION['success'])): ?>
        <div class="fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50">
            <i class="fas fa-check-circle mr-2"></i>
            <?= htmlspecialchars($_SESSION['success']) ?>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="fixed top-4 right-4 bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg z-50">
            <i class="fas fa-exclamation-circle mr-2"></i>
            <?= htmlspecialchars($_SESSION['error']) ?>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <!-- Logout Confirmation Modal -->
    <div id="logoutModal" class="fixed inset-0 z-50 hidden">
        <!-- Backdrop -->
        <div class="modal-backdrop fixed inset-0" onclick="hideLogoutModal()"></div>
        
        <!-- Modal Content -->
        <div class="fixed inset-0 flex items-center justify-center p-4">
            <div class="modal-content w-full max-w-md transform transition-all duration-300 scale-95 opacity-0" id="logoutModalContent">
                <div class="p-8 text-center">
                    <!-- Icon -->
                    <div class="mx-auto mb-6">
                        <div class="w-20 h-20 modal-icon-container rounded-full flex items-center justify-center">
                            <i class="fas fa-sign-out-alt text-3xl text-red-600"></i>
                        </div>
                    </div>
                    
                    <!-- Title -->
                    <h3 class="sf-pro-display text-2xl font-bold text-gray-900 mb-3">
                        Confirm Logout
                    </h3>
                    
                    <!-- Message -->
                    <p class="text-gray-600 mb-8 leading-relaxed">
                        Are you sure you want to logout? You will need to login again to access your dashboard.
                    </p>
                    
                    <!-- Buttons -->
                    <div class="flex space-x-4">
                        <button onclick="hideLogoutModal()" 
                                class="flex-1 modal-button-cancel text-gray-700 px-6 py-3 rounded-xl font-semibold">
                            Cancel
                        </button>
                        <button onclick="performLogout()" 
                                class="flex-1 modal-button-logout text-white px-6 py-3 rounded-xl font-semibold">
                            <i class="fas fa-sign-out-alt mr-2"></i>
                            Logout
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Auto-hide notifications after 5 seconds
        setTimeout(() => {
            const notifications = document.querySelectorAll('.fixed.top-4.right-4');
            notifications.forEach(notification => {
                notification.style.opacity = '0';
                notification.style.transform = 'translateX(100%)';
                setTimeout(() => notification.remove(), 300);
            });
        }, 5000);

        // Modal functions
        function showLogoutModal() {
            const modal = document.getElementById('logoutModal');
            const modalContent = document.getElementById('logoutModalContent');
            
            modal.classList.remove('hidden');
            
            // Animate modal in
            setTimeout(() => {
                modalContent.classList.remove('scale-95', 'opacity-0');
                modalContent.classList.add('scale-100', 'opacity-100');
            }, 10);
            
            // Prevent body scroll
            document.body.style.overflow = 'hidden';
        }
        
        function hideLogoutModal() {
            const modal = document.getElementById('logoutModal');
            const modalContent = document.getElementById('logoutModalContent');
            
            // Animate modal out
            modalContent.classList.remove('scale-100', 'opacity-100');
            modalContent.classList.add('scale-95', 'opacity-0');
            
            setTimeout(() => {
                modal.classList.add('hidden');
                document.body.style.overflow = 'auto';
            }, 300);
        }
        
        function performLogout() {
            // Show loading state
            const logoutBtn = document.querySelector('#logoutModal button[onclick="performLogout()"]');
            logoutBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Logging out...';
            logoutBtn.disabled = true;
            
            // Redirect to logout
            window.location.href = '<?= dirname($_SERVER['SCRIPT_NAME']) ?>/student/logout';
        }
        
        // Close modal on Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                hideLogoutModal();
            }
        });
    </script>
</body>
</html>
