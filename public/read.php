
<?php
require '../db.php';
try{
$sql="SELECT * FROM students";
$stmt=$pdo->query($sql); // no need to prepare
$students=$stmt->fetchAll(); //fetch for one, fetchAll for all
// echo "Fetched All Students";
}catch(PDOException $e){
	die ("Students couldnt be found".$e->getMessage());
}
?>
<?php include '../includes/header.php' ?>
    <h1>Student List</h1>
    <table>
    	<tr>
    	<th>Name</th>
    	<th>Email</th>
    	<th>Course</th>
		</tr>
		<?php foreach($students as $student): ?>
			<tr>
				<td><?=$student['name']?></td>
				<td><?=$student['email']?></td>
				<td><?=$student['course']?></td>
				<td><a href="edit.php?id=<?=$student['id']?>">Edit</a></td>
				<td><a href="delete.php?id=<?=$student['id']?>">Delete</a></td>
			</tr>
			<?php endforeach ?>
		</table>
<?php include '../includes/footer.php' ?>