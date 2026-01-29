class ClampingRecord {
  final int id;
  final int enforcerId;
  final String licensePlate;
  final String vehicleBrand;
  final String vehicleModel;
  final String vehicleColor;
  final String? description;
  final String status; // recorded, clamped, released, paid
  final String violationType; // no_parking, expired_meter, reserved_spot, handicap_violation, other
  final double latitude;
  final double longitude;
  final int? zoneId;
  final String? ticketNumber;
  final String? photo;
  final DateTime? clampedAt;
  final DateTime? releasedAt;
  final String? releaseReason;
  final int? releasedBy;
  final DateTime createdAt;
  final DateTime updatedAt;

  ClampingRecord({
    required this.id,
    required this.enforcerId,
    required this.licensePlate,
    required this.vehicleBrand,
    required this.vehicleModel,
    required this.vehicleColor,
    this.description,
    required this.status,
    required this.violationType,
    required this.latitude,
    required this.longitude,
    this.zoneId,
    this.ticketNumber,
    this.photo,
    this.clampedAt,
    this.releasedAt,
    this.releaseReason,
    this.releasedBy,
    required this.createdAt,
    required this.updatedAt,
  });

  factory ClampingRecord.fromJson(Map<String, dynamic> json) {
    return ClampingRecord(
      id: json['id'],
      enforcerId: json['enforcer_id'],
      licensePlate: json['license_plate'],
      vehicleBrand: json['vehicle_brand'],
      vehicleModel: json['vehicle_model'],
      vehicleColor: json['vehicle_color'],
      description: json['description'],
      status: json['status'],
      violationType: json['violation_type'],
      latitude: (json['latitude'] as num).toDouble(),
      longitude: (json['longitude'] as num).toDouble(),
      zoneId: json['zone_id'],
      ticketNumber: json['ticket_number'],
      photo: json['photo'],
      clampedAt: json['clamped_at'] != null ? DateTime.parse(json['clamped_at']) : null,
      releasedAt: json['released_at'] != null ? DateTime.parse(json['released_at']) : null,
      releaseReason: json['release_reason'],
      releasedBy: json['released_by'],
      createdAt: DateTime.parse(json['created_at']),
      updatedAt: DateTime.parse(json['updated_at']),
    );
  }

  Map<String, dynamic> toJson() => {
    'id': id,
    'enforcer_id': enforcerId,
    'license_plate': licensePlate,
    'vehicle_brand': vehicleBrand,
    'vehicle_model': vehicleModel,
    'vehicle_color': vehicleColor,
    'description': description,
    'status': status,
    'violation_type': violationType,
    'latitude': latitude,
    'longitude': longitude,
    'zone_id': zoneId,
    'ticket_number': ticketNumber,
    'photo': photo,
    'clamped_at': clampedAt?.toIso8601String(),
    'released_at': releasedAt?.toIso8601String(),
    'release_reason': releaseReason,
    'released_by': releasedBy,
    'created_at': createdAt.toIso8601String(),
    'updated_at': updatedAt.toIso8601String(),
  };
}
