@extends('layouts.app')

@section('content')

<div class="mb-4">
    <h4 class="fw-bold mb-1">Scan QR Code</h4>
    <p class="text-muted small">Arahkan kamera ke QR Code barang untuk melihat detail.</p>
</div>

<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card border-0 shadow-sm overflow-hidden">
            <div class="card-header bg-white border-0 p-4">
                <div class="d-flex align-items-center gap-2">
                    <div class="p-2 bg-primary bg-opacity-10 rounded text-primary">
                        <i class="bi bi-camera"></i>
                    </div>
                    <h6 class="fw-bold mb-0">Pemindai Kamera</h6>
                </div>
            </div>
            <div class="card-body p-0 position-relative">
                <div id="reader" style="width: 100%; min-height: 350px; background: #000;"></div>
                
                <div id="scan-result" class="position-absolute bottom-0 start-0 end-0 p-3 bg-white border-top d-none">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted extra-small">Hasil Pemindaian:</div>
                            <div id="result-text" class="fw-bold text-primary text-truncate"></div>
                        </div>
                        <a id="result-link" href="#" class="btn btn-primary btn-sm rounded-pill px-3">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-light border-0 p-3 text-center">
                <p class="text-muted small mb-0">Pastikan pencahayaan cukup dan kode terlihat jelas.</p>
            </div>
        </div>
        
        <div class="mt-4 alert alert-info border-0 small">
            <i class="bi bi-info-circle me-2"></i>
            <strong>Tips:</strong> QR Code berisi link detail barang. Pemindai ini akan otomatis mengarahkan Anda ke halaman tersebut.
        </div>
    </div>
</div>

<script src="https://unpkg.com/html5-qrcode"></script>
<script>
    function onScanSuccess(decodedText, decodedResult) {
        // Hentikan scanner jika sudah berhasil
        // html5QrcodeScanner.clear();
        
        const resultDiv = document.getElementById('scan-result');
        const resultText = document.getElementById('result-text');
        const resultLink = document.getElementById('result-link');
        
        resultDiv.classList.remove('d-none');
        resultText.innerText = decodedText;
        
        // Jika isinya adalah URL aplikasi kita, arahkan langsung
        if(decodedText.includes(window.location.origin)) {
            resultLink.href = decodedText;
            window.location.href = decodedText;
        } else {
            // Jika isinya kode barang (bukan URL), coba arahkan ke pencarian detail
            // Ini tergantung format QR Code yang dibuat
            resultLink.href = '/barang?search=' + decodedText;
        }
    }

    function onScanFailure(error) {
        // kegagalan scanning biasanya diabaikan agar terus mencoba
    }

    let html5QrcodeScanner = new Html5QrcodeScanner(
        "reader", 
        { fps: 10, qrbox: {width: 250, height: 250} },
        /* verbose= */ false
    );
    html5QrcodeScanner.render(onScanSuccess, onScanFailure);
</script>

@endsection
