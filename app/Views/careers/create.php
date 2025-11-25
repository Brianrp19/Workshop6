<!DOCTYPE html>
<html>
<head>
    <title>Add New Career</title>
</head>
<body>

<h1>Add New Career</h1>

<form action="/careers/store" method="post">
    <label>Name:</label>
    <input type="text" name="name" required><br><br>

    <button type="submit">Save</button>
</form>

<p>
    <a href="/careers">Back to Career List</a>
</p>

</body>
</html>
