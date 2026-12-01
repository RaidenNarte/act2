<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Logins</title>
</head>
<body style="font-style: arial; font-size: 20px; background-color: #f0f0f0; color: rgb(253, 253, 253); background: url(https://media2.giphy.com/media/v1.Y2lkPWVjZjA1ZTQ3dDU4cmUzaWIxYWh0ZTlheWo4eGcybW96Ymw3YmYwY2gyeWl5NjJmYiZlcD12MV9naWZzX3NlYXJjaCZjdD1n/GK7dGndK4kyOozR9Xk/giphy.webp); background-size: cover; background-repeat: no-repeat; ">
    <a href="{{ route('about') }}">About</a>
    <a href="{{ route('contact') }}">Contact</a>
    <a href="{{ route('login') }}">Login</a>
    <a href="{{ route('home') }}">Home</a>

   
    <form>
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" required><br><br>

        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required><br><br>

        <button type="submit">Login</button>
    </form>
    
</body>
</html>