
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="bootstrap.css">
</head>
<body >
    <div class="login w-25 m-auto mt-5">
        <form action="form.php" method="POST">
            <h1 class="text-primary ">Welcome </h1>
            <div class="form-group">
            <label for="">Both Names</label>
            <input type="text" class="form-control" name="names" id="">
        </div>
        <div class="form-group">
            <label for="">Email</label>
            <input type="text" class="form-control" name="email" id="">
        </div>
        <div class="form-group">
            <label for="">Password</label>
            <input type="text" class="form-control" name="password" id="">
        </div>
         <div class="form-group">
            <label for="">Re-Password</label>
            <input type="text" class="form-control" name="cpassword" id="">
        </div>
        <div class="form-group">
            <button class="btn btn-primary form-control mt-3" name="login_btn">Log in</button>
            <p>Don't have an account <a href="">Create account</a></p>
        </div>
        </form>
    </div>
</body>
</html>