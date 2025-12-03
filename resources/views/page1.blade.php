<!DOCTYPE html>
<html>
<head>
    <title>Page1</title>
</head>
<body>

@auth

    <h1>Hello {{ auth()->user()->name }}</h1>

    <br>
    <form method="POST" action="/logout">
        <!-- important to add @csrf to bypass 419 error for posting data on a blade template -->
        <!-- It avoids cross-site request forgery attacks -->
        <!-- Cross-Site Request Forgery (CSRF) is a type of malicious exploit of a website where unauthorized commands are transmitted from a user that the web application trusts. -->
        @csrf 
        <button type="submit">Logout</button>
    </form>

@else

    <p><span>You are not authenticated. Please return to </span><a href="/">HOME PAGE</a><span> to login</span></p>

@endauth

</body>
</html>
