# AutoFrista - Sistem Verifikasi Wajah

Sistem verifikasi wajah otomatis yang terintegrasi dengan API eksternal untuk encoding wajah dan verifikasi identitas.

## Fitur Utama

- **Registrasi Wajah**: Mendaftarkan wajah baru dengan nomor identitas
- **Verifikasi Wajah**: Memverifikasi identitas berdasarkan foto wajah
- **Integrasi API Eksternal**: Menggunakan API eksternal untuk face encoding yang akurat
- **Validasi Ketat**: Validasi format gambar dan nomor identitas
- **Error Handling**: Penanganan error yang komprehensif untuk berbagai skenario

## Persyaratan Sistem

- PHP 7.4 atau lebih tinggi
- Composer
- Koneksi internet untuk API eksternal
- Extension PHP: curl, gd, json

## Instalasi

1. Clone repository ini:
```bash
git clone <repository-url>
cd autofrista
```

2. Install dependencies:
```bash
composer install
```

3. Salin file konfigurasi:
```bash
cp .env.example .env
```

4. Konfigurasi file `.env`:
```env
# API Configuration
FACE_ENCODING_API_URL=https://api.example.com/api/encode
FACE_ENCODING_API_TIMEOUT=30

# Frista Configuration
FRISTA_BASE_URL=your_frista_base_url
FRISTA_API_KEY=your_frista_api_key
```

## Penggunaan

### 1. Registrasi Wajah

**Endpoint**: `POST /process.php`

**Parameter**:
- `mode`: "register"
- `identity_number`: Nomor identitas (13 atau 16 digit)
- `image_data`: Data gambar dalam format base64

**Contoh Request**:
```javascript
const formData = new FormData();
formData.append('mode', 'register');
formData.append('identity_number', '1234567890123');
formData.append('image_data', base64ImageData);

fetch('/process.php', {
    method: 'POST',
    body: formData
})
```

**Response**:
```json
{
    "status": "OK",
    "message": "Registrasi berhasil"
}
```

### 2. Verifikasi Wajah

**Endpoint**: `POST /process.php`

**Parameter**:
- `mode`: "verify"
- `identity_number`: Nomor identitas (13 atau 16 digit)
- `image_data`: Data gambar dalam format base64

**Contoh Request**:
```javascript
const formData = new FormData();
formData.append('mode', 'verify');
formData.append('identity_number', '1234567890123');
formData.append('image_data', base64ImageData);

fetch('/process.php', {
    method: 'POST',
    body: formData
})
```

**Response Sukses**:
```json
{
    "status": "OK",
    "message": "Verifikasi berhasil",
    "confidence": 0.95
}
```

**Response Tidak Terdaftar**:
```json
{
    "status": "UNREGISTERED",
    "message": "Nomor identitas belum terdaftar"
}
```

## API Eksternal

Sistem ini menggunakan API eksternal untuk face encoding dengan format:

**Endpoint**: `POST /api/encode`

**Request**:
```json
{
    "image": "base64_image_data"
}
```

**Response**:
```json
{
    "encoding": [array_of_128_float_values]
}
```

## Validasi Input

### Nomor Identitas
- Hanya menerima angka
- Panjang 13 atau 16 digit
- Contoh valid: `1234567890123`, `1234567890123456`

### Format Gambar
- Hanya menerima format JPEG
- Ukuran maksimal: 5MB
- Harus mengandung satu wajah yang jelas

## Error Handling

Sistem menangani berbagai jenis error:

| Error Code | Deskripsi |
|------------|-----------|
| `INVALID_IDENTITY` | Format nomor identitas tidak valid |
| `INVALID_IMAGE_FORMAT` | Format gambar tidak didukung |
| `NETWORK_ERROR` | Masalah koneksi ke API eksternal |
| `NO_FACE_DETECTED` | Tidak ada wajah terdeteksi |
| `MULTIPLE_FACES` | Terdeteksi lebih dari satu wajah |
| `ENCODING_FAILED` | Gagal membuat encoding wajah |
| `API_ERROR` | Error umum dari API |

## Testing

### Test Encoding
Jalankan script test untuk memverifikasi encoding:
```bash
php test_encoding.php
```

### Test Environment
Periksa konfigurasi environment:
```bash
php test_env.php
```

## Struktur File

```
autofrista/
├── .env                 # Konfigurasi environment
├── .env.example         # Template konfigurasi
├── composer.json        # Dependencies PHP
├── index.php           # Halaman utama
├── process.php         # Logic utama sistem
├── test_encoding.php   # Script test encoding
├── test_env.php        # Script test environment
├── src/                # Source code tambahan
└── vendor/             # Dependencies Composer
```

## Keamanan

- Validasi input yang ketat
- Sanitasi data gambar
- Logging error untuk monitoring
- Tidak menyimpan data sensitif dalam log
- Timeout untuk API calls

## Troubleshooting

### API Timeout
Jika terjadi timeout, periksa:
1. Koneksi internet
2. Status API eksternal
3. Konfigurasi timeout di `.env`

### Error Encoding
Jika encoding gagal:
1. Pastikan gambar berkualitas baik
2. Pastikan hanya ada satu wajah
3. Periksa format gambar (harus JPEG)

### Error Koneksi
Jika tidak bisa terhubung ke API:
1. Periksa URL API di `.env`
2. Pastikan server API aktif
3. Periksa firewall/proxy

## Kontribusi

1. Fork repository
2. Buat branch fitur (`git checkout -b feature/nama-fitur`)
3. Commit perubahan (`git commit -am 'Tambah fitur baru'`)
4. Push ke branch (`git push origin feature/nama-fitur`)
5. Buat Pull Request

## Lisensi

[Tentukan lisensi yang sesuai]

## Support

Untuk bantuan dan pertanyaan, silakan buat issue di repository ini.