<?php
require '../db.php';

$errors = [];
$id = $_GET['id'] ?? null;
if (!$id) {
    die("Invalid student ID");
}

// Fetch existing data
$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    die("Student not found");
}

$name = $student['name'];
$email = $student['email'];
$course = $student['course'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $course = $_POST['course'] ?? '';

    // Validation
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

    if (empty($course)) {
        $errors['course'] = "Course cannot be empty";
    }

    if (empty($errors)) {
        $sql = "UPDATE students SET name = ?, email = ?, course = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$name, $email, $course, $id]);

        $success = true;
    }
}
?>

<?php include '../includes/header.php'; ?>

<form method="POST">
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
        <label>Course:</label>
        <input type="text" name="course" value="<?= htmlspecialchars($course) ?>">
        <span class="error"><?= $errors['course'] ?? '' ?></span>
    </div>

    <input type="submit" value="Update">
</form>

<?php if (!empty($success)): ?>
    <p style="color: green;">Updated successfully!</p>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>
