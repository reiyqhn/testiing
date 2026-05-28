<!DOCTYPE html>
<html>
<head>
    <title>Login Page</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f7f6; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-card { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); width: 350px; }
        h2 { text-align: center; color: #333; margin-bottom: 20px; }
        .input-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; color: #666; font-size: 14px; }
        input[type="text"] { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; }
        .btn-group { display: flex; gap: 10px; margin-top: 20px; }
        input[type="submit"] { flex: 2; background-color: #007bff; color: white; border: none; padding: 10px; border-radius: 6px; cursor: pointer; transition: 0.3s; }
        input[type="submit"]:hover { background-color: #0056b3; }
        input[type="reset"] { flex: 1; background-color: #6c757d; color: white; border: none; padding: 10px; border-radius: 6px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="login-card">
        <h2>Welcome Back</h2>
        <form method="POST" action="postAct.php">
            <div class="input-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" placeholder="Masukkan nama...">
            </div>
            <div class="input-group">
                <label>Email Address</label>
                <input type="text" name="email" placeholder="nama@email.com">
            </div>
            <div class="btn-group">
                <input type="submit" name="btnLogin" value="Login">
                <input type="reset" name="reset" value="Reset">
            </div>
        </form>
    </div>
</body>
</html>