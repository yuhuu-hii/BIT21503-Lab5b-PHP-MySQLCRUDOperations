<?php
require 'db.php';
$result = $conn->query('SELECT * FROM students');
?>
<h2>Student Management System</h2>
<a href="add.php">Add Student</a>
<table border ="1">
    <tr>
        <th>Matric</th>
        <th>Name</th>
        <th>Programme</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()) { ?>
    <tr>
        <td><?= htmlspecialchars($row['matric']) ?></td>
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td><?= htmlspecialchars($row['programme']) ?></td>
        <td><a href="edit.php?matric=<?= $row['matric'] ?>">Edit</a>
        |
        <a href ="delete.php?matric= <?= $row['matric'] ?>">Delete</a>
    </tr>
    <?php } ?>
</table>