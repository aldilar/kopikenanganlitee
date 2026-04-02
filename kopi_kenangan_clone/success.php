<?php include 'config.php'; include 'header.php'; ?>
<div class="container my-5 text-center min-vh-50 d-flex flex-column justify-content-center align-items-center">
    <div class="bg-white p-5 rounded-4 shadow border-0 text-center position-relative" style="max-width: 500px;">
        <!-- Animasi Sederhana -->
        <div class="mb-4">
            <div class="d-inline-flex justify-content-center align-items-center rounded-circle bg-success bg-opacity-10" style="width: 100px; height: 100px;">
                <i class="ph-fill ph-check-circle text-success" style="font-size: 60px;"></i>
            </div>
        </div>
        
        <h2 class="fw-black mb-2 text-dark">Pesanan Berhasil!</h2>
        <p class="text-secondary mb-4">Terima kasih atas pesanan Anda. Kopi akan segera diracik oleh Orang Dalam (Zara) dan diamankan secara sistem oleh Wawa.</p>
        
        <div class="bg-light p-4 rounded-4 text-start mb-4 shadow-sm border border-secondary border-opacity-25">
            <div class="d-flex justify-content-between border-bottom border-dark border-opacity-10 pb-3 mb-3">
                <span class="text-muted fw-semibold">ID Transaksi</span>
                <span class="fw-bold text-dark">#RASA-<?= $_GET['order_id'] ?? rand(1000,9999) ?></span>
            </div>
            <div class="d-flex justify-content-between border-bottom border-dark border-opacity-10 pb-3 mb-3">
                <span class="text-muted fw-semibold">Metode Pembayaran</span>
                <span class="fw-bold text-dark"><?= urldecode($_GET['method']) ?? 'COD' ?></span>
            </div>
            <div class="d-flex justify-content-between align-items-center mt-2">
                <span class="text-muted fw-semibold">Total Dibayar</span>
                <span class="fw-black text-success fs-4">Rp <?= number_format($_GET['amount'] ?? 0,0,',','.') ?></span>
            </div>
        </div>
        
        <div class="d-flex gap-2">
            <a href="index.php" class="btn btn-outline-dark rounded-pill fw-bold w-50 py-2">Beranda</a>
            <a href="menu.php" class="btn btn-primary-custom rounded-pill fw-bold w-50 py-2">Pesan Lagi</a>
        </div>
    </div>
</div>
<style>
    body { background-color: #f0f2f5; }
</style>
<?php include 'footer.php'; ?>
