class User {
  final int id;
  final String name;
  final String email;
  final String role; // admin, front_desk, enforcer
  final String status; // pending, approved, rejected, inactive
  final String? phone;
  final String? address;
  final String? licenseNumber;
  final DateTime? licenseExpiry;
  final String? profileImage;
  final bool isActive;
  final DateTime createdAt;
  final DateTime updatedAt;

  User({
    required this.id,
    required this.name,
    required this.email,
    required this.role,
    required this.status,
    this.phone,
    this.address,
    this.licenseNumber,
    this.licenseExpiry,
    this.profileImage,
    required this.isActive,
    required this.createdAt,
    required this.updatedAt,
  });

  factory User.fromJson(Map<String, dynamic> json) {
    return User(
      id: json['id'],
      name: json['name'],
      email: json['email'],
      role: json['role'],
      status: json['status'],
      phone: json['phone'],
      address: json['address'],
      licenseNumber: json['license_number'],
      licenseExpiry: json['license_expiry'] != null 
        ? DateTime.parse(json['license_expiry'])
        : null,
      profileImage: json['profile_image'],
      isActive: json['is_active'] ?? true,
      createdAt: DateTime.parse(json['created_at']),
      updatedAt: DateTime.parse(json['updated_at']),
    );
  }

  Map<String, dynamic> toJson() => {
    'id': id,
    'name': name,
    'email': email,
    'role': role,
    'status': status,
    'phone': phone,
    'address': address,
    'license_number': licenseNumber,
    'license_expiry': licenseExpiry?.toIso8601String(),
    'profile_image': profileImage,
    'is_active': isActive,
    'created_at': createdAt.toIso8601String(),
    'updated_at': updatedAt.toIso8601String(),
  };
}
