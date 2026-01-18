<!DOCTYPE html>
<html>
<body>
<h2>Student List</h2>
<a href="index.php?action=create">Add Student</a>
<table border="1">
<tr><th>Name</th><th>Email</th><th>Course</th><th>Actions</th></tr>
<?php foreach ($students as $s): ?>
<tr>
<td><?= htmlspecialchars($s['name'], ENT_QUOTES, 'UTF-8') ?></td>
<td><?= htmlspecialchars($s['email'], ENT_QUOTES, 'UTF-8') ?></td>
<td><?= htmlspecialchars($s['course'], ENT_QUOTES, 'UTF-8') ?></td>
<td>
<a href="index.php?action=edit&id=<?= (int) $s['id'] ?>">Edit</a>
<a href="index.php?action=delete&id=<?= (int) $s['id'] ?>">Delete</a>
</td>
</tr>
<?php endforeach; ?>
</table>
</body>
</html>