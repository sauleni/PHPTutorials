<?php
$page_title = "Edit User | User Management System";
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

// Initialize variables
$user = null;
$success_message = "";
$error_message = "";

// Get user from database based on id (using prepared statement for security)
$stmt = $conn->prepare("SELECT id, first_name, last_name, email, phone, physical_address FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
} else {
    $error_message = "User not found";
    $conn->close();
    header("Location: index.php");
    exit();
}

// Update user in database
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and validate input
    $first_name = mysqli_real_escape_string($conn, trim($_POST['first_name']));
    $last_name = mysqli_real_escape_string($conn, trim($_POST['last_name']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $phone = mysqli_real_escape_string($conn, trim($_POST['phone']));
    $physical_address = mysqli_real_escape_string($conn, trim($_POST['physical_address']));

    // Validation
    $errors = [];

    if (empty($first_name)) {
        $errors[] = "First name is required";
    }

    if (empty($last_name)) {
        $errors[] = "Last name is required";
    }

    if (empty($email)) {
        $errors[] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }

    if (empty($phone)) {
        $errors[] = "Phone number is required";
    }

    // If no errors, proceed with update
    if (empty($errors)) {
        // Use prepared statement for update
        $update_stmt = $conn->prepare("UPDATE users SET first_name=?, last_name=?, email=?, phone=?, physical_address=? WHERE id=?");
        $update_stmt->bind_param("sssssi", $first_name, $last_name, $email, $phone, $physical_address, $user_id);

        if ($update_stmt->execute()) {
            $success_message = "User updated successfully";

            // Refresh user data
            $stmt->execute();
            $result = $stmt->get_result();
            $user = $result->fetch_assoc();
        } else {
            $error_message = "Error updating user: " . $conn->error;
        }
        $update_stmt->close();
    } else {
        $error_message = implode("<br>", $errors);
    }
}

$stmt->close();
$conn->close();

include 'include/header.php';
?>

<body class="bg-gradient-to-br from-gray-50 to-blue-50 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <!-- Back Navigation -->
        <div class="mb-6">
            <a href="index.php" class="inline-flex items-center text-blue-600 hover:text-blue-800 font-medium transition duration-200 hover:-translate-x-1">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Users List
            </a>
        </div>

        <!-- Main Content -->
        <div class="max-w-4xl mx-auto fade-in">
            <!-- Header Section -->
            <div class="flex flex-col md:flex-row md:items-center justify-between mb-8">
                <div>
                    <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mb-2">Edit User</h1>
                    <p class="text-gray-600">Update user information for ID: <span class="font-semibold text-blue-600">#<?php echo $user['id']; ?></span></p>
                </div>

                <!-- User Avatar & Quick Actions -->
                <div class="mt-4 md:mt-0 flex items-center space-x-4">
                    <div class="relative">
                        <div class="h-16 w-16 rounded-full bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center text-white font-bold text-xl shadow-lg avatar-pulse">
                            <?php echo strtoupper(substr($user['first_name'], 0, 1) . substr($user['last_name'], 0, 1)); ?>
                        </div>
                        <span class="absolute -bottom-1 -right-1 h-6 w-6 bg-green-500 rounded-full border-2 border-white flex items-center justify-center">
                            <i class="fas fa-pen text-white text-xs"></i>
                        </span>
                    </div>
                    <div>
                        <p class="font-medium text-gray-800"><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></p>
                        <p class="text-sm text-gray-500">Editing Profile</p>
                    </div>
                </div>
            </div>

            <!-- Success/Error Messages -->
            <?php if (!empty($success_message)): ?>
                <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-xl slide-in">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <i class="fas fa-check-circle text-green-500 text-xl"></i>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-green-800 font-medium">Success!</h3>
                            <div class="text-green-700 mt-1"><?php echo $success_message; ?></div>
                            <div class="mt-3">
                                <a href="index.php" class="text-green-700 hover:text-green-900 font-medium text-sm inline-flex items-center">
                                    Return to users list
                                    <i class="fas fa-arrow-right ml-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (!empty($error_message)): ?>
                <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl slide-in">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <i class="fas fa-exclamation-circle text-red-500 text-xl"></i>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-red-800 font-medium">Please fix the following errors:</h3>
                            <div class="text-red-700 mt-1"><?php echo $error_message; ?></div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Form Card -->
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                <div class="p-1 bg-gradient-to-r from-blue-500 via-purple-500 to-pink-500"></div>

                <form method="post" action="" class="p-8">
                    <div class="space-y-8">
                        <!-- Personal Information Section -->
                        <div>
                            <h2 class="text-xl font-bold text-gray-800 mb-6 pb-3 border-b border-gray-200 flex items-center">
                                <i class="fas fa-id-card text-blue-500 mr-3"></i>
                                Personal Information
                            </h2>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- First Name -->
                                <div>
                                    <label for="first_name" class="block text-sm font-medium text-gray-700 mb-2">
                                        <span class="flex items-center">
                                            First Name
                                            <span class="text-red-500 ml-1">*</span>
                                        </span>
                                    </label>
                                    <div class="relative">
                                        <input type="text"
                                            id="first_name"
                                            name="first_name"
                                            value="<?php echo htmlspecialchars($user['first_name']); ?>"
                                            required
                                            class="w-full px-4 py-3 pl-11 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                            placeholder="Enter first name">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <i class="fas fa-user text-gray-400"></i>
                                        </div>
                                    </div>
                                </div>

                                <!-- Last Name -->
                                <div>
                                    <label for="last_name" class="block text-sm font-medium text-gray-700 mb-2">
                                        <span class="flex items-center">
                                            Last Name
                                            <span class="text-red-500 ml-1">*</span>
                                        </span>
                                    </label>
                                    <div class="relative">
                                        <input type="text"
                                            id="last_name"
                                            name="last_name"
                                            value="<?php echo htmlspecialchars($user['last_name']); ?>"
                                            required
                                            class="w-full px-4 py-3 pl-11 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                            placeholder="Enter last name">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <i class="fas fa-user text-gray-400"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Contact Information Section -->
                        <div>
                            <h2 class="text-xl font-bold text-gray-800 mb-6 pb-3 border-b border-gray-200 flex items-center">
                                <i class="fas fa-address-book text-purple-500 mr-3"></i>
                                Contact Information
                            </h2>

                            <!-- Email -->
                            <div class="mb-6">
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                                    <span class="flex items-center">
                                        Email Address
                                        <span class="text-red-500 ml-1">*</span>
                                    </span>
                                </label>
                                <div class="relative">
                                    <input type="email"
                                        id="email"
                                        name="email"
                                        value="<?php echo htmlspecialchars($user['email']); ?>"
                                        required
                                        class="w-full px-4 py-3 pl-11 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                        placeholder="user@example.com">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-envelope text-gray-400"></i>
                                    </div>
                                </div>
                            </div>

                            <!-- Phone -->
                            <div class="mb-6">
                                <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
                                    <span class="flex items-center">
                                        Phone Number
                                        <span class="text-red-500 ml-1">*</span>
                                    </span>
                                </label>
                                <div class="relative">
                                    <input type="text"
                                        id="phone"
                                        name="phone"
                                        value="<?php echo htmlspecialchars($user['phone']); ?>"
                                        required
                                        class="w-full px-4 py-3 pl-11 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                        placeholder="+1 (555) 123-4567">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-phone text-gray-400"></i>
                                    </div>
                                </div>
                            </div>

                            <!-- Physical Address -->
                            <div>
                                <label for="physical_address" class="block text-sm font-medium text-gray-700 mb-2">
                                    <span class="flex items-center">
                                        <i class="fas fa-home mr-2"></i>
                                        Physical Address
                                    </span>
                                </label>
                                <div class="relative">
                                    <textarea id="physical_address"
                                        name="physical_address"
                                        rows="3"
                                        class="w-full px-4 py-3 pl-11 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                        placeholder="123 Main St, City, State, ZIP Code"><?php echo htmlspecialchars($user['physical_address']); ?></textarea>
                                    <div class="absolute top-3 left-0 pl-3 flex items-start pointer-events-none">
                                        <i class="fas fa-map-marker-alt text-gray-400"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="pt-8 border-t border-gray-200">
                            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center space-y-4 sm:space-y-0">
                                <div class="flex space-x-3">
                                    <a href="index.php" class="inline-flex items-center px-5 py-3 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition duration-200">
                                        <i class="fas fa-times mr-2"></i>
                                        Cancel
                                    </a>
                                    <a href="delete.php?id=<?php echo $user['id']; ?>"
                                        class="inline-flex items-center px-5 py-3 border border-red-300 text-red-700 font-medium rounded-lg hover:bg-red-50 transition duration-200"
                                        onclick="return confirm('Are you sure you want to delete this user? This action cannot be undone.');">
                                        <i class="fas fa-trash-alt mr-2"></i>
                                        Delete User
                                    </a>
                                </div>

                                <div class="flex space-x-3">
                                    <button type="reset" class="px-6 py-3 border border-amber-300 text-amber-700 font-medium rounded-lg hover:bg-amber-50 transition duration-200 flex items-center">
                                        <i class="fas fa-undo mr-2"></i>
                                        Reset Changes
                                    </button>

                                    <button type="submit"
                                        class="px-8 py-3 bg-gradient-to-r from-green-500 to-green-600 text-white font-medium rounded-lg hover:from-green-600 hover:to-green-700 shadow-md hover:shadow-lg transition-all duration-200 flex items-center transform hover:-translate-y-0.5">
                                        <i class="fas fa-save mr-2"></i>
                                        Save Changes
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <!-- User Info Card -->
            <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white rounded-xl shadow-md p-6 border border-blue-100">
                    <div class="flex items-center">
                        <div class="p-3 rounded-lg bg-blue-100 text-blue-600 mr-4">
                            <i class="fas fa-info-circle text-xl"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-800">User Information</h3>
                            <p class="text-sm text-gray-500">ID: #<?php echo $user['id']; ?></p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-md p-6 border border-purple-100">
                    <div class="flex items-center">
                        <div class="p-3 rounded-lg bg-purple-100 text-purple-600 mr-4">
                            <i class="fas fa-history text-xl"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-800">Last Updated</h3>
                            <p class="text-sm text-gray-500">Just now</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-md p-6 border border-green-100">
                    <div class="flex items-center">
                        <div class="p-3 rounded-lg bg-green-100 text-green-600 mr-4">
                            <i class="fas fa-shield-alt text-xl"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-800">Data Security</h3>
                            <p class="text-sm text-gray-500">Your changes are secure</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php
        $footer_text = "Editing User #" . $user['id'];
        ?>
        <?php include 'include/footer.php'; ?>
    </div>

    <!-- JavaScript for form enhancements -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Add character counters for text inputs
            const firstNameInput = document.getElementById('first_name');
            const lastNameInput = document.getElementById('last_name');

            function updateCharacterCount(input, maxLength = 50) {
                const currentLength = input.value.length;
                let counter = input.parentNode.querySelector('.char-counter');

                if (!counter) {
                    counter = document.createElement('div');
                    counter.className = 'char-counter text-xs text-gray-500 mt-1 text-right';
                    input.parentNode.appendChild(counter);
                }

                counter.textContent = `${currentLength}/${maxLength} characters`;

                if (currentLength > maxLength * 0.8) {
                    counter.classList.add('text-amber-500');
                    counter.classList.remove('text-gray-500');
                } else {
                    counter.classList.remove('text-amber-500');
                    counter.classList.add('text-gray-500');
                }
            }

            if (firstNameInput) {
                firstNameInput.addEventListener('input', function() {
                    updateCharacterCount(this);
                });
                updateCharacterCount(firstNameInput);
            }

            if (lastNameInput) {
                lastNameInput.addEventListener('input', function() {
                    updateCharacterCount(this);
                });
                updateCharacterCount(lastNameInput);
            }

            // Form validation
            const form = document.querySelector('form');
            form.addEventListener('submit', function(e) {
                let isValid = true;
                const requiredFields = form.querySelectorAll('[required]');

                requiredFields.forEach(field => {
                    if (!field.value.trim()) {
                        isValid = false;
                        field.classList.add('border-red-500', 'bg-red-50');

                        // Add shake animation
                        field.classList.add('animate-shake');
                        setTimeout(() => {
                            field.classList.remove('animate-shake');
                        }, 500);

                        // Add error message if not already present
                        if (!field.nextElementSibling || !field.nextElementSibling.classList.contains('error-message')) {
                            const errorMsg = document.createElement('p');
                            errorMsg.className = 'error-message text-red-500 text-xs mt-1';
                            errorMsg.textContent = 'This field is required';
                            field.parentNode.appendChild(errorMsg);
                        }
                    } else {
                        field.classList.remove('border-red-500', 'bg-red-50');

                        // Remove error message if present
                        const errorMsg = field.parentNode.querySelector('.error-message');
                        if (errorMsg) {
                            errorMsg.remove();
                        }
                    }
                });

                // Email validation
                const emailField = document.getElementById('email');
                if (emailField && emailField.value.trim()) {
                    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    if (!emailRegex.test(emailField.value)) {
                        isValid = false;
                        emailField.classList.add('border-red-500', 'bg-red-50');

                        let errorMsg = emailField.parentNode.querySelector('.error-message');
                        if (!errorMsg) {
                            errorMsg = document.createElement('p');
                            errorMsg.className = 'error-message text-red-500 text-xs mt-1';
                            emailField.parentNode.appendChild(errorMsg);
                        }
                        errorMsg.textContent = 'Please enter a valid email address';
                    }
                }

                if (!isValid) {
                    e.preventDefault();

                    // Show notification
                    const notification = document.createElement('div');
                    notification.className = 'fixed top-4 right-4 bg-red-500 text-white p-4 rounded-lg shadow-lg z-50 slide-in';
                    notification.innerHTML = `
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            <span>Please fix the errors in the form</span>
                        </div>
                    `;
                    document.body.appendChild(notification);

                    // Scroll to first error
                    const firstError = form.querySelector('.border-red-500');
                    if (firstError) {
                        firstError.scrollIntoView({
                            behavior: 'smooth',
                            block: 'center'
                        });
                    }

                    // Remove notification after 3 seconds
                    setTimeout(() => {
                        notification.classList.add('opacity-0', 'transition-opacity', 'duration-300');
                        setTimeout(() => notification.remove(), 300);
                    }, 3000);
                } else {
                    // Show saving indicator
                    const submitBtn = form.querySelector('button[type="submit"]');
                    const originalText = submitBtn.innerHTML;
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Saving...';
                    submitBtn.disabled = true;
                }
            });

            // Reset button functionality
            const resetBtn = form.querySelector('button[type="reset"]');
            resetBtn.addEventListener('click', function() {
                if (confirm('Are you sure you want to reset all changes? This will revert to the original values.')) {
                    // Clear all error states
                    const errorFields = form.querySelectorAll('.border-red-500, .bg-red-50');
                    errorFields.forEach(field => {
                        field.classList.remove('border-red-500', 'bg-red-50');
                    });

                    const errorMessages = form.querySelectorAll('.error-message');
                    errorMessages.forEach(msg => msg.remove());
                }
            });
        });
    </script>
</body>

</html>