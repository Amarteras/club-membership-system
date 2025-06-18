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
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $passwordConfirmation = $_POST['password_confirmation'] ?? '';
        $membershipType = $_POST['membership_type'] ?? '';
        
        // Validation
        $errors = [];
        
        if (empty($name)) {
            $errors[] = 'Name is required';
        }
        
        if (empty($email)) {
            $errors[] = 'Email is required';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Invalid email format';
        }
        
        if (empty($password)) {
            $errors[] = 'Password is required';
        } elseif (strlen($password) < 8) {
            $errors[] = 'Password must be at least 8 characters long';
        }
        
        if ($password !== $passwordConfirmation) {
            $errors[] = 'Passwords do not match';
        }
        
        if (empty($membershipType)) {
            $errors[] = 'Membership type is required';
        }
        
        // Check if email already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = 'Email already exists';
        }
        
        // If there are errors, redirect back with errors
        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old_input'] = $_POST;
            header('Location: register.html');
            exit;
        }
        
        // Handle profile picture upload
        $profilePicturePath = null;
        if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = 'uploads/profile_pictures/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            $fileExtension = pathinfo($_FILES['profile_picture']['name'], PATHINFO_EXTENSION);
            $fileName = uniqid() . '.' . $fileExtension;
            $uploadPath = $uploadDir . $fileName;
            
            if (move_uploaded_file($_FILES['profile_picture']['tmp_name'], $uploadPath)) {
                $profilePicturePath = $uploadPath;
            }
        }
        
        // Get membership ID based on type
        $stmt = $pdo->prepare("SELECT id FROM memberships WHERE type = ?");
        $stmt->execute([$membershipType]);
        $membership = $stmt->fetch();
        
        if (!$membership) {
            $errors[] = 'Invalid membership type';
            $_SESSION['errors'] = $errors;
            header('Location: register.html');
            exit;
        }
        
        // Hash password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        // Insert user into database
        $stmt = $pdo->prepare("
            INSERT INTO users (name, email, password, profile_picture, membership_id, created_at, updated_at) 
            VALUES (?, ?, ?, ?, ?, NOW(), NOW())
        ");
        
        $stmt->execute([
            $name,
            $email,
            $hashedPassword,
            $profilePicturePath,
            $membership['id']
        ]);
        
        $userId = $pdo->lastInsertId();
        
        // Create member record
        $stmt = $pdo->prepare("
            INSERT INTO members (user_id, membership_id, status, created_at, updated_at) 
            VALUES (?, ?, 'active', NOW(), NOW())
        ");
        
        $stmt->execute([$userId, $membership['id']]);
        
        // Set success message and redirect to login
        $_SESSION['success'] = 'Registration successful! Please log in.';
        header('Location: login.html');
        exit;
        
    } catch (PDOException $e) {
        $errors[] = 'Database error: ' . $e->getMessage();
        $_SESSION['errors'] = $errors;
        header('Location: register.html');
        exit;
    } catch (Exception $e) {
        $errors[] = 'An error occurred: ' . $e->getMessage();
        $_SESSION['errors'] = $errors;
        header('Location: register.html');
        exit;
    }
} else {
    // If not POST request, redirect to register page
    header('Location: register.html');
    exit;
}
?> 