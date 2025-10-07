<?php
// Enable error reporting for debugging (remove in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if form was submitted using POST method
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.html");
    exit();
}

// Initialize variables for sanitized data
$firstname = $lastname = $email = $phone = $password = $confirm_password = "";
$errors = [];

// Function to sanitize input data
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Function to validate email
function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Function to validate password strength
function validate_password($password) {
    // At least 8 characters, 1 uppercase, 1 lowercase, 1 number
    return preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)[a-zA-Z\d@$!%*?&]{8,}$/', $password);
}

// Sanitize and validate input data
if (isset($_POST["firstname"])) {
    $firstname = sanitize_input($_POST["firstname"]);
    if (empty($firstname)) {
        $errors[] = "First name is required";
    } elseif (strlen($firstname) < 2) {
        $errors[] = "First name must be at least 2 characters long";
    }
}

if (isset($_POST["lastname"])) {
    $lastname = sanitize_input($_POST["lastname"]);
    if (empty($lastname)) {
        $errors[] = "Last name is required";
    } elseif (strlen($lastname) < 2) {
        $errors[] = "Last name must be at least 2 characters long";
    }
}

if (isset($_POST["email"])) {
    $email = sanitize_input($_POST["email"]);
    if (empty($email)) {
        $errors[] = "Email is required";
    } elseif (!validate_email($email)) {
        $errors[] = "Invalid email format";
    }
}

if (isset($_POST["phone"])) {
    $phone = sanitize_input($_POST["phone"]);
    // Phone is optional, but if provided, validate format
    if (!empty($phone) && !preg_match('/^[\+]?[1-9][\d]{0,15}$/', $phone)) {
        $errors[] = "Invalid phone number format";
    }
}

if (isset($_POST["password"])) {
    $password = $_POST["password"]; // Don't sanitize password to preserve special characters
    if (empty($password)) {
        $errors[] = "Password is required";
    } elseif (!validate_password($password)) {
        $errors[] = "Password must be at least 8 characters with uppercase, lowercase, and number";
    }
}

if (isset($_POST["confirm_password"])) {
    $confirm_password = $_POST["confirm_password"];
    if (empty($confirm_password)) {
        $errors[] = "Password confirmation is required";
    } elseif ($password !== $confirm_password) {
        $errors[] = "Passwords do not match";
    }
}

// If there are validation errors, redirect to error page
if (!empty($errors)) {
    $error_message = implode(", ", $errors);
    header("Location: error.php?error=" . urlencode($error_message));
    exit();
}

// Hash the password for security
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Prepare user data for storage
$user_data = [
    'firstname' => $firstname,
    'lastname' => $lastname,
    'email' => $email,
    'phone' => $phone,
    'password' => $hashed_password,
    'registration_date' => date('Y-m-d H:i:s'),
    'ip_address' => $_SERVER['REMOTE_ADDR'] ?? 'Unknown'
];

// Store data in a PHP file (in production, use a database)
$data_file = 'user_data.php';

// Read existing data
$existing_data = [];
if (file_exists($data_file)) {
    $file_content = file_get_contents($data_file);
    // Remove PHP opening tag and get the array content
    $file_content = str_replace('<?php $users = ', '', $file_content);
    $file_content = str_replace('; ?>', '', $file_content);
    $existing_data = eval('return ' . $file_content . ';');
}

// Check if email already exists
foreach ($existing_data as $user) {
    if ($user['email'] === $email) {
        header("Location: error.php?error=" . urlencode("Email address already exists"));
        exit();
    }
}

// Add new user data
$existing_data[] = $user_data;

// Write data back to file
$php_content = "<?php \$users = " . var_export($existing_data, true) . "; ?>";
file_put_contents($data_file, $php_content);

// Redirect to success page
header("Location: success.php");
exit();
?>
