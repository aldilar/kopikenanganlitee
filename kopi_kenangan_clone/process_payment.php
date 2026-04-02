<?php
include 'config.php';
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $customer_name = $_POST['customer_name'];
    $customer_phone = $_POST['customer_phone'];
    $product_id = $_POST['product_id'];
    $total_amount = $_POST['total_amount'];
    $payment_method = $_POST['payment_method'];
    
    // Insert pesanan ke table order
    $stmt = $conn->prepare("INSERT INTO orders (customer_name, customer_phone, total_amount, payment_method, status) VALUES (?, ?, ?, ?, 'Berhasil Dirindukan')");
    $stmt->bind_param("ssis", $customer_name, $customer_phone, $total_amount, $payment_method);
    
    if($stmt->execute()){
        header("Location: success.php?order_id=" . $stmt->insert_id . "&amount=" . $total_amount . "&method=" . urlencode($payment_method));
    } else {
        echo "<h2>Aduh, gagal menyatukan kenangan: " . $stmt->error . "</h2>";
    }
}
?>
