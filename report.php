<?php
// Set zona waktu ke Asia/Jakarta agar tanggal sesuai
date_default_timezone_set('Asia/Jakarta');

// Data aktivitas
// Perhatikan: Kunci 'User_Login' duplikat, maka nilai terakhir ('Jane Smith') akan menimpa nilai pertama.
// Hasilnya, array ini akan memiliki 2 elemen.
$activities = [
    'User_Login' => 'John Doe',
    'User_Logout' => 'John Doe',
    'User_Login' => 'Jane Smith'
];

// Nama file yang akan dibuat
$fileName = 'report.txt';

// Ambil tanggal hari ini dengan format (contoh: 07 October 2025)
$currentDate = date('d F Y');

// Hitung jumlah total aktivitas dalam array
$activityCount = count($activities);

// Siapkan konten yang akan ditulis ke dalam file menggunakan format HEREDOC
$fileContent = <<<EOT
Laporan Harian
Tanggal : {$currentDate}
Total Aktivitas : {$activityCount}
EOT;


// Tulis konten ke dalam file.
// Fungsi ini akan otomatis membuat file jika belum ada, atau menimpanya jika sudah ada.
if (file_put_contents($fileName, $fileContent) !== false) {
    echo "✅ File '$fileName' berhasil dibuat dan ditulis.";
} else {
    echo "❌ Gagal membuat file.";
}
