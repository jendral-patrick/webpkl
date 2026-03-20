<!DOCTYPE html>
<html>
<head>
    <title>Generate Password Hash</title>
</head>
<body>
    <h2>Generate Password Hash</h2>
    <form method="post">
        <label>Masukkan Password:</label><br>
        <input type="text" name="password" required>
        <button type="submit">Generate</button>
    </form>
</body>
</html>
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'];
    if (!empty($password)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        echo "<p><b>Password:</b> " . htmlspecialchars($password) . "</p>";
        echo "<p><b>Hash:</b> " . $hash . "</p>";
        echo "<p>Gunakan hash ini untuk diinput ke kolom <code>password</code> pada tabel <code>user</code>.</p>";
    } else {
        echo "<p style='color:red;'>Password tidak boleh kosong.</p>";
    }
}
?>
