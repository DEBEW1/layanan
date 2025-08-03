class UserModel {
  final String id;
  final String name;
  final String email;
  final String phone;
  final String role; // <-- TAMBAHKAN PROPERTI INI

  UserModel({
    required this.id,
    required this.name,
    required this.email,
    required this.phone,
    required this.role, // <-- TAMBAHKAN DI CONSTRUCTOR
  });

  Map<String, dynamic> toJson() {
    return {
      'id': id,
      'name': name,
      'email': email,
      'phone': phone,
      'role': role, // <-- TAMBAHKAN DI SINI
    };
  }

  factory UserModel.fromJson(Map<String, dynamic> json) {
    return UserModel(
      id: json['id'].toString(), // Pastikan ID selalu string
      name: json['name'] ?? '',
      email: json['email'] ?? '',
      phone: json['phone'] ?? '',
      role: json['role'] ?? 'warga', // <-- TAMBAHKAN DI SINI
    );
  }
}