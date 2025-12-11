<?php
$errors = [];
$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
$confirm = $_POST['confirm-pass'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($name)) {
        $errors['name'] = "Name cannot be empty";
    } elseif (!preg_match('/^[A-Za-z ]+$/', $name)) {
        $errors['name'] = "Name must contain only letters";
    }

    if (empty($email)) {
        $errors['email'] = "Email cannot be empty";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Invalid email format";
    }

    if (empty($password)) {
    $errors['password'] = "Password cannot be empty";
    } elseif (strlen($password) < 8) {
    $errors['password'] = "Password must be at least 8 characters";
    } elseif (!preg_match('/[A-Z]/', $password)) {
    $errors['password'] = "Password must contain at least one uppercase letter";
    } elseif (!preg_match('/[a-z]/', $password)) {
    $errors['password'] = "Password must contain at least one lowercase letter";
    } elseif (!preg_match('/[!@#$%^&*(),.?":{}|<>]/', $password)) {
    $errors['password'] = "Password must contain at least one special character";
    }


    if ($confirm !== $password) {
        $errors['confirm-pass'] = "Passwords do not match";
    }

    if (empty($errors)) {
        $userData = [
            'name' => $name,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT)
        ];
        $file = 'users.json';
        if (!file_exists($file)) {
            file_put_contents($file, json_encode([]));
        }
        $existing = json_decode(file_get_contents($file), true);
        $existing[] = $userData;
        file_put_contents($file, json_encode($existing, JSON_PRETTY_PRINT));
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Registration Form</title>
    <style>
        .error {
            color: red;
            font-size: 0.8rem;
             display: block;
             margin-top: 2px; }
        .field { margin-bottom: 15px; }
    </style>
</head>
<body>
<h2>Registration Form</h2>
<form method="POST" action="">
    <div class="field">
        <label>Name:</label>
        <input type="text" name="name" value="<?= htmlspecialchars($name) ?>">
        <span class="error"><?= $errors['name'] ?? '' ?></span>
    </div>
    <div class="field">
        <label>Email:</label>
        <input type="email" name="email" value="<?= htmlspecialchars($email) ?>">
        <span class="error"><?= $errors['email'] ?? '' ?></span>
    </div>
    <div class="field">
        <label>Password:</label>
        <input type="password" name="password">
        <span class="error"><?= $errors['password'] ?? '' ?></span>
    </div>
    <div class="field">
        <label>Confirm Password:</label>
        <input type="password" name="confirm-pass">
        <span class="error"><?= $errors['confirm-pass'] ?? '' ?></span>
    </div>
    <input type="submit" value="Submit">
</form>

<?php if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($errors)): ?>
    <p style="color:green;">Form submitted successfully!</p>
<?php endif; ?>

</body>
</html>
