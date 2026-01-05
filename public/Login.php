<?php
require '../db.php';
try{
    if ($_SERVER['REQUEST_METHOD']==="POST"){
    $student_id=$_POST['student_id'];
    $password=$_POST['password'];

    $sql="SELECT * FROM students WHERE student_id=?"; #?=input
    $stmt=$pdo->prepare($sql); # we made $pdo in db.php
    $stmt->execute([$student_id]);  #?=student_id

    $student=$stmt->fetch(); # fetch()-to fetch data of one student, fetchAll()- to fetch all
    $hashedPassword=$student['password_hash']; #data from db
    if ($student){
        $isPasswordValid=password_verify($password,$hashedPassword);
        if ($isPasswordValid){
            session_start();
            $_SESSION['logged_in']=true; #create a var in session and assign true to it.
            $_SESSION['username']=$student['full_name'];
            header('Location: dashboard.php');
    exit();  # we can add REFRESH too
        }else{
            echo ("Invalid Credentials");
        }
    }else{
        echo "Invalid Student ID. Please try again";
    }
}
}catch(PDOException $e){
    die("Database Error".$e->getMessage());
}

?>

<?php include '../includes/header.php' ?>
<main>
<form method="POST" action="">
    Student Id: <input type="text" name="student_id"><br><br>
    Password: <input type="password" name="password"><br><br>
    <button type="submit" value="Submit">Login</button>
</form>
</main>
<?php include '../includes/footer.php' ?>
