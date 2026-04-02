<?php include 'config.php'; include 'header.php'; ?>
<div class="container my-5">
    <div class="text-center mb-5">
        <h1 class="fw-bold fs-1">Semua Menu Kami</h1>
        <p class="text-secondary">Pesan minuman dan makanan favoritmu di sini. Dijamin gagal move on.</p>
    </div>
    <div class="row g-4">
        <?php
        $res = $conn->query("SELECT * FROM products ORDER BY category, id");
        while($row = $res->fetch_assoc()):
        ?>
        <div class="col-lg-3 col-md-4 col-sm-6">
            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden" style="transition: transform 0.3s ease;">
                <img src="<?= $row['image_url'] ?>" class="card-img-top" style="height: 200px; object-fit: cover;" alt="<?= $row['name'] ?>">
                <div class="card-body text-center p-3 d-flex flex-column">
                    <h6 class="card-title fw-bold mb-1"><?= $row['name'] ?></h6>
                    <p class="text-muted small mb-2 flex-grow-1" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;"><?= $row['description'] ?></p>
                    <div class="text-danger fw-bold fs-5 mb-3">Rp <?= number_format($row['price'],0,',','.') ?></div>
                    <a href="checkout.php?id=<?= $row['id'] ?>" class="btn btn-primary-custom btn-sm w-100 mt-auto">Pesan Langsung</a>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>
<style>.card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important; }</style>
<?php include 'footer.php'; ?>
