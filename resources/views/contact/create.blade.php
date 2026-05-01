<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Document</title>
</head>
<body>
<h1>Create Contact</h1>
<form action="{{ route('contacts.store') }}" method="POST">
    @csrf
    <label for="name">Name:</label>
    <input type="text" id="name" name="name" required><br><br>
    <label for="email">Email</label>
    <input type="email" id="email" name="email" required><br><br>
    <label for="contact">Contact:</label>
    <input type="text" id="contact" name="contact" required><br><br>
    <button type="submit">Create</button>
</form>
</body>
</html>
