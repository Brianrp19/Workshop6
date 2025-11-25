<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
</head>
<body>

<h1>Edit Student</h1>

<form action="/students/update/<?= $student['id'] ?>" method="post">
    <label>First Name:</label>
    <input type="text" name="first_name" value="<?= $student['first_name'] ?>" required><br><br>

    <label>Last Name:</label>
    <input type="text" name="last_name" value="<?= $student['last_name'] ?>" required><br><br>

    <label>Email:</label>
    <input type="email" name="email" value="<?= $student['email'] ?>" required><br><br>

    <label>Career:</label>
    <select name="career_id" required>
        <option value="">-- Select Career --</option>
        <?php foreach ($careers as $career) : ?>
            <option value="<?= $career['id'] ?>"
                <?= $career['id'] == $student['career_id'] ? 'selected' : '' ?>>
                <?= $career['name'] ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <button type="submit">Update</button>
</form>

<p>
    <a href="/students">Back to Student List</a>
</p>

</body>
</html>
