# Weather Information System - AJAX

## Deskripsi Proyek

Weather Information System adalah aplikasi dashboard cuaca real-time yang dikembangkan sebagai bagian dari praktikum Pemrograman Web (PPW). Aplikasi ini mendemonstrasikan implementasi konsep AJAX (Asynchronous JavaScript and XML) dan Web Service untuk mengambil dan menampilkan data cuaca secara dinamis tanpa perlu me-refresh halaman.

Aplikasi ini menggunakan API Open-Meteo untuk mendapatkan data cuaca akurat dan real-time, dengan antarmuka pengguna yang responsif dan mendukung tema gelap/terang. Semua teks antarmuka telah diterjemahkan ke bahasa Indonesia untuk meningkatkan aksesibilitas pengguna lokal.

## Screenshots

![Tampilan Dashboard](Tampilan_Dashboard.png)

## Fitur Utama

- **Monitoring Cuaca Real-Time**: Menampilkan kondisi cuaca saat ini termasuk suhu, kelembaban, kecepatan angin, tekanan udara, dan visibilitas
- **Prakiraan 5 Hari**: Menyediakan ramalan cuaca harian selama 5 hari ke depan dengan detail suhu maksimal/minimal
- **Informasi Matahari**: Menampilkan waktu terbit dan terbenam matahari
- **Pencarian Kota**: Fitur pencarian kota dengan autocomplete dan dropdown suggestions
- **Kota Favorit**: Sistem penyimpanan kota favorit untuk akses cepat
- **Tema Dinamis**: Dukungan tema gelap dan terang dengan penyimpanan preferensi
- **Unit Suhu**: Toggle antara satuan Celsius (°C) dan Fahrenheit (°F)
- **Auto-Update**: Pembaruan data cuaca otomatis setiap 5 menit
- **Responsive Design**: Antarmuka yang responsif untuk desktop dan perangkat mobile
- **Lokalasi Bahasa**: Antarmuka sepenuhnya dalam bahasa Indonesia

## Teknologi yang Digunakan

### Backend

- **PHP 8.4.12**: Bahasa pemrograman server-side untuk API endpoints
- **Open-Meteo API**: Sumber data cuaca gratis dan akurat
- **JSON**: Format data untuk komunikasi antara frontend dan backend

### Frontend

- **HTML5**: Struktur markup halaman web
- **CSS3 dengan Tailwind CSS**: Framework CSS untuk styling responsif dan modern
- **JavaScript (ES6+)**: Logika frontend dengan Fetch API untuk AJAX
- **Font Awesome**: Ikon untuk elemen UI
- **Inter Font**: Tipografi modern dari Google Fonts

### Arsitektur

- **Client-Server Model**: Frontend (HTML/JS) berkomunikasi dengan backend (PHP) via HTTP requests
- **RESTful API**: Endpoint untuk current weather, forecast, search, dan favorites
- **Asynchronous Programming**: Penggunaan async/await dan Promises untuk operasi non-blocking
- **Local Storage**: Penyimpanan preferensi tema dan data lokal

## Struktur Proyek

```
weather-information-system-ajax/
├── index.html               # Frontend utama aplikasi
├── weather-api.php          # Backend API untuk data cuaca
├── Tampilan_Dashboard.png   # Screenshot tampilan dashboard
└── README.md               # Dokumentasi proyek
```

## Instalasi dan Setup

### Persyaratan Sistem

- PHP 8.0 atau versi lebih baru
- Server web (Apache/Nginx) atau PHP built-in server
- Browser modern dengan dukungan JavaScript ES6+

### Langkah Instalasi

1. **Clone Repository**

   ```bash
   git clone https://github.com/RiskiJayaPutra/weather-information-system-ajax.git
   cd weather-information-system-ajax
   ```

2. **Setup Server**

   - Untuk PHP built-in server:
     ```bash
     php -S localhost:8000
     ```
   - Atau gunakan server web seperti Apache/XAMPP

3. **Akses Aplikasi**
   - Buka browser dan navigasi ke `http://localhost:8000` (sesuai port server)

### Konfigurasi

Aplikasi menggunakan API Open-Meteo yang tidak memerlukan API key. Semua konfigurasi dilakukan secara otomatis melalui kode.

## Penggunaan

1. **Halaman Utama**: Aplikasi akan memuat cuaca untuk kota default (Lampung)
2. **Pencarian Kota**: Gunakan search bar untuk mencari kota lain
3. **Toggle Tema**: Klik ikon bulan/matahari untuk mengubah tema
4. **Toggle Unit**: Pilih °C atau °F untuk satuan suhu
5. **Refresh Manual**: Klik ikon refresh untuk memperbarui data
6. **Kota Favorit**: Klik bintang untuk menambah/menghapus kota dari favorit

## API Endpoints

Aplikasi menyediakan beberapa endpoint REST API:

- `GET /weather-api.php?action=current&city={nama_kota}&units={metric|imperial}`

  - Mengembalikan data cuaca saat ini

- `GET /weather-api.php?action=forecast&city={nama_kota}&units={metric|imperial}`

  - Mengembalikan prakiraan cuaca 5 hari

- `GET /weather-api.php?action=search&q={query}`

  - Mencari kota berdasarkan query

- `GET /weather-api.php?action=favorites`

  - Mengambil daftar kota favorit

- `POST /weather-api.php?action=favorites`
  - Menyimpan daftar kota favorit

## Fitur Teknis

### AJAX Implementation

- Penggunaan Fetch API untuk HTTP requests
- Asynchronous data loading tanpa page refresh
- Error handling untuk failed requests
- Loading indicators untuk user feedback

### Web Service Integration

- Konsumsi REST API dari Open-Meteo
- Parsing JSON responses
- Geocoding untuk koordinat kota
- Fallback ke database lokal untuk pencarian kota

### UI/UX Features

- Responsive grid layout
- Smooth animations dan transitions
- Glass morphism effects
- Accessibility considerations

## Pembelajaran dan Demonstrasi

Proyek ini mendemonstrasikan konsep-konsep penting dalam pengembangan web modern:

- **AJAX**: Asynchronous communication untuk dynamic content updates
- **Web Services**: Integration dengan external APIs
- **Client-Server Architecture**: Separation of concerns antara frontend dan backend
- **Responsive Design**: Mobile-first approach dengan Tailwind CSS
- **State Management**: Handling application state dengan JavaScript
- **Local Storage**: Persistent data storage di browser
- **Error Handling**: Graceful error management dan user feedback

## Kontribusi

Proyek ini dikembangkan sebagai bagian dari praktikum akademik. Untuk pertanyaan atau saran, silakan hubungi pengembang.

## Lisensi

Proyek ini menggunakan lisensi MIT untuk penggunaan akademik dan personal.

## Pengembang

- **Nama**: Riski Jaya Putra
- **Institusi**: Universitas Lampung
- **Mata Kuliah**: Praktikum Pemrograman Web

---

_Dikembangkan dengan PHP, JavaScript, dan Tailwind CSS untuk demonstrasi konsep AJAX dan Web Service dalam pengembangan aplikasi web modern._
