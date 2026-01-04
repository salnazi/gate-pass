<?php
/**
 * Author : Salim Nazir / JA Square
 * Module : Camera QR Scanner (Compact Version)
 */
include 'header.php'; 
?>

<style>
    /* Remove body padding to save space */
    .scanner-container {
        max-width: 320px;
        margin: 5px auto;
        padding: 5px;
        text-align: center;
    }
    .scanner-info {
        background: white;
        padding: 16px;
        border-radius: 24px;
        border: 1px solid var(--out);
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }
    #reader {
        width: 100%;
        border-radius: 16px;
        overflow: hidden;
        border: none !important;
        background: #000;
    }
    /* Shrink the library buttons/text */
    #reader__dashboard_section_csr button {
        background: var(--prm) !important;
        color: white !important;
        border: none !important;
        padding: 8px 16px !important;
        border-radius: 100px !important;
        font-size: 13px !important;
        margin: 5px !important;
    }
    #reader__status_span { font-size: 12px !important; }
    
    .scan-header-icon { font-size: 40px; color: var(--prm); margin-bottom: 0; }
    .scan-title { margin: 5px 0; font-size: 18px; font-weight: 500; }
</style>

<script src="https://unpkg.com/html5-qrcode"></script>

<div class="scanner-container">
    <div class="scanner-info">
        <span class="material-icons-sharp scan-header-icon">qr_code_scanner</span>
        <h2 class="scan-title">Scan Gate Pass</h2>
        
        <div id="reader"></div>

        <div id="result-info" style="margin-top: 10px; font-size: 14px; font-weight: 600; color: var(--prm); display: none;">
            <div class="spinner" style="display:inline-block; width:12px; height:12px; border:2px solid #6750a4; border-top:2px solid transparent; border-radius:50%; animation:spin 1s linear infinite;"></div>
            Verifying...
        </div>
    </div>

    <a href="verify_pass.php" style="display: inline-block; margin-top: 12px; color: #79747e; text-decoration: none; font-size: 12px;">
        Manual Entry
    </a>
</div>

<style>
    @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
</style>

<script>
    function onScanSuccess(decodedText) {
        // Stop the scanner to prevent multiple scans
        html5QrcodeScanner.clear();
        
        document.getElementById('result-info').style.display = 'block';
        
        // Redirect immediately for a fast demo experience
        window.location.href = "verify_pass.php?id=" + encodeURIComponent(decodedText);
    }

    // Configured for a smaller, faster window
    let html5QrcodeScanner = new Html5QrcodeScanner(
        "reader", 
        { 
            fps: 15, 
            qrbox: {width: 250, height: 250},
            aspectRatio: 1.0,
            rememberLastUsedCamera: true,
            supportedScanTypes: [Html5QrcodeScanType.SCAN_TYPE_CAMERA]
        },
        false
    );
    
    html5QrcodeScanner.render(onScanSuccess);
</script>

<?php include 'footer.php'; ?>