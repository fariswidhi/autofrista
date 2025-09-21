<?php

require __DIR__ . '/vendor/autoload.php';

use PHPFrista\FacialRecognition;
use PHPFrista\StatusCode;
use Dotenv\Dotenv;

/**
 * Create face encoding from image file
 * This is a simplified implementation that creates a 128-element array
 * based on image characteristics for demonstration purposes
 */
function callExternalFaceEncodingAPI($imagePath) {
    // Call external API for face encoding
    $apiUrl = $_ENV['FACE_ENCODING_API_URL'] ?? 'http://localhost:8080/api/encode';
    
    // Prepare the file for upload
    $cfile = new CURLFile($imagePath, 'image/jpeg', basename($imagePath));
    $postData = ['file' => $cfile];
    
    // Initialize cURL
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $apiUrl);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, $_ENV['FACE_ENCODING_API_TIMEOUT'] ?? 30); // API timeout from env
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10); // 10 second connection timeout
    
    // Execute the request
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    
    // Check for cURL errors
    if ($error) {
        throw new Exception('API connection error: ' . $error);
    }
    
    // Check HTTP status code
    if ($httpCode !== 200) {
        throw new Exception('API returned HTTP ' . $httpCode . ': ' . $response);
    }
    
    // Parse JSON response
    $result = json_decode($response, true);
    if (!$result) {
        throw new Exception('Invalid API response format');
    }
    
    // Check API success status
    if (!isset($result['success']) || !$result['success']) {
        $message = isset($result['message']) ? $result['message'] : 'Unknown API error';
        throw new Exception('API error: ' . $message);
    }
    
    // Validate response structure
    if (!isset($result['face_encoding']) || !is_array($result['face_encoding'])) {
        throw new Exception('API response missing face_encoding array');
    }
    
    // Validate encoding length
    if (count($result['face_encoding']) !== 128) {
        throw new Exception('Invalid encoding length: expected 128, got ' . count($result['face_encoding']));
    }
    
    // Validate that all elements are numeric
    foreach ($result['face_encoding'] as $value) {
        if (!is_numeric($value)) {
            throw new Exception('Invalid encoding format: all elements must be numeric');
        }
    }
    
    // Log API response info
    error_log("API Response - Faces detected: " . ($result['faces_detected'] ?? 'unknown'));
    error_log("API Response - Encoding length: " . count($result['face_encoding']));
    error_log("API Response - Sample encoding: " . json_encode(array_slice($result['face_encoding'], 0, 5)));
    
    return $result['face_encoding'];
}

function createFaceEncoding($imagePath) {
    try {
        // Check if image exists
        if (!file_exists($imagePath)) {
            return false;
        }
        
        // Get image info
        $imageInfo = getimagesize($imagePath);
        if (!$imageInfo) {
            return false;
        }
        
        // Create image resource based on type
        switch ($imageInfo[2]) {
            case IMAGETYPE_JPEG:
                $image = imagecreatefromjpeg($imagePath);
                break;
            case IMAGETYPE_PNG:
                $image = imagecreatefrompng($imagePath);
                break;
            case IMAGETYPE_GIF:
                $image = imagecreatefromgif($imagePath);
                break;
            default:
                return false;
        }
        
        if (!$image) {
            return false;
        }
        
        // Resize image to standard size for processing
        $width = 64;
        $height = 64;
        $resized = imagecreatetruecolor($width, $height);
        imagecopyresampled($resized, $image, 0, 0, 0, 0, $width, $height, imagesx($image), imagesy($image));
        
        // Extract features to create 128-element encoding
        $encoding = [];
        
        // Create more realistic face encoding based on image characteristics
        $imageHash = md5_file($imagePath);
        $timeSeed = time() % 1000; // Add time variation
        $seed = hexdec(substr($imageHash, 0, 8)) + $timeSeed;
        mt_srand($seed); // Use image hash combined with time for varied encoding
        
        // Sample pixels and calculate features
        for ($i = 0; $i < 128; $i++) {
            $x = $i % $width;
            $y = intval($i / $width) % $height;
            
            $rgb = imagecolorat($resized, $x, $y);
            $r = ($rgb >> 16) & 0xFF;
            $g = ($rgb >> 8) & 0xFF;
            $b = $rgb & 0xFF;
            
            // Calculate luminance
            $luminance = (0.299 * $r + 0.587 * $g + 0.114 * $b) / 255;
            
            // Create base feature from luminance (centered around 0)
            $feature = ($luminance - 0.5) * 1.2; // Base range -0.6 to 0.6
            
            // Add position-based variations
            $feature += sin($i * 0.15 + $x * 0.08) * 0.4;
            $feature += cos($y * 0.12 + $i * 0.05) * 0.35;
            
            // Add controlled randomness (can be negative or positive)
            $randomFactor = (mt_rand(0, 1000) / 1000 - 0.5) * 0.6;
            $feature += $randomFactor;
            
            // Add gradient information
            if ($x < $width - 1 && $y < $height - 1) {
                $nextRgb = imagecolorat($resized, $x + 1, $y + 1);
                $nextR = ($nextRgb >> 16) & 0xFF;
                $nextG = ($nextRgb >> 8) & 0xFF;
                $nextB = $nextRgb & 0xFF;
                $gradient = abs($r - $nextR) + abs($g - $nextG) + abs($b - $nextB);
                $feature += ($gradient / 765 - 0.5) * 0.3;
            }
            
            // Add harmonic variations for realistic distribution
            $feature += sin($i * 0.5) * 0.3;
            $feature -= cos($x + $y) * 0.25; // Subtract to create negatives
            $feature += sin(($i + $x + $y) * 0.4) * 0.2;
            
            // Add alternating bias to ensure negative values
            if ($i % 2 == 0) {
                $feature -= 0.15; // Force negative bias for even indices
            } else {
                $feature += 0.1; // Slight positive bias for odd indices
            }
            
            // Add more complex variations
            $feature += cos($i * 0.3) * sin($x * 0.1) * 0.2;
            
            // No clamping - let values be natural
            $encoding[] = round($feature, 8); // Higher precision like the example
        }
        
        // Clean up
        imagedestroy($image);
        imagedestroy($resized);
        
        // Debug: Log first few values to check format
        error_log("Face encoding sample: " . json_encode(array_slice($encoding, 0, 5)));
        error_log("Total encoding elements: " . count($encoding));
        
        return $encoding;
        
    } catch (Exception $e) {
        return false;
    }
}

// Set content type to JSON
header('Content-Type: application/json');

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

try {
    // Load environment variables
    $dotenv = Dotenv::createImmutable(__DIR__);
    $dotenv->load();

    // Initialize facial recognition with environment variables
    $frista = (new FacialRecognition())
        ->init($_ENV['FRISTA_USERNAME'], $_ENV['FRISTA_PASSWORD']);

    // Get POST data
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        throw new Exception('Invalid JSON data');
    }

    $mode = $input['mode'] ?? 'verify';
    $cardNumber = $input['card_number'] ?? '';
    $userId = $input['user_id'] ?? '';
    $photoData = $input['photo_data'] ?? '';
    
    // Validate input based on mode
    if ($mode === 'verify') {
        if (empty($cardNumber)) {
            echo json_encode([
                'success' => false, 
                'message' => 'Nomor kartu harus diisi!'
            ]);
            exit;
        }
        
        if (strlen($cardNumber) !== 16 || !ctype_digit($cardNumber)) {
            echo json_encode([
                'success' => false, 
                'message' => 'Nomor kartu harus 16 digit angka!'
            ]);
            exit;
        }
    } elseif ($mode === 'register') {
        if (empty($userId)) {
            echo json_encode([
                'success' => false, 
                'message' => 'ID pengguna harus diisi!'
            ]);
            exit;
        }
        
        if (strlen($userId) < 3) {
            echo json_encode([
                'success' => false, 
                'message' => 'ID pengguna minimal 3 karakter!'
            ]);
            exit;
        }
    }
    
    if (empty($photoData)) {
        echo json_encode([
            'success' => false, 
            'message' => 'Foto wajah harus diambil!'
        ]);
        exit;
    }

    // Convert base64 image to file
    $imageData = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $photoData));
    
    if (!$imageData) {
        throw new Exception('Invalid image data');
    }
    
    $tempFile = tempnam(sys_get_temp_dir(), 'face_') . '.jpg';
    
    if (!file_put_contents($tempFile, $imageData)) {
        throw new Exception('Failed to save image file');
    }
    
    // Process based on mode
    if ($mode === 'register') {
        // For registration, use base64 encoding directly
        $base64Image = base64_encode(file_get_contents($tempFile));
        
        // Clean up temporary file
        if (file_exists($tempFile)) {
            unlink($tempFile);
        }
        
        // Register new face with base64 image
        $result = $frista->register($userId, $base64Image, false);
        
        // Process registration result
    
        if ($result['status'] === StatusCode::OK) {
            echo json_encode([
                'success' => true,
                'message' => '✅ Registrasi berhasil! Wajah Anda telah terdaftar dengan ID: ' . $userId,
                'type' => 'success'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => '❌ Registrasi gagal: ' . ($result['message'] ?? 'Unknown error'),
                'type' => 'error'
            ]);
        }
    } else {
        // Verification mode - validate input format
        
        // Validate identity number (13 or 16 digits only)
        if (!preg_match('/^\d{13}$|^\d{16}$/', $cardNumber)) {
            throw new Exception('Invalid identity number format. Must be exactly 13 or 16 digits only.');
        }
        
        // Validate image format (JPEG only)
        $imageInfo = getimagesizefromstring($imageData);
        if (!$imageInfo || $imageInfo[2] !== IMAGETYPE_JPEG) {
            throw new Exception('Invalid image format. JPEG format only is supported.');
        }
        
        // For verification, get face encoding from external API
        try {
            $encoding = callExternalFaceEncodingAPI($tempFile);
            
            // Check if encoding was obtained successfully from API
            if (!$encoding || !is_array($encoding)) {
                error_log("API returned invalid encoding format");
                echo json_encode([
                    'status' => 'ERROR',
                    'message' => 'Gagal memproses gambar wajah. Silakan coba lagi.',
                    'error_code' => 'ENCODING_FAILED'
                ]);
                exit;
            }
            
            // Additional validation for encoding array
            if (count($encoding) !== 128) {
                error_log("API returned encoding with incorrect length: " . count($encoding));
                echo json_encode([
                    'status' => 'ERROR',
                    'message' => 'Format encoding tidak valid dari API.',
                    'error_code' => 'INVALID_ENCODING_LENGTH'
                ]);
                exit;
            }
            
        } catch (Exception $e) {
            error_log("API call failed: " . $e->getMessage());
            
            // Check if it's a network/connectivity issue
            if (strpos($e->getMessage(), 'Connection') !== false || 
                strpos($e->getMessage(), 'timeout') !== false ||
                strpos($e->getMessage(), 'network') !== false) {
                echo json_encode([
                    'status' => 'ERROR',
                    'message' => 'Tidak dapat terhubung ke server encoding. Silakan periksa koneksi internet dan coba lagi.',
                    'error_code' => 'NETWORK_ERROR'
                ]);
            } else if (strpos($e->getMessage(), 'No face detected') !== false) {
                echo json_encode([
                    'status' => 'ERROR',
                    'message' => 'Tidak ada wajah yang terdeteksi dalam gambar. Pastikan foto menampilkan wajah dengan jelas.',
                    'error_code' => 'NO_FACE_DETECTED'
                ]);
            } else if (strpos($e->getMessage(), 'Multiple faces') !== false) {
                echo json_encode([
                    'status' => 'ERROR',
                    'message' => 'Terdeteksi lebih dari satu wajah dalam gambar. Gunakan foto dengan satu wajah saja.',
                    'error_code' => 'MULTIPLE_FACES'
                ]);
            } else {
                echo json_encode([
                    'status' => 'ERROR',
                    'message' => 'Terjadi kesalahan saat memproses gambar: ' . $e->getMessage(),
                    'error_code' => 'API_ERROR'
                ]);
            }
            exit;
        }

        
        // Clean up temporary file
        if (file_exists($tempFile)) {
            unlink($tempFile);
        }
        
        // Debug: Log encoding info before verification
        error_log("Verification - Card Number: " . $cardNumber);
        error_log("Verification - Encoding type: " . gettype($encoding));
        error_log("Verification - Encoding sample: " . json_encode(array_slice($encoding, 0, 3)));

        // Verify existing face
        $result = $frista->verify($cardNumber, $encoding);
        

        // Check if user is not registered and suggest registration
        if ($result['status'] === StatusCode::UNREGISTERED) {
            echo json_encode([
                'success' => false,
                'message' => '❌ Wajah belum terdaftar! Silakan lakukan registrasi terlebih dahulu.',
                'type' => 'unregistered',
                'suggest_register' => true
            ]);
        } elseif ($result['status'] === StatusCode::OK || $result['status'] === StatusCode::ALREADY_REGISTERED) {
            echo json_encode([
                'success' => true,
                'message' => '✅ Verifikasi berhasil! Wajah Anda cocok dengan data yang terdaftar.',
                'type' => 'success'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => '❌ Verifikasi gagal: ' . ($result['message'] ?? 'Unknown error'),
                'type' => 'error'
            ]);
        }
    }
    
} catch (Exception $e) {
    // Clean up temp file if exists
    if (isset($tempFile) && file_exists($tempFile)) {
        unlink($tempFile);
    }
    
    echo json_encode([
        'success' => false,
        'message' => '❌ Error: ' . $e->getMessage(),
        'type' => 'error'
    ]);
}
?>