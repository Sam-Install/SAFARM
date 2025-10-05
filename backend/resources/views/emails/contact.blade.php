<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Contact Form Message</title>
</head>
<body>
    <h2>New Contact Form Submission</h2>
    <p><strong>First Name:</strong> {{ $data['firstName'] }}</p>
    <p><strong>Second Name:</strong> {{ $data['secondName'] }}</p>
    <p><strong>Email:</strong> {{ $data['email'] }}</p>
    <p><strong>Phone:</strong> {{ $data['phone'] }}</p>
    <p><strong>Message: </strong> {{ $data['message'] }} </p>
</body>
</html>
