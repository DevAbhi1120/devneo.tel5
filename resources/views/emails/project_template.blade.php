<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Our Platform</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            line-height: 1.6;
        }
        h1 {
            color: #333;
        }
        p {
            margin: 10px 0;
        }
        .credentials {
            background-color: #f9f9f9;
            border: 1px solid #ccc;
            padding: 10px;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <h1>Welcome, {{ $supervisorDetail['name'] }}!</h1>
    <p>Your account has been created successfully.</p>
    <p>Your credential details are below:</p>
    <div class="credentials">
        <p><strong>Your Email ID:</strong> {{ $supervisorDetail['email'] }}</p>
        <p>Project Name : {{ $project['project_name'] }}</p>
    </div>

    <p>Thank you for joining us!</p>
</body>
</html>
