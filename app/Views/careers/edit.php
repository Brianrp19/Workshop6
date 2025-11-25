<!DOCTYPE html>
<html>
<head>
    <title>Edit Career</title>
</head>
<body>

<h1>Edit Career</h1>

<form action="/careers/update/<?= $career['id'] ?>" method="post">
    <label>Name:</label>
    <input type="text" name="name" value="<?= $career['name'] ?>" required><br><br>

    <button type="submit">Update</button>
</form>

<p>
    <a href="/careers">Back to Career List</a>
</p>

</body>
</html>
