<?php
if (empty($_POST['nama']) || empty($_POST['email'])){
    header("Location: redirect.php");
    exit;
}

date_default_timezone_set('Asia/Jakarta');
$jam = date('H:i:s');
$hari = date('l');
$tanggal = date('d F Y');

?>

<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: sans-serif; background-color: #e9ecef; display: flex; justify-content: center; padding-top: 50px; }
        .result-card { background: white; padding: 40px; border-radius: 8px; border-left: 5px solid #28a745; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .info { margin-bottom: 10px; font-size: 18px; color: #444; }
        .waktu { color: #888; font-size: 14px; border-top: 1px solid #eee; pt: 10px; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="result-card">
        <div class="info"><strong>Nama :</strong> <?php echo $_POST['nama']; ?></div>
        <div class="info"><strong>Email :</strong> <?php echo $_POST['email']; ?></div>
        <div class="waktu">
            Login pada : <?php echo "$jam WIB | $hari, $tanggal"; ?>
        </div>
        <br>
        <a href="post.php" style="color: #007bff; text-decoration: none;">Kembali</a>
    </div>
</body>
</html>