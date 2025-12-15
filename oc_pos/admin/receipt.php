<?php
$cart = [];
if(isset($_POST['cart_data'])){
    $cart = json_decode($_POST['cart_data'], true);
}

$customerName = $_POST['customer_name'] ?? "N/A";
$customerTIN  = $_POST['customer_tin'] ?? "N/A";
$cash = floatval($_POST['cash_amount'] ?? 0);
$change = floatval($_POST['change_amount'] ?? 0);

$vatRate = 0.12;
$total = 0;
foreach($cart as $item) {
    $total += $item['price'] * $item['qty'];
}
$vat = $total * $vatRate;
$grandTotal = $total + $vat;

// Prepare filename format: JOHN_DOE_12_09_2025
$filename = strtoupper(str_replace(' ', '_', $customerName)) . "_" . date('d_m_Y');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Receipt</title>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<style>
body {
    font-family: "Arial", sans-serif;
    background: #f5f5f5;
    display: flex;
    justify-content: center;
    padding: 20px;
}

.receipt {
    width: 320px;
    background: #fff;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    font-size: 14px;
    line-height: 1.5;
    color: #333;
}

.center { text-align: center; }
.dashed { border-bottom: 1px dashed #aaa; margin: 12px 0; }
.customer-info div { margin-bottom: 4px; }
.item-block { margin-bottom: 10px; }
.item-name { font-weight: 600; font-size: 14px; word-break: break-word; }
.item-meta { display: flex; justify-content: space-between; font-size: 13px; margin-top: 2px; }
.totals { display: flex; justify-content: space-between; margin-top: 6px; }
.grand-total { font-weight: bold; font-size: 16px; border-top: 1px solid #ccc; padding-top: 4px; }
.cash-change { display: flex; justify-content: space-between; font-weight: 600; margin-top: 4px; color: #007BFF; }
.thank-you { margin-top: 14px; text-align: center; font-style: italic; font-size: 13px; color: #555; }
.footer-time { text-align: center; font-size: 12px; margin-top: 8px; color: #888; }
.save-btn { margin-top: 15px; display: block; width: 100%; padding: 10px; background: #28a745; color: white; border: none; cursor: pointer; font-weight: bold; border-radius: 4px; transition: 0.2s; }
.save-btn:hover { background: #218838; }
</style>
</head>
<body>
<div id="receipt-container" class="receipt">

    <div class="center" style="font-size:12px;">OC BRAND - MANDALUYONG CITY</strong></div>
    <div class="center" style="font-size:12px;">312 RT. REV. G. AGLIPAY, MANDALUYONG</div>
    <div class="center" style="font-size:12px;">VAT REG TIN: 000-388-474-00738</div>
    <div class="center" style="font-size:12px;">TEL NO: 09998877665</div>
    <div class="center" style="font-size:12px;">VIBER NO: 09998877665</div>


    <div class="dashed"></div>

    <div class="customer-info">
        <div><strong>Customer Name:</strong> <?php echo htmlspecialchars($customerName); ?></div>
        <div><strong>TIN ID:</strong> <?php echo htmlspecialchars($customerTIN); ?></div>
    </div>

    <div class="dashed"></div>

    <?php foreach($cart as $item): ?>
        <div class="item-block">
            <div class="item-name"><?php echo $item['name']; ?></div>
            <div class="item-meta">
                <span><?php echo $item['qty']; ?> x ₱<?php echo number_format($item['price'],2); ?></span>
                <span>₱<?php echo number_format($item['price'] * $item['qty'], 2); ?></span>
            </div>
        </div>
    <?php endforeach; ?>

    <div class="dashed"></div>

    <div class="totals"><span>Subtotal:</span><span>₱<?php echo number_format($total,2); ?></span></div>
    <div class="totals"><span>VAT (12%):</span><span>₱<?php echo number_format($vat,2); ?></span></div>
    <div class="totals grand-total"><span>Grand Total:</span><span>₱<?php echo number_format($grandTotal,2); ?></span></div>

    <div class="cash-change"><span>Cash:</span><span>₱<?php echo number_format($cash,2); ?></span></div>
    <div class="cash-change"><span>Change:</span><span>₱<?php echo number_format($change,2); ?></span></div>

    <div class="dashed"></div>

    <div class="thank-you">Thank you for your purchase!</div>
    <div class="footer-time"><?php echo date('Y-m-d H:i'); ?></div>

    <button class="save-btn" onclick="downloadReceipt()">Save</button>

</div>

<script>
function downloadReceipt() {
    const element = document.getElementById('receipt-container');
    const saveBtn = document.querySelector('.save-btn');

    // Hide the button before saving
    saveBtn.style.display = 'none';

    // Compute receipt height dynamically
    const rect = element.getBoundingClientRect();
    const pdfWidthInches = 3.15; // typical receipt width in inches
    const pdfHeightInches = rect.height * (pdfWidthInches / rect.width);

    const opt = {
        margin: 0.1,
        filename: '<?php echo $filename; ?>.pdf',
        image: { type: 'jpeg', quality: 0.98 },
        html2canvas: { scale: 2 },
        jsPDF: { unit: 'in', format: [pdfWidthInches, pdfHeightInches], orientation: 'portrait' }
    };

    html2pdf().set(opt).from(element).save().then(() => {
        // Show the button again after saving
        saveBtn.style.display = 'block';
    });
}
</script>

</body>
</html>
