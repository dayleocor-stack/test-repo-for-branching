import 'api_client.dart';
import '../models/user.dart';

class AuthService {
  final ApiClient apiClient;

  AuthService({required this.apiClient});

  Future<Map<String, dynamic>> register({
    required String name,
    required String email,
    required String password,
    required String passwordConfirmation,
    String? phone,
    String? address,
  }) async {
    try {
      final response = await apiClient.post(
        '/auth/register',
        data: {
          'name': name,
          'email': email,
          'password': password,
          'password_confirmation': passwordConfirmation,
          'phone': phone,
          'address': address,
        },
      );

      return {
        'success': true,
        'message': response.data['message'],
        'user': response.data['user'],
      };
    } catch (e) {
      return {
        'success': false,
        'message': e.toString(),
      };
    }
  }

  Future<Map<String, dynamic>> login({
    required String email,
    required String password,
  }) async {
    try {
      final response = await apiClient.post(
        '/auth/login',
        data: {
          'email': email,
          'password': password,
        },
      );

      final token = response.data['token'];
      apiClient.setToken(token);

      return {
        'success': true,
        'token': token,
        'user': User.fromJson(response.data['user']),
      };
    } catch (e) {
      return {
        'success': false,
        'message': e.toString(),
      };
    }
  }

  Future<void> logout() async {
    try {
      await apiClient.post('/auth/logout', data: {});
      apiClient.clearToken();
    } catch (e) {
      rethrow;
    }
  }

  Future<User?> getProfile() async {
    try {
      final response = await apiClient.get('/auth/profile');
      return User.fromJson(response.data['user']);
    } catch (e) {
      return null;
    }
  }

  Future<bool> updateProfile({
    String? name,
    String? phone,
    String? address,
  }) async {
    try {
      final data = <String, dynamic>{};
      if (name != null) data['name'] = name;
      if (phone != null) data['phone'] = phone;
      if (address != null) data['address'] = address;

      await apiClient.put('/auth/profile', data: data);
      return true;
    } catch (e) {
      return false;
    }
  }
}
