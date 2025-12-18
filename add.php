<?php
$page_title = "Add New User | User Management System";

// Database configuration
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
$first_name = $last_name = $email = $phone = $physical_address = "";
$success_message = $error_message = "";

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and validate input (important for security!)
    $first_name = mysqli_real_escape_string($conn, trim($_POST['first_name']));
    $last_name = mysqli_real_escape_string($conn, trim($_POST['last_name']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $phone = mysqli_real_escape_string($conn, trim($_POST['phone_number']));
    $physical_address = mysqli_real_escape_string($conn, trim($_POST['physical_address']));

    // Basic validation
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

    // If no errors, proceed with database insertion
    if (empty($errors)) {
        $sql = "INSERT INTO users (first_name, last_name, email, phone, physical_address) 
                VALUES ('$first_name', '$last_name', '$email', '$phone', '$physical_address')";

        if ($conn->query($sql) === TRUE) {
            $success_message = "User added successfully!";
            // Clear form fields after successful submission
            $first_name = $last_name = $email = $phone = $physical_address = "";
        } else {
            $error_message = "Error: " . $sql . "<br>" . $conn->error;
        }
    } else {
        $error_message = implode("<br>", $errors);
    }
}

$conn->close();
include 'include/header.php';
?>

<body class="bg-gradient-to-br from-blue-50 to-gray-100 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <!-- Back Navigation -->
        <div class="mb-6">
            <a href="index.php" class="inline-flex items-center text-blue-600 hover:text-blue-800 font-medium transition duration-200">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Users List
            </a>
        </div>

        <!-- Main Content Card -->
        <div class="max-w-3xl mx-auto fade-in">
            <!-- Header -->
            <div class="text-center mb-8">
                <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mb-3">Add New User</h1>
                <p class="text-gray-600">Fill in the details below to add a new user to the system</p>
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
                                    View all users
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
                <div class="p-1 bg-gradient-to-r from-blue-500 to-purple-600"></div>

                <form method="post" action="" class="p-8">
                    <div class="space-y-6">
                        <!-- Name Row -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- First Name -->
                            <div>
                                <label for="first_name" class="block text-sm font-medium text-gray-700 mb-2">
                                    <span class="flex items-center">
                                        <i class="fas fa-user text-blue-500 mr-2"></i>
                                        First Name
                                        <span class="text-red-500 ml-1">*</span>
                                    </span>
                                </label>
                                <div class="relative">
                                    <input type="text"
                                        id="first_name"
                                        name="first_name"
                                        value="<?php echo htmlspecialchars($first_name); ?>"
                                        required
                                        class="w-full px-4 py-3 pl-11 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 focus-ring transition duration-200"
                                        placeholder="Enter first name">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-id-card text-gray-400"></i>
                                    </div>
                                </div>
                                <p class="mt-1 text-xs text-gray-500">Required field</p>
                            </div>

                            <!-- Last Name -->
                            <div>
                                <label for="last_name" class="block text-sm font-medium text-gray-700 mb-2">
                                    <span class="flex items-center">
                                        <i class="fas fa-user text-blue-500 mr-2"></i>
                                        Last Name
                                        <span class="text-red-500 ml-1">*</span>
                                    </span>
                                </label>
                                <div class="relative">
                                    <input type="text"
                                        id="last_name"
                                        name="last_name"
                                        value="<?php echo htmlspecialchars($last_name); ?>"
                                        required
                                        class="w-full px-4 py-3 pl-11 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 focus-ring transition duration-200"
                                        placeholder="Enter last name">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-id-card text-gray-400"></i>
                                    </div>
                                </div>
                                <p class="mt-1 text-xs text-gray-500">Required field</p>
                            </div>
                        </div>

                        <!-- Email -->
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                                <span class="flex items-center">
                                    <i class="fas fa-envelope text-blue-500 mr-2"></i>
                                    Email Address
                                    <span class="text-red-500 ml-1">*</span>
                                </span>
                            </label>
                            <div class="relative">
                                <input type="email"
                                    id="email"
                                    name="email"
                                    value="<?php echo htmlspecialchars($email); ?>"
                                    required
                                    class="w-full px-4 py-3 pl-11 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 focus-ring transition duration-200"
                                    placeholder="user@example.com">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-at text-gray-400"></i>
                                </div>
                            </div>
                            <p class="mt-1 text-xs text-gray-500">We'll never share your email with anyone else</p>
                        </div>

                        <!-- Phone Number -->
                        <div>
                            <label for="phone_number" class="block text-sm font-medium text-gray-700 mb-2">
                                <span class="flex items-center">
                                    <i class="fas fa-phone text-blue-500 mr-2"></i>
                                    Phone Number
                                    <span class="text-red-500 ml-1">*</span>
                                </span>
                            </label>
                            <div class="relative">
                                <input type="text"
                                    id="phone_number"
                                    name="phone_number"
                                    value="<?php echo htmlspecialchars($phone); ?>"
                                    required
                                    class="w-full px-4 py-3 pl-11 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 focus-ring transition duration-200"
                                    placeholder="+1 (555) 123-4567">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-mobile-alt text-gray-400"></i>
                                </div>
                            </div>
                            <p class="mt-1 text-xs text-gray-500">Include country code if applicable</p>
                        </div>

                        <!-- Physical Address -->
                        <div>
                            <label for="physical_address" class="block text-sm font-medium text-gray-700 mb-2">
                                <span class="flex items-center">
                                    <i class="fas fa-home text-blue-500 mr-2"></i>
                                    Physical Address
                                </span>
                            </label>
                            <div class="relative">
                                <textarea id="physical_address"
                                    name="physical_address"
                                    rows="3"
                                    class="w-full px-4 py-3 pl-11 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 focus-ring transition duration-200"
                                    placeholder="123 Main St, City, State, ZIP Code"><?php echo htmlspecialchars($physical_address); ?></textarea>
                                <div class="absolute top-3 left-0 pl-3 flex items-start pointer-events-none">
                                    <i class="fas fa-map-marker-alt text-gray-400"></i>
                                </div>
                            </div>
                            <p class="mt-1 text-xs text-gray-500">Full street address including city and state</p>
                        </div>

                        <!-- Form Actions -->
                        <div class="pt-6 border-t border-gray-200">
                            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center space-y-4 sm:space-y-0">
                                <div>
                                    <a href="index.php" class="inline-flex items-center text-gray-600 hover:text-gray-800 font-medium transition duration-200">
                                        <i class="fas fa-times mr-2"></i>
                                        Cancel
                                    </a>
                                </div>

                                <div class="flex space-x-3">
                                    <button type="reset" class="px-6 py-3 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition duration-200 flex items-center">
                                        <i class="fas fa-redo mr-2"></i>
                                        Reset Form
                                    </button>

                                    <button type="submit"
                                        class="px-8 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-medium rounded-lg hover:from-blue-700 hover:to-blue-800 shadow-md hover:shadow-lg transition-all duration-200 flex items-center transform hover:-translate-y-0.5">
                                        <i class="fas fa-user-plus mr-2"></i>
                                        Add New User
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Form Tips -->
            <div class="mt-8 bg-blue-50 border border-blue-100 rounded-xl p-6">
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <i class="fas fa-lightbulb text-blue-500 text-xl mt-1"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-blue-800 font-medium text-lg mb-2">Tips for adding users:</h3>
                        <ul class="text-blue-700 space-y-1">
                            <li class="flex items-start">
                                <i class="fas fa-check text-blue-500 mr-2 mt-1 text-xs"></i>
                                <span>Ensure all required fields (marked with *) are filled</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check text-blue-500 mr-2 mt-1 text-xs"></i>
                                <span>Use valid email format (e.g., user@example.com)</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check text-blue-500 mr-2 mt-1 text-xs"></i>
                                <span>Include country code in phone numbers for international users</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check text-blue-500 mr-2 mt-1 text-xs"></i>
                                <span>You can edit user details later if needed</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <?php $footer_text = "Add New User"; ?>
        <?php include 'include/footer.php'; ?>
    </div>

    <!-- JavaScript for form enhancements -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Add focus effects to form inputs
            const inputs = document.querySelectorAll('input, textarea');
            inputs.forEach(input => {
                input.addEventListener('focus', function() {
                    this.parentElement.classList.add('ring-2', 'ring-blue-300');
                });

                input.addEventListener('blur', function() {
                    this.parentElement.classList.remove('ring-2', 'ring-blue-300');
                });
            });

            // Form validation feedback
            const form = document.querySelector('form');
            form.addEventListener('submit', function(e) {
                let isValid = true;
                const requiredFields = form.querySelectorAll('[required]');

                requiredFields.forEach(field => {
                    if (!field.value.trim()) {
                        isValid = false;
                        field.classList.add('border-red-500', 'bg-red-50');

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

                if (!isValid) {
                    e.preventDefault();

                    // Show a notification
                    const notification = document.createElement('div');
                    notification.className = 'fixed top-4 right-4 bg-red-500 text-white p-4 rounded-lg shadow-lg z-50 slide-in';
                    notification.innerHTML = `
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            <span>Please fill in all required fields</span>
                        </div>
                    `;
                    document.body.appendChild(notification);

                    // Remove notification after 3 seconds
                    setTimeout(() => {
                        notification.classList.add('opacity-0', 'transition-opacity', 'duration-300');
                        setTimeout(() => notification.remove(), 300);
                    }, 3000);
                }
            });

            // Clear validation styles on input
            inputs.forEach(input => {
                input.addEventListener('input', function() {
                    this.classList.remove('border-red-500', 'bg-red-50');
                    const errorMsg = this.parentNode.querySelector('.error-message');
                    if (errorMsg) {
                        errorMsg.remove();
                    }
                });
            });
        });
    </script>
</body>

</html>