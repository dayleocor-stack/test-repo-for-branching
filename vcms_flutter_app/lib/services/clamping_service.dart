import 'api_client.dart';
import '../models/clamping_record.dart';

class ClampingService {
  final ApiClient apiClient;

  ClampingService({required this.apiClient});

  Future<List<ClampingRecord>> getRecords({
    int page = 1,
    int perPage = 15,
    String? status,
    int? enforcerId,
    String? fromDate,
    String? toDate,
  }) async {
    try {
      final queryParams = <String, dynamic>{
        'page': page,
        'per_page': perPage,
      };

      if (status != null) queryParams['status'] = status;
      if (enforcerId != null) queryParams['enforcer_id'] = enforcerId;
      if (fromDate != null) queryParams['from_date'] = fromDate;
      if (toDate != null) queryParams['to_date'] = toDate;

      final response = await apiClient.get('/clampings', queryParameters: queryParams);
      final List<dynamic> data = response.data['data'] ?? [];
      return data.map((item) => ClampingRecord.fromJson(item)).toList();
    } catch (e) {
      return [];
    }
  }

  Future<Map<String, dynamic>> createRecord({
    required int enforcerId,
    required String licensePlate,
    required String vehicleBrand,
    required String vehicleModel,
    required String vehicleColor,
    required String violationType,
    required double latitude,
    required double longitude,
    int? zoneId,
    String? description,
  }) async {
    try {
      final response = await apiClient.post(
        '/clampings',
        data: {
          'enforcer_id': enforcerId,
          'license_plate': licensePlate,
          'vehicle_brand': vehicleBrand,
          'vehicle_model': vehicleModel,
          'vehicle_color': vehicleColor,
          'violation_type': violationType,
          'latitude': latitude,
          'longitude': longitude,
          'zone_id': zoneId,
          'description': description,
        },
      );

      return {
        'success': true,
        'data': ClampingRecord.fromJson(response.data['data']),
      };
    } catch (e) {
      return {
        'success': false,
        'message': e.toString(),
      };
    }
  }

  Future<ClampingRecord?> getRecord(int id) async {
    try {
      final response = await apiClient.get('/clampings/$id');
      return ClampingRecord.fromJson(response.data['data']);
    } catch (e) {
      return null;
    }
  }

  Future<bool> releaseVehicle({
    required int recordId,
    required String releaseReason,
  }) async {
    try {
      await apiClient.post(
        '/clampings/$recordId/release',
        data: {
          'release_reason': releaseReason,
        },
      );
      return true;
    } catch (e) {
      return false;
    }
  }
}
