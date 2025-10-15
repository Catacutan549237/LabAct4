<!DOCTYPE html>
<html>
<head>
    <title>Registration Success</title>
    <style>
        body {
            font-family: sans-serif;
            background-color: #f4f4f9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            text-align: center;
        }
        .container {
            background-color: #ffffff;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 500px;
            border-left: 5px solid #28a745; /* Green accent */
        }
        h1 {
            color: #28a745; /* Green color for success */
            margin-bottom: 10px;
        }
        p {
            color: #555;
            font-size: 1.1em;
            margin-bottom: 25px;
        }
        h2 {
            color: #333;
            margin-top: 30px;
            border-bottom: 1px solid #eee;
            padding-bottom: 5px;
        }
        ul {
            list-style: none;
            padding: 0;
            text-align: left;
            margin-top: 20px;
        }
        li {
            background: #f9f9f9;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 10px;
            color: #333;
        }
        strong {
            color: #007bff;
        }
        a {
            display: inline-block;
            margin-top: 25px;
            padding: 10px 20px;
            background-color: #6c757d; /* Grey button for secondary action */
            color: white;
            text-decoration: none;
            border-radius: 4px;
            transition: background-color 0.3s ease;
        }
        a:hover {
            background-color: #5a6268;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>✅ Registration Complete!</h1>

        <p>Thank you for registering, **{{ $name }}**.</p>

        <h2>Submitted Details</h2>
        <ul>
            <li>**Name:** **{{ $name }}**</li>
            <li>**Email:** **{{ $email }}**</li>
            <li>*Note: The password is not displayed for security.*</li>
        </ul>

        <a href="{{ route('registration.form') }}">Register another account</a>
    </div>
</body>
</html>