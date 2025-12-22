<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
        <link rel="stylesheet" href="style.css">
    <title>Gestion des contacts</title>
</head>

<body class=" d-flex flex-column h-100">

    <nav class="navbar bg-primary" data-bs-theme="dark">
        <div class="container-fluid ">
            <a class="navbar-brand">Gestion des contacts</a>
        </div>
    </nav>

    <section class="container row h-100 d-flex align-items-center connection align-content-center align-content-center mx-auto mt-lg-5">
        <div class="col-1"></div>
        <div class="col-4 border d-flex flex-column text-center bg-light p-3">
            <span class="fw-bolder text-primary fs-4">Sign Up</span>
            <span class="fw-bold">sign up to your account</span>
            <form name="signup" method="post" action="sign-up.php" class=" text-start">
                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">username</label>
                    <input name="username" type="text" class="form-control" id="username"
                        aria-describedby="emailHelp">
                </div>
                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">email</label>
                    <input name="email" type="email" class="form-control" id="email"
                        aria-describedby="emailHelp">
                </div>
                <div class="mb-3">
                    <label for="exampleInputPassword1" class="form-label">Password</label>
                    <input name="password" type="password" class="form-control" id="password">
                </div>
                <button name="submit" id="signup" type="submit" class="btn btn-primary">Submit</button>

            </form>
            <?php if (isset($_SESSION['error'])): ?>
                <span><?= $_SESSION['error'] ?></span>
            <?php endif; ?>
        </div>
        <div class="col-2"></div>
        <div class="col-4 border d-flex flex-column text-center bg-light p-3">
            <span class="fw-bolder text-primary fs-4">Login</span>
            <span class="fw-bold">Login to your account</span>
            <form name="login" method="post" action="login.php" class="text-start">
                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">username</label>
                    <input name="username" type="text" class="form-control" id="username"
                        aria-describedby="emailHelp">
                </div>
                <div class="mb-3">
                    <label for="exampleInputPassword1" class="form-label">Password</label>
                    <input name="password" type="password" class="form-control" id="password">
                </div>
                <button name="submit" id="login" type="submit" class="btn btn-primary">Submit</button>

            </form>
            <?php if (isset($_SESSION['errorLogin'])): ?>
                <span><?= $_SESSION['errorLogin'] ?></span>
            <?php endif; ?>
        </div>
        <div class="col-1"></div>
    </section>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>

    <script src="script.js"></script>
</body>

</html>