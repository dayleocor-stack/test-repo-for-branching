import 'package:shared_preferences/shared_preferences.dart';

class StorageService {
  late SharedPreferences _prefs;

  Future<void> init() async {
    _prefs = await SharedPreferences.getInstance();
  }

  // Auth
  Future<void> saveToken(String token) async {
    await _prefs.setString('auth_token', token);
  }

  String? getToken() {
    return _prefs.getString('auth_token');
  }

  Future<void> clearToken() async {
    await _prefs.remove('auth_token');
  }

  // User data
  Future<void> saveUserData(Map<String, dynamic> userData) async {
    await _prefs.setString('user_data', userData.toString());
  }

  Map<String, dynamic>? getUserData() {
    final data = _prefs.getString('user_data');
    return data != null ? {} : null; // Parse JSON if needed
  }

  // Session
  Future<void> saveSession(String key, String value) async {
    await _prefs.setString(key, value);
  }

  String? getSession(String key) {
    return _prefs.getString(key);
  }

  Future<void> clearSession(String key) async {
    await _prefs.remove(key);
  }

  Future<void> clearAllSessions() async {
    await _prefs.clear();
  }
}
