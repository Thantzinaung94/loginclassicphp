<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>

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
    <div class="container" style="max-width:600px;">
        <h1 class="my-5">Register</h1>
        <form action="_actions/create.php" method="post">
            <div class="form-group mt-2">
                <input type="text" name="name" class="form-control" placeholder="Enter Your Name" required>
            </div>
            <div class="form-group mt-2">
                <input type="email" name="email" class="form-control" placeholder="Enter Your Email" required>
            </div>
            <div class="form-group mt-2">
                <input type="text" name="phone" class="form-control" placeholder="Enter Your Phone" required>
            </div>
            <div class="form-group mt-2">
                <textarea name="address" class="form-control" placeholder="Enter Your Address" required></textarea>
            </div>
            <div class="form-group mt-2">
                <input type="password" name="password" class="form-control" placeholder="Enter Your Password" required>
            </div>
            <button class="btn btn-primary w-100 mt-2">Register</button>
        </form>
    </div>
</body>
</html>