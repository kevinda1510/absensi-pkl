<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Absensi PKL</title>
    <style>
        #camera-container {
            width: 100%;
            max-width: 400px;
            border: 2px solid #333;
            border-radius: 8px;
            overflow: hidden;
            background: #000;
        }
        video, canvas {
            width: 100%;
            height: auto;
            display: block;
        }
    </style>
</head>
<body>
    <h2>Form Absensi PKL Real-Time</h2>

    <form action="{{ route('attendances.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- Hidden Input Koordinat GPS (Dipastikan Selalu Terisi) -->
        <input type="hidden" name="latitude_in" id="lat" value="">
        <input type="hidden" name="longitude_in" id="long" value="">

        <!-- Hidden Input Foto Base64 -->
        <input type="hidden" name="photo_base64" id="photo-data" required>

        <div>
            <label>Status Kehadiran:</label><br>
            <select name="status" required>
                <option value="hadir">Hadir</option>
                <option value="izin">Izin</option>
                <option value="sakit">Sakit</option>
            </select>
        </div>

        <br>

        <!-- AREA KAMERA REAL-TIME -->
        <div>
            <label><strong>Ambil Foto Selfie (Kamera Real-time):</strong></label><br>
            <div id="camera-container">
                <video id="webcam" autoplay playsinline></video>
                <canvas id="canvas" style="display: none;"></canvas>
            </div>
            <br>
            <button type="button" id="btn-capture" style="padding: 8px 15px; background: #2196F3; color: white; border: none; border-radius: 4px; cursor: pointer;">
                📸 Jepret Foto
            </button>
            <p id="camera-status" style="color: gray; font-size: 14px;">Membuka kamera...</p>
        </div>

        <br>

        <div>
            <label>Keterangan:</label><br>
            <textarea name="note" rows="3" placeholder="Isi keterangan jika izin/sakit"></textarea>
        </div>

        <br>

        <!-- Status GPS & Radius -->
        <div style="padding: 10px; border: 1px solid #ccc; background-color: #f9f9f9;">
            <strong>Status Lokasi GPS:</strong>
            <p id="location-status" style="color: blue;">Sedang mendeteksi lokasi kamu...</p>
            <p id="distance-info" style="font-weight: bold;"></p>
        </div>

        <br>

        <!-- Tombol Kirim -->
        <button type="submit" id="btn-submit" disabled style="padding: 10px 20px; cursor: not-allowed;">
            Kirim Absen (Ambil Foto & GPS Dulu)
        </button>
    </form>

    <script>
        const targetLat = -6.892801;  // Koordinat SMKN 11 Bandung
        const targetLong = 107.561570; 
        const maxRadiusMeters = 500;  // Radius diset 500 meter

        let isPhotoTaken = false;
        let isGpsValid = false;

        // --- 1. SCRIPT KAMERA REAL-TIME ---
        const video = document.getElementById('webcam');
        const canvas = document.getElementById('canvas');
        const captureBtn = document.getElementById('btn-capture');
        const photoInput = document.getElementById('photo-data');
        const cameraStatus = document.getElementById('camera-status');

        navigator.mediaDevices.getUserMedia({ video: { facingMode: "user" }, audio: false })
            .then(function(stream) {
                video.srcObject = stream;
                cameraStatus.innerText = "Kamera aktif! Silakan klik 'Jepret Foto'.";
            })
            .catch(function(err) {
                cameraStatus.innerText = "❌ Gagal membuka kamera. Pastikan izin kamera diberikan!";
                cameraStatus.style.color = "red";
            });

        captureBtn.addEventListener('click', function() {
            const context = canvas.getContext('2d');
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            context.drawImage(video, 0, 0, canvas.width, canvas.height);

            const dataUrl = canvas.toDataURL('image/jpeg');
            photoInput.value = dataUrl;
            
            isPhotoTaken = true;
            cameraStatus.innerText = "✅ Foto berhasil diambil!";
            cameraStatus.style.color = "green";
            checkSubmitRequirement();
        });

        // --- 2. SCRIPT RADIUS GPS (REAL-TIME TRACKING) ---
        function calculateDistance(lat1, lon1, lat2, lon2) {
            const R = 6371e3;
            const rad = Math.PI / 180;
            const dLat = (lat2 - lat1) * rad;
            const dLon = (lon2 - lon1) * rad;
            const a = Math.sin(dLat/2) * Math.sin(dLat/2) +
                      Math.cos(lat1 * rad) * Math.cos(lat2 * rad) *
                      Math.sin(dLon/2) * Math.sin(dLon/2);
            return R * (2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a)));
        }

        function updateLocation(position) {
            const latInput = document.getElementById('lat');
            const longInput = document.getElementById('long');
            const statusText = document.getElementById('location-status');
            const distanceText = document.getElementById('distance-info');

            const userLat = position.coords.latitude;
            const userLong = position.coords.longitude;

            // KOORDINAT TERISI KE FORM
            latInput.value = userLat;
            longInput.value = userLong;

            const distance = Math.round(calculateDistance(userLat, userLong, targetLat, targetLong));
            statusText.innerText = "✅ Lokasi GPS Berhasil Ditemukan (" + userLat.toFixed(5) + ", " + userLong.toFixed(5) + ")";

            if (distance <= maxRadiusMeters) {
                distanceText.innerText = "📍 Jarak: " + distance + "m dari PKL (DALAM RADIUS ✅)";
                distanceText.style.color = "green";
                isGpsValid = true;
            } else {
                distanceText.innerText = "🚫 Jarak: " + distance + "m dari PKL (DILUAR RADIUS " + maxRadiusMeters + "M ❌)";
                distanceText.style.color = "red";
                isGpsValid = false;
            }
            checkSubmitRequirement();
        }

        function handleGpsError(error) {
            const statusText = document.getElementById('location-status');
            statusText.innerText = "❌ Gagal mendeteksi lokasi GPS! Pastikan GPS HP aktif & beri izin browser.";
            statusText.style.color = "red";
        }

        document.addEventListener("DOMContentLoaded", function() {
            if (navigator.geolocation) {
                // Minta lokasi sekali saat load
                navigator.geolocation.getCurrentPosition(updateLocation, handleGpsError, {
                    enableHighAccuracy: true
                });

                // Pantau perubahan lokasi secara berkala
                navigator.geolocation.watchPosition(updateLocation, handleGpsError, {
                    enableHighAccuracy: true
                });
            }
        });

        // --- 3. NGCEK SYARAT SUBMIT ---
        function checkSubmitRequirement() {
            const submitBtn = document.getElementById('btn-submit');
            if (isPhotoTaken && isGpsValid) {
                submitBtn.disabled = false;
                submitBtn.style.cursor = "pointer";
                submitBtn.style.backgroundColor = "#4CAF50";
                submitBtn.style.color = "white";
                submitBtn.innerText = "Kirim Absen Hari Ini";
            } else if (!isPhotoTaken) {
                submitBtn.disabled = true;
                submitBtn.style.cursor = "not-allowed";
                submitBtn.innerText = "Ambil Foto Selfie Dulu!";
            } else if (!isGpsValid) {
                submitBtn.disabled = true;
                submitBtn.style.cursor = "not-allowed";
                submitBtn.innerText = "Di Luar Radius PKL!";
            }
        }
    </script>
</body>
</html>