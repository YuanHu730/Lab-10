<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

<h1>Login</h1>

<form method="POST" action="/login">
    <!-- important to add @csrf to bypass 419 error for posting data on a blade template -->
    <!-- It avoids cross-site request forgery attacks -->
    <!-- Cross-Site Request Forgery (CSRF) is a type of malicious exploit of a website where unauthorized commands are transmitted from a user that the web application trusts. -->
    @csrf 
    <input type="text" name="name" placeholder="name" required><br>
    <input type="password" name="password" placeholder="password" required><br>
    <button type="submit">Login</button>
</form>

<br>
<p><span>Not a member yet? Please </span><a href="/register">Sign Up</a><span> here</span></p>

</body>
</html>
