<!DOCTYPE html>
<html>
<head>
    <title>Register Users</title>
</head>
<body>
    <h2>Form Pendaftaran</h2>
    <form action= "proses_register.php" method="POST">
        <label>Nama Lengkap:</label></br>
        <input type="text" name="nama" required><br><br>

        <label>Username:</label>
        <input type="text" name="username" required><br><br>

        <label>Email:</label>
        <input type="email" name="email" required><br><br>

        <label>Password:</label>
        <input type="password" name="password" required><br><br>

        <label>Konfirmasi Password:</label>
        <input type="password" name="konfirmasi_password" required><br><br>
        
        <label>Daftar Sebagai:</label>
        <select name="role" required>
            <option value="siswa">Siswa</option>
            <option value="guru">Guru</option>
            <option value="admin">Admin</option>
        </select><br><br>

        <button type="submit">Daftar</button>
    </form>
    <p>Sudah punya akun? <href="login.PHP"> Login di sini</a></p>
</body>
</html>