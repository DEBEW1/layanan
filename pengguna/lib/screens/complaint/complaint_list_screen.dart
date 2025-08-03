import 'package:flutter/material.dart';
import '../../models/complaint_model.dart';
import '../../services/complaint_service.dart';
import '../../utils/app_theme.dart';
import '../../widgets/complaint_card.dart';
import 'complaint_detail_screen.dart';

class ComplaintListScreen extends StatefulWidget {
  const ComplaintListScreen({Key? key}) : super(key: key);

  @override
  State<ComplaintListScreen> createState() => _ComplaintListScreenState();
}

class _ComplaintListScreenState extends State<ComplaintListScreen> {
  final ComplaintService _complaintService = ComplaintService();
  late Future<List<ComplaintModel>> _complaintsFuture;

  @override
  void initState() {
    super.initState();
    _loadComplaints();
  }

  // Memuat atau memuat ulang data pengaduan dari service
  Future<void> _loadComplaints() async {
    setState(() {
      _complaintsFuture = _complaintService.getComplaintsByUser();
    });
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppTheme.surfaceColor,
      appBar: AppBar(
        title: const Text('Riwayat Pengaduan Saya'),
        // PERBAIKAN: Menyesuaikan gaya AppBar dengan tema aplikasi
        backgroundColor: AppTheme.primaryColor,
        foregroundColor: AppTheme.onPrimaryColor,
      ),
      body: RefreshIndicator(
        onRefresh: _loadComplaints,
        color: AppTheme.primaryColor,
        child: FutureBuilder<List<ComplaintModel>>(
          future: _complaintsFuture,
          builder: (context, snapshot) {
            if (snapshot.connectionState == ConnectionState.waiting) {
              return const Center(child: CircularProgressIndicator());
            }
            // PERBAIKAN: Menampilkan pesan error yang lebih spesifik untuk debugging
            if (snapshot.hasError) {
              return _buildErrorView(snapshot.error);
            }
            if (!snapshot.hasData || snapshot.data!.isEmpty) {
              // PERBAIKAN: Menggunakan widget khusus untuk tampilan kosong yang lebih baik
              return _buildEmptyView();
            }

            final complaints = snapshot.data!;
            // PERBAIKAN: Memisahkan ListView ke dalam method sendiri agar lebih rapi
            return _buildListView(complaints);
          },
        ),
      ),
    );
  }

  /// Membangun tampilan daftar pengaduan.
  Widget _buildListView(List<ComplaintModel> complaints) {
    return ListView.builder(
      padding: const EdgeInsets.all(8.0),
      itemCount: complaints.length,
      itemBuilder: (context, index) {
        final complaint = complaints[index];
        return InkWell(
          onTap: () async {
            // Navigasi ke halaman detail.
            // Logika ini menunggu hasil dari halaman detail.
            final needsRefresh = await Navigator.push<bool>(
              context,
              MaterialPageRoute(
                builder: (_) => ComplaintDetailScreen(complaintId: complaint.id),
              ),
            );
            
            // Jika halaman detail mengembalikan `true` (artinya ada perubahan),
            // maka daftar ini akan dimuat ulang.
            if (needsRefresh == true && mounted) {
              _loadComplaints();
            }
          },
          child: ComplaintCard(complaint: complaint),
        );
      },
    );
  }

  /// Widget yang ditampilkan saat tidak ada data pengaduan.
  Widget _buildEmptyView() {
    return Center(
      child: SingleChildScrollView(
        physics: const AlwaysScrollableScrollPhysics(), // Agar RefreshIndicator tetap berfungsi
        child: Padding(
          padding: const EdgeInsets.all(24.0),
          child: Column(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              Icon(
                Icons.inbox_outlined,
                size: 80,
                color: AppTheme.secondaryTextColor,
              ),
              const SizedBox(height: 16),
              Text(
                'Belum Ada Pengaduan',
                style: Theme.of(context).textTheme.headlineSmall,
                textAlign: TextAlign.center,
              ),
              const SizedBox(height: 8),
              Text(
                'Anda belum pernah membuat pengaduan. Tarik ke bawah untuk memuat ulang.',
                style: TextStyle(color: AppTheme.secondaryTextColor),
                textAlign: TextAlign.center,
              ),
            ],
          ),
        ),
      ),
    );
  }

  /// Widget yang ditampilkan saat terjadi error saat memuat data.
  Widget _buildErrorView(Object? error) {
     return Center(
      child: SingleChildScrollView(
        physics: const AlwaysScrollableScrollPhysics(),
        child: Padding(
          padding: const EdgeInsets.all(24.0),
          child: Column(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              Icon(
                Icons.error_outline,
                size: 80,
                color: AppTheme.errorColor,
              ),
              const SizedBox(height: 16),
              Text(
                'Oops, Terjadi Kesalahan',
                style: Theme.of(context).textTheme.headlineSmall,
                textAlign: TextAlign.center,
              ),
              const SizedBox(height: 8),
              Text(
                'Gagal memuat data pengaduan. Silakan coba lagi nanti.\n\nDetail: $error',
                style: TextStyle(color: AppTheme.secondaryTextColor),
                textAlign: TextAlign.center,
              ),
            ],
          ),
        ),
      ),
    );
  }
}
