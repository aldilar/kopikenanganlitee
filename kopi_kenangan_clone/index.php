<?php include 'config.php'; include 'header.php'; ?>
<section class="container my-5">
    <div class="row align-items-center min-vh-50">
        <div class="col-lg-6 mb-5 mb-lg-0 text-center text-lg-start">
            <span class="badge bg-danger mb-3 px-3 py-2 rounded-pill fw-normal shadow-sm">#1 Kopi Hits Masa Kini</span>
            <h1 class="display-4 mb-3" style="font-weight: 800; line-height: 1.2;">Bukan Sekadar Kopi, <br>Ini <span style="color: #d35400;">Rasa Kenangan</span>.</h1>
            <p class="lead text-secondary mb-4">Rasakan racikan kopi terbaik dari biji kopi Nusantara pilihan. Cocok untuk menemani harimu yang sibuk atau hatimu yang sedang rindu kenangan sang mantan.</p>
            <div class="d-flex gap-3 justify-content-center justify-content-lg-start">
                <a href="menu.php" class="btn btn-primary-custom btn-lg shadow-sm">Lihat Menu <i class="ph ph-arrow-right"></i></a>
                <a href="about.php" class="btn btn-outline-dark btn-lg rounded-pill px-4 fw-semibold border-2">Kenali Tim Kami</a>
            </div>
        </div>
        <div class="col-lg-6">
            <img src="https://images.unsplash.com/photo-1554118811-1e0d58224f24?auto=format&fit=crop&w=800&q=80" alt="Kopi" class="img-fluid rounded-4 shadow" style="object-fit: cover; height: 500px; width: 100%;">
        </div>
    </div>
</section>

<section class="container my-5 py-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold fs-1">Favorite Mantan</h2>
        <p class="text-secondary">Menu paling laris yang bikin ketagihan.</p>
    </div>
    <div class="row g-4">
        <?php
        $res = $conn->query("SELECT * FROM products LIMIT 3");
        while($row = $res->fetch_assoc()):
        ?>
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden position-relative" style="transition: transform 0.3s ease;">
                <img src="<?= $row['image_url'] ?>" class="card-img-top" style="height: 250px; object-fit: cover;" alt="<?= $row['name'] ?>">
                <div class="position-absolute top-0 end-0 m-3 badge bg-white text-dark rounded-pill shadow-sm"><i class="ph-fill ph-star text-warning"></i> Best Seller</div>
                <div class="card-body p-4 text-center">
                    <span class="badge bg-light text-secondary border mb-2 px-3"><?= $row['category'] ?></span>
                    <h5 class="card-title fw-bold"><?= $row['name'] ?></h5>
                    <p class="text-muted small"><?= $row['description'] ?></p>
                    <h4 class="text-danger fw-bold mb-4">Rp <?= number_format($row['price'],0,',','.') ?></h4>
                    <a href="checkout.php?id=<?= $row['id'] ?>" class="btn btn-primary-custom w-100">Beli Sekarang</a>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</section>
<style>.card:hover { transform: translateY(-8px); box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important; }</style>
<?php include 'footer.php'; ?>
