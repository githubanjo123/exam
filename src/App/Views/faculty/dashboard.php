<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=SF+Pro+Display:wght@100;200;300;400;500;600;700;800;900&family=SF+Pro+Text:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --ios-blue: #007AFF;
            --ios-blue-light: #5AC8FA;
            --ios-blue-dark: #0051D5;
            --ios-gray: #F2F2F7;
            --ios-gray-2: #E5E5EA;
            --ios-gray-3: #D1D1D6;
            --ios-gray-4: #C7C7CC;
            --ios-gray-5: #AEAEB2;
            --ios-gray-6: #8E8E93;
            --ios-text: #1C1C1E;
            --ios-text-secondary: #3A3A3C;
            --ios-text-tertiary: #48484A;
        }

        * {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        body {
            font-family: 'SF Pro Text', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: linear-gradient(135deg, #F0F4FF 0%, #E8F2FF 50%, #F0F8FF 100%);
            min-height: 100vh;
            color: var(--ios-text);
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
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }

        .ios-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 20px 60px rgba(0, 122, 255, 0.15), 0 8px 32px rgba(0, 0, 0, 0.08);
            border-color: rgba(0, 122, 255, 0.2);
        }

        .ios-button {
            background: linear-gradient(135deg, var(--ios-blue) 0%, var(--ios-blue-light) 100%);
            border: none;
            border-radius: 12px;
            color: white;
            font-weight: 600;
            font-size: 16px;
            padding: 12px 24px;
            transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            box-shadow: 0 4px 16px rgba(0, 122, 255, 0.3);
            position: relative;
            overflow: hidden;
        }

        .ios-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 32px rgba(0, 122, 255, 0.4);
        }

        .ios-button:active {
            transform: translateY(0);
            box-shadow: 0 2px 8px rgba(0, 122, 255, 0.3);
        }

        .ios-button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .ios-button:hover::before {
            left: 100%;
        }

        .header-gradient {
            background: linear-gradient(135deg, var(--ios-blue) 0%, var(--ios-blue-light) 50%, var(--ios-blue-dark) 100%);
            position: relative;
            overflow: hidden;
        }

        .header-gradient::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="white" opacity="0.1"/><circle cx="75" cy="75" r="1" fill="white" opacity="0.1"/><circle cx="50" cy="10" r="0.5" fill="white" opacity="0.15"/><circle cx="20" cy="80" r="0.5" fill="white" opacity="0.15"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            opacity: 0.4;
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
            box-shadow: 0 12px 40px rgba(0, 122, 255, 0.1);
        }

        .subject-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px) saturate(180%);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 16px;
            transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            position: relative;
            overflow: hidden;
        }

        .subject-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--ios-blue), var(--ios-blue-light));
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }

        .subject-card:hover::before {
            transform: scaleX(1);
        }

        .subject-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 16px 48px rgba(0, 122, 255, 0.12);
            border-color: rgba(0, 122, 255, 0.2);
        }

        .action-card {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.95) 0%, rgba(248, 250, 255, 0.95) 100%);
            backdrop-filter: blur(20px) saturate(180%);
            border: 1px solid rgba(255, 255, 255, 0.4);
            border-radius: 20px;
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            position: relative;
            overflow: hidden;
        }

        .action-card::after {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 100px;
            height: 100px;
            background: radial-gradient(circle, rgba(0, 122, 255, 0.1) 0%, transparent 70%);
            transform: translate(30px, -30px);
            transition: all 0.3s ease;
        }

        .action-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 20px 60px rgba(0, 122, 255, 0.15);
        }

        .action-card:hover::after {
            transform: translate(20px, -20px) scale(1.2);
        }

        .ios-badge {
            background: linear-gradient(135deg, #34C759 0%, #30D158 100%);
            color: white;
            font-size: 12px;
            font-weight: 600;
            padding: 4px 12px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(52, 199, 89, 0.3);
        }

        .text-gradient {
            background: linear-gradient(135deg, var(--ios-blue) 0%, var(--ios-blue-light) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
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
            position: relative;
            overflow: hidden;
        }

        .icon-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.2) 0%, rgba(255, 255, 255, 0.1) 100%);
            border-radius: 16px;
        }

        .blue-gradient { background: linear-gradient(135deg, #007AFF 0%, #5AC8FA 100%); }
        .purple-gradient { background: linear-gradient(135deg, #AF52DE 0%, #BF5AF2 100%); }
        .green-gradient { background: linear-gradient(135deg, #34C759 0%, #30D158 100%); }
        .orange-gradient { background: linear-gradient(135deg, #FF9500 0%, #FF9F0A 100%); }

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

        .animate-fade-in-up {
            animation: fadeInUp 0.6s ease-out;
        }

        .animate-delay-100 { animation-delay: 0.1s; }
        .animate-delay-200 { animation-delay: 0.2s; }
        .animate-delay-300 { animation-delay: 0.3s; }
        .animate-delay-400 { animation-delay: 0.4s; }

        .modal-backdrop {
            background: rgba(0, 0, 0, 0.4);
            backdrop-filter: blur(8px);
        }

        .modal-content {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px) saturate(180%);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header-gradient text-white py-12 mb-12 relative">
        <div class="container mx-auto px-8 relative z-10">
            <div class="flex justify-between items-center">
                <div class="animate-fade-in-up">
                    <div class="flex items-center mb-4">
                        <div class="icon-container blue-gradient mr-4">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <div>
                            <h1 class="sf-pro-display text-4xl font-bold mb-2 tracking-tight">
                                Faculty Dashboard
                            </h1>
                            <p class="text-xl opacity-90 font-medium">
                                Welcome back, <?= htmlspecialchars($faculty->getFullName() ?? 'Faculty') ?>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="animate-fade-in-up animate-delay-200">
                    <a href="<?= dirname($_SERVER['SCRIPT_NAME']) ?>/faculty/logout" 
                       class="bg-white/10 backdrop-blur-sm border-2 border-white/30 text-white px-8 py-3 rounded-2xl hover:bg-white hover:text-blue-600 transition-all duration-300 font-semibold">
                        <i class="fas fa-sign-out-alt mr-2"></i>
                        Logout
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="container mx-auto px-8">
        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-16">
            <div class="stats-card p-8 animate-fade-in-up">
                <div class="flex items-center">
                    <div class="icon-container blue-gradient mr-6">
                        <i class="fas fa-book"></i>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-1">Total Subjects</p>
                        <p class="sf-pro-display text-3xl font-bold text-gradient"><?= count($assignments) ?></p>
                    </div>
                </div>
            </div>
            <div class="stats-card p-8 animate-fade-in-up animate-delay-100">
                <div class="flex items-center">
                    <div class="icon-container green-gradient mr-6">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-1">Total Exams</p>
                        <p class="sf-pro-display text-3xl font-bold text-gradient"><?= $examStats['total_exams'] ?? 0 ?></p>
                    </div>
                </div>
            </div>
            <div class="stats-card p-8 animate-fade-in-up animate-delay-200">
                <div class="flex items-center">
                    <div class="icon-container orange-gradient mr-6">
                        <i class="fas fa-users"></i>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-1">Students</p>
                        <p class="sf-pro-display text-3xl font-bold text-gradient"><?= $studentStats['total_students'] ?? 0 ?></p>
                    </div>
                </div>
            </div>
            <div class="stats-card p-8 animate-fade-in-up animate-delay-300">
                <div class="flex items-center">
                    <div class="icon-container purple-gradient mr-6">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-1">Avg. Score</p>
                        <p class="sf-pro-display text-3xl font-bold text-gradient">0%</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- My Assigned Subjects -->
        <div class="ios-card p-8 mb-12 animate-fade-in-up animate-delay-400">
            <div class="flex items-center mb-8">
                <div class="icon-container blue-gradient mr-4">
                    <i class="fas fa-book"></i>
                </div>
                <div>
                    <h2 class="sf-pro-display text-2xl font-bold text-gray-800">
                        My Assigned Subjects
                    </h2>
                    <p class="text-gray-500 font-medium">Manage your teaching assignments</p>
                </div>
            </div>
            <?php if (!empty($assignments)): ?>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <?php foreach ($assignments as $assignment): ?>
                        <div class="subject-card p-6 hover:shadow-md transition-shadow">
                            <div class="flex justify-between items-start mb-4">
                                <div>
                                    <h3 class="sf-pro-display text-xl font-bold text-gray-900 mb-1">
                                        <?= htmlspecialchars($assignment->toArray()['subject_code'] ?? '') ?>
                                        </h3>
                                        <p class="text-sm text-gray-600">
                                            <?= htmlspecialchars($assignment->toArray()['subject_name'] ?? '') ?>
                                        </p>
                                    </div>
                                    <span class="ios-badge">
                                        Active
                                    </span>
                                </div>
                                <div class="space-y-3 mb-6">
                                    <div class="flex items-center text-gray-600">
                                        <i class="fas fa-graduation-cap mr-3 text-blue-500"></i>
                                        <span class="font-medium"><?= htmlspecialchars($assignment->getYearLevel()) ?> - Section <?= htmlspecialchars($assignment->getSection()) ?></span>
                                    </div>
                                    <div class="flex items-center text-gray-600">
                                        <i class="fas fa-calendar-alt mr-3 text-green-500"></i>
                                        <span class="font-medium"><?= htmlspecialchars($assignment->getSemester()) ?></span>
                                    </div>
                                    <div class="flex items-center text-gray-600">
                                        <i class="fas fa-school mr-3 text-purple-500"></i>
                                        <span class="font-medium">AY <?= htmlspecialchars($assignment->getAcademicYear()) ?></span>
                                    </div>
                                </div>
                                <div class="flex space-x-3">
                                    <a href="<?= dirname($_SERVER['SCRIPT_NAME']) ?>/faculty/create-exam?subject_id=<?= $assignment->getSubjectId() ?>" 
                                       class="ios-button flex-1 text-center text-white font-semibold">
                                        <i class="fas fa-plus mr-2"></i>
                                        Create Exam
                                    </a>
                                    <button onclick="showSubjectDetails(<?= htmlspecialchars(json_encode([
                                        'subject_code' => $assignment->toArray()['subject_code'] ?? '',
                                        'subject_name' => $assignment->toArray()['subject_name'] ?? '',
                                        'year_level' => $assignment->getYearLevel(),
                                        'section' => $assignment->getSection(),
                                        'semester' => $assignment->getSemester(),
                                        'academic_year' => $assignment->getAcademicYear(),
                                        'subject_id' => $assignment->getSubjectId()
                                    ])) ?>)" 
                                            class="bg-gray-100 text-gray-700 px-4 py-3 rounded-xl font-semibold hover:bg-gray-200 transition-colors">
                                        <i class="fas fa-eye mr-2"></i>
                                        Details
                                    </button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-12">
                        <i class="fas fa-book-open text-6xl text-gray-400 mb-4"></i>
                        <h3 class="text-xl font-semibold text-gray-700 mb-2">No Subjects Assigned</h3>
                        <p class="text-gray-500">You don't have any subjects assigned to you yet.</p>
                        <p class="text-gray-500">Please contact the administrator for subject assignments.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Student Management -->
        <div class="ios-card p-8 animate-fade-in-up animate-delay-400">
            <div class="flex items-center mb-8">
                <div class="icon-container purple-gradient mr-4">
                    <i class="fas fa-users"></i>
                </div>
                <div>
                    <h2 class="sf-pro-display text-2xl font-bold text-gray-800">
                        Student Management
                    </h2>
                    <p class="text-gray-500 font-medium">View and manage enrolled students</p>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="bg-gradient-to-br from-purple-50 to-indigo-50 p-6 rounded-2xl border border-purple-100">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center mr-4">
                            <i class="fas fa-user-graduate text-purple-600"></i>
                        </div>
                        <div>
                            <h3 class="sf-pro-display text-lg font-bold text-gray-800">All Students</h3>
                            <p class="text-sm text-gray-600">View complete student roster</p>
                        </div>
                    </div>
                    <a href="<?= dirname($_SERVER['SCRIPT_NAME']) ?>/faculty/students" 
                       class="ios-button inline-flex items-center text-white font-semibold w-full justify-center" style="background: linear-gradient(135deg, #AF52DE 0%, #BF5AF2 100%);">
                        <i class="fas fa-list mr-2"></i>
                        View All Students
                    </a>
                </div>
                
                <div class="bg-gradient-to-br from-blue-50 to-cyan-50 p-6 rounded-2xl border border-blue-100">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center mr-4">
                            <i class="fas fa-chart-line text-blue-600"></i>
                        </div>
                        <div>
                            <h3 class="sf-pro-display text-lg font-bold text-gray-800">Performance</h3>
                            <p class="text-sm text-gray-600">Track student progress</p>
                        </div>
                    </div>
                    <button class="ios-button inline-flex items-center text-white font-semibold w-full justify-center">
                        <i class="fas fa-analytics mr-2"></i>
                        View Analytics
                    </button>
                </div>
                
                <div class="bg-gradient-to-br from-green-50 to-emerald-50 p-6 rounded-2xl border border-green-100">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center mr-4">
                            <i class="fas fa-file-export text-green-600"></i>
                        </div>
                        <div>
                            <h3 class="sf-pro-display text-lg font-bold text-gray-800">Export Data</h3>
                            <p class="text-sm text-gray-600">Download student records</p>
                        </div>
                    </div>
                    <button class="ios-button inline-flex items-center text-white font-semibold w-full justify-center" style="background: linear-gradient(135deg, #34C759 0%, #30D158 100%);">
                        <i class="fas fa-download mr-2"></i>
                        Export List
                    </button>
                </div>
            </div>
        </div>
    </div>
	<!-- Logout Confirmation Modal -->
	<div id="logoutModal" class="fixed inset-0 hidden z-50">
		<div class="absolute inset-0 bg-black/50 backdrop-blur-sm" onclick="closeLogoutModal()"></div>
		<div class="relative z-10 flex items-center justify-center min-h-screen p-4">
			<div class="bg-white rounded-xl shadow-2xl w-full max-w-md">
				<div class="px-6 py-4 border-b border-gray-200">
					<h3 class="text-lg font-semibold text-gray-800">Confirm Logout</h3>
				</div>
				<div class="p-6">
					<p class="text-gray-700 mb-6">Are you sure you want to logout from the faculty dashboard?</p>
					<div class="flex justify-end space-x-3">
						<button class="px-5 py-2 rounded-lg bg-gray-100 text-gray-700 hover:bg-gray-200" onclick="closeLogoutModal()">Cancel</button>
						<a href="<?= dirname($_SERVER['SCRIPT_NAME']) ?>/faculty/logout?confirm=true" class="px-5 py-2 rounded-lg bg-red-600 text-white hover:bg-red-700">Logout</a>
					</div>
				</div>
			</div>
		</div>
	</div>

    <?php if (isset($_SESSION['show_logout_modal']) && $_SESSION['show_logout_modal']): ?>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                try { openLogoutModal(); } catch(e) {}
            });
        </script>
        <?php unset($_SESSION['show_logout_modal']); ?>
    <?php endif; ?>

    <!-- Subject Details Modal -->
    <div id="subjectModal" class="hidden fixed inset-0 modal-backdrop overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-8 w-11/12 md:w-3/4 lg:w-1/2 modal-content">
            <div class="mt-3">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-bold text-gray-900" id="modalSubjectTitle">Subject Details</h3>
                    <button onclick="closeSubjectModal()" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                
                <div class="space-y-4" id="modalSubjectContent">
                    <!-- Content will be populated by JavaScript -->
                </div>
                
                <div class="flex justify-end space-x-3 mt-6">
                    <button onclick="closeSubjectModal()" 
                            class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600 transition-colors">
                        Close
                    </button>
                    <button onclick="createExamForSubject()" 
                            class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition-colors">
                        <i class="fas fa-plus mr-2"></i>Create Exam
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        let currentSubjectId = null;

        function showSubjectDetails(subjectData) {
            currentSubjectId = subjectData.subject_id;
            
            document.getElementById('modalSubjectTitle').textContent = 
                `${subjectData.subject_code} - ${subjectData.subject_name}`;
            
            const content = `
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h4 class="font-semibold text-gray-700 mb-2">
                            <i class="fas fa-book mr-2 text-blue-600"></i>Subject Information
                        </h4>
                        <div class="space-y-2 text-sm">
                            <p><strong>Code:</strong> ${subjectData.subject_code}</p>
                            <p><strong>Name:</strong> ${subjectData.subject_name}</p>
                        </div>
                    </div>
                    
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h4 class="font-semibold text-gray-700 mb-2">
                            <i class="fas fa-graduation-cap mr-2 text-green-600"></i>Class Information
                        </h4>
                        <div class="space-y-2 text-sm">
                            <p><strong>Year Level:</strong> ${subjectData.year_level}</p>
                            <p><strong>Section:</strong> ${subjectData.section}</p>
                            <p><strong>Semester:</strong> ${subjectData.semester}</p>
                            <p><strong>Academic Year:</strong> ${subjectData.academic_year}</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-blue-50 p-4 rounded-lg">
                    <h4 class="font-semibold text-gray-700 mb-2">
                        <i class="fas fa-info-circle mr-2 text-blue-600"></i>Quick Actions
                    </h4>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                        <a href="<?= dirname($_SERVER['SCRIPT_NAME']) ?>/faculty/create-exam?subject_id=${subjectData.subject_id}" 
                           class="bg-blue-600 text-white px-3 py-2 rounded text-sm hover:bg-blue-700 transition-colors text-center">
                            <i class="fas fa-plus mr-1"></i>Create Exam
                        </a>
                        <a href="<?= dirname($_SERVER['SCRIPT_NAME']) ?>/faculty/exams" 
                           class="bg-green-600 text-white px-3 py-2 rounded text-sm hover:bg-green-700 transition-colors text-center">
                            <i class="fas fa-list mr-1"></i>View All Exams
                        </a>
                        <button onclick="viewSubjectStudents(${subjectData.subject_id})" 
                                class="bg-gray-600 text-white px-3 py-2 rounded text-sm hover:bg-gray-700 transition-colors">
                            <i class="fas fa-eye mr-1"></i>View Students
                        </button>
                    </div>
                </div>
            `;
            
            document.getElementById('modalSubjectContent').innerHTML = content;
            document.getElementById('subjectModal').classList.remove('hidden');
        }

        function closeSubjectModal() {
            document.getElementById('subjectModal').classList.add('hidden');
            currentSubjectId = null;
        }

        function createExamForSubject() {
            if (currentSubjectId) {
                window.location.href = `<?= dirname($_SERVER['SCRIPT_NAME']) ?>/faculty/create-exam?subject_id=${currentSubjectId}`;
            }
        }

        function viewSubjectStudents(subjectId) {
            // Show loading state
            const modalContent = document.getElementById('modalSubjectContent');
            const originalContent = modalContent.innerHTML;
            
            modalContent.innerHTML = `
                <div class="text-center py-8">
                    <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600 mx-auto mb-4"></div>
                    <p class="text-gray-600">Loading students...</p>
                </div>
            `;

            // Fetch students for this subject
            fetch(`<?= dirname($_SERVER['SCRIPT_NAME']) ?>/faculty/students/subject/${subjectId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.students) {
                        displaySubjectStudents(data.students, subjectId);
                    } else {
                        modalContent.innerHTML = `
                            <div class="text-center py-8">
                                <i class="fas fa-exclamation-triangle text-4xl text-yellow-500 mb-4"></i>
                                <h3 class="text-lg font-semibold text-gray-800 mb-2">No Students Found</h3>
                                <p class="text-gray-600 mb-4">No students are enrolled in this subject.</p>
                                <button onclick="closeSubjectModal()" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                                    Close
                                </button>
                            </div>
                        `;
                    }
                })
                .catch(error => {
                    console.error('Error fetching students:', error);
                    modalContent.innerHTML = `
                        <div class="text-center py-8">
                            <i class="fas fa-exclamation-circle text-4xl text-red-500 mb-4"></i>
                            <h3 class="text-lg font-semibold text-gray-800 mb-2">Error Loading Students</h3>
                            <p class="text-gray-600 mb-4">Failed to load student list. Please try again.</p>
                            <button onclick="closeSubjectModal()" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                                Close
                            </button>
                        </div>
                    `;
                });
        }

        function displaySubjectStudents(students, subjectId) {
            const modalContent = document.getElementById('modalSubjectContent');
            
            let studentsHtml = `
                <div class="mb-6">
                    <div class="flex items-center justify-between mb-4">
                        <h4 class="text-lg font-semibold text-gray-800">
                            <i class="fas fa-users mr-2 text-blue-600"></i>
                            Students in this Subject (${students.length})
                        </h4>
                        <button onclick="window.location.href='<?= dirname($_SERVER['SCRIPT_NAME']) ?>/faculty/students'" 
                                class="bg-blue-600 text-white px-3 py-2 rounded text-sm hover:bg-blue-700">
                            <i class="fas fa-external-link-alt mr-1"></i>View All
                        </button>
                    </div>
                    
                    <div class="max-h-64 overflow-y-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50 sticky top-0">
                                <tr>
                                    <th class="text-left py-2 px-3 font-medium text-gray-700">Student ID</th>
                                    <th class="text-left py-2 px-3 font-medium text-gray-700">Name</th>
                                    <th class="text-left py-2 px-3 font-medium text-gray-700">Year & Section</th>
                                </tr>
                            </thead>
                            <tbody>
            `;

            if (students.length === 0) {
                studentsHtml += `
                    <tr>
                        <td colspan="3" class="text-center py-8 text-gray-500">
                            <i class="fas fa-user-slash text-2xl mb-2"></i>
                            <p>No students found for this subject</p>
                        </td>
                    </tr>
                `;
            } else {
                students.forEach(student => {
                    studentsHtml += `
                        <tr class="border-b border-gray-100 hover:bg-gray-50">
                            <td class="py-2 px-3">
                                <span class="font-mono text-xs bg-gray-100 px-2 py-1 rounded">${student.school_id}</span>
                            </td>
                            <td class="py-2 px-3">
                                <div class="flex items-center">
                                    <div class="w-6 h-6 bg-blue-100 rounded-full flex items-center justify-center mr-2">
                                        <i class="fas fa-user text-blue-600 text-xs"></i>
                                    </div>
                                    <span class="font-medium">${student.full_name}</span>
                                </div>
                            </td>
                            <td class="py-2 px-3">
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    ${student.year_level} Year - Sec ${student.section}
                                </span>
                            </td>
                        </tr>
                    `;
                });
            }

            studentsHtml += `
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <div class="flex justify-end space-x-3 pt-4 border-t border-gray-200">
                    <button onclick="closeSubjectModal()" 
                            class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600 transition-colors">
                        Close
                    </button>
                </div>
            `;

            modalContent.innerHTML = studentsHtml;
        }

        function openLogoutModal() {
            document.getElementById('logoutModal').classList.remove('hidden');
        }
        
        function closeLogoutModal() {
            document.getElementById('logoutModal').classList.add('hidden');
        }

        // Close modal when clicking outside
        document.addEventListener('click', function(e) {
            const modal = document.getElementById('subjectModal');
            if (e.target === modal) {
                closeSubjectModal();
            }
        });
    </script>

	</body>
</html>