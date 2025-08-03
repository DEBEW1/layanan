import 'package:flutter/material.dart';
import '../../models/complaint_model.dart';
import '../../models/user_model.dart';
import '../../services/auth_service.dart';
import '../../services/complaint_service.dart';
import '../../utils/app_theme.dart';
import '../../utils/extensions.dart'; // Asumsi untuk ekstensi seperti .toTitleCase()

class ComplaintDetailScreen extends StatefulWidget {
  final String complaintId;
  const ComplaintDetailScreen({super.key, required this.complaintId});

  @override
  State<ComplaintDetailScreen> createState() => _ComplaintDetailScreenState();
}

class _ComplaintDetailScreenState extends State<ComplaintDetailScreen> {
  final _complaintService = ComplaintService();
  final _authService = AuthService();
  late Future<ComplaintModel?> _complaintFuture;

  // State untuk admin/petugas
  bool _isAdmin = false;
  bool _hasChanges = false;
  final _responseController = TextEditingController();
  ComplaintStatus? _newStatus;
  bool _isUpdating = false;

  @override
  void initState() {
    super.initState();
    _checkUserRole();
    _loadComplaint();
  }

  @override
  void dispose() {
    _responseController.dispose();
    super.dispose();
  }

  Future<void> _checkUserRole() async {
    final user = await _authService.getCurrentUser();
    if (user != null && (user.role == 'admin' || user.role == 'petugas')) {
      if (mounted) {
        setState(() => _isAdmin = true);
      }
    }
  }

  void _loadComplaint() {
    setState(() {
      _complaintFuture = _complaintService.getComplaintById(widget.complaintId);
    });
  }

  Future<void> _updateComplaint(ComplaintModel currentComplaint) async {
    if (_isUpdating || !_hasChanges) return;

    setState(() {
      _isUpdating = true;
    });

    try {
      final success = await _complaintService.updateComplaint(
        complaintId: widget.complaintId,
        status: _newStatus ?? currentComplaint.status,
        response: _responseController.text.trim(),
      );

      if (mounted) {
        if (success) {
          _showSnackBar('Pengaduan berhasil diperbarui', isError: false);
          // Muat ulang data dan reset state
          _loadComplaint();
          setState(() {
            _hasChanges = false;
          });
        } else {
          _showSnackBar('Gagal memperbarui pengaduan.');
        }
      }
    } catch (e) {
      if (mounted) {
        _showSnackBar('Terjadi kesalahan jaringan. Coba lagi.');
      }
    } finally {
      if (mounted) {
        setState(() {
          _isUpdating = false;
        });
      }
    }
  }
  
  void _showSnackBar(String message, {bool isError = true}) {
    ScaffoldMessenger.of(context).showSnackBar(
      SnackBar(
        content: Text(message),
        backgroundColor: isError ? AppTheme.errorColor : AppTheme.secondaryColor,
        behavior: SnackBarBehavior.floating,
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppTheme.surfaceColor,
      appBar: AppBar(
        title: const Text('Detail Pengaduan'),
        backgroundColor: AppTheme.primaryColor,
        foregroundColor: AppTheme.onPrimaryColor,
      ),
      body: FutureBuilder<ComplaintModel?>(
        future: _complaintFuture,
        builder: (context, snapshot) {
          if (snapshot.connectionState == ConnectionState.waiting) {
            return const Center(child: CircularProgressIndicator());
          }
          if (snapshot.hasError) {
            return Center(
              child: Text(
                'Gagal memuat data.\n${snapshot.error}',
                textAlign: TextAlign.center,
              ),
            );
          }
          if (!snapshot.hasData || snapshot.data == null) {
            return const Center(child: Text('Data pengaduan tidak ditemukan.'));
          }

          final complaint = snapshot.data!;
          return _buildScreenContent(complaint);
        },
      ),
    );
  }

  Widget _buildScreenContent(ComplaintModel complaint) {
    // Inisialisasi controller dan status saat widget pertama kali dibangun
    if (_responseController.text.isEmpty) {
      _responseController.text = complaint.tanggapan ?? '';
    }
    _newStatus ??= complaint.status;

    return RefreshIndicator(
      onRefresh: () async => _loadComplaint(),
      child: SingleChildScrollView(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            _buildComplaintHeader(complaint),
            const SizedBox(height: 16),
            _buildInfoCard(complaint),
            const SizedBox(height: 16),
            _buildDescriptionCard('Isi Pengaduan', complaint.deskripsi),
            if (complaint.tanggapan != null && complaint.tanggapan!.isNotEmpty) ...[
              const SizedBox(height: 16),
              _buildDescriptionCard('Tanggapan Petugas', complaint.tanggapan!),
            ],
            if (complaint.fileBukti != null) ...[
              const SizedBox(height: 16),
              _buildProofImage(complaint.fileBukti!),
            ],
            if (_isAdmin) ...[
              const SizedBox(height: 24),
              const Divider(),
              const SizedBox(height: 16),
              _buildAdminPanel(complaint),
            ],
          ],
        ),
      ),
    );
  }

  Widget _buildComplaintHeader(ComplaintModel complaint) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text(
          complaint.judulPengaduan,
          style: Theme.of(context).textTheme.headlineSmall?.copyWith(
                fontWeight: FontWeight.bold,
                color: AppTheme.primaryTextColor,
              ),
        ),
        const SizedBox(height: 8),
        Chip(
          label: Text(complaint.status.name.toTitleCase()),
          backgroundColor: complaint.status.color,
          labelStyle: const TextStyle(color: Colors.white, fontWeight: FontWeight.bold),
        ),
      ],
    );
  }

  Widget _buildInfoCard(ComplaintModel complaint) {
    return Card(
      elevation: 2,
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
      child: Padding(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          children: [
            _buildInfoRow(Icons.person_outline, 'Pelapor', complaint.user.nama),
            const Divider(height: 24),
            _buildInfoRow(Icons.category_outlined, 'Kategori', complaint.kategori.namaKategori),
            const Divider(height: 24),
            _buildInfoRow(Icons.calendar_today_outlined, 'Tanggal', complaint.tanggalPengaduan.formatFull()),
          ],
        ),
      ),
    );
  }

  Widget _buildInfoRow(IconData icon, String label, String value) {
    return Row(
      children: [
        Icon(icon, color: AppTheme.primaryColor, size: 20),
        const SizedBox(width: 16),
        Text('$label:', style: TextStyle(color: AppTheme.secondaryTextColor)),
        const Spacer(),
        Expanded(
          flex: 2,
          child: Text(
            value,
            textAlign: TextAlign.end,
            style: TextStyle(fontWeight: FontWeight.bold, color: AppTheme.primaryTextColor),
            overflow: TextOverflow.ellipsis,
          ),
        ),
      ],
    );
  }
  
  Widget _buildDescriptionCard(String title, String content) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text(title, style: Theme.of(context).textTheme.titleLarge),
        const SizedBox(height: 8),
        Container(
          width: double.infinity,
          padding: const EdgeInsets.all(16),
          decoration: BoxDecoration(
            color: Colors.white,
            borderRadius: BorderRadius.circular(12),
            border: Border.all(color: Colors.grey.shade300),
          ),
          child: Text(content, style: const TextStyle(fontSize: 15, height: 1.5)),
        ),
      ],
    );
  }

  Widget _buildProofImage(String imageUrl) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text('Bukti Foto', style: Theme.of(context).textTheme.titleLarge),
        const SizedBox(height: 8),
        ClipRRect(
          borderRadius: BorderRadius.circular(12.0),
          // PERBAIKAN: Menggunakan Image.network untuk memuat gambar dari URL
          child: Image.network(
            imageUrl,
            fit: BoxFit.cover,
            width: double.infinity,
            // Menambahkan frame saat loading dan penanganan error
            loadingBuilder: (context, child, loadingProgress) {
              if (loadingProgress == null) return child;
              return const Center(child: CircularProgressIndicator());
            },
            errorBuilder: (context, error, stackTrace) {
              return const Center(child: Icon(Icons.broken_image, size: 48));
            },
          ),
        ),
      ],
    );
  }

  Widget _buildAdminPanel(ComplaintModel complaint) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.stretch,
      children: [
        Text('Panel Admin', style: Theme.of(context).textTheme.headlineSmall),
        const SizedBox(height: 16),
        DropdownButtonFormField<ComplaintStatus>(
          value: _newStatus,
          decoration: const InputDecoration(
            labelText: 'Ubah Status',
            border: OutlineInputBorder(),
          ),
          items: ComplaintStatus.values.map((status) {
            return DropdownMenuItem(
              value: status,
              child: Text(status.name.toTitleCase()),
            );
          }).toList(),
          onChanged: (value) {
            if (value != null) {
              setState(() {
                _newStatus = value;
                _hasChanges = true;
              });
            }
          },
        ),
        const SizedBox(height: 16),
        TextField(
          controller: _responseController,
          maxLines: 4,
          decoration: const InputDecoration(
            labelText: 'Tulis Tanggapan',
            hintText: 'Berikan tanggapan atau solusi...',
            border: OutlineInputBorder(),
          ),
          onChanged: (value) {
            setState(() {
              _hasChanges = true;
            });
          },
        ),
        const SizedBox(height: 16),
        ElevatedButton.icon(
          onPressed: (_isLoading || !_hasChanges) ? null : () => _updateComplaint(complaint),
          icon: _isUpdating
              ? Container(
                  width: 24,
                  height: 24,
                  padding: const EdgeInsets.all(2.0),
                  child: const CircularProgressIndicator(color: Colors.white, strokeWidth: 3),
                )
              : const Icon(Icons.send_outlined),
          label: Text(_isUpdating ? 'Memperbarui...' : 'Simpan Perubahan'),
          style: ElevatedButton.styleFrom(
            backgroundColor: AppTheme.primaryColor,
            foregroundColor: Colors.white,
            padding: const EdgeInsets.symmetric(vertical: 12),
          ),
        ),
      ],
    );
  }
}
