<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daily Overdue Books Report</title>
    <style>
        /* Basic styling for universal email client compatibility */
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            padding: 20px;
            max-width: 600px;
            margin: 20px auto;
            background-color: #ffffff;
            border: 1px solid #dddddd;
            border-radius: 5px;
        }
        .header {
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 20px;
            color: #d9534f; /* A subtle danger color */
        }
        .footer {
            margin-top: 20px;
            font-size: 12px;
            color: #777777;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            Daily Overdue Books Report
        </div>
        
        <p>Hello Librarian,</p>
        
        <p>Attached to this email is the automated report for all books that are currently overdue as of <strong>{{ now()->format('F j, Y') }}</strong>.</p>
        
        <p>Please review the attached PDF for a detailed list of members and the books they need to return.</p>
        
        <div class="footer">
            <p>This is an automated message from the Library Management System.</p>
        </div>
    </div>
</body>
</html>