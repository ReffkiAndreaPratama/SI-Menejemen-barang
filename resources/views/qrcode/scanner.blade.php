@extends('layouts.app')

@section('title', 'QR Code Scanner')

@section('content')
<div class="container">
    <div class="row mb-4 justify-content-center">
        <div class="col-md-8">
            <h3 class="fw-bold mb-2 text-center">QR Code Aset Scanner</h3>
            <p class="text-muted text-center">Pindai QR code untuk mencari informasi aset dengan cepat</p>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <div id="scanner-container" style="position: relative; width: 100%; max-height: 400px; background: #f0f0f0; border-radius: 8px; overflow: hidden;">
                        <video id="scanner-video" style="width: 100%; height: auto;" autoplay playsinline muted></video>
                        <canvas id="canvas" style="display:none;"></canvas>
                        <canvas id="uploadCanvas" style="display:none;"></canvas>
                    </div>

                    <div class="mt-3">
                        <button class="btn btn-primary" id="startBtn">
                            <i class="bi bi-camera"></i> Mulai Scan
                        </button>
                        <button class="btn btn-danger" id="stopBtn" style="display:none;">
                            <i class="bi bi-stop-circle"></i> Hentikan
                        </button>
                    </div>

                    <div class="mt-3">
                        <label class="form-label">Atau upload foto QR Code:</label>
                        <input type="file" class="form-control" id="qrImageInput" accept="image/*">
                        <button class="btn btn-warning w-100 mt-2" onclick="uploadQRImage()">
                            <i class="bi bi-upload"></i> Upload & Scan
                        </button>
                    </div>

                    <div class="mt-3">
                        <div class="form-group">
                            <label class="form-label">Atau masukkan kode aset:</label>
                            <input type="text" class="form-control" id="manualCode" placeholder="Cth: AST001">
                        </div>
                        <button class="btn btn-info w-100" onclick="searchManual()">
                            <i class="bi bi-search"></i> Cari
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light">
                    <h6 class="fw-bold mb-0">📦 Hasil Scan</h6>
                </div>
                <div class="card-body" id="resultContainer" style="min-height: 300px;">
                    <p class="text-muted text-center">Hasil scan akan ditampilkan di sini</p>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Libraries -->
<script src="https://cdn.jsdelivr.net/npm/jsqr@1.4.0/dist/jsQR.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
const video = document.getElementById('scanner-video');
const canvas = document.getElementById('canvas');
const startBtn = document.getElementById('startBtn');
const stopBtn = document.getElementById('stopBtn');
const resultContainer = document.getElementById('resultContainer');

let scanning = false;
let stream = null;

startBtn.addEventListener('click', startScanning);
stopBtn.addEventListener('click', stopScanning);
document.getElementById('manualCode').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') searchManual();
});

async function startScanning() {
    try {
        stream = await navigator.mediaDevices.getUserMedia({ 
            video: { 
                facingMode: { ideal: 'environment' },
                width: { ideal: 1280 },
                height: { ideal: 720 }
            } 
        });
        
        video.srcObject = stream;
        video.play();
        
        scanning = true;
        startBtn.style.display = 'none';
        stopBtn.style.display = 'inline-block';
        
        scanFrame();
    } catch (err) {
        console.error('Failed to access camera:', err);
        
        let errorMessage = 'Pastikan izin kamera diberikan dan kamera terhubung.';
        
        // Check specific errors
        if (err.name === 'NotAllowedError') {
            errorMessage = 'Izin kamera ditolak. Mohon berikan izin kamera di browser.';
        } else if (err.name === 'NotFoundError') {
            errorMessage = 'Kamera tidak ditemukan. Pastikan perangkat memiliki kamera.';
        } else if (err.name === 'NotReadableError') {
            errorMessage = 'Kamera sedang digunakan oleh aplikasi lain.';
        } else if (window.isSecureContext === false && !window.location.hostname.includes('localhost')) {
            errorMessage = 'Kamera hanya bisa diakses melalui HTTPS atau localhost. Anda mengakses: ' + window.location.href;
        }

        Swal.fire({
            title: 'Gagal Akses Kamera',
            html: errorMessage,
            icon: 'error'
        });
    }
}

function stopScanning() {
    scanning = false;
    video.pause();
    video.srcObject = null;
    
    if (stream) {
        stream.getTracks().forEach(track => track.stop());
        stream = null;
    }
    
    startBtn.style.display = 'inline-block';
    stopBtn.style.display = 'none';
}

function scanFrame() {
    if (!scanning) return;

    const context = canvas.getContext('2d');
    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;

    if (video.videoWidth > 0 && video.videoHeight > 0) {
        context.drawImage(video, 0, 0, canvas.width, canvas.height);
        const imageData = context.getImageData(0, 0, canvas.width, canvas.height);
        const code = jsQR(imageData.data, imageData.width, imageData.height);

        if (code) {
            console.log('QR Code detected:', code.data);
            const asetId = extractAsetId(code.data);
            
            if (asetId) {
                stopScanning();
                fetchAsetData(asetId);
            }
        }
    }

    requestAnimationFrame(scanFrame);
}

function extractAsetId(url) {
    // Extract ID dari URL format: /assets/123/detail atau /aset/123/detail
    let match = url.match(/\/assets\/(\d+)/);
    if (match) return match[1];
    match = url.match(/\/aset\/(\d+)/);
    if (match) return match[1];
    
    // Jika tidak ada pattern URL, berarti kode_barang langsung (misal: AST-001)
    if (url.startsWith('AST-') || url.startsWith('ast-')) {
        return url;
    }
    
    return null;
}

function uploadQRImage() {
    const fileInput = document.getElementById('qrImageInput');
    const file = fileInput.files[0];
    
    if (!file) {
        Swal.fire('Pilih File', 'Silakan pilih gambar QR Code terlebih dahulu', 'warning');
        return;
    }
    
    const reader = new FileReader();
    reader.onload = function(e) {
        const img = new Image();
        img.onload = function() {
            const tempCanvas = document.getElementById('uploadCanvas');
            const tempCtx = tempCanvas.getContext('2d');
            tempCanvas.width = img.width;
            tempCanvas.height = img.height;
            tempCtx.drawImage(img, 0, 0);
            
            const imageData = tempCtx.getImageData(0, 0, tempCanvas.width, tempCanvas.height);
            const code = jsQR(imageData.data, imageData.width, imageData.height);
            
            if (code) {
                console.log('QR Code detected from image:', code.data);
                const asetId = extractAsetId(code.data);
                
                if (asetId) {
                    fetchAsetData(asetId);
                } else {
                    searchByCode(code.data);
                }
            } else {
                Swal.fire('Tidak Terdeteksi', 'QR Code tidak ditemukan dalam gambar', 'error');
            }
        };
        img.src = e.target.result;
    };
    reader.readAsDataURL(file);
}

function searchManual() {
    const code = document.getElementById('manualCode').value.trim();
    if (!code) {
        Swal.fire('Error', 'Masukkan kode aset terlebih dahulu', 'error');
        return;
    }
    
    // Search by kode_aset
    searchByCode(code);
}

function searchByCode(code) {
    // Assume ada API endpoint untuk search by code
    fetch(`/api/aset/search?code=${code}`)
        .then(response => response.json())
        .then(data => {
            if (data.success && data.data) {
                displayResult(data.data);
            } else {
                Swal.fire('Tidak Ditemukan', 'Aset dengan kode ' + code + ' tidak ditemukan', 'error');
            }
        })
        .catch(err => {
            console.error(err);
            Swal.fire('Error', 'Terjadi kesalahan', 'error');
        });
}

function fetchAsetData(asetId) {
    // Check if it's a kode_barang (like AST-001) or ID
    if (asetId.startsWith('AST-') || !isNaN(asetId)) {
        // Search by kode_barang
        fetch(`/qrcode/search?code=${asetId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    displayResult(data.data);
                } else {
                    Swal.fire('Tidak Ditemukan', 'Aset tidak ditemukan', 'error');
                }
            })
            .catch(err => {
                console.error(err);
                Swal.fire('Error', 'Terjadi kesalahan', 'error');
            });
    } else {
        // Search by ID
        fetch(`/qrcode/${asetId}/scan-result`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    displayResult(data.data);
                } else {
                    Swal.fire('Error', 'Gagal memuat data aset', 'error');
                }
            })
            .catch(err => {
                console.error(err);
                Swal.fire('Error', 'Terjadi kesalahan', 'error');
            });
    }
}

function displayResult(data) {
    const html = `
        <div class="alert alert-success" role="alert">
            ✓ Aset Ditemukan
        </div>
        
        <table class="table table-sm mb-3">
            <tr>
                <td class="fw-bold" style="width: 40%;">Kode Aset</td>
                <td>${data.kode_aset}</td>
            </tr>
            <tr>
                <td class="fw-bold">Barang</td>
                <td>${data.barang}</td>
            </tr>
            <tr>
                <td class="fw-bold">Ruangan</td>
                <td>${data.ruangan}</td>
            </tr>
            <tr>
                <td class="fw-bold">Kondisi</td>
                <td><span class="badge bg-info">${data.kondisi}</span></td>
            </tr>
            <tr>
                <td class="fw-bold">Jumlah</td>
                <td>${data.jumlah}</td>
            </tr>
            <tr>
                <td class="fw-bold">Status</td>
                <td><span class="badge bg-secondary">${data.status}</span></td>
            </tr>
        </table>
        
        <a href="${data.url}" class="btn btn-primary w-100">
            <i class="bi bi-eye"></i> Lihat Detail
        </a>
    `;
    
    resultContainer.innerHTML = html;
}
</script>

<style>
#scanner-video {
    object-fit: cover;
}
</style>
@endsection
