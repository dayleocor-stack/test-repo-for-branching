class GpsTrack {
  final int id;
  final int enforcerId;
  final double latitude;
  final double longitude;
  final double? accuracy;
  final String? deviceId;
  final Map<String, dynamic>? metadata;
  final DateTime trackedAt;
  final DateTime createdAt;
  final DateTime updatedAt;

  GpsTrack({
    required this.id,
    required this.enforcerId,
    required this.latitude,
    required this.longitude,
    this.accuracy,
    this.deviceId,
    this.metadata,
    required this.trackedAt,
    required this.createdAt,
    required this.updatedAt,
  });

  factory GpsTrack.fromJson(Map<String, dynamic> json) {
    return GpsTrack(
      id: json['id'],
      enforcerId: json['enforcer_id'],
      latitude: (json['latitude'] as num).toDouble(),
      longitude: (json['longitude'] as num).toDouble(),
      accuracy: json['accuracy'] != null ? (json['accuracy'] as num).toDouble() : null,
      deviceId: json['device_id'],
      metadata: json['metadata'],
      trackedAt: DateTime.parse(json['tracked_at']),
      createdAt: DateTime.parse(json['created_at']),
      updatedAt: DateTime.parse(json['updated_at']),
    );
  }

  Map<String, dynamic> toJson() => {
    'id': id,
    'enforcer_id': enforcerId,
    'latitude': latitude,
    'longitude': longitude,
    'accuracy': accuracy,
    'device_id': deviceId,
    'metadata': metadata,
    'tracked_at': trackedAt.toIso8601String(),
    'created_at': createdAt.toIso8601String(),
    'updated_at': updatedAt.toIso8601String(),
  };
}
