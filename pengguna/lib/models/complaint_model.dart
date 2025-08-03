import '../config.dart'; // Import config untuk baseUrl

enum ComplaintCategory {
  infrastruktur,
  kebersihan,
  keamanan,
  pelayanan,
  lainnya,
}

enum ComplaintStatus {
  menunggu,
  diproses,
  selesai,
}

class ComplaintModel {
  final String id;
  final String title;
  final String description;
  final ComplaintCategory category;
  final ComplaintStatus status;
  final String? evidencePath;
  final DateTime createdAt;
  final String? response;
  final String userId;

  ComplaintModel({
    required this.id,
    required this.title,
    required this.description,
    required this.category,
    required this.status,
    this.evidencePath,
    required this.createdAt,
    this.response,
    required this.userId,
  });

  // Factory baru untuk mem-parsing JSON dari API Anda
  factory ComplaintModel.fromApiJson(Map<String, dynamic> json) {
    ComplaintCategory parseCategory(String? categoryName) {
      switch (categoryName?.toLowerCase()) {
        case 'infrastruktur':
          return ComplaintCategory.infrastruktur;
        case 'kebersihan':
          return ComplaintCategory.kebersihan;
        case 'keamanan':
          return ComplaintCategory.keamanan;
        case 'pelayanan':
          return ComplaintCategory.pelayanan;
        default:
          return ComplaintCategory.lainnya;
      }
    }

    ComplaintStatus parseStatus(String? statusName) {
      switch (statusName?.toLowerCase()) {
        case 'diproses':
          return ComplaintStatus.diproses;
        case 'selesai':
          return ComplaintStatus.selesai;
        case 'menunggu':
        default:
          return ComplaintStatus.menunggu;
      }
    }

    return ComplaintModel(
      id: json['id'].toString(),
      title: json['judul_pengaduan'] ?? '',
      description: json['deskripsi'] ?? '',
      category: parseCategory(json['nama_kategori']),
      status: parseStatus(json['status']),
      evidencePath: json['file_bukti'] != null && json['file_bukti'].isNotEmpty
          ? '${AppConfig.baseUrl}/${json['file_bukti']}'
          : null,
      createdAt: json['tanggal_lapor'] != null
          ? DateTime.parse(json['tanggal_lapor'])
          : DateTime.now(),
      response: json['tanggapan'],
      userId: json['id_warga']?.toString() ?? '',
    );
  }
}