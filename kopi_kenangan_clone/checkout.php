<?php include 'config.php'; include 'header.php'; 
if(!isset($_GET['id'])) { echo "<script>window.location='menu.php';</script>"; exit;}
$id = $_GET['id'];
$res = $conn->query("SELECT * FROM products WHERE id = $id");
if($res->num_rows == 0){ echo "<script>window.location='menu.php';</script>"; exit;}
$product = $res->fetch_assoc();
?>
<div class="container my-5 pb-5">
    <div class="row g-5">
        <!-- Form Checkout -->
        <div class="col-lg-7">
            <h3 class="fw-bold mb-4 fs-2">Pembayaran Checkout</h3>
            <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5">
                <form action="process_payment.php" method="POST">
                    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                    <input type="hidden" name="total_amount" value="<?= $product['price'] ?>">
                    
                    <h5 class="fw-bold mb-3 text-dark">Data Pemesan</h5>
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-secondary">Nama Lengkap</label>
                        <input type="text" name="customer_name" class="form-control form-control-lg bg-light border-0" required placeholder="Contoh: Raka Mantan Zara">
                    </div>
                    <div class="mb-5">
                        <label class="form-label fw-semibold text-secondary">No. WhatsApp</label>
                        <input type="number" name="customer_phone" class="form-control form-control-lg bg-light border-0" required placeholder="08123456789">
                    </div>

                    <h5 class="fw-bold mb-3 text-dark">Pilih Metode Pembayaran</h5>
                    <div class="d-grid gap-3 mb-5">
                        <label class="btn btn-outline-dark text-start p-3 rounded-3 d-flex justify-content-between align-items-center">
                            <div class="fw-semibold"><i class="ph ph-qr-code me-2 fs-4 text-primary"></i> QRIS (Gopay/OVO/Dana)</div>
                            <input type="radio" name="payment_method" value="QRIS" class="form-check-input" required>
                        </label>
                        <label class="btn btn-outline-dark text-start p-3 rounded-3 d-flex justify-content-between align-items-center">
                            <div class="fw-semibold"><i class="ph ph-bank me-2 fs-4 text-success"></i> Virtual Account Bank</div>
                            <input type="radio" name="payment_method" value="Virtual Account" class="form-check-input" required>
                        </label>
                        <label class="btn btn-outline-dark text-start p-3 rounded-3 d-flex justify-content-between align-items-center">
                            <div class="fw-semibold"><i class="ph ph-money me-2 fs-4 text-warning"></i> Bayar di Tempat (COD)</div>
                            <input type="radio" name="payment_method" value="COD" class="form-check-input" required>
                        </label>
                    </div>
                    
                    <button type="submit" class="btn btn-primary-custom btn-lg w-100 fw-bold shadow-sm" style="padding: 15px;">Konfirmasi & Bayar Rp <?= number_format($product['price'],0,',','.') ?></button>
                </form>
            </div>
        </div>
        
        <!-- Order Summary -->
        <div class="col-lg-5">
            <div class="position-sticky" style="top: 100px;">
                <h3 class="fw-bold mb-4 fs-2">Detail Pesanan</h3>
                <div class="card border-0 shadow-sm rounded-4 p-4">
                    <div class="d-flex gap-4 align-items-center mb-4">
                        <img src="<?= $product['image_url'] ?>" class="rounded-4 shadow-sm" style="width: 120px; height: 120px; object-fit: cover;">
                        <div>
                            <span class="badge bg-light text-secondary border mb-2"><?= $product['category'] ?></span>
                            <h5 class="fw-bold mb-1 fs-5"><?= $product['name'] ?></h5>
                            <h4 class="text-danger fw-bold m-0 mt-2">Rp <?= number_format($product['price'],0,',','.') ?></h4>
                        </div>
                    </div>
                    <hr class="text-black-50 mb-4">
                    <div class="d-flex justify-content-between mb-2 text-secondary fw-semibold">
                        <span>Subtotal Produk</span>
                        <span>Rp <?= number_format($product['price'],0,',','.') ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-3 text-secondary fw-semibold">
                        <span>Biaya Platform (Wawa & Zara)</span>
                        <span class="text-success">Gratis!</span>
                    </div>
                    <div class="bg-light p-3 rounded-3 d-flex justify-content-between align-items-center mt-3">
                        <span class="fs-5 fw-bold mb-0">Total</span>
                        <span class="fs-4 fw-black text-danger mb-0">Rp <?= number_format($product['price'],0,',','.') ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include 'footer.php'; ?>
