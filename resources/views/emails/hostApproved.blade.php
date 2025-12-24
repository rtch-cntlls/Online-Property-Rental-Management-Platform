<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Host Approval</title>
    <style>
        body, html {
            margin: 0;
            padding: 0;
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            background-color: #f9f9f9;
        }
        .email-container {
            max-width: 600px;
            margin: 40px auto;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .email-header {
            background-color: #4CAF50;
            color: #ffffff;
            padding: 20px;
            text-align: center;
            font-size: 24px;
            font-weight: bold;
        }
        .email-body {
            padding: 30px 20px;
            color: #333333;
            line-height: 1.6;
            font-size: 16px;
        }
        .email-body h2 {
            margin-top: 0;
            color: #333333;
            font-size: 20px;
        }
        .email-body p {
            margin: 15px 0;
        }
        .btn {
            display: inline-block;
            padding: 12px 25px;
            margin: 20px 0;
            background-color: #4CAF50;
            color: #ffffff;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
        }
        .btn:hover {
            background-color: #45a049;
        }
        .email-footer {
            text-align: center;
            font-size: 12px;
            color: #999999;
            padding: 20px;
        }
        @media (max-width: 640px) {
            .email-container {
                margin: 20px;
            }
            .email-body {
                padding: 20px 15px;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="email-header">
            Host Approval
        </div>
        <div class="email-body">
            <h2>Hello {{ $host->name }},</h2>
            <p>Congratulations! Your host application has been approved.</p>
            <p>You can now start listing your properties and manage your bookings with ease.</p>
            <a href="{{ url('/host/dashboard') }}" class="btn">Go to Dashboard</a>
            <p>Thank you for joining our platform!</p>
        </div>
        <div class="email-footer">
            &copy; {{ date('Y') }} YourPlatform. All rights reserved.
        </div>
    </div>
</body>
</html>
