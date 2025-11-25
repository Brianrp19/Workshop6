<!DOCTYPE html>
<html>
<head>
    <title>Student List</title>
</head>
<body>

<h1>Student List</h1>

<p>
    <a href="/students/create">+ Add New Student</a>
</p>

<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>First name</th>
        <th>Last name</th>
        <th>Email</th>
        <th>Career</th>
        <th>Actions</th>
    </tr>

    <?php if (! empty($students)) : ?>
        <?php foreach ($students as $s) : ?>
            <tr>
                <td><?= $s['id'] ?></td>
                <td><?= $s['first_name'] ?></td>
                <td><?= $s['last_name'] ?></td>
                <td><?= $s['email'] ?></td>
                <td>
                    <?= $careersById[$s['career_id']] ?? 'No career' ?>
                </td>
                <td>
                    <a href="/students/edit/<?= $s['id'] ?>">Edit</a>
                    |
                    <a href="/students/delete/<?= $s['id'] ?>">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php else : ?>
        <tr>
            <td colspan="6">No students found.</td>
        </tr>
    <?php endif; ?>
</table>

<p>
    <a href="/careers">Go to Career List</a>
</p>

</body>
</html>
