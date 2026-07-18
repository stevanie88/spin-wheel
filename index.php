<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>SPIN88 | Lucky Spin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="container py-5">
  <div class="text-center">
    <h1>🎡 SPIN88</h1>
    <p>Lucky Spin Berhadiah</p>
  </div>

  <div class="row justify-content-center mt-4">
    <div class="col-lg-5">
      <div class="card p-4 shadow-lg">
        <input type="text" id="fullname" class="form-control mb-3" placeholder="Nama Lengkap">
        <input type="text" id="phone" class="form-control mb-3" placeholder="Nomor HP">
        <input type="text" id="voucher" class="form-control mb-4" placeholder="Kode Voucher">
        <button class="btn btn-warning w-100" id="btnSpin">SPIN SEKARANG</button>
      </div>
    </div>
  </div>

  <div class="text-center mt-5">
    <canvas id="wheelCanvas" width="500" height="500"></canvas>
    <div id="result" class="mt-4"></div>
  </div>
</div>

<script src="assets/js/wheel.js"></script>
</body>
</html>
