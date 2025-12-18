<?php
$page_title = "Delete User | User Management System";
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

// Get user from database using prepared statement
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

$deleted = false;
$error_message = "";

// Delete user from database
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Verify CSRF token if implemented
    // Additional confirmation - check for confirmation field
    if (isset($_POST['confirmation']) && $_POST['confirmation'] === 'DELETE') {
        $delete_stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $delete_stmt->bind_param("i", $user_id);

        if ($delete_stmt->execute()) {
            $deleted = true;
        } else {
            $error_message = "Error deleting user: " . $conn->error;
        }
        $delete_stmt->close();
    } else {
        $error_message = "Deletion not confirmed. Please type 'DELETE' to confirm.";
    }
}

$stmt->close();
$conn->close();

// Generate initials for avatar
$initials = strtoupper(substr($user['first_name'], 0, 1) . substr($user['last_name'], 0, 1));

include 'include/header.php';
?>

<body class="bg-gradient-to-br from-gray-50 to-red-50 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <!-- Back Navigation -->
        <div class="mb-6 slide-in">
            <a href="index.php" class="inline-flex items-center text-gray-600 hover:text-gray-800 font-medium transition duration-200 hover:-translate-x-1">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Users List
            </a>
        </div>

        <!-- Main Content -->
        <div class="max-w-4xl mx-auto fade-in">
            <?php if ($deleted): ?>
                <!-- Success Deletion Message -->
                <div class="text-center py-16">
                    <div class="mb-8">
                        <div class="inline-flex items-center justify-center h-32 w-32 rounded-full bg-gradient-to-r from-green-100 to-green-200 mb-6">
                            <i class="fas fa-check-circle text-green-600 text-5xl"></i>
                        </div>
                        <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">User Deleted Successfully</h1>
                        <p class="text-gray-600 text-lg mb-8 max-w-md mx-auto">
                            The user <span class="font-semibold text-gray-800"><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></span> has been permanently removed from the system.
                        </p>
                    </div>

                    <div class="bg-white rounded-2xl shadow-lg p-8 max-w-md mx-auto mb-8">
                        <div class="flex items-center justify-center mb-6">
                            <div class="h-20 w-20 rounded-full bg-gradient-to-r from-gray-300 to-gray-400 flex items-center justify-center text-white font-bold text-2xl opacity-50">
                                <?php echo $initials; ?>
                            </div>
                            <div class="absolute">
                                <i class="fas fa-ban text-red-500 text-4xl"></i>
                            </div>
                        </div>
                        <p class="text-gray-500 text-sm mb-2">User ID: #<?php echo $user['id']; ?></p>
                        <p class="text-gray-500 text-sm">Deleted on <?php echo date('F j, Y, g:i a'); ?></p>
                    </div>

                    <div class="space-y-4">
                        <a href="index.php"
                            class="inline-flex items-center justify-center px-8 py-3 bg-gradient-to-r from-blue-500 to-blue-600 text-white font-medium rounded-lg hover:from-blue-600 hover:to-blue-700 shadow-md hover:shadow-lg transition-all duration-200">
                            <i class="fas fa-users mr-2"></i>
                            Return to Users List
                        </a>
                        <div class="text-sm text-gray-500 mt-4">
                            <p>This action cannot be undone. The user data has been permanently deleted.</p>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <!-- Warning Header -->
                <div class="text-center mb-10">
                    <div class="inline-flex items-center justify-center h-24 w-24 rounded-full bg-gradient-to-r from-red-100 to-red-200 mb-6 pulse">
                        <i class="fas fa-exclamation-triangle text-red-600 text-4xl"></i>
                    </div>
                    <h1 class="text-3xl md:text-4xl font-bold text-red-700 mb-3">Delete User</h1>
                    <p class="text-gray-600 text-lg">Permanently remove a user from the system</p>
                </div>

                <?php if (!empty($error_message)): ?>
                    <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl slide-in shake">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-exclamation-circle text-red-500 text-xl"></i>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-red-800 font-medium">Error</h3>
                                <div class="text-red-700 mt-1"><?php echo $error_message; ?></div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Warning Alert -->
                <div class="bg-gradient-to-r from-red-50 to-amber-50 border border-red-200 rounded-2xl shadow-lg mb-8 p-6">
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <i class="fas fa-skull-crossbones text-red-500 text-2xl mt-1"></i>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-red-800 font-bold text-lg mb-2">⚠️ Critical Warning: Irreversible Action</h3>
                            <ul class="text-red-700 space-y-2">
                                <li class="flex items-start">
                                    <i class="fas fa-times-circle text-red-500 mr-2 mt-1"></i>
                                    <span>This action <strong>cannot be undone</strong> or recovered</span>
                                </li>
                                <li class="flex items-start">
                                    <i class="fas fa-database text-red-500 mr-2 mt-1"></i>
                                    <span>All user data will be <strong>permanently deleted</strong> from the database</span>
                                </li>
                                <li class="flex items-start">
                                    <i class="fas fa-history text-red-500 mr-2 mt-1"></i>
                                    <span>No backup or archive will be created automatically</span>
                                </li>
                                <li class="flex items-start">
                                    <i class="fas fa-exclamation-triangle text-red-500 mr-2 mt-1"></i>
                                    <span>Consider deactivating or archiving instead of deleting</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- User Details Card -->
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden mb-8">
                    <div class="p-1 bg-gradient-to-r from-red-500 to-red-600"></div>

                    <div class="p-8">
                        <!-- User Header -->
                        <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 pb-6 border-b border-gray-200">
                            <div class="flex items-center mb-6 md:mb-0">
                                <div class="relative">
                                    <div class="h-20 w-20 rounded-full bg-gradient-to-r from-red-300 to-red-400 flex items-center justify-center text-white font-bold text-2xl">
                                        <?php echo $initials; ?>
                                    </div>
                                    <div class="absolute -bottom-1 -right-1 h-8 w-8 bg-red-600 rounded-full border-2 border-white flex items-center justify-center">
                                        <i class="fas fa-trash-alt text-white text-xs"></i>
                                    </div>
                                </div>
                                <div class="ml-6">
                                    <h2 class="text-2xl font-bold text-gray-800"><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></h2>
                                    <p class="text-gray-600">User ID: #<?php echo $user['id']; ?></p>
                                </div>
                            </div>
                            <div class="bg-red-50 px-4 py-2 rounded-lg border border-red-200">
                                <p class="text-red-700 font-medium">To Be Deleted</p>
                            </div>
                        </div>

                        <!-- User Details -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Personal Information -->
                            <div>
                                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                                    <i class="fas fa-user text-red-500 mr-2"></i>
                                    Personal Information
                                </h3>
                                <div class="space-y-4">
                                    <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                                        <p class="text-sm font-medium text-gray-500 mb-1">First Name</p>
                                        <p class="text-gray-800 font-medium"><?php echo htmlspecialchars($user['first_name']); ?></p>
                                    </div>
                                    <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                                        <p class="text-sm font-medium text-gray-500 mb-1">Last Name</p>
                                        <p class="text-gray-800 font-medium"><?php echo htmlspecialchars($user['last_name']); ?></p>
                                    </div>
                                </div>
                            </div>

                            <!-- Contact Information -->
                            <div>
                                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                                    <i class="fas fa-address-book text-red-500 mr-2"></i>
                                    Contact Information
                                </h3>
                                <div class="space-y-4">
                                    <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                                        <p class="text-sm font-medium text-gray-500 mb-1">Email Address</p>
                                        <p class="text-gray-800 font-medium break-all"><?php echo htmlspecialchars($user['email']); ?></p>
                                    </div>
                                    <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                                        <p class="text-sm font-medium text-gray-500 mb-1">Phone Number</p>
                                        <p class="text-gray-800 font-medium"><?php echo htmlspecialchars($user['phone']); ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Address Section -->
                        <div class="mt-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                                <i class="fas fa-map-marker-alt text-red-500 mr-2"></i>
                                Physical Address
                            </h3>
                            <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                                <p class="text-gray-800"><?php echo htmlspecialchars($user['physical_address']); ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Confirmation Form -->
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden mb-8">
                    <div class="p-1 bg-gradient-to-r from-amber-500 to-red-600"></div>

                    <div class="p-8">
                        <h2 class="text-2xl font-bold text-gray-800 mb-6">Confirm Deletion</h2>

                        <form method="post" action="" id="deleteForm">
                            <!-- Type Confirmation -->
                            <div class="mb-8">
                                <label for="confirmation" class="block text-lg font-medium text-gray-800 mb-3">
                                    To confirm deletion, type <span class="font-bold text-red-600">DELETE</span> in the box below:
                                </label>
                                <div class="relative">
                                    <input type="text"
                                        id="confirmation"
                                        name="confirmation"
                                        required
                                        class="w-full px-4 py-4 pl-12 border-2 border-gray-300 rounded-lg text-lg font-medium focus:ring-2 focus:ring-red-500 focus:border-red-500 transition duration-200"
                                        placeholder="Type DELETE here"
                                        autocomplete="off">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <i class="fas fa-keyboard text-gray-400 text-xl"></i>
                                    </div>
                                </div>
                                <p class="mt-2 text-sm text-gray-500">This extra step helps prevent accidental deletions.</p>
                            </div>

                            <!-- Final Warning -->
                            <div class="bg-red-50 border border-red-200 rounded-xl p-6 mb-8">
                                <div class="flex items-start">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-radiation-alt text-red-500 text-xl mt-1"></i>
                                    </div>
                                    <div class="ml-3">
                                        <h4 class="text-red-800 font-bold mb-1">Final Warning</h4>
                                        <p class="text-red-700">
                                            By clicking "Delete Permanently", you acknowledge that:
                                        </p>
                                        <ol class="text-red-700 mt-2 ml-4 list-decimal space-y-1">
                                            <li>This action is irreversible</li>
                                            <li>All associated data will be lost</li>
                                            <li>You have verified this is the correct user</li>
                                            <li>You have proper authorization for this action</li>
                                        </ol>
                                    </div>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center space-y-4 sm:space-y-0 pt-6 border-t border-gray-200">
                                <div>
                                    <a href="index.php"
                                        class="inline-flex items-center px-6 py-3 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition duration-200">
                                        <i class="fas fa-times mr-2"></i>
                                        Cancel and Go Back
                                    </a>
                                </div>

                                <div class="flex space-x-4">
                                    <a href="edit.php?id=<?php echo $user['id']; ?>"
                                        class="inline-flex items-center px-6 py-3 border border-blue-300 text-blue-700 font-medium rounded-lg hover:bg-blue-50 transition duration-200">
                                        <i class="fas fa-edit mr-2"></i>
                                        Edit Instead
                                    </a>

                                    <button type="submit"
                                        id="deleteButton"
                                        class="inline-flex items-center px-8 py-3 bg-gradient-to-r from-red-600 to-red-700 text-white font-medium rounded-lg hover:from-red-700 hover:to-red-800 shadow-md hover:shadow-lg transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed"
                                        disabled>
                                        <i class="fas fa-trash-alt mr-2"></i>
                                        Delete Permanently
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Alternatives Section -->
                <div class="bg-gradient-to-r from-blue-50 to-blue-100 border border-blue-200 rounded-2xl p-8">
                    <h3 class="text-xl font-bold text-blue-800 mb-4 flex items-center">
                        <i class="fas fa-lightbulb text-blue-600 mr-2"></i>
                        Consider Alternatives Before Deleting
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="bg-white p-5 rounded-xl border border-blue-100">
                            <div class="flex items-center mb-3">
                                <div class="p-2 rounded-lg bg-blue-100 text-blue-600 mr-3">
                                    <i class="fas fa-user-slash"></i>
                                </div>
                                <h4 class="font-semibold text-gray-800">Deactivate User</h4>
                            </div>
                            <p class="text-gray-600 text-sm">Disable the account without deleting data. Can be reactivated later.</p>
                        </div>

                        <div class="bg-white p-5 rounded-xl border border-blue-100">
                            <div class="flex items-center mb-3">
                                <div class="p-2 rounded-lg bg-blue-100 text-blue-600 mr-3">
                                    <i class="fas fa-archive"></i>
                                </div>
                                <h4 class="font-semibold text-gray-800">Archive User</h4>
                            </div>
                            <p class="text-gray-600 text-sm">Move to archives for compliance. Data is preserved but hidden.</p>
                        </div>

                        <div class="bg-white p-5 rounded-xl border border-blue-100">
                            <div class="flex items-center mb-3">
                                <div class="p-2 rounded-lg bg-blue-100 text-blue-600 mr-3">
                                    <i class="fas fa-download"></i>
                                </div>
                                <h4 class="font-semibold text-gray-800">Export Data First</h4>
                            </div>
                            <p class="text-gray-600 text-sm">Download user data before deletion for record keeping.</p>
                        </div>
                    </div>
                    <div class="mt-6 text-center">
                        <a href="edit.php?id=<?php echo $user['id']; ?>"
                            class="inline-flex items-center text-blue-700 hover:text-blue-900 font-medium">
                            <i class="fas fa-arrow-right mr-1"></i>
                            Go to Edit Page to Explore Alternatives
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <?php $footer_text = $deleted ? 'User Deleted' : 'Delete User: ' . htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?>
        <?php include 'include/footer.php'; ?>
    </div>

    <!-- JavaScript for enhanced security and UX -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const deleteForm = document.getElementById('deleteForm');
            const confirmationInput = document.getElementById('confirmation');
            const deleteButton = document.getElementById('deleteButton');
            const originalButtonText = deleteButton ? deleteButton.innerHTML : '';

            // Enable/disable delete button based on confirmation text
            if (confirmationInput && deleteButton) {
                confirmationInput.addEventListener('input', function() {
                    if (this.value.trim().toUpperCase() === 'DELETE') {
                        deleteButton.disabled = false;
                        confirmationInput.classList.remove('border-gray-300');
                        confirmationInput.classList.add('border-red-500', 'bg-red-50');
                    } else {
                        deleteButton.disabled = true;
                        confirmationInput.classList.remove('border-red-500', 'bg-red-50');
                        confirmationInput.classList.add('border-gray-300');
                    }
                });

                // Focus on confirmation input
                confirmationInput.focus();
            }

            // Form submission with extra confirmation
            if (deleteForm) {
                deleteForm.addEventListener('submit', function(e) {
                    const confirmation = confirmationInput.value.trim().toUpperCase();

                    if (confirmation !== 'DELETE') {
                        e.preventDefault();
                        alert('Please type "DELETE" exactly to confirm deletion.');
                        confirmationInput.focus();
                        return;
                    }

                    // Additional confirmation dialog
                    const userFullName = "<?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?>";
                    const confirmed = confirm(`FINAL CONFIRMATION:\n\nAre you absolutely sure you want to PERMANENTLY DELETE user "${userFullName}"?\n\nThis action CANNOT be undone.`);

                    if (!confirmed) {
                        e.preventDefault();
                        return;
                    }

                    // Change button to loading state
                    if (deleteButton) {
                        deleteButton.disabled = true;
                        deleteButton.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Deleting...';
                    }

                    // Add a small delay to show loading state
                    setTimeout(() => {
                        // Form will submit normally
                    }, 100);
                });
            }

            // Add warning for leaving page
            window.addEventListener('beforeunload', function(e) {
                if (confirmationInput && confirmationInput.value.trim() !== '') {
                    e.preventDefault();
                    e.returnValue = 'You have unsaved changes. Are you sure you want to leave?';
                    return e.returnValue;
                }
            });

            // Add keyboard shortcuts
            document.addEventListener('keydown', function(e) {
                // Escape key to cancel
                if (e.key === 'Escape') {
                    window.location.href = 'index.php';
                }

                // Ctrl+Enter to submit if confirmed
                if (e.ctrlKey && e.key === 'Enter' && deleteButton && !deleteButton.disabled) {
                    deleteForm.submit();
                }
            });

            // Add visual feedback for dangerous action
            const inputs = document.querySelectorAll('input');
            inputs.forEach(input => {
                input.addEventListener('focus', function() {
                    if (this.id === 'confirmation') {
                        document.body.classList.add('bg-gradient-to-br', 'from-red-50', 'to-red-100');
                    }
                });

                input.addEventListener('blur', function() {
                    if (this.id === 'confirmation') {
                        document.body.classList.remove('bg-gradient-to-br', 'from-red-50', 'to-red-100');
                        document.body.classList.add('bg-gradient-to-br', 'from-gray-50', 'to-red-50');
                    }
                });
            });

            // Countdown timer for extra safety
            if (deleteButton && !deleteButton.disabled) {
                let countdown = 5;
                const countdownInterval = setInterval(() => {
                    if (countdown > 0) {
                        deleteButton.innerHTML = `<i class="fas fa-trash-alt mr-2"></i>Delete Permanently (${countdown})`;
                        countdown--;
                    } else {
                        clearInterval(countdownInterval);
                        deleteButton.innerHTML = originalButtonText;
                    }
                }, 1000);
            }
        });
    </script>
</body>

</html>