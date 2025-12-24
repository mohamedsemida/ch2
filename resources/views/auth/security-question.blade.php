<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Security Question</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 400px;
            margin: 50px auto;
            padding: 20px;
        }
        h1 {
            text-align: center;
            color: #333;
        }
        p {
            text-align: center;
            color: #666;
        }
        .question-box {
            background-color: #f8f9fa;
            padding: 15px;
            margin: 20px 0;
            border: 1px solid #ddd;
            border-radius: 3px;
        }
        .question-label {
            font-size: 12px;
            color: #666;
            margin-bottom: 5px;
        }
        .question-text {
            font-size: 16px;
            font-weight: bold;
            color: #333;
        }
        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 3px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 3px;
            box-sizing: border-box;
        }
        button {
            width: 100%;
            padding: 10px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background-color: #0056b3;
        }
        .link {
            text-align: center;
            margin-top: 15px;
        }
        .link a {
            color: #007bff;
            text-decoration: none;
        }
        .link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <h1>Security Question</h1>
    <p>Answer your security question</p>
    
    <div class="question-box">
        <div class="question-label">Your Question:</div>
        <div class="question-text">{{ $security_question }}</div>
    </div>

    @if($errors->any())
        <div class="alert-error">
            @foreach($errors->all() as $error)
                {{ $error }}<br>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('password.verify-answer') }}">
        @csrf
        <input type="hidden" name="email" value="{{ $email }}">
        
        <div class="form-group">
            <label for="security_answer">Your Answer:</label>
            <input type="text" id="security_answer" name="security_answer" required autofocus>
        </div>

        <button type="submit">Verify Answer</button>
    </form>

    <div class="link">
        <a href="{{ route('login') }}">Back to Login</a>
    </div>
</body>
</html>
