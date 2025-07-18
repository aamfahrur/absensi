<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Scan Barcode Absensi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .scan-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            padding: 2rem;
            margin: 2rem auto;
            max-width: 500px;
        }
        .camera-container {
            position: relative;
            border: 3px dashed #dee2e6;
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            margin: 20px 0;
            min-height: 300px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .camera-container.active {
            border-color: #28a745;
            background-color: #f8fff9;
        }
        #reader {
            width: 100%;
            max-width: 400px;
        }
        .btn-scan {
            background: linear-gradient(135deg, #28a745, #20c997);
            border: none;
            border-radius: 10px;
            padding: 12px 30px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
        }
        .btn-scan:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(40, 167, 69, 0.3);
        }
        .alert {
            border-radius: 10px;
            border: none;
            font-weight: 500;
        }
        .logo {
            text-align: center;
            margin-bottom: 2rem;
        }
        .logo h1 {
            color: #667eea;
            font-weight: 700;
            margin: 0;
        }
        .logo p {
            color: #6c757d;
            margin: 0;
        }
        .status-info {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 15px;
            margin: 15px 0;
            text-align: center;
        }
        .loading {
            display: none;
        }
        .loading.show {
            display: block;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="scan-container">
            <div class="logo">
                <h1><i class="fas fa-qrcode"></i> Sistem Absensi</h1>
                <p>Scan barcode untuk mencatat kehadiran</p>
            </div>

            <div id="alert-container"></div>

            <div class="camera-container" id="camera-container">
                <div class="text-muted">
                    <i class="fas fa-camera fa-3x mb-3"></i>
                    <p>Klik tombol "Mulai Scan" untuk mengaktifkan kamera</p>
                </div>
                <div id="reader"></div>
            </div>

            <div class="text-center">
                <button type="button" class="btn btn-success btn-scan" id="start-scan">
                    <i class="fas fa-camera me-2"></i>Mulai Scan
                </button>
                <button type="button" class="btn btn-danger btn-scan d-none" id="stop-scan">
                    <i class="fas fa-stop me-2"></i>Berhenti Scan
                </button>
            </div>

            <div class="loading text-center mt-3">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-2">Memproses absensi...</p>
            </div>

            <div class="status-info">
                <small class="text-muted">
                    <i class="fas fa-clock me-1"></i>
                    Waktu masuk: Sebelum 07:15 = Hadir, Setelah 07:15 = Terlambat
                </small>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- HTML5 QR Code Scanner -->
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
    
    <script>
        let html5QrcodeScanner = null;
        let isScanning = false;
        let scannerStarting = false;
        
        // DOM Elements
        const startBtn = document.getElementById('start-scan');
        const stopBtn = document.getElementById('stop-scan');
        const cameraContainer = document.getElementById('camera-container');
        const alertContainer = document.getElementById('alert-container');
        const loading = document.querySelector('.loading');

        // CSRF Token
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        // Start scanning
        startBtn.addEventListener('click', function() {
            startScanning();
        });

        // Stop scanning
        stopBtn.addEventListener('click', function() {
            stopScanning();
        });

        // Wait for library to load
        window.addEventListener('load', function() {
            // Check if library is loaded
            if (typeof Html5Qrcode === 'undefined') {
                setTimeout(() => {
                    if (typeof Html5Qrcode === 'undefined') {
                        showAlert('Gagal memuat library scanner. Silakan refresh halaman.', 'danger');
                    }
                }, 2000);
            }
        });

        function startScanning() {
            if (isScanning || scannerStarting) return;

            // Check if Html5Qrcode is available
            if (typeof Html5Qrcode === 'undefined') {
                showAlert('Library HTML5 QR Code belum dimuat. Silakan refresh halaman.', 'danger');
                return;
            }

            scannerStarting = true;
            startBtn.disabled = true;

            // Clear any existing scanner instance
            if (html5QrcodeScanner) {
                try {
                    html5QrcodeScanner.clear();
                } catch (err) {
                    console.warn('Error clearing previous scanner:', err);
                }
            }

            html5QrcodeScanner = new Html5Qrcode("reader");
            
            // Clear camera container
            cameraContainer.innerHTML = '<div id="reader"></div>';
            cameraContainer.classList.add('active');

            // Get cameras
            Html5Qrcode.getCameras().then(devices => {
                if (devices && devices.length) {
                    // Use back camera if available, otherwise use first camera
                    const cameraId = devices.find(device => 
                        device.label.toLowerCase().includes('back') || 
                        device.label.toLowerCase().includes('rear') ||
                        device.label.toLowerCase().includes('environment')
                    )?.id || devices[0].id;

                    const config = {
                        fps: 10,
                        qrbox: { width: 250, height: 250 },
                        aspectRatio: 1.0
                    };

                    html5QrcodeScanner.start(
                        cameraId,
                        config,
                        (decodedText, decodedResult) => {
                            // Success callback
                            onScanSuccess(decodedText);
                        },
                        (errorMessage) => {
                            // Error callback (optional) - silent errors
                        }
                    ).then(() => {
                        isScanning = true;
                        scannerStarting = false;
                        startBtn.classList.add('d-none');
                        startBtn.disabled = false;
                        stopBtn.classList.remove('d-none');
                        showAlert('Kamera berhasil diaktifkan. Arahkan ke barcode.', 'success');
                    }).catch(err => {
                        console.error('Error starting camera:', err);
                        showAlert('Gagal memulai kamera: ' + err, 'danger');
                        scannerStarting = false;
                        startBtn.disabled = false;
                        resetCameraContainer();
                    });
                } else {
                    showAlert('Tidak ada kamera yang ditemukan pada perangkat ini', 'danger');
                    scannerStarting = false;
                    startBtn.disabled = false;
                    resetCameraContainer();
                }
            }).catch(err => {
                console.error('Error accessing cameras:', err);
                showAlert('Error mengakses kamera: ' + err, 'danger');
                scannerStarting = false;
                startBtn.disabled = false;
                resetCameraContainer();
            });
        }

        function stopScanning() {
            console.log('Stop scanning called, isScanning:', isScanning, 'scanner exists:', !!html5QrcodeScanner);
            
            // Always reset UI state first
            isScanning = false;
            scannerStarting = false;
            startBtn.classList.remove('d-none');
            startBtn.disabled = false;
            stopBtn.classList.add('d-none');

            if (!html5QrcodeScanner) {
                resetCameraContainer();
                return Promise.resolve();
            }

            // Try to stop the scanner with timeout protection
            return new Promise((resolve) => {
                const timeout = setTimeout(() => {
                    console.warn('Scanner stop timeout, forcing cleanup');
                    html5QrcodeScanner = null;
                    resetCameraContainer();
                    resolve();
                }, 3000);

                try {
                    html5QrcodeScanner.stop().then(() => {
                        clearTimeout(timeout);
                        console.log('Scanner stopped successfully');
                        html5QrcodeScanner.clear().catch(err => console.warn('Clear error:', err));
                        html5QrcodeScanner = null;
                        resetCameraContainer();
                        resolve();
                    }).catch(err => {
                        clearTimeout(timeout);
                        console.warn('Error stopping scanner:', err);
                        try {
                            html5QrcodeScanner.clear();
                        } catch (clearErr) {
                            console.warn('Clear after stop error:', clearErr);
                        }
                        html5QrcodeScanner = null;
                        resetCameraContainer();
                        resolve();
                    });
                } catch (err) {
                    clearTimeout(timeout);
                    console.warn('Scanner stop exception:', err);
                    html5QrcodeScanner = null;
                    resetCameraContainer();
                    resolve();
                }
            });
        }

        function resetCameraContainer() {
            cameraContainer.classList.remove('active');
            cameraContainer.innerHTML = `
                <div class="text-muted">
                    <i class="fas fa-camera fa-3x mb-3"></i>
                    <p>Klik tombol "Mulai Scan" untuk mengaktifkan kamera</p>
                </div>
            `;
        }

        function onScanSuccess(decodedText) {
            console.log('QR Code detected:', decodedText);
            
            // Prevent multiple simultaneous scans
            if (!isScanning) return;
            
            // Immediately set flag to prevent re-entry
            isScanning = false;
            
            // Show loading
            loading.classList.add('show');

            // Send barcode to server
            fetch('{{ route("scan.store") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    barcode: decodedText
                })
            })
            .then(response => response.json())
            .then(data => {
                loading.classList.remove('show');
                
                if (data.success) {
                    showSuccessAlert(data.message, data.data);
                    // Stop scanning after successful scan
                    setTimeout(() => {
                        stopScanning();
                    }, 3000);
                } else {
                    showAlert(data.message, 'danger');
                    // Allow retry after error
                    setTimeout(() => {
                        isScanning = true;
                    }, 3000);
                }
            })
            .catch(error => {
                loading.classList.remove('show');
                console.error('Error:', error);
                showAlert('Terjadi kesalahan koneksi. Pastikan server berjalan.', 'danger');
                // Allow retry after error
                setTimeout(() => {
                    isScanning = true;
                }, 3000);
            });
        }

        function showAlert(message, type) {
            const alertHtml = `
                <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                    <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'} me-2"></i>
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            `;
            alertContainer.innerHTML = alertHtml;
            
            // Auto hide after 5 seconds
            setTimeout(() => {
                const alert = alertContainer.querySelector('.alert');
                if (alert) {
                    alert.remove();
                }
            }, 5000);
        }

        function showSuccessAlert(message, data) {
            const alertHtml = `
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <div class="d-flex align-items-center mb-2">
                        <i class="fas fa-check-circle fa-2x me-3 text-success"></i>
                        <div>
                            <h5 class="alert-heading mb-1">Absensi Berhasil!</h5>
                            <p class="mb-0">${message}</p>
                        </div>
                    </div>
                    <hr>
                    <div class="row text-center">
                        <div class="col-6">
                            <strong>Nama:</strong><br>
                            <span class="text-primary">${data.student_name}</span>
                        </div>
                        <div class="col-6">
                            <strong>NIS:</strong><br>
                            <span class="text-primary">${data.student_id}</span>
                        </div>
                    </div>
                    <div class="row text-center mt-2">
                        <div class="col-4">
                            <strong>Kelas:</strong><br>
                            <span class="text-info">${data.class}</span>
                        </div>
                        <div class="col-4">
                            <strong>Jam:</strong><br>
                            <span class="text-info">${data.check_in_time}</span>
                        </div>
                        <div class="col-4">
                            <strong>Status:</strong><br>
                            <span class="badge bg-${data.status === 'Hadir' ? 'success' : 'warning'}">${data.status}</span>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            `;
            alertContainer.innerHTML = alertHtml;
            
            // Auto hide after 10 seconds
            setTimeout(() => {
                const alert = alertContainer.querySelector('.alert');
                if (alert) {
                    alert.remove();
                }
            }, 10000);
        }

        // Clean up on page unload
        window.addEventListener('beforeunload', function() {
            if (html5QrcodeScanner) {
                try {
                    html5QrcodeScanner.stop().catch(() => {});
                    html5QrcodeScanner.clear().catch(() => {});
                } catch (err) {
                    // Silent cleanup
                }
            }
        });
        
        // Additional cleanup on page visibility change
        document.addEventListener('visibilitychange', function() {
            if (document.hidden && isScanning) {
                stopScanning();
            }
        });
    </script>
</body>
</html>
