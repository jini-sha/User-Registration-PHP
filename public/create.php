<?php
require '../db.php';
$errors = [];
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $course = $_POST['course'] ?? '';
try{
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

    if (empty($course)) {
        $errors['course'] = "Skills cannot be empty";
    }

    $sql="INSERT INTO students(name, email,course)
    VALUES(?,?,?)";
    $stmt=$pdo->prepare($sql); //prepare to say this is only query data is coming
    $stmt->execute([$name,$email,$course]);
    //VALUES($name,$email,$course)<--dont do this, do ?
}
}catch(PDOException $e){
    echo "Failed to add student: ".$e->getMessage();
}

?>
<?php include '../includes/header.php' ?>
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
        <label>Course :</label>
        <input type="text" name="course" value="<?= htmlspecialchars($course) ?>">
        <span class="error"><?= $errors['course'] ?? '' ?></span>
    </div>
    <input type="submit" value="Submit">
</form>

<?php if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($errors)): ?>
    <p style="color:green;">Form submitted successfully!</p>
<?php endif; ?>

<?php include '../includes/footer.php' ?>
