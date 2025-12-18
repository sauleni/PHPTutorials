<?php
// Security: Check if id is provided and valid
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$user_id = intval($_GET['id']); // Convert to integer for security

if ($user_id <= 0) {
    header("Location: index.php");
    exit();
}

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

// Get user from database using prepared statement for security
$stmt = $conn->prepare("SELECT id, first_name, last_name, email, phone, physical_address FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
} else {
    header("Location: index.php");
    exit();
}

$page_title = htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) . " | User Details";

$stmt->close();
$conn->close();

// Generate initials for avatar
$initials = strtoupper(substr($user['first_name'], 0, 1) . substr($user['last_name'], 0, 1));

// Generate a color based on user ID for consistent avatar colors
$colors = [
    'from-blue-500 to-blue-600',
    'from-purple-500 to-purple-600',
    'from-green-500 to-green-600',
    'from-amber-500 to-amber-600',
    'from-pink-500 to-pink-600',
    'from-indigo-500 to-indigo-600'
];
$colorIndex = $user['id'] % count($colors);
$avatarColor = $colors[$colorIndex];

include 'include/header.php';
?>

<body class="bg-gradient-to-br from-gray-50 to-blue-50 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <!-- Back Navigation -->
        <div class="mb-6 slide-in">
            <a href="index.php" class="inline-flex items-center text-blue-600 hover:text-blue-800 font-medium transition duration-200 hover:-translate-x-1 group">
                <i class="fas fa-arrow-left mr-2 transition-transform group-hover:-translate-x-1"></i>
                Back to Users List
            </a>
        </div>

        <!-- Main Content -->
        <div class="max-w-6xl mx-auto fade-in">
            <!-- Header Section with User Profile -->
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden mb-8">
                <div class="relative h-48 bg-gradient-to-r from-blue-500 via-purple-500 to-pink-500">
                    <!-- Decorative pattern -->
                    <div class="absolute inset-0 opacity-10">
                        <div class="absolute top-0 right-0 w-64 h-64 bg-white rounded-full -mr-32 -mt-32"></div>
                        <div class="absolute bottom-0 left-0 w-64 h-64 bg-white rounded-full -ml-32 -mb-32"></div>
                    </div>

                    <!-- User Info in Header -->
                    <div class="absolute bottom-0 left-0 right-0 p-8 transform translate-y-12">
                        <div class="flex flex-col md:flex-row md:items-end">
                            <!-- User Avatar -->
                            <div class="relative mb-4 md:mb-0 md:mr-8">
                                <div class="h-40 w-40 rounded-full bg-gradient-to-r <?php echo $avatarColor; ?> flex items-center justify-center text-white font-bold text-5xl shadow-2xl avatar-float border-8 border-white">
                                    <?php echo $initials; ?>
                                </div>
                                <div class="absolute bottom-2 right-2 h-12 w-12 bg-green-500 rounded-full border-4 border-white flex items-center justify-center">
                                    <i class="fas fa-check text-white text-lg"></i>
                                </div>
                            </div>

                            <!-- User Name and Title -->
                            <div class="md:pb-4">
                                <h1 class="text-4xl md:text-5xl font-bold text-white mb-2">
                                    <?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?>
                                </h1>
                                <p class="text-xl text-white/80 mb-4">User Profile #<?php echo $user['id']; ?></p>

                                <!-- Action Buttons -->
                                <div class="flex flex-wrap gap-3">
                                    <a href="edit.php?id=<?php echo $user['id']; ?>"
                                        class="inline-flex items-center px-5 py-2.5 bg-white/20 backdrop-blur-sm text-white font-medium rounded-lg hover:bg-white/30 transition duration-200 border border-white/30">
                                        <i class="fas fa-edit mr-2"></i>
                                        Edit Profile
                                    </a>
                                    <a href="mailto:<?php echo htmlspecialchars($user['email']); ?>"
                                        class="inline-flex items-center px-5 py-2.5 bg-white/20 backdrop-blur-sm text-white font-medium rounded-lg hover:bg-white/30 transition duration-200 border border-white/30">
                                        <i class="fas fa-envelope mr-2"></i>
                                        Send Email
                                    </a>
                                    <a href="tel:<?php echo htmlspecialchars($user['phone']); ?>"
                                        class="inline-flex items-center px-5 py-2.5 bg-white/20 backdrop-blur-sm text-white font-medium rounded-lg hover:bg-white/30 transition duration-200 border border-white/30">
                                        <i class="fas fa-phone mr-2"></i>
                                        Call Now
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Stats -->
                <div class="pt-20 pb-8 px-8">
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <div class="bg-blue-50 p-4 rounded-xl border border-blue-100">
                            <p class="text-blue-600 text-sm font-medium mb-1">User ID</p>
                            <p class="text-2xl font-bold text-gray-800">#<?php echo $user['id']; ?></p>
                        </div>
                        <div class="bg-green-50 p-4 rounded-xl border border-green-100">
                            <p class="text-green-600 text-sm font-medium mb-1">Status</p>
                            <p class="text-2xl font-bold text-gray-800">Active</p>
                        </div>
                        <div class="bg-purple-50 p-4 rounded-xl border border-purple-100">
                            <p class="text-purple-600 text-sm font-medium mb-1">Member Since</p>
                            <p class="text-2xl font-bold text-gray-800">Today</p>
                        </div>
                        <div class="bg-amber-50 p-4 rounded-xl border border-amber-100">
                            <p class="text-amber-600 text-sm font-medium mb-1">Last Updated</p>
                            <p class="text-2xl font-bold text-gray-800">Just Now</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- User Details Cards -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Personal Information Card -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden card-hover h-full">
                        <div class="p-1 bg-gradient-to-r from-blue-500 to-blue-600"></div>
                        <div class="p-8">
                            <div class="flex items-center mb-6">
                                <div class="p-3 rounded-lg bg-blue-100 text-blue-600 mr-4">
                                    <i class="fas fa-user-circle text-2xl"></i>
                                </div>
                                <h2 class="text-2xl font-bold text-gray-800">Personal Information</h2>
                            </div>

                            <div class="space-y-6">
                                <!-- Name Section -->
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div class="bg-gray-50 p-5 rounded-xl border border-gray-200">
                                        <p class="text-sm font-medium text-gray-500 mb-2 flex items-center">
                                            <i class="fas fa-signature text-blue-500 mr-2"></i>
                                            First Name
                                        </p>
                                        <p class="text-xl font-semibold text-gray-800">
                                            <?php echo htmlspecialchars($user['first_name']); ?>
                                        </p>
                                    </div>
                                    <div class="bg-gray-50 p-5 rounded-xl border border-gray-200">
                                        <p class="text-sm font-medium text-gray-500 mb-2 flex items-center">
                                            <i class="fas fa-signature text-blue-500 mr-2"></i>
                                            Last Name
                                        </p>
                                        <p class="text-xl font-semibold text-gray-800">
                                            <?php echo htmlspecialchars($user['last_name']); ?>
                                        </p>
                                    </div>
                                </div>

                                <!-- Full Name Display -->
                                <div class="bg-gradient-to-r from-blue-50 to-blue-100 p-5 rounded-xl border border-blue-200">
                                    <p class="text-sm font-medium text-blue-600 mb-2 flex items-center">
                                        <i class="fas fa-user-tag text-blue-500 mr-2"></i>
                                        Full Name
                                    </p>
                                    <p class="text-2xl font-bold text-blue-800">
                                        <?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contact Card -->
                <div>
                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden card-hover h-full">
                        <div class="p-1 bg-gradient-to-r from-green-500 to-green-600"></div>
                        <div class="p-8">
                            <div class="flex items-center mb-6">
                                <div class="p-3 rounded-lg bg-green-100 text-green-600 mr-4">
                                    <i class="fas fa-address-book text-2xl"></i>
                                </div>
                                <h2 class="text-2xl font-bold text-gray-800">Contact Details</h2>
                            </div>

                            <div class="space-y-6">
                                <!-- Email -->
                                <div class="bg-gray-50 p-5 rounded-xl border border-gray-200">
                                    <p class="text-sm font-medium text-gray-500 mb-2 flex items-center">
                                        <i class="fas fa-envelope text-green-500 mr-2"></i>
                                        Email Address
                                    </p>
                                    <p class="text-lg font-semibold text-gray-800 break-all">
                                        <?php echo htmlspecialchars($user['email']); ?>
                                    </p>
                                    <div class="mt-3">
                                        <a href="mailto:<?php echo htmlspecialchars($user['email']); ?>"
                                            class="inline-flex items-center text-green-600 hover:text-green-800 font-medium text-sm">
                                            <i class="fas fa-paper-plane mr-1"></i>
                                            Send Email
                                        </a>
                                    </div>
                                </div>

                                <!-- Phone -->
                                <div class="bg-gray-50 p-5 rounded-xl border border-gray-200">
                                    <p class="text-sm font-medium text-gray-500 mb-2 flex items-center">
                                        <i class="fas fa-phone text-green-500 mr-2"></i>
                                        Phone Number
                                    </p>
                                    <p class="text-lg font-semibold text-gray-800">
                                        <?php echo htmlspecialchars($user['phone']); ?>
                                    </p>
                                    <div class="mt-3">
                                        <a href="tel:<?php echo htmlspecialchars($user['phone']); ?>"
                                            class="inline-flex items-center text-green-600 hover:text-green-800 font-medium text-sm">
                                            <i class="fas fa-phone-alt mr-1"></i>
                                            Make a Call
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Address Card -->
                <div class="lg:col-span-3">
                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden card-hover">
                        <div class="p-1 bg-gradient-to-r from-purple-500 to-purple-600"></div>
                        <div class="p-8">
                            <div class="flex items-center mb-6">
                                <div class="p-3 rounded-lg bg-purple-100 text-purple-600 mr-4">
                                    <i class="fas fa-map-marked-alt text-2xl"></i>
                                </div>
                                <h2 class="text-2xl font-bold text-gray-800">Physical Address</h2>
                            </div>

                            <div class="bg-gray-50 p-6 rounded-xl border border-gray-200">
                                <div class="flex flex-col md:flex-row md:items-start">
                                    <div class="md:mr-8 mb-6 md:mb-0">
                                        <div class="p-4 rounded-lg bg-purple-100 text-purple-600 inline-block">
                                            <i class="fas fa-home text-3xl"></i>
                                        </div>
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-lg font-semibold text-gray-800 mb-4">
                                            <?php echo htmlspecialchars($user['physical_address']); ?>
                                        </p>

                                        <div class="flex flex-wrap gap-3">
                                            <a href="https://maps.google.com/?q=<?php echo urlencode($user['physical_address']); ?>"
                                                target="_blank"
                                                class="inline-flex items-center px-4 py-2 bg-purple-600 text-white font-medium rounded-lg hover:bg-purple-700 transition duration-200">
                                                <i class="fas fa-map-marker-alt mr-2"></i>
                                                View on Google Maps
                                            </a>
                                            <a href="https://www.google.com/maps/dir//<?php echo urlencode($user['physical_address']); ?>"
                                                target="_blank"
                                                class="inline-flex items-center px-4 py-2 border border-purple-300 text-purple-700 font-medium rounded-lg hover:bg-purple-50 transition duration-200">
                                                <i class="fas fa-directions mr-2"></i>
                                                Get Directions
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons Section -->
            <div class="mt-8 bg-white rounded-2xl shadow-lg p-8">
                <h2 class="text-2xl font-bold text-gray-800 mb-6">User Actions</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <a href="edit.php?id=<?php echo $user['id']; ?>"
                        class="group bg-gradient-to-r from-blue-50 to-blue-100 p-6 rounded-xl border border-blue-200 hover:from-blue-100 hover:to-blue-200 transition duration-300 card-hover">
                        <div class="flex items-center">
                            <div class="p-3 rounded-lg bg-blue-500 text-white mr-4 group-hover:scale-110 transition-transform duration-300">
                                <i class="fas fa-edit text-xl"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-800 text-lg mb-1">Edit User</h3>
                                <p class="text-gray-600 text-sm">Update this user's information</p>
                            </div>
                        </div>
                    </a>

                    <a href="delete.php?id=<?php echo $user['id']; ?>"
                        onclick="return confirm('Are you sure you want to delete this user? This action cannot be undone.');"
                        class="group bg-gradient-to-r from-red-50 to-red-100 p-6 rounded-xl border border-red-200 hover:from-red-100 hover:to-red-200 transition duration-300 card-hover">
                        <div class="flex items-center">
                            <div class="p-3 rounded-lg bg-red-500 text-white mr-4 group-hover:scale-110 transition-transform duration-300">
                                <i class="fas fa-trash-alt text-xl"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-800 text-lg mb-1">Delete User</h3>
                                <p class="text-gray-600 text-sm">Remove this user from the system</p>
                            </div>
                        </div>
                    </a>

                    <a href="index.php"
                        class="group bg-gradient-to-r from-gray-50 to-gray-100 p-6 rounded-xl border border-gray-200 hover:from-gray-100 hover:to-gray-200 transition duration-300 card-hover">
                        <div class="flex items-center">
                            <div class="p-3 rounded-lg bg-gray-500 text-white mr-4 group-hover:scale-110 transition-transform duration-300">
                                <i class="fas fa-users text-xl"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-800 text-lg mb-1">All Users</h3>
                                <p class="text-gray-600 text-sm">Return to the users list</p>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            <!-- User ID Card -->
            <div class="mt-8 bg-gradient-to-r from-blue-500 to-purple-600 rounded-2xl shadow-xl p-8 text-white">
                <div class="flex flex-col md:flex-row md:items-center justify-between">
                    <div>
                        <h3 class="text-2xl font-bold mb-2">User Identification</h3>
                        <p class="text-white/80">This user is registered with the following unique identifier:</p>
                    </div>
                    <div class="mt-4 md:mt-0">
                        <div class="bg-white/20 backdrop-blur-sm p-4 rounded-xl border border-white/30">
                            <p class="text-sm font-medium text-white/80 mb-1">User ID</p>
                            <p class="text-4xl font-bold">#<?php echo $user['id']; ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php $footer_text = "Viewing User: " . htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?>
        <?php include 'include/footer.php'; ?>
    </div>

    <!-- JavaScript for interactive elements -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Copy email to clipboard
            const emailElement = document.querySelector('a[href^="mailto:"]');
            if (emailElement) {
                emailElement.addEventListener('click', function(e) {
                    const email = this.getAttribute('href').replace('mailto:', '');

                    // Create a toast notification
                    const toast = document.createElement('div');
                    toast.className = 'fixed top-4 right-4 bg-green-500 text-white p-4 rounded-lg shadow-lg z-50 slide-in';
                    toast.innerHTML = `
                        <div class="flex items-center">
                            <i class="fas fa-check-circle mr-2"></i>
                            <span>Email copied to clipboard: ${email}</span>
                        </div>
                    `;
                    document.body.appendChild(toast);

                    // Copy to clipboard
                    navigator.clipboard.writeText(email).catch(err => {
                        console.error('Failed to copy email: ', err);
                    });

                    // Remove toast after 3 seconds
                    setTimeout(() => {
                        toast.classList.add('opacity-0', 'transition-opacity', 'duration-300');
                        setTimeout(() => toast.remove(), 300);
                    }, 3000);
                });
            }

            // Copy phone to clipboard
            const phoneElement = document.querySelector('a[href^="tel:"]');
            if (phoneElement) {
                phoneElement.addEventListener('click', function(e) {
                    const phone = this.getAttribute('href').replace('tel:', '');

                    // Create a toast notification
                    const toast = document.createElement('div');
                    toast.className = 'fixed top-4 right-4 bg-blue-500 text-white p-4 rounded-lg shadow-lg z-50 slide-in';
                    toast.innerHTML = `
                        <div class="flex items-center">
                            <i class="fas fa-check-circle mr-2"></i>
                            <span>Phone number copied to clipboard: ${phone}</span>
                        </div>
                    `;
                    document.body.appendChild(toast);

                    // Copy to clipboard
                    navigator.clipboard.writeText(phone).catch(err => {
                        console.error('Failed to copy phone: ', err);
                    });

                    // Remove toast after 3 seconds
                    setTimeout(() => {
                        toast.classList.add('opacity-0', 'transition-opacity', 'duration-300');
                        setTimeout(() => toast.remove(), 300);
                    }, 3000);
                });
            }

            // Add hover effects to cards
            const cards = document.querySelectorAll('.card-hover');
            cards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.zIndex = '10';
                });

                card.addEventListener('mouseleave', function() {
                    this.style.zIndex = '1';
                });
            });

            // Print user details
            const printButton = document.createElement('button');
            printButton.className = 'fixed bottom-6 right-6 bg-gradient-to-r from-blue-500 to-purple-600 text-white p-4 rounded-full shadow-2xl hover:shadow-3xl transition-all duration-300 z-40';
            printButton.innerHTML = '<i class="fas fa-print text-xl"></i>';
            printButton.title = 'Print User Details';

            printButton.addEventListener('click', function() {
                window.print();
            });

            document.body.appendChild(printButton);
        });
    </script>
</body>

</html>