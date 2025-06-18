<?php
// Database configuration
$host = 'localhost';
$dbname = 'club_membership';
$username = 'root';
$password = '';

// Start session
session_start();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Create database connection
        $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Get form data
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $remember = isset($_POST['remember']);
        
        // Validation
        $errors = [];
        
        if (empty($email)) {
            $errors[] = 'Email is required';
        }
        
        if (empty($password)) {
            $errors[] = 'Password is required';
        }
        
        // If there are errors, redirect back with errors
        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            header('Location: login.html');
            exit;
        }
        
        // Check user credentials
        $stmt = $pdo->prepare("
            SELECT u.*, m.type as membership_type 
            FROM users u 
            LEFT JOIN memberships m ON u.membership_id = m.id 
            WHERE u.email = ?
        ");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            // Login successful
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['membership_type'] = $user['membership_type'];
            
            // Set remember me cookie if requested
            if ($remember) {
                $token = bin2hex(random_bytes(32));
                setcookie('remember_token', $token, time() + (30 * 24 * 60 * 60), '/'); // 30 days
                
                // Store token in database (you might want to create a remember_tokens table)
                // For now, we'll just set the session
            }
            
            // Redirect to dashboard
            header('Location: dashboard.html');
            exit;
        } else {
            // Login failed
            $errors[] = 'Invalid email or password';
            $_SESSION['errors'] = $errors;
            header('Location: login.html');
            exit;
        }
        
    } catch (PDOException $e) {
        $errors[] = 'Database error: ' . $e->getMessage();
        $_SESSION['errors'] = $errors;
        header('Location: login.html');
        exit;
    } catch (Exception $e) {
        $errors[] = 'An error occurred: ' . $e->getMessage();
        $_SESSION['errors'] = $errors;
        header('Location: login.html');
        exit;
    }
} else {
    // If not POST request, redirect to login page
    header('Location: login.html');
    exit;
}
?> 