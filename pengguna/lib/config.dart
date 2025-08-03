class AppConfig {
  // PENTING: Ganti dengan alamat IP komputer Anda.
  // Cara cek IP: Buka Command Prompt (CMD) di Windows, lalu ketik "ipconfig".
  // Cari alamat IPv4 Address di bagian Wireless LAN adapter Wi-Fi.
  static const String baseUrl = 'http://192.168.1.14/pengaduan_warga'; 
  
  static const String apiUrl = '$baseUrl/api';
}