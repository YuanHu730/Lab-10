<!DOCTYPE html>
<html>
<head>
    <title>Registration</title>
</head>
<body>

<h1>Registration</h1>

<form method="POST" action="/register">
    <!-- important to add @csrf to bypass 419 error for posting data on a blade template -->
    <!-- It avoids cross-site request forgery attacks -->
    <!-- Cross-Site Request Forgery (CSRF) is a type of malicious exploit of a website where unauthorized commands are transmitted from a user that the web application trusts. -->
    @csrf 
    <input type="text" name="name" placeholder="name" required><br>
    <input type="email" name="email" placeholder="email" required><br>
    <input type="password" name="password" placeholder="password" required><br>
    <button type="submit">Register</button>
</form>

<br>
<a href="/">Back to Login</a>

</body>
</html>
