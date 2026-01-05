<?php
require '../db.php';
try{
	if ($_SERVER['REQUEST_METHOD']=="POST"){
	$student_id=$_POST['student_id'];
	$name=$_POST['name'];
	$password=$_POST['password'];
	$hashedPassword=password_hash($password,PASSWORD_BCRYPT); #constants should always be capital
	$sql="INSERT INTO students(student_id,full_name,password_hash) #fields in sql
	VALUES(?,?,?)";
	$stmt=$pdo->prepare($sql); # we made $pdo in db.php
	$stmt->execute([$student_id,$name,$hashedPassword]); #form data 
	echo "Student added successfully!";
	// header or refresh to redirect
	header("Refresh:2,url=Login.php");
}
}catch(PDOException $e){
	die("Database Error".$e->getMessage());
}

?>
<?php include '../includes/header.php' ?>
<main>
<form method="POST" action="">
    Student Id: <input type="text" name="student_id"><br><br>
    Name: <input type="text" name="name"><br><br>
    Password: <input type="password" name="password"><br><br>
    <button type="submit" value="Submit">Register</button>
</form>
</main>
<?php include '../includes/footer.php' ?>
