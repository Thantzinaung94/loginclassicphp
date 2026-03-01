<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
      crossorigin="anonymous"
    />

    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
      integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
      crossorigin="anonymous"
      referrerpolicy="no-referrer"
    />

    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
      crossorigin="anonymous"
      defer
    ></script>

</head>
<body>
    <div class="container mt-5" style="max-width:600px">

        <h1>Login</h1>

        <?php if(isset($_GET["incorrect"])) :?>
            <div class="alert alert-warning">
                Incorrect Email or Password!
            </div>
        <?php endif ?>

        <?php if(isset($_GET["suspended"])) :?>
            <div class="alert alert-warning">
                Your Accaount was temporary Ban by admin!
            </div>
        <?php endif ?>

        <?php if(isset($_GET['register'])): ?>
            <div class="alert alert-info">
                Created Successfully !!!
            </div>
        <?php endif ?>

        <form action="_actions/login.php" method="post">
            
            <div class="form-group mb-2 mt-4">
                <input type="email" name="email" class="form-control" placeholder="Enter Your Email" required>
            </div>
            <div class="form-group mb-2">
                <input type="password" name="password" class="form-control" placeholder="Enter Your password" required>
            </div>
            <button class="btn btn-primary w-100">Login</button>
            
            <div class="text-secondary text-center mt-2">
                <a href="register.php" class="text-secondary">Register</a>
            </div>
        </form>
    </div>
</body>
</html>