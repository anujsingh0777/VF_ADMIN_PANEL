<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="col-md-4 offset-md-4">
        <div class="card p-4 shadow">
            <h4 class="text-center mb-3">Admin Register</h4>

            <form method="POST" action="{{ route('register.post') }}">
                @csrf

                <input type="text" name="name" class="form-control mb-3" placeholder="Name">

                <input type="email" name="email" class="form-control mb-3" placeholder="Email">

                <input type="password" name="password" class="form-control mb-3" placeholder="Password">

                <button class="btn btn-success w-100">Register</button>
            </form>
        </div>
    </div>
</div>

</body>
</html>