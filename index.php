<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "usermanagementsystem";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// get users from database
$sql = "SELECT id, first_name, last_name, email, phone, physical_address FROM users";
$result = $conn->query($sql);
$conn->close();

include 'include/header.php';
?>

<body class="bg-gray-50 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <!-- Header Section -->
        <header class="mb-8 fade-in">
            <div class="flex flex-col md:flex-row md:items-center justify-between">
                <div>
                    <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mb-2">User Management System</h1>
                    <p class="text-gray-600">Manage your users efficiently and effectively</p>
                </div>
                <div class="mt-4 md:mt-0">
                    <a href="add.php" class="inline-flex items-center justify-center px-5 py-3 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 hover-lift transition duration-200 shadow-md">
                        <i class="fas fa-user-plus mr-2"></i>
                        Add New User
                    </a>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mt-8">
                <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200">
                    <div class="flex items-center">
                        <div class="p-3 rounded-lg bg-blue-100 text-blue-600 mr-4">
                            <i class="fas fa-users text-xl"></i>
                        </div>
                        <div>
                            <p class="text-gray-500 text-sm">Total Users</p>
                            <p class="text-2xl font-bold text-gray-800">
                                <?php echo $result->num_rows; ?>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200">
                    <div class="flex items-center">
                        <div class="p-3 rounded-lg bg-green-100 text-green-600 mr-4">
                            <i class="fas fa-check-circle text-xl"></i>
                        </div>
                        <div>
                            <p class="text-gray-500 text-sm">Active</p>
                            <p class="text-2xl font-bold text-gray-800"><?php echo $result->num_rows; ?></p>
                        </div>
                    </div>
                </div>
                <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200">
                    <div class="flex items-center">
                        <div class="p-3 rounded-lg bg-purple-100 text-purple-600 mr-4">
                            <i class="fas fa-envelope text-xl"></i>
                        </div>
                        <div>
                            <p class="text-gray-500 text-sm">With Email</p>
                            <p class="text-2xl font-bold text-gray-800"><?php echo $result->num_rows; ?></p>
                        </div>
                    </div>
                </div>
                <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200">
                    <div class="flex items-center">
                        <div class="p-3 rounded-lg bg-amber-100 text-amber-600 mr-4">
                            <i class="fas fa-phone text-xl"></i>
                        </div>
                        <div>
                            <p class="text-gray-500 text-sm">With Phone</p>
                            <p class="text-2xl font-bold text-gray-800"><?php echo $result->num_rows; ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="bg-white rounded-2xl shadow-lg overflow-hidden fade-in">
            <!-- Table Header -->
            <div class="px-6 py-5 border-b border-gray-200 flex flex-col md:flex-row md:items-center justify-between">
                <div>
                    <h2 class="text-xl font-semibold text-gray-800">User Directory</h2>
                    <p class="text-gray-600 text-sm mt-1">List of all registered users in the system</p>
                </div>

                <!-- Search and Filter -->
                <div class="mt-4 md:mt-0 flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-2">
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400"></i>
                        </div>
                        <input type="text" id="userSearch" placeholder="Search users..." class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 w-full">
                    </div>
                    <button class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 flex items-center justify-center">
                        <i class="fas fa-filter mr-2"></i>
                        Filter
                    </button>
                </div>
            </div>

            <!-- Users Table -->
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                <div class="flex items-center">
                                    <span>Name</span>
                                    <i class="fas fa-sort ml-1 text-gray-400"></i>
                                </div>
                            </th>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Contact Info
                            </th>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Address
                            </th>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php
                        if ($result->num_rows > 0) {
                            // output data of each row
                            while ($row = $result->fetch_assoc()) {
                                $fullName = $row['first_name'] . ' ' . $row['last_name'];
                                $initials = strtoupper(substr($row['first_name'], 0, 1) . substr($row['last_name'], 0, 1));

                                // Generate a random color for the avatar
                                $colorClasses = ['bg-blue-100 text-blue-800', 'bg-green-100 text-green-800', 'bg-purple-100 text-purple-800', 'bg-amber-100 text-amber-800', 'bg-pink-100 text-pink-800'];
                                $randomColor = $colorClasses[array_rand($colorClasses)];

                                echo "<tr class='user-row hover:bg-gray-50 transition duration-150'>";
                                echo "<td class='px-6 py-4 whitespace-nowrap'>";
                                echo "<div class='flex items-center'>";
                                echo "<div class='flex-shrink-0 h-10 w-10'>";
                                echo "<div class='h-10 w-10 rounded-full flex items-center justify-center font-medium $randomColor'>";
                                echo $initials;
                                echo "</div>";
                                echo "</div>";
                                echo "<div class='ml-4'>";
                                echo "<div class='text-sm font-medium text-gray-900'>$fullName</div>";
                                echo "<div class='text-sm text-gray-500'>ID: " . $row['id'] . "</div>";
                                echo "</div>";
                                echo "</div>";
                                echo "</td>";

                                echo "<td class='px-6 py-4'>";
                                echo "<div class='text-sm text-gray-900'>" . $row['email'] . "</div>";
                                echo "<div class='text-sm text-gray-500'>" . $row['phone'] . "</div>";
                                echo "</td>";

                                echo "<td class='px-6 py-4'>";
                                echo "<div class='text-sm text-gray-900 max-w-xs truncate'>" . $row['physical_address'] . "</div>";
                                echo "</td>";

                                echo "<td class='px-6 py-4 whitespace-nowrap text-sm font-medium'>";
                                echo "<div class='flex space-x-2'>";
                                echo "<a href='view.php?id=" . $row['id'] . "' class='inline-flex items-center px-3 py-1.5 border border-blue-300 rounded-md text-blue-700 bg-blue-50 hover:bg-blue-100 hover-lift transition duration-150'>";
                                echo "<i class='fas fa-eye mr-1 text-xs'></i>";
                                echo "View";
                                echo "</a>";
                                echo "<a href='edit.php?id=" . $row['id'] . "' class='inline-flex items-center px-3 py-1.5 border border-amber-300 rounded-md text-amber-700 bg-amber-50 hover:bg-amber-100 hover-lift transition duration-150'>";
                                echo "<i class='fas fa-edit mr-1 text-xs'></i>";
                                echo "Edit";
                                echo "</a>";
                                echo "<a href='delete.php?id=" . $row['id'] . "' class='inline-flex items-center px-3 py-1.5 border border-red-300 rounded-md text-red-700 bg-red-50 hover:bg-red-100 hover-lift transition duration-150'>";
                                echo "<i class='fas fa-trash-alt mr-1 text-xs'></i>";
                                echo "Delete";
                                echo "</a>";
                                echo "</div>";
                                echo "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr>";
                            echo "<td colspan='4' class='px-6 py-12 text-center'>";
                            echo "<div class='flex flex-col items-center justify-center'>";
                            echo "<div class='rounded-full bg-gray-100 p-4 mb-4'>";
                            echo "<i class='fas fa-user-slash text-gray-400 text-3xl'></i>";
                            echo "</div>";
                            echo "<h3 class='text-lg font-medium text-gray-900 mb-1'>No users found</h3>";
                            echo "<p class='text-gray-500 mb-6'>Get started by adding your first user</p>";
                            echo "<a href='add.php' class='inline-flex items-center justify-center px-5 py-2.5 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 hover-lift transition duration-200 shadow'>";
                            echo "<i class='fas fa-user-plus mr-2'></i>";
                            echo "Add New User";
                            echo "</a>";
                            echo "</div>";
                            echo "</td>";
                            echo "</tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>

            <!-- Table Footer -->
            <?php if ($result->num_rows > 0): ?>
                <div class="px-6 py-4 border-t border-gray-200 flex flex-col md:flex-row items-center justify-between">
                    <div class="text-sm text-gray-500 mb-4 md:mb-0">
                        Showing <span class="font-medium">1</span> to <span class="font-medium"><?php echo $result->num_rows; ?></span> of <span class="font-medium"><?php echo $result->num_rows; ?></span> users
                    </div>
                    <div class="flex items-center space-x-2">
                        <button class="px-3 py-1.5 border border-gray-300 rounded text-gray-700 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed" disabled>
                            <i class="fas fa-chevron-left"></i>
                        </button>
                        <button class="px-3 py-1.5 border border-blue-500 bg-blue-50 text-blue-600 rounded font-medium">
                            1
                        </button>
                        <button class="px-3 py-1.5 border border-gray-300 rounded text-gray-700 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed" <?php echo ($result->num_rows <= 10) ? 'disabled' : ''; ?>>
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>
                </div>
            <?php endif; ?>
        </main>

        <?php $footer_text = "User Directory"; ?>
        <?php include 'include/footer.php'; ?>
    </div>

    <!-- JavaScript for search functionality -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('userSearch');
            const userRows = document.querySelectorAll('.user-row');

            if (searchInput) {
                searchInput.addEventListener('keyup', function() {
                    const searchTerm = this.value.toLowerCase();

                    userRows.forEach(row => {
                        const rowText = row.textContent.toLowerCase();
                        if (rowText.includes(searchTerm)) {
                            row.style.display = '';
                        } else {
                            row.style.display = 'none';
                        }
                    });
                });
            }

            // Add animation to rows
            const rows = document.querySelectorAll('.user-row');
            rows.forEach((row, index) => {
                row.style.animationDelay = `${index * 0.05}s`;
                row.classList.add('fade-in');
            });
        });
    </script>
</body>

</html>