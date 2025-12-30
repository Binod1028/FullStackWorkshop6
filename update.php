<?php  

require 'db.php';

try {
    $id = $_GET['id'] ?? '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $course = $_POST['course'] ?? '';

        $sql = "UPDATE students
                SET name = ?, email = ?, course = ?
                WHERE id = ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$name, $email, $course, $id]);

        header("Location:read.php");
    }

    $sql = "SELECT * FROM students WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    $student = $stmt->fetch();

} catch (PDOException $e) {
    die("Update failed " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Edit Student</title>
</head>
<body>

<h2>Edit Student</h2>

<form method="POST">
    Name: <input type="text" name="name" value="<?= $student['name'] ?>"><br><br>
    Email: <input type="email" name="email" value="<?= $student['email'] ?>"><br><br>
    Course: <input type="text" name="course" value="<?= $student['course'] ?>"><br><br>
    <button type="submit">Update</button>
</form>

</body>
</html>
