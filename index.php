
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AutoFrista - Verifikasi Wajah</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            padding: 40px;
            max-width: 500px;
            width: 100%;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .header h1 {
            color: #333;
            font-size: 2.5em;
            margin-bottom: 10px;
        }
        
        .header p {
            color: #666;
            font-size: 1.1em;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
        }
        
        .form-group input {
            width: 100%;
            padding: 15px;
            border: 2px solid #e1e5e9;
            border-radius: 10px;
            font-size: 16px;
            transition: border-color 0.3s;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #667eea;
        }
        
        .camera-section {
            text-align: center;
            margin-bottom: 25px;
        }
        
        #video {
            width: 100%;
            max-width: 300px;
            border-radius: 10px;
            border: 3px solid #e1e5e9;
            margin-bottom: 15px;
        }
        
        #canvas {
            display: none;
        }
        
        .btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s;
            margin: 5px;
        }
        
        .btn:hover {
            transform: translateY(-2px);
        }
        
        .btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }
        
        .btn-secondary {
            background: #6c757d;
        }
        
        .message {
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-weight: 600;
            animation: slideIn 0.3s ease-out;
        }
        
        .message.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .message.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .message.warning {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Loading state styles */
        .loading {
            position: relative;
        }
        
        .loading::after {
            content: '';
            position: absolute;
            width: 16px;
            height: 16px;
            margin: auto;
            border: 2px solid transparent;
            border-top-color: #ffffff;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }
        
        @keyframes spin {
             0% { transform: translate(-50%, -50%) rotate(0deg); }
             100% { transform: translate(-50%, -50%) rotate(360deg); }
         }
         
         /* Photo tabs styling */
         .photo-tabs {
             display: flex;
             margin-bottom: 20px;
             border-radius: 8px;
             overflow: hidden;
             box-shadow: 0 2px 4px rgba(0,0,0,0.1);
         }
         
         .tab-btn {
             flex: 1;
             padding: 12px 20px;
             border: none;
             background: #f8f9fa;
             color: #6c757d;
             cursor: pointer;
             transition: all 0.3s ease;
             font-weight: 500;
         }
         
         .tab-btn.active {
             background: #007bff;
             color: white;
         }
         
         .tab-btn:hover:not(.active) {
             background: #e9ecef;
         }
         
         /* Photo method sections */
         .photo-method {
             display: none;
         }
         
         .photo-method.active {
             display: block;
         }
         
         /* Upload area styling */
         .upload-area {
             margin: 20px 0;
         }
         
         .upload-placeholder {
             border: 2px dashed #007bff;
             border-radius: 8px;
             padding: 40px 20px;
             text-align: center;
             cursor: pointer;
             transition: all 0.3s ease;
             background: #f8f9ff;
         }
         
         .upload-placeholder:hover {
             border-color: #0056b3;
             background: #e6f3ff;
         }
         
         .upload-icon {
             font-size: 48px;
             margin-bottom: 10px;
         }
         
         .upload-placeholder p {
             margin: 10px 0 5px 0;
             font-weight: 500;
             color: #007bff;
         }
         
         .upload-placeholder small {
             color: #6c757d;
         }
         
         /* Mode selector styling */
         .mode-selector {
             display: flex;
             margin: 20px 0;
             border-radius: 8px;
             overflow: hidden;
             box-shadow: 0 2px 4px rgba(0,0,0,0.1);
             background: #f8f9fa;
         }
         
         .mode-btn {
             flex: 1;
             padding: 15px 20px;
             border: none;
             background: #f8f9fa;
             color: #6c757d;
             cursor: pointer;
             transition: all 0.3s ease;
             font-weight: 600;
             font-size: 16px;
         }
         
         .mode-btn.active {
             background: #28a745;
             color: white;
         }
         
         .mode-btn:hover:not(.active) {
             background: #e9ecef;
         }
         
         /* Form mode styling */
         .form-mode {
             display: none;
         }
         
         .form-mode.active {
             display: block;
         }
         
         .register-info {
             background: #e8f5e8;
             border: 1px solid #28a745;
             border-radius: 8px;
             padding: 15px;
             margin-bottom: 20px;
         }
         
         .register-info h3 {
             color: #28a745;
             margin: 0 0 10px 0;
         }
         
         .register-info p {
             margin: 5px 0;
             color: #155724;
         }
        
        .photo-preview {
            margin-top: 15px;
        }
        
        .photo-preview img {
            max-width: 200px;
            border-radius: 10px;
            border: 2px solid #e1e5e9;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🔐 AutoFrista - Verifikasi Wajah</h1>
            <p>Sistem verifikasi wajah otomatis untuk keamanan maksimal</p>
        </div>
        
        <!-- Mode Selector -->
        <div class="mode-selector">
            <button type="button" class="mode-btn active" id="verifyMode">🔍 Verifikasi</button>
            <button type="button" class="mode-btn" id="registerMode">📝 Register</button>
        </div>
        
        <div id="messageContainer" style="display: none;">
         </div>
         
         <form id="verificationForm">
            <input type="hidden" id="mode" name="mode" value="verify">
            
            <!-- Verify Mode -->
            <div id="verifyForm" class="form-mode active">
                <div class="form-group">
                    <label for="card_number">Nomor Kartu:</label>
                    <input type="text" id="card_number" name="card_number" 
                           placeholder="Masukkan nomor kartu (16 digit)" 
                           pattern="[0-9]{16}" 
                           maxlength="16" 
                           required>
                </div>
            </div>
            
            <!-- Register Mode -->
            <div id="registerForm" class="form-mode">
                <div class="register-info">
                    <h3>📝 Mode Registrasi</h3>
                    <p>• Daftarkan wajah Anda untuk pertama kali</p>
                    <p>• Masukkan ID unik dan ambil foto wajah</p>
                    <p>• Setelah registrasi, Anda dapat melakukan verifikasi</p>
                </div>
                
                <div class="form-group">
                    <label for="user_id">ID Pengguna:</label>
                    <input type="text" 
                           id="user_id" 
                           name="user_id" 
                           placeholder="Masukkan ID unik Anda" 
                           required>
                </div>
            </div>
            
            <div class="camera-section">
                <label>Ambil Foto Wajah:</label>
                
                <!-- Photo Method Tabs -->
                <div class="photo-tabs">
                    <button type="button" class="tab-btn active" id="webcamTab">📷 Webcam</button>
                    <button type="button" class="tab-btn" id="uploadTab">📁 Upload File</button>
                </div>
                
                <!-- Webcam Section -->
                <div id="webcamSection" class="photo-method active">
                    <div>
                        <video id="video" autoplay playsinline></video>
                        <canvas id="canvas"></canvas>
                    </div>
                    <div>
                        <button type="button" id="startCamera" class="btn">📷 Buka Kamera</button>
                        <button type="button" id="capturePhoto" class="btn btn-secondary" disabled>📸 Ambil Foto</button>
                    </div>
                </div>
                
                <!-- Upload Section -->
                <div id="uploadSection" class="photo-method">
                    <div class="upload-area">
                        <input type="file" id="photoUpload" accept="image/*" style="display: none;">
                        <div class="upload-placeholder" id="uploadPlaceholder">
                            <div class="upload-icon">📁</div>
                            <p>Klik untuk memilih foto</p>
                            <small>Format: JPG, PNG, GIF (Max: 5MB)</small>
                        </div>
                    </div>
                </div>
                
                <div class="photo-preview" id="photoPreview"></div>
            </div>
            
            <input type="hidden" id="photo_data" name="photo_data">
            
            <button type="submit" class="btn" style="width: 100%;" id="submitBtn" disabled>
                🔍 Verifikasi Sekarang
            </button>
        </form>
    </div>

    <script>
        const video = document.getElementById('video');
        const canvas = document.getElementById('canvas');
        const startCameraBtn = document.getElementById('startCamera');
        const capturePhotoBtn = document.getElementById('capturePhoto');
        const photoDataInput = document.getElementById('photo_data');
        const photoPreview = document.getElementById('photoPreview');
        const submitBtn = document.getElementById('submitBtn');
        const cardNumberInput = document.getElementById('card_number');
        
        // Photo method elements
        const webcamTab = document.getElementById('webcamTab');
        const uploadTab = document.getElementById('uploadTab');
        const webcamSection = document.getElementById('webcamSection');
        const uploadSection = document.getElementById('uploadSection');
        const photoUpload = document.getElementById('photoUpload');
        const uploadPlaceholder = document.getElementById('uploadPlaceholder');
        
        let stream = null;
        let photoTaken = false;
        let currentPhotoData = null;
        
        // Mode elements
        const verifyModeBtn = document.getElementById('verifyMode');
        const registerModeBtn = document.getElementById('registerMode');
        const verifyForm = document.getElementById('verifyForm');
        const registerForm = document.getElementById('registerForm');
        const modeInput = document.getElementById('mode');
        const userIdInput = document.getElementById('user_id');
         
         // Mode switching functionality
         verifyModeBtn.addEventListener('click', function() {
             // Switch to verify mode
             verifyModeBtn.classList.add('active');
             registerModeBtn.classList.remove('active');
             verifyForm.classList.add('active');
             registerForm.classList.remove('active');
             modeInput.value = 'verify';
             
             // Reset form
             resetForm();
             checkFormReady();
         });
         
         registerModeBtn.addEventListener('click', function() {
             // Switch to register mode
             registerModeBtn.classList.add('active');
             verifyModeBtn.classList.remove('active');
             registerForm.classList.add('active');
             verifyForm.classList.remove('active');
             modeInput.value = 'register';
             
             // Reset form
             resetForm();
             checkFormReady();
         });
         
         // Reset form function
         function resetForm() {
             // Clear inputs
             cardNumberInput.value = '';
             if (userIdInput) userIdInput.value = '';
             photoDataInput.value = '';
             
             // Reset photo state
             currentPhotoData = null;
             photoTaken = false;
             photoPreview.innerHTML = '';
             
             // Reset camera
             if (stream) {
                 stream.getTracks().forEach(track => track.stop());
                 stream = null;
                 startCameraBtn.textContent = '📷 Buka Kamera';
                 capturePhotoBtn.disabled = true;
             }
             
             // Reset file upload
             if (photoUpload) photoUpload.value = '';
         }
         
         // Tab switching functionality
        webcamTab.addEventListener('click', function() {
            // Switch to webcam tab
            webcamTab.classList.add('active');
            uploadTab.classList.remove('active');
            webcamSection.classList.add('active');
            uploadSection.classList.remove('active');
        });
        
        uploadTab.addEventListener('click', function() {
            // Switch to upload tab
            uploadTab.classList.add('active');
            webcamTab.classList.remove('active');
            uploadSection.classList.add('active');
            webcamSection.classList.remove('active');
            
            // Stop camera if running
            if (stream) {
                stream.getTracks().forEach(track => track.stop());
                stream = null;
                startCameraBtn.textContent = '📷 Buka Kamera';
                capturePhotoBtn.disabled = true;
            }
        });
        
        // File upload functionality
        uploadPlaceholder.addEventListener('click', function() {
            photoUpload.click();
        });
        
        photoUpload.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                // Validate file type
                if (!file.type.startsWith('image/')) {
                    alert('Silakan pilih file gambar yang valid!');
                    return;
                }
                
                // Validate file size (5MB max)
                if (file.size > 5 * 1024 * 1024) {
                    alert('Ukuran file terlalu besar! Maksimal 5MB.');
                    return;
                }
                
                // Read and preview the file
                const reader = new FileReader();
                reader.onload = function(e) {
                    currentPhotoData = e.target.result;
                    photoDataInput.value = currentPhotoData;
                    
                    // Show preview
                    photoPreview.innerHTML = `
                        <p>✅ Foto berhasil dipilih:</p>
                        <img src="${currentPhotoData}" alt="Preview">
                    `;
                    
                    photoTaken = true;
                    checkFormReady();
                };
                reader.readAsDataURL(file);
            }
        });
        
        // Start camera
        startCameraBtn.addEventListener('click', async () => {
            try {
                stream = await navigator.mediaDevices.getUserMedia({ 
                    video: { 
                        width: 640, 
                        height: 480,
                        facingMode: 'user'
                    } 
                });
                video.srcObject = stream;
                startCameraBtn.textContent = '✅ Kamera Aktif';
                startCameraBtn.disabled = true;
                capturePhotoBtn.disabled = false;
            } catch (err) {
                alert('Error accessing camera: ' + err.message);
            }
        });
        
        // Capture photo
        capturePhotoBtn.addEventListener('click', () => {
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            
            const ctx = canvas.getContext('2d');
            ctx.drawImage(video, 0, 0);
            
            currentPhotoData = canvas.toDataURL('image/jpeg', 0.8);
            photoDataInput.value = currentPhotoData;
            
            // Show preview
            photoPreview.innerHTML = `
                <p>✅ Foto berhasil diambil:</p>
                <img src="${currentPhotoData}" alt="Preview">
            `;
            
            photoTaken = true;
            capturePhotoBtn.textContent = '✅ Foto Diambil';
            capturePhotoBtn.disabled = true;
            
            // Stop camera
            if (stream) {
                stream.getTracks().forEach(track => track.stop());
            }
            video.style.display = 'none';
            
            checkFormReady();
        });
        
        // Check if form is ready to submit
         function checkFormReady() {
             const currentMode = modeInput.value;
             const hasPhoto = photoTaken && currentPhotoData && photoDataInput.value;
             let isFormValid = false;
             
             if (currentMode === 'verify') {
                 const cardNumber = cardNumberInput.value.trim();
                 isFormValid = cardNumber && hasPhoto;
                 
                 if (isFormValid) {
                     submitBtn.disabled = false;
                     submitBtn.textContent = '🔍 Verifikasi Sekarang';
                 } else {
                     submitBtn.disabled = true;
                     submitBtn.textContent = '⏳ Lengkapi Data Verifikasi';
                 }
             } else if (currentMode === 'register') {
                 const userId = userIdInput.value.trim();
                 isFormValid = userId && hasPhoto;
                 
                 if (isFormValid) {
                     submitBtn.disabled = false;
                     submitBtn.textContent = '📝 Daftar Sekarang';
                 } else {
                     submitBtn.disabled = true;
                     submitBtn.textContent = '⏳ Lengkapi Data Registrasi';
                 }
             }
         }
        
        // Card number input validation
        cardNumberInput.addEventListener('input', (e) => {
            // Only allow numbers
            e.target.value = e.target.value.replace(/[^0-9]/g, '');
            checkFormReady();
        });
        
        // User ID input validation
        if (userIdInput) {
            userIdInput.addEventListener('input', function() {
                checkFormReady();
            });
        }
        
        // Show message function
         function showMessage(message, type) {
             const messageContainer = document.getElementById('messageContainer');
             messageContainer.innerHTML = `<div class="message ${type}">${message}</div>`;
             messageContainer.style.display = 'block';
             
             // Auto hide success messages after 5 seconds
             if (type === 'success') {
                 setTimeout(() => {
                     messageContainer.style.display = 'none';
                 }, 5000);
             }
         }
         
         // Hide message function
         function hideMessage() {
             document.getElementById('messageContainer').style.display = 'none';
         }
         

         
         // Reset form function
         function resetForm() {
             // Clear inputs based on current mode
             cardNumberInput.value = '';
             if (userIdInput) {
                 userIdInput.value = '';
             }
             
             // Reset photo data
             photoDataInput.value = '';
             photoPreview.innerHTML = '';
             photoTaken = false;
             currentPhotoData = null;
             
             // Reset camera buttons
             startCameraBtn.textContent = '📷 Buka Kamera';
             startCameraBtn.disabled = false;
             capturePhotoBtn.textContent = '📸 Ambil Foto';
             capturePhotoBtn.disabled = true;
             
             // Reset file upload
             if (fileInput) {
                 fileInput.value = '';
             }
             
             // Show video again and hide canvas
             video.style.display = 'block';
             canvas.style.display = 'none';
             
             // Reset to webcam tab
             webcamBtn.click();
             
             checkFormReady();
         }
         
         // Form submission
         document.getElementById('verificationForm').addEventListener('submit', async function(e) {
             e.preventDefault();
             
             const currentMode = modeInput.value;
             const cardNumber = cardNumberInput.value.trim();
             const userId = userIdInput ? userIdInput.value.trim() : '';
             const photoData = photoDataInput.value;
             
             if (!photoTaken) {
                 showMessage('Silakan ambil foto terlebih dahulu!', 'error');
                 return;
             }
             
             // Validate based on mode
             if (currentMode === 'verify' && cardNumber.length !== 16) {
                 showMessage('Nomor kartu harus 16 digit!', 'error');
                 return;
             }
             
             if (currentMode === 'register' && userId.length < 3) {
                 showMessage('ID pengguna minimal 3 karakter!', 'error');
                 return;
             }
             
             // Show loading state
             submitBtn.innerHTML = '⏳ Memproses...';
             submitBtn.disabled = true;
             hideMessage();
             
             try {
                 const requestData = {
                     mode: currentMode,
                     photo_data: photoData
                 };
                 
                 if (currentMode === 'verify') {
                     requestData.card_number = cardNumber;
                 } else {
                     requestData.user_id = userId;
                 }
                 
                 const response = await fetch('process.php', {
                     method: 'POST',
                     headers: {
                         'Content-Type': 'application/json',
                     },
                     body: JSON.stringify(requestData)
                 });
                 
                 const result = await response.json();
                 
                 if (result.success) {
                     showMessage(result.message, 'success');
                     // Reset form after successful operation
                     setTimeout(() => {
                         resetForm();
                     }, 2000);
                 } else {
                     // Handle unregistered case - suggest registration
                     if (result.type === 'unregistered' && result.suggest_register) {
                         showMessage(result.message + ' Beralih ke mode registrasi?', 'warning');
                         
                         // Show registration suggestion
                         setTimeout(() => {
                             if (confirm('Wajah belum terdaftar. Apakah Anda ingin melakukan registrasi sekarang?')) {
                                 // Switch to register mode
                                 registerModeBtn.click();
                                 // Pre-fill user ID with card number if available
                                 if (userIdInput && cardNumber) {
                                     userIdInput.value = cardNumber;
                                 }
                             }
                         }, 1000);
                     } else {
                         showMessage(result.message, result.type || 'error');
                     }
                 }
                 
             } catch (error) {
                 showMessage('❌ Terjadi kesalahan koneksi: ' + error.message, 'error');
             } finally {
                 // Reset button state
                 const currentMode = modeInput.value;
                 if (currentMode === 'verify') {
                     submitBtn.innerHTML = '🔍 Verifikasi Sekarang';
                 } else {
                     submitBtn.innerHTML = '📝 Daftar Sekarang';
                 }
                 checkFormReady();
             }
         });
         
         // Button click handler
         submitBtn.addEventListener('click', (e) => {
             e.preventDefault();
             document.getElementById('verificationForm').dispatchEvent(new Event('submit'));
         });
    </script>
</body>
</html>
