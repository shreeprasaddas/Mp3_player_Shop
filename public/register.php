<?php
require_once '../config/db.php';

if (isset($_POST['submit'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $cpass = mysqli_real_escape_string($conn, $_POST['cpassword']);

    // Basic validation
    $errors = [];

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address';
    }

    // Check if email already exists
    $select = "SELECT * FROM users WHERE email = ?";
    $stmt = $conn->prepare($select);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $errors[] = 'User already exists with this email!';
    }

    // Password validation
    if (strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters long';
    }

    if ($password != $cpass) {
        $errors[] = 'Password confirmation does not match';
    }

    // If no errors, proceed with registration
    if (empty($errors)) {
        // Start transaction
        $conn->begin_transaction();
        try {
            // Insert user
            $user_type = 'customer';
            $insert_user = "INSERT INTO users (name, email, password, user_type) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($insert_user);
            $stmt->bind_param("ssss", $name, $email, $password, $user_type);
            $stmt->execute();
            $user_id = $conn->insert_id;

            // Insert default address if provided
            if (!empty($_POST['street'])) {
                $street = mysqli_real_escape_string($conn, $_POST['street']);
                $city = mysqli_real_escape_string($conn, $_POST['city']);
                $state = mysqli_real_escape_string($conn, $_POST['state']);
                $postal_code = mysqli_real_escape_string($conn, $_POST['postal_code']);
                $country = mysqli_real_escape_string($conn, $_POST['country']);

                $insert_address = "INSERT INTO user_addresses (user_id, name, phone, street, city, state, postal_code, country, is_default) 
                                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1)";
                $stmt = $conn->prepare($insert_address);
                $stmt->bind_param("isssssss", $user_id, $name, $phone, $street, $city, $state, $postal_code, $country);
                $stmt->execute();
            }

            // Commit transaction
            $conn->commit();

            // Set session and redirect
            session_start();
            $_SESSION['email'] = $email;
            $_SESSION['user_id'] = $user_id;
            $_SESSION['name'] = $name;
            $_SESSION['success_msg'] = 'Registration successful!';
            header('location: customer_dashboard.php');
            exit();

        } catch (Exception $e) {
            // Rollback transaction on error
            $conn->rollback();
            $errors[] = 'Registration failed. Please try again.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - MP3 Player Shop</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .register-container {
            max-width: 800px;
            margin: 40px auto;
            padding: 30px;
            background: var(--card-bg);
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .form-title {
            text-align: center;
            color: var(--white);
            margin-bottom: 30px;
            font-size: 1.8rem;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
        }

        .form-section {
            padding: 20px;
            border-radius: 8px;
            background: var(--darker);
        }

        .section-title {
            color: var(--primary);
            margin-bottom: 20px;
            font-size: 1.2rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            color: var(--gray);
            margin-bottom: 8px;
        }

        input {
            width: 100%;
            padding: 10px;
            border-radius: 6px;
            border: 1px solid var(--border);
            background: var(--card-bg);
            color: var(--white);
        }

        input:focus {
            border-color: var(--primary);
            outline: none;
        }

        .error-list {
            background: rgba(255, 76, 76, 0.1);
            color: #ff4c4c;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            border: 1px solid #ff4c4c;
        }

        .error-list ul {
            margin: 0;
            padding-left: 20px;
        }

        .form-actions {
            text-align: center;
            margin-top: 30px;
        }

        .btn-register {
            background: var(--primary);
            color: var(--black);
            padding: 12px 30px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-register:hover {
            background: var(--primary-dark);
        }

        .login-link {
            margin-top: 20px;
            text-align: center;
            color: var(--gray);
        }

        .login-link a {
            color: var(--primary);
            text-decoration: none;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <div class="container">
        <div class="register-container">
            <h1 class="form-title">Create Your Account</h1>

            <?php if (!empty($errors)): ?>
            <div class="error-list">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="form-grid">
                    <!-- Account Information -->
                    <div class="form-section">
                        <h2 class="section-title">
                            <i class="fas fa-user"></i>
                            Account Information
                        </h2>
                        <div class="form-group">
                            <label for="name">Full Name *</label>
                            <input type="text" id="name" name="name" required 
                                value="<?= isset($_POST['name']) ? htmlspecialchars($_POST['name']) : '' ?>">
                        </div>
                        <div class="form-group">
                            <label for="email">Email Address *</label>
                            <input type="email" id="email" name="email" required
                                value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone Number *</label>
                            <input type="tel" id="phone" name="phone" required
                                value="<?= isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : '' ?>">
                        </div>
                        <div class="form-group">
                            <label for="password">Password *</label>
                            <input type="password" id="password" name="password" required>
                        </div>
                        <div class="form-group">
                            <label for="cpassword">Confirm Password *</label>
                            <input type="password" id="cpassword" name="cpassword" required>
                        </div>
                    </div>

                    <!-- Shipping Address -->
                    <div class="form-section">
                        <h2 class="section-title">
                            <i class="fas fa-map-marker-alt"></i>
                            Shipping Address (Optional)
                        </h2>
                        <div class="form-group">
                            <label for="street">Street Address</label>
                            <input type="text" id="street" name="street"
                                value="<?= isset($_POST['street']) ? htmlspecialchars($_POST['street']) : '' ?>">
                        </div>
                        <div class="form-group">
                            <label for="city">City</label>
                            <input type="text" id="city" name="city"
                                value="<?= isset($_POST['city']) ? htmlspecialchars($_POST['city']) : '' ?>">
                        </div>
                        <div class="form-group">
                            <label for="state">State/Province</label>
                            <input type="text" id="state" name="state"
                                value="<?= isset($_POST['state']) ? htmlspecialchars($_POST['state']) : '' ?>">
                        </div>
                        <div class="form-group">
                            <label for="postal_code">Postal Code</label>
                            <input type="text" id="postal_code" name="postal_code"
                                value="<?= isset($_POST['postal_code']) ? htmlspecialchars($_POST['postal_code']) : '' ?>">
                        </div>
                        <div class="form-group">
                            <label for="country">Country</label>
                            <input type="text" id="country" name="country" value="Nepal"
                                value="<?= isset($_POST['country']) ? htmlspecialchars($_POST['country']) : 'Nepal' ?>">
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" name="submit" class="btn-register">
                        <i class="fas fa-user-plus"></i> Create Account
                    </button>
                </div>

                <p class="login-link">
                    Already have an account? <a href="login.php">Login here</a>
                </p>
            </form>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html>
