import 'dart:convert';
import 'package:http/http.dart' as http;
import 'package:shared_preferences/shared_preferences.dart';
import '../models/user_model.dart';
import '../config.dart';

class AuthService {
  static const String _userKey = 'current_user';
  static const String _isLoggedInKey = 'is_logged_in';

  Future<Map<String, dynamic>> register({
    required String name,
    required String email,
    required String phone,
    required String password,
  }) async {
    // ... (Fungsi ini sudah benar)
  }

  Future<Map<String, dynamic>> login(String email, String password) async {
    // ... (Fungsi ini sudah benar)
  }
  
  // ... (Fungsi logout, isLoggedIn, getCurrentUser, _saveCurrentUser sudah benar)
}