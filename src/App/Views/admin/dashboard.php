<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Examination System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        html { font-size: 18px; }
        body {
            font-family: 'Poppins', ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Ubuntu, Cantarell, Noto Sans, Arial;
            font-size: 1.15rem !important;
            line-height: 1.7;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        p, li, input, button, select, textarea, label { font-size: 1em; }
        h1 { font-size: 2.25rem; font-weight: 700; }
        h2 { font-size: 1.75rem; font-weight: 600; }
        h3 { font-size: 1.5rem; font-weight: 600; }
        h4 { font-size: 1.25rem; font-weight: 600; }
        small { font-size: 0.875rem; }
        .welcome-admin-logo { font-size: revert !important; line-height: normal; }
    </style>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen">
        <!-- Header -->
        <div class="bg-blue-600 text-white p-6">
            <div class="container mx-auto flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold">Admin Dashboard</h1>
                    <p class="text-blue-100">Examination System Management</p>
                </div>
                <button onclick="openLogoutModal()" class="bg-blue-700 hover:bg-blue-800 px-4 py-2 rounded">
                    <i class="fas fa-sign-out-alt mr-2"></i>Logout
                </button>
            </div>
        </div>

        <!-- Main Content -->
        <div class="container mx-auto p-6">
            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white p-6 rounded-lg shadow">
                    <div class="flex items-center">
                        <div class="bg-blue-500 text-white p-3 rounded-full mr-4">
                            <i class="fas fa-users"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold">Total Users</h3>
                            <p class="text-2xl font-bold text-blue-600"><?= isset($users) ? count($users) : 0 ?></p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white p-6 rounded-lg shadow">
                    <div class="flex items-center">
                        <div class="bg-green-500 text-white p-3 rounded-full mr-4">
                            <i class="fas fa-user-graduate"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold">Students</h3>
                            <p class="text-2xl font-bold text-green-600"><?= isset($users) ? count(array_filter($users, fn($user) => $user->getRole() === 'student')) : 0 ?></p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white p-6 rounded-lg shadow">
                    <div class="flex items-center">
                        <div class="bg-purple-500 text-white p-3 rounded-full mr-4">
                            <i class="fas fa-chalkboard-teacher"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold">Faculty</h3>
                            <p class="text-2xl font-bold text-purple-600"><?= isset($users) ? count(array_filter($users, fn($user) => $user->getRole() === 'faculty')) : 0 ?></p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white p-6 rounded-lg shadow">
                    <div class="flex items-center">
                        <div class="bg-red-500 text-white p-3 rounded-full mr-4">
                            <i class="fas fa-user-shield"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold">Admins</h3>
                            <p class="text-2xl font-bold text-red-600"><?= isset($users) ? count(array_filter($users, fn($user) => $user->getRole() === 'admin')) : 0 ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Management Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- User Management -->
                <div class="bg-white p-6 rounded-lg shadow">
                    <h2 class="text-xl font-bold mb-4">User Management</h2>
                    <div class="space-y-4">
                        <button onclick="showAddUserModal()" class="w-full bg-blue-600 text-white py-3 px-4 rounded hover:bg-blue-700">
                            <i class="fas fa-plus mr-2"></i>Add New User
                        </button>
                        <button onclick="showUsersModal()" class="w-full bg-gray-600 text-white py-3 px-4 rounded hover:bg-gray-700">
                            <i class="fas fa-list mr-2"></i>View All Users
                        </button>
                    </div>
                </div>

                <!-- System Management -->
                <div class="bg-white p-6 rounded-lg shadow">
                    <h2 class="text-xl font-bold mb-4">System Management</h2>
                    <div class="space-y-4">
                        <a href="<?= dirname($_SERVER['SCRIPT_NAME']) ?>/admin/subjects" class="block w-full bg-green-600 text-white py-3 px-4 rounded hover:bg-green-700 text-center">
                            <i class="fas fa-book mr-2"></i>Manage Subjects
                        </a>
                        <a href="<?= dirname($_SERVER['SCRIPT_NAME']) ?>/admin/assignments" class="block w-full bg-purple-600 text-white py-3 px-4 rounded hover:bg-purple-700 text-center">
                            <i class="fas fa-chalkboard-teacher mr-2"></i>Faculty Assignments
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Logout Modal -->
    <div id="logoutModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center">
        <div class="bg-white p-8 rounded-lg max-w-md w-full mx-4">
            <h3 class="text-xl font-bold mb-4">Confirm Logout</h3>
            <p class="text-gray-600 mb-6">Are you sure you want to logout?</p>
            <div class="flex space-x-4">
                <button onclick="closeLogoutModal()" class="flex-1 bg-gray-300 text-gray-700 py-2 px-4 rounded hover:bg-gray-400">
                    Cancel
                </button>
                <a href="<?= dirname($_SERVER['SCRIPT_NAME']) ?>/admin/logout" class="flex-1 bg-red-600 text-white py-2 px-4 rounded hover:bg-red-700 text-center">
                    Logout
                </a>
            </div>
        </div>
    </div>

    <!-- Add User Modal -->
    <div id="addUserModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center">
        <div class="bg-white p-8 rounded-lg max-w-2xl w-full mx-4 max-h-screen overflow-y-auto">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-bold">Add New User</h3>
                <button onclick="closeAddUserModal()" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form method="POST" action="<?= dirname($_SERVER['SCRIPT_NAME']) ?>/admin/users/add">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">School ID</label>
                        <input type="text" name="school_id" required class="w-full p-3 border border-gray-300 rounded focus:outline-none focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                        <input type="text" name="full_name" required class="w-full p-3 border border-gray-300 rounded focus:outline-none focus:border-blue-500">
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Role</label>
                        <select name="role" required class="w-full p-3 border border-gray-300 rounded focus:outline-none focus:border-blue-500">
                            <option value="">Select Role</option>
                            <option value="student">Student</option>
                            <option value="faculty">Faculty</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Year Level</label>
                        <select name="year_level" class="w-full p-3 border border-gray-300 rounded focus:outline-none focus:border-blue-500">
                            <option value="">Select Year</option>
                            <option value="1">1st Year</option>
                            <option value="2">2nd Year</option>
                            <option value="3">3rd Year</option>
                            <option value="4">4th Year</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Section</label>
                        <select name="section" class="w-full p-3 border border-gray-300 rounded focus:outline-none focus:border-blue-500">
                            <option value="">Select Section</option>
                            <option value="A">Section A</option>
                            <option value="B">Section B</option>
                            <option value="C">Section C</option>
                            <option value="D">Section D</option>
                        </select>
                    </div>
                </div>
                <div class="flex space-x-4">
                    <button type="button" onclick="closeAddUserModal()" class="flex-1 bg-gray-300 text-gray-700 py-3 px-4 rounded hover:bg-gray-400">
                        Cancel
                    </button>
                    <button type="submit" class="flex-1 bg-blue-600 text-white py-3 px-4 rounded hover:bg-blue-700">
                        <i class="fas fa-plus mr-2"></i>Create User
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Users List Modal -->
    <div id="usersModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center">
        <div class="bg-white p-8 rounded-lg max-w-6xl w-full mx-4 max-h-screen overflow-y-auto">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-bold">All Users</h3>
                <button onclick="closeUsersModal()" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="text-left py-3 px-4 font-semibold text-gray-700">School ID</th>
                            <th class="text-left py-3 px-4 font-semibold text-gray-700">Name</th>
                            <th class="text-left py-3 px-4 font-semibold text-gray-700">Role</th>
                            <th class="text-left py-3 px-4 font-semibold text-gray-700">Year/Section</th>
                            <th class="text-left py-3 px-4 font-semibold text-gray-700">Created</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (isset($users) && is_array($users)): ?>
                            <?php foreach ($users as $user): ?>
                                <tr class="border-b border-gray-100 hover:bg-gray-50">
                                    <td class="py-3 px-4">
                                        <p class="font-semibold text-gray-800"><?= htmlspecialchars($user->getSchoolId()) ?></p>
                                    </td>
                                    <td class="py-3 px-4">
                                        <p class="font-semibold text-gray-800"><?= htmlspecialchars($user->getFullName()) ?></p>
                                    </td>
                                    <td class="py-3 px-4">
                                        <span class="px-2 py-1 rounded text-sm font-semibold
                                            <?= $user->getRole() === 'admin' ? 'bg-red-100 text-red-800' : 
                                               ($user->getRole() === 'faculty' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800') ?>">
                                            <?= ucfirst($user->getRole()) ?>
                                        </span>
                                    </td>
                                    <td class="py-3 px-4">
                                        <?php if ($user->getRole() === 'student'): ?>
                                            <p class="text-gray-600"><?= htmlspecialchars($user->getYearLevel()) ?> - <?= htmlspecialchars($user->getSection()) ?></p>
                                        <?php else: ?>
                                            <p class="text-gray-400">N/A</p>
                                        <?php endif; ?>
                                    </td>
                                    <td class="py-3 px-4">
                                        <p class="text-gray-600"><?= date('M d, Y', strtotime($user->getCreatedAt())) ?></p>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="py-8 text-center text-gray-500">
                                    No users found
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        function openLogoutModal() {
            document.getElementById('logoutModal').classList.remove('hidden');
        }
        
        function closeLogoutModal() {
            document.getElementById('logoutModal').classList.add('hidden');
        }

        function showAddUserModal() {
            document.getElementById('addUserModal').classList.remove('hidden');
        }

        function closeAddUserModal() {
            document.getElementById('addUserModal').classList.add('hidden');
        }

        function showUsersModal() {
            document.getElementById('usersModal').classList.remove('hidden');
        }

        function closeUsersModal() {
            document.getElementById('usersModal').classList.add('hidden');
        }
    </script>
</body>
</html>