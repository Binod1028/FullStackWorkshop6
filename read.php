<?php 

require_once 'db.php';
$sql = "SELECT * FROM students";

$stmt = $pdo->query($sql);

$students = $stmt->fetchAll();




 ?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Student Database</title>
</head>
<body>
	<table>
		<tr>
			<th>Name</th>
			<th>Email</th>
			<th>Course</th>
			<th>Edit</th>
			<th>Delete</th>
		</tr>
		<?php foreach ($students as $student):?>
			<tr>
				<td><?=$student['name']?></td>
				<td><?=$student['email']?></td>
				<td><?=$student['course']?></td>
				<td><a href="update.php? id=<?=$student['id']?>">Edit</a></td>
				<td>
    				<a href="delete.php?id=<?= $student['id'] ?>" 
       				onclick="return confirm('Are you sure you want to delete?')">
       					Delete
   					 </a>
				</td>

			</tr>
		<?php endforeach ?>	
	</table>

</body>
</html>