<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Form Submission</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f6f6f6;
            margin: 0;
            padding: 20px;
        }

        .card {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .card-header {
            background-color: #343a40;
            color: #fff;
            padding: 20px;
            border-top-left-radius: 8px;
            border-top-right-radius: 8px;
            text-align: center;
        }

        .card-header h1 {
            margin: 0;
            font-size: 22px;
        }

        .card-body {
            padding: 20px;
        }

        .card-body h5 {
            margin-top: 0;
            font-size: 18px;
            color: #333;
        }

        .card-text p {
            margin: 10px 0;
            font-size: 16px;
        }

        .card-text strong {
            color: #000;
        }

        .card-footer {
            background-color: #f1f1f1;
            text-align: center;
            padding: 15px;
            border-bottom-left-radius: 8px;
            border-bottom-right-radius: 8px;
        }

        .card-footer img {
            height: 50px;
            width: 70px;
        }
    </style>
</head>

<body>
    <div class="card">
        <div class="card-header">
            <h1>New Contact Form Submission</h1>
        </div>
        <div class="card-body">
            <h5>Dear Admin,</h5>
            <div class="card-text">
                <p>You have received a new contact form submission. Here are the details:</p>
                <p><strong>Name:</strong> {{ $name }}</p>
                <p><strong>Email:</strong> {{ $email }}</p>
                <p><strong>Phone No.:</strong> {{ $phone }}</p>
                <p><strong>Message:</strong> {{ $messages }}</p>
            </div>
        </div>
        <div class="card-footer">
            <img src="https://i.pinimg.com/736x/84/32/6f/84326f121244e01c4e3dd444bb540c85.jpg" alt="Brand Logo">
        </div>
    </div>
</body>

</html>