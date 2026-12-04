<?php
require 'db.php';

$matric = $_GET['matric'];
$stmt = $conn->prepare(
    'SELECT * FROM students WHERE matric=?'
);
$stmt->bind_param('s', $matric);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare(
        'UPDATE students SET name=?, programme=? WHERE matric=?'
    );
    $stmt->bind_param('sss', $_POST['name'], $_POST['programme'], $_POST['matric']);
    $stmt->execute();
    header('Location: index.php');
    exit;
}
?>
<h2>Edit Student</h2>
<form method="post">
    Existing matric: <input name="matric" required><br>
    New name: <input name="name" maxlenght="100" required><br>
    New programme: <input name="programme" maxlenght="30" required><br>
    <button>Update</button>
</form>
<a href="index.php">Cancel</a>