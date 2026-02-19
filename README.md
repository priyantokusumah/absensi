# Mikrotik Absensi
Sistem absensi otomatis berbasis web yang terintegrasi dengan MikroTik Hotspot. Karyawan akan otomatis tercatat hadir saat login ke WiFi kantor, dan logout saat disconnect. Data kehadiran tersimpan di MySQL dan dapat dikelola melalui web.


## Fitur
*  Integrasi dengan MikroTik Hotspot untuk absensi otomatis.
*  Login dan Logout absensi tanpa input manual.
   //Admin Dashboard
*  Data Karyawan 
*  Izin karyawan
*  Cuti Karyawan
*  Onsite Karyawan
*  Lmebur Karyawan
*  Report Absensi
*  Pengaturan 
   -> Setting Header
   -> Holiday Management
   -> Log Activity
   
[note : masih dalam tahap pengembangan]

# Tech Stack
*  Backend: PHP (Native)
*  Database: MySQL
*  Frontend: HTML, CSS, JavaScript
*  Router: MikroTik (Hotspot + Script API)
*  Server OS: (Jika ada Linux)

# Integrasi Mikrotik
Scripts On Login pada mikrotik 
*  /tool fetch url="http://[IP-SERVER]/submit.php" http-method=post http-data="username=$user&mac=$mac"

Scripts On Logot pada mikrotik 
*  /tool fetch url="http://[IP-SERVER]/logout5.php?username=$user&mac=$mac"

# Demo
<pre>
Mikrotik Jaringan Login
  
<img width="606" height="331" alt="image" src="https://github.com/user-attachments/assets/b7e77004-75d8-46cb-ad74-6a70bfbaadb1" />
Login Karyawan 
  -> Ketika Karyawan Login pada Internet makan ini sudah otomaatis tercatat sebagai Jam Masuk Karyawan.

<img width="1223" height="748" alt="image" src="https://github.com/user-attachments/assets/dd83c4ba-ebde-4997-8b03-bc8f04758d57" />
Logout Karyawan 
  -> Ketika Karyawan Logout pada Internet/Disconnect makan ini sudah otomaatis tercatat sebagai Jam Pulang Karyawan.
  
<img width="1891" height="930" alt="image" src="https://github.com/user-attachments/assets/705e3f1d-24d5-4f9f-864c-fc399b6d5c65" />
Dashboard Admin
  -> Akses ke fitur manajemen karyawan seperti data karyawan, izin, cuti, onsite, lembur, laporan absensi, dan pengaturan sistem.

<img width="1883" height="915" alt="image" src="https://github.com/user-attachments/assets/784133cf-8048-4488-89aa-78876e3e7044" />
Dashboard Karaywan 
  -> Dashboard user ini adalah halaman absensi karyawan yang menampilkan riwayat kehadiran pribadi seperti tanggal, 
     jam login pertama, jam logout terakhir, dan total durasi kerja setiap hari. Melalui dashboard ini, 
     karyawan tidak hanya dapat memantau data absensinya sendiri, tetapi juga bisa mengisi form terkait kebutuhan kehadiran seperti pengajuan izin, 
     cuti, onsite, maupun lembur. Selain itu tersedia fitur filter untuk mencari data pada periode tertentu serta opsi unduh laporan dalam bentuk PDF, 
     sehingga karyawan dapat dengan mudah mengecek dan mengelola aktivitas kehadirannya.
