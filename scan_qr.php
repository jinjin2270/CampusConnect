<?php 
include 'includes/header.php'; 
require 'db.php';
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'officer') { header("Location: dashboard.php"); exit(); }
include 'includes/navbar.php'; 
?>

<div class="container mt-5 mb-5 text-center">
    <h2 class="fw-bold mb-4" style="color: var(--primary-navy);">Scan Student QR Code</h2>
    
    <!-- The scanner container -->
    <div id="reader" style="width: 100%; max-width: 500px; margin: 0 auto; border: 2px solid var(--primary-navy); border-radius: 10px; overflow: hidden;"></div>
    
    <div id="result" class="mt-3 fs-5 fw-bold text-success"></div>
</div>

<!-- Load the Scanner Library -->
<script src="https://unpkg.com/html5-qrcode"></script>
<script>
    function onScanSuccess(decodedText, decodedResult) {
        // Stop scanning once successful
        html5QrcodeScanner.clear();
        
        // Show success message
        document.getElementById('result').innerHTML = "Scanned: " + decodedText + ". Processing...";

        // Send the scanned text to PHP via AJAX to record attendance
        fetch('process_scan.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'qr_data=' + encodeURIComponent(decodedText)
        })
        .then(response => response.text())
        .then(data => {
            document.getElementById('result').innerHTML = data;
        })
        .catch(error => {
            document.getElementById('result').innerHTML = "<span class='text-danger'>Error processing scan.</span>";
        });
    }

    // Initialize the scanner
    let html5QrcodeScanner = new Html5QrcodeScanner(
        "reader", { fps: 10, qrbox: { width: 250, height: 250 } }
    );
    html5QrcodeScanner.render(onScanSuccess);
</script>

</body>
</html>