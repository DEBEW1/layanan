import 'dart:convert';
import 'package:http/http.dart' as http;
import '../models/complaint_model.dart';
import '../config.dart';
import 'auth_service.dart';

class ComplaintService {
  final AuthService _authService = AuthService();

  Future<bool> submitComplaint({
    required String title,
    required String description,
    required ComplaintCategory category,
    String? evidencePath,
  }) async {
    // ... (Fungsi ini sudah benar)
  }

  Future<List<ComplaintModel>> getComplaintsByUser() async {
    // ... (Fungsi ini sudah benar)
  }

  Future<ComplaintModel?> getComplaintById(String complaintId) async {
    try {
      final response = await http.get(
        Uri.parse('${AppConfig.apiUrl}/get_complaint_detail.php?id=$complaintId'),
      );
      if (response.statusCode == 200) {
        final result = json.decode(response.body);
        if (result['status'] == 'success') {
          return ComplaintModel.fromApiJson(result['data']);
        }
      }
      return null;
    } catch (e) {
      print('Error getting complaint by ID: $e');
      return null;
    }
  }

  Future<bool> updateComplaintStatus(String complaintId, ComplaintStatus status, {String? response}) async {
    try {
      final currentUser = await _authService.getCurrentUser();
      if (currentUser == null) return false;

      final apiResponse = await http.post(
        Uri.parse('${AppConfig.apiUrl}/update_complaint_status.php'),
        headers: {'Content-Type': 'application/json'},
        body: json.encode({
          'id_pengaduan': complaintId,
          'id_petugas': currentUser.id,
          'status': status.displayName,
          'tanggapan': response,
        }),
      );

      if (apiResponse.statusCode == 200) {
        final result = json.decode(apiResponse.body);
        return result['status'] == 'success';
      }
      return false;
    } catch (e) {
      print('Error updating status: $e');
      return false;
    }
  }

  Future<int> getComplaintCountByStatus(ComplaintStatus status) async {
    final complaints = await getComplaintsByUser();
    return complaints.where((c) => c.status == status).length;
  }
}