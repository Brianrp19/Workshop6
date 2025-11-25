<!DOCTYPE html>
<html>
<head>
    <title>Career List</title>
</head>
<body>

<h1>Career List</h1>

<p>
    <a href="/careers/create">+ Add New Career</a>
</p>

<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Actions</th>
    </tr>

    <?php if (! empty($careers)) : ?>
        <?php foreach ($careers as $career) : ?>
            <tr>
                <td><?= $career['id'] ?></td>
                <td><?= $career['name'] ?></td>
                <td>
                    <a href="/careers/edit/<?= $career['id'] ?>">Edit</a>
                    |
                    <a href="/careers/delete/<?= $career['id'] ?>">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php else : ?>
        <tr>
            <td colspan="3">No careers found.</td>
        </tr>
    <?php endif; ?>
</table>

<p>
    <a href="/students">Go to Student List</a>
</p>

</body>
</html>
