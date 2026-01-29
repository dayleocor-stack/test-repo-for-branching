import 'api_client.dart';
import '../models/gps_track.dart';

class GpsService {
  final ApiClient apiClient;

  GpsService({required this.apiClient});

  Future<bool> trackLocation({
    required double latitude,
    required double longitude,
    double? accuracy,
    String? deviceId,
  }) async {
    try {
      await apiClient.post(
        '/gps/track',
        data: {
          'latitude': latitude,
          'longitude': longitude,
          'accuracy': accuracy,
          'device_id': deviceId,
        },
      );
      return true;
    } catch (e) {
      return false;
    }
  }

  Future<List<GpsTrack>> getHistory({
    int enforcerId = 0,
    int page = 1,
    int perPage = 100,
    String? fromDate,
    String? toDate,
  }) async {
    try {
      final queryParams = <String, dynamic>{
        'page': page,
        'per_page': perPage,
      };

      if (enforcerId > 0) queryParams['enforcer_id'] = enforcerId;
      if (fromDate != null) queryParams['from_date'] = fromDate;
      if (toDate != null) queryParams['to_date'] = toDate;

      final response = await apiClient.get('/gps/history', queryParameters: queryParams);
      final List<dynamic> data = response.data['data'] ?? [];
      return data.map((item) => GpsTrack.fromJson(item)).toList();
    } catch (e) {
      return [];
    }
  }

  Future<GpsTrack?> getLatestLocation({int? enforcerId}) async {
    try {
      final queryParams = <String, dynamic>{};
      if (enforcerId != null) queryParams['enforcer_id'] = enforcerId;

      final response = await apiClient.get('/gps/latest', queryParameters: queryParams);
      return GpsTrack.fromJson(response.data['data']);
    } catch (e) {
      return null;
    }
  }

  Future<Map<String, dynamic>?> getTeamLocations() async {
    try {
      final response = await apiClient.get('/gps/team-locations');
      return response.data;
    } catch (e) {
      return null;
    }
  }
}
