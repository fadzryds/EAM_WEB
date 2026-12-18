@php
    $returnTo = request()->query('return_to');

    $validReturnTo = false;

    if (is_string($returnTo) && $returnTo !== '') {
        $host = parse_url($returnTo, PHP_URL_HOST);
        $scheme = parse_url($returnTo, PHP_URL_SCHEME);

        $validReturnTo =
            $host === request()->getHost()
            && in_array($scheme, ['http', 'https'], true);
    }

    $backUrl = $validReturnTo ? $returnTo : url('/');
@endphp

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Scan QR Code - EAM JDN</title>

    <style>
        :root {
            --primary: #08A834;
            --primary-dark: #067d28;
            --primary-light: #eaf8ee;
            --primary-border: #c8ebd1;
            --text: #1c3024;
            --muted: #7a8980;
            --border: #e7ede9;
            --background: #f4f8f5;
            --white: #ffffff;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: var(--background);
            color: var(--text);
            font-family: Arial, Helvetica, sans-serif;
        }

        button,
        input {
            font: inherit;
        }

        /* HEADER */

        .scanner-navbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            min-height: 68px;
            padding: 0 6%;
            background: #fff;
            border-bottom: 1px solid var(--border);
        }

        .scanner-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--text);
            font-size: 17px;
            font-weight: 800;
            letter-spacing: -.4px;
        }

        .brand-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            border-radius: 9px;
            background: var(--primary-light);
            color: var(--primary);
            font-size: 19px;
        }

        .scanner-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 14px;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: #fff;
            color: #526158;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: .2s;
        }

        .scanner-back:hover {
            border-color: var(--primary);
            background: var(--primary-light);
            color: var(--primary-dark);
        }

        /* PAGE */

        .scanner-page {
            width: 100%;
            max-width: 540px;
            margin: 0 auto;
            padding: 42px 18px 35px;
        }

        .scanner-heading {
            margin-bottom: 25px;
            text-align: center;
        }

        .scanner-heading-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 64px;
            height: 64px;
            margin: 0 auto 17px;
            border-radius: 19px;
            background: var(--primary-light);
            color: var(--primary);
            font-size: 30px;
        }

        .scanner-heading h1 {
            margin: 0;
            color: var(--text);
            font-size: 24px;
            font-weight: 800;
            letter-spacing: -.5px;
        }

        .scanner-heading p {
            max-width: 390px;
            margin: 9px auto 0;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.8;
        }

        /* MAIN CARD */

        .scanner-card {
            overflow: hidden;
            border: 1px solid var(--border);
            border-radius: 16px;
            background: var(--white);
            box-shadow: 0 8px 28px rgba(20, 60, 35, .055);
        }

        .scanner-card-header {
            padding: 20px 22px;
            border-bottom: 1px solid var(--border);
        }

        .scanner-card-header h2 {
            margin: 0;
            color: var(--text);
            font-size: 14px;
            font-weight: 800;
        }

        .scanner-card-header p {
            margin: 6px 0 0;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.6;
        }

        .scanner-card-body {
            padding: 22px;
        }

        /* SCAN OPTIONS */

        .scanner-options {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .scanner-option {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 145px;
            padding: 17px 12px;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: #fff;
            color: var(--text);
            text-align: center;
            cursor: pointer;
            transition: .2s ease;
        }

        .scanner-option:hover {
            transform: translateY(-2px);
            border-color: var(--primary);
            background: #fbfefc;
            box-shadow: 0 5px 15px rgba(8, 168, 52, .07);
        }

        .scanner-option.active {
            border: 1.5px solid var(--primary);
            background: var(--primary-light);
        }

        .scanner-option-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 47px;
            height: 47px;
            margin-bottom: 12px;
            border-radius: 13px;
            background: var(--primary-light);
            color: var(--primary-dark);
            font-size: 23px;
        }

        .scanner-option strong {
            color: #2b4033;
            font-size: 12px;
            font-weight: 800;
        }

        .scanner-option span {
            margin-top: 6px;
            color: var(--muted);
            font-size: 10px;
            line-height: 1.5;
        }

        /* CAMERA SECTION */

        .scanner-panel {
            display: none;
            margin-top: 20px;
        }

        .scanner-panel.show {
            display: block;
        }

        .scanner-panel-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 12px;
        }

        .scanner-panel-heading strong {
            color: #33483a;
            font-size: 12px;
            font-weight: 800;
        }

        .camera-indicator {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #87948b;
            font-size: 10px;
            font-weight: 700;
        }

        .camera-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #aab5ad;
        }

        .camera-indicator.active {
            color: var(--primary-dark);
        }

        .camera-indicator.active .camera-dot {
            background: var(--primary);
            box-shadow: 0 0 0 3px rgba(8, 168, 52, .12);
        }

        .camera-frame {
            overflow: hidden;
            min-height: 220px;
            padding: 10px;
            border: 1px solid var(--primary-border);
            border-radius: 12px;
            background: #101b14;
        }

        #qr-reader {
            width: 100%;
            overflow: hidden;
            border: none !important;
        }

        #qr-reader video {
            width: 100% !important;
            border-radius: 8px;
            object-fit: cover;
        }

        #qr-reader img {
            max-width: 100%;
        }

        #qr-reader__dashboard {
            padding: 10px 0 0;
        }

        #qr-reader__dashboard button {
            margin: 5px;
            padding: 9px 13px;
            border: 0;
            border-radius: 7px;
            background: var(--primary);
            color: white;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
        }

        #qr-reader__dashboard select {
            max-width: 100%;
            padding: 8px;
            border: 1px solid var(--border);
            border-radius: 6px;
        }

        #qr-reader__status_span {
            color: #fff;
            font-size: 11px;
        }

        .camera-help {
            margin: 10px 0 0;
            color: var(--muted);
            font-size: 10px;
            line-height: 1.7;
            text-align: center;
        }

        /* UPLOAD SECTION */

        .upload-area {
            display: block;
            padding: 25px 15px;
            border: 1.5px dashed #b8d9c1;
            border-radius: 12px;
            background: #f8fcf9;
            text-align: center;
            cursor: pointer;
            transition: .2s;
        }

        .upload-area:hover,
        .upload-area.dragover {
            border-color: var(--primary);
            background: var(--primary-light);
        }

        .upload-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 52px;
            height: 52px;
            margin: 0 auto 12px;
            border-radius: 50%;
            background: var(--primary-light);
            color: var(--primary-dark);
            font-size: 23px;
        }

        .upload-area strong {
            display: block;
            color: #344a3b;
            font-size: 12px;
            font-weight: 800;
        }

        .upload-area p {
            margin: 7px 0 0;
            color: var(--muted);
            font-size: 10px;
            line-height: 1.7;
        }

        .upload-area input {
            display: none;
        }

        .upload-file-info {
            display: none;
            align-items: center;
            gap: 10px;
            margin-top: 13px;
            padding: 11px;
            border: 1px solid var(--border);
            border-radius: 9px;
            background: #fff;
        }

        .upload-file-info.show {
            display: flex;
        }

        .upload-file-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            flex-shrink: 0;
            border-radius: 8px;
            background: var(--primary-light);
            color: var(--primary);
        }

        .upload-file-name {
            min-width: 0;
            color: #405347;
            font-size: 10px;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .upload-file-size {
            display: block;
            margin-top: 4px;
            color: var(--muted);
            font-size: 9px;
            font-weight: 400;
        }

        /* BUTTONS */

        .scanner-main-button {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            min-height: 43px;
            margin-top: 15px;
            padding: 11px 16px;
            border: 1px solid var(--primary);
            border-radius: 8px;
            background: var(--primary);
            color: #fff;
            font-size: 12px;
            font-weight: 800;
            cursor: pointer;
            transition: .2s;
        }

        .scanner-main-button:hover {
            border-color: var(--primary-dark);
            background: var(--primary-dark);
        }

        .scanner-main-button:disabled {
            opacity: .5;
            cursor: not-allowed;
        }

        .scanner-stop-button {
            display: none;
            width: 100%;
            min-height: 40px;
            margin-top: 10px;
            border: 1px solid #f0caca;
            border-radius: 8px;
            background: #fff6f6;
            color: #bd3535;
            font-size: 11px;
            font-weight: 750;
            cursor: pointer;
        }

        .scanner-stop-button.show {
            display: block;
        }

        /* RESULT */

        .scanner-result {
            display: none;
            margin-top: 16px;
            padding: 13px 15px;
            border: 1px solid transparent;
            border-radius: 9px;
            font-size: 11px;
            line-height: 1.7;
            overflow-wrap: anywhere;
        }

        .scanner-result.show {
            display: block;
        }

        .scanner-result.success {
            border-color: #bce8c8;
            background: #effaf2;
            color: #08752c;
        }

        .scanner-result.error {
            border-color: #f2caca;
            background: #fff3f3;
            color: #b42318;
        }

        .scanner-result.info {
            border-color: #dcebe0;
            background: #f5faf6;
            color: #53685a;
        }

        /* SECURITY NOTE */

        .scanner-security {
            display: flex;
            gap: 10px;
            margin-top: 20px;
            padding: 13px;
            border: 1px solid #e8eee9;
            border-radius: 9px;
            background: #fbfdfb;
        }

        .scanner-security-icon {
            flex-shrink: 0;
            color: var(--primary);
            font-size: 17px;
        }

        .scanner-security p {
            margin: 0;
            color: #7b8980;
            font-size: 10px;
            line-height: 1.7;
        }

        /* FOOTER */

        .scanner-footer {
            margin-top: 25px;
            color: #9aa69e;
            font-size: 10px;
            line-height: 1.8;
            text-align: center;
        }

        .scanner-footer strong {
            color: #64756a;
            font-weight: 800;
        }

        /* MOBILE */

        @media (max-width: 480px) {
            .scanner-navbar {
                min-height: 60px;
                padding: 0 16px;
            }

            .scanner-brand {
                font-size: 14px;
            }

            .scanner-page {
                padding: 30px 14px;
            }

            .scanner-heading h1 {
                font-size: 21px;
            }

            .scanner-card-header {
                padding: 17px;
            }

            .scanner-card-body {
                padding: 16px;
            }

            .scanner-option {
                min-height: 132px;
                padding: 13px 8px;
            }

            .camera-frame {
                min-height: 190px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <header class="scanner-navbar">

        <div class="scanner-brand">
            <div class="brand-icon">▦</div>
            <span>EAM JDN</span>
        </div>

        <a href="{{ $backUrl }}" class="scanner-back">
            <span>←</span>
            Kembali
        </a>

    </header>


    <main class="scanner-page">

        <!-- HEADING -->
        <div class="scanner-heading">

            <div class="scanner-heading-icon">
                ▦
            </div>

            <h1>Scan QR Code Aset</h1>

            <p>
                Pindai QR Code pada aset perusahaan untuk melihat
                informasi dan detail unit aset secara langsung.
            </p>

        </div>


        <!-- SCANNER CARD -->
        <section class="scanner-card">

            <div class="scanner-card-header">
                <h2>Pilih Metode Pemindaian</h2>
                <p>
                    Gunakan kamera perangkat atau pilih gambar QR Code
                    yang tersimpan di galeri.
                </p>
            </div>


            <div class="scanner-card-body">

                <!-- OPTIONS -->
                <div class="scanner-options">

                    <button
                        type="button"
                        class="scanner-option"
                        id="camera-option"
                    >
                        <div class="scanner-option-icon">▣</div>
                        <strong>Buka Kamera</strong>
                        <span>Scan langsung menggunakan kamera</span>
                    </button>


                    <button
                        type="button"
                        class="scanner-option"
                        id="upload-option"
                    >
                        <div class="scanner-option-icon">▧</div>
                        <strong>Upload Gambar</strong>
                        <span>Pilih QR Code dari galeri</span>
                    </button>

                </div>


                <!-- CAMERA PANEL -->
                <div class="scanner-panel" id="camera-panel">

                    <div class="scanner-panel-heading">

                        <strong>Arahkan kamera ke QR Code</strong>

                        <div class="camera-indicator" id="camera-indicator">
                            <span class="camera-dot"></span>
                            <span id="camera-status">Kamera belum aktif</span>
                        </div>

                    </div>

                    <div class="camera-frame">
                        <div id="qr-reader"></div>
                    </div>

                    <p class="camera-help">
                        Pastikan QR Code berada di dalam area kamera
                        dan memiliki pencahayaan yang cukup.
                    </p>

                    <button
                        type="button"
                        class="scanner-stop-button"
                        id="stop-camera"
                    >
                        Tutup Kamera
                    </button>

                </div>


                <!-- UPLOAD PANEL -->
                <div class="scanner-panel" id="upload-panel">

                    <label class="upload-area" id="upload-area" for="qr-file">

                        <div class="upload-icon">↑</div>

                        <strong>Pilih Gambar QR Code</strong>

                        <p>
                            Ketuk untuk membuka galeri atau file komputer.<br>
                            Format PNG, JPG, dan JPEG.
                        </p>

                        <input
                            type="file"
                            id="qr-file"
                            accept="image/png,image/jpeg,image/jpg"
                        >

                    </label>


                    <div class="upload-file-info" id="upload-file-info">

                        <div class="upload-file-icon">▧</div>

                        <div class="upload-file-name">
                            <span id="upload-file-name">-</span>
                            <span class="upload-file-size" id="upload-file-size"></span>
                        </div>

                    </div>


                    <button
                        type="button"
                        class="scanner-main-button"
                        id="scan-file-button"
                        disabled
                    >
                        Baca QR Code
                    </button>

                </div>


                <!-- RESULT -->
                <div class="scanner-result" id="scanner-result"></div>


                <!-- SECURITY -->
                <div class="scanner-security">

                    <div class="scanner-security-icon">✓</div>

                    <p>
                        <strong>Keamanan Data Aset</strong><br>
                        Gambar QR Code diproses langsung pada perangkat
                        dan tidak diunggah ke server. Informasi detail
                        akan dibuka melalui halaman resmi EAM JDN.
                    </p>

                </div>

            </div>

        </section>


        <!-- FOOTER -->
        <footer class="scanner-footer">
            Enterprise Asset Management<br>
            <strong>PT Java Digital Nusantara</strong>
        </footer>

    </main>


    <script src="https://unpkg.com/html5-qrcode"></script>

    <script>
        const cameraOption = document.getElementById('camera-option');
        const uploadOption = document.getElementById('upload-option');

        const cameraPanel = document.getElementById('camera-panel');
        const uploadPanel = document.getElementById('upload-panel');

        const cameraIndicator = document.getElementById('camera-indicator');
        const cameraStatus = document.getElementById('camera-status');

        const stopCameraButton = document.getElementById('stop-camera');

        const fileInput = document.getElementById('qr-file');
        const scanFileButton = document.getElementById('scan-file-button');

        const fileInfo = document.getElementById('upload-file-info');
        const fileName = document.getElementById('upload-file-name');
        const fileSize = document.getElementById('upload-file-size');

        const uploadArea = document.getElementById('upload-area');

        const resultBox = document.getElementById('scanner-result');

        const html5QrCode = new Html5Qrcode('qr-reader');

        let cameraRunning = false;
        let scanInProgress = false;


        // TOMBOL KEMBALI
        function goBack(event) {
            event.preventDefault();

            if (window.history.length > 1) {
                window.history.back();
            } else {
                window.location.href = "{{ url('/') }}";
            }

            return false;
        }


        // NOTIFIKASI
        function showResult(message, type) {
            resultBox.className = 'scanner-result show ' + type;
            resultBox.textContent = message;
        }

        function clearResult() {
            resultBox.className = 'scanner-result';
            resultBox.textContent = '';
        }


        // VALIDASI URL QR
        function openAssetDetail(decodedText) {
            let decodedUrl;

            try {
                decodedUrl = new URL(decodedText, window.location.origin);
            } catch (error) {
                showResult('QR Code tidak berisi alamat yang valid.', 'error');
                return false;
            }

            if (
                decodedUrl.origin !== window.location.origin ||
                !/^\/scan-qr\/\d+$/.test(decodedUrl.pathname)
            ) {
                showResult(
                    'QR Code tidak dikenali sebagai QR aset EAM JDN.',
                    'error'
                );

                return false;
            }

            showResult('QR Code berhasil dibaca. Membuka detail aset...', 'success');

            window.location.href = decodedUrl.href;

            return true;
        }


        // PILIH METODE KAMERA
        cameraOption.addEventListener('click', async function () {
            clearResult();

            uploadPanel.classList.remove('show');
            cameraPanel.classList.add('show');

            cameraOption.classList.add('active');
            uploadOption.classList.remove('active');

            fileInput.value = '';
            scanFileButton.disabled = true;
            fileInfo.classList.remove('show');

            if (!cameraRunning) {
                await startCamera();
            }
        });


        // PILIH METODE UPLOAD
        uploadOption.addEventListener('click', async function () {
            clearResult();

            await stopCamera();

            cameraPanel.classList.remove('show');
            uploadPanel.classList.add('show');

            uploadOption.classList.add('active');
            cameraOption.classList.remove('active');
        });


        // AKTIFKAN KAMERA
        async function startCamera() {
            if (cameraRunning) return;

            try {
                cameraStatus.textContent = 'Mengaktifkan kamera...';

                await html5QrCode.start(
                    { facingMode: 'environment' },
                    {
                        fps: 10,
                        qrbox: function (viewfinderWidth, viewfinderHeight) {
                            const size = Math.min(
                                viewfinderWidth,
                                viewfinderHeight,
                                250
                            );

                            return {
                                width: size,
                                height: size
                            };
                        },
                        aspectRatio: 1.0
                    },
                    async function (decodedText) {
                        if (scanInProgress) return;

                        scanInProgress = true;

                        await stopCamera();

                        openAssetDetail(decodedText);
                    },
                    function () {
                        // Proses pembacaan berlangsung secara berkala.
                    }
                );

                cameraRunning = true;

                cameraIndicator.classList.add('active');
                cameraStatus.textContent = 'Kamera aktif';

                stopCameraButton.classList.add('show');

            } catch (error) {
                cameraRunning = false;

                cameraIndicator.classList.remove('active');
                cameraStatus.textContent = 'Kamera tidak tersedia';

                showResult(
                    'Tidak dapat membuka kamera. Pastikan izin kamera diberikan dan akses menggunakan HTTPS atau localhost. ' +
                    (error.message || ''),
                    'error'
                );
            }
        }


        // MATIKAN KAMERA
        async function stopCamera() {
            if (!cameraRunning) return;

            try {
                await html5QrCode.stop();
                await html5QrCode.clear();
            } catch (error) {
                console.warn('Kamera gagal dihentikan:', error);
            }

            cameraRunning = false;
            scanInProgress = false;

            cameraIndicator.classList.remove('active');
            cameraStatus.textContent = 'Kamera belum aktif';

            stopCameraButton.classList.remove('show');
        }


        stopCameraButton.addEventListener('click', async function () {
            await stopCamera();

            showResult('Kamera berhasil ditutup.', 'info');
        });


        // PILIH FILE GAMBAR
        fileInput.addEventListener('change', function () {
            clearResult();

            const file = this.files[0];

            if (!file) {
                scanFileButton.disabled = true;
                fileInfo.classList.remove('show');
                return;
            }

            if (!file.type.startsWith('image/')) {
                showResult('File yang dipilih harus berupa gambar.', 'error');

                this.value = '';
                scanFileButton.disabled = true;
                fileInfo.classList.remove('show');

                return;
            }

            fileName.textContent = file.name;
            fileSize.textContent = (file.size / 1024).toFixed(1) + ' KB';

            fileInfo.classList.add('show');
            scanFileButton.disabled = false;
        });


        // DRAG & DROP DESKTOP
        uploadArea.addEventListener('dragover', function (event) {
            event.preventDefault();
            uploadArea.classList.add('dragover');
        });

        uploadArea.addEventListener('dragleave', function () {
            uploadArea.classList.remove('dragover');
        });

        uploadArea.addEventListener('drop', function (event) {
            event.preventDefault();
            uploadArea.classList.remove('dragover');

            const file = event.dataTransfer.files[0];

            if (!file || !file.type.startsWith('image/')) {
                showResult('Silakan pilih file gambar QR Code.', 'error');
                return;
            }

            const dataTransfer = new DataTransfer();
            dataTransfer.items.add(file);

            fileInput.files = dataTransfer.files;
            fileInput.dispatchEvent(new Event('change'));
        });


        // BACA QR DARI GAMBAR
        scanFileButton.addEventListener('click', async function () {
            const file = fileInput.files[0];

            if (!file) return;

            scanFileButton.disabled = true;
            scanFileButton.textContent = 'Membaca QR Code...';

            clearResult();

            try {
                const decodedText = await html5QrCode.scanFile(file, true);

                openAssetDetail(decodedText);

            } catch (error) {
                showResult(
                    'QR Code tidak dapat dibaca. Pastikan gambar jelas, QR Code tidak terpotong, dan pencahayaan cukup.',
                    'error'
                );

            } finally {
                scanFileButton.disabled = false;
                scanFileButton.textContent = 'Baca QR Code';
            }
        });


        // MATIKAN KAMERA SAAT MENINGGALKAN HALAMAN
        window.addEventListener('pagehide', function () {
            if (cameraRunning) {
                html5QrCode.stop().catch(function () {});
            }
        });

    </script>

</body>
</html>