import 'package:flutter/material.dart';
import '../services/api_service.dart';

class AuthProvider extends ChangeNotifier {
  Map<String, dynamic>? _user;
  bool _isLoading = false;
  String? _error;

  Map<String, dynamic>? get user => _user;
  bool get isLoading => _isLoading;
  bool get isAuthenticated => _user != null;
  String? get error => _error;
  String get userName => _user?['name'] ?? '';
  String get userEmail => _user?['email'] ?? '';
  List<dynamic> get userRoles => _user?['roles'] ?? [];

  Future<void> init() async {
    await ApiService.init();
    if (ApiService.token != null) {
      await fetchUser();
    }
  }

  Future<bool> login(String email, String password) async {
    _isLoading = true;
    _error = null;
    notifyListeners();
    try {
      final response = await ApiService.post('auth/login', body: {
        'email': email,
        'password': password,
      });
      await ApiService.setToken(response['token']);
      _user = response['user'];
      _isLoading = false;
      notifyListeners();
      return true;
    } on ApiException catch (e) {
      _error = e.message;
      _isLoading = false;
      notifyListeners();
      return false;
    } catch (e) {
      _error = e.toString();
      _isLoading = false;
      notifyListeners();
      return false;
    }
  }

  Future<bool> register(String name, String email, String password) async {
    _isLoading = true;
    _error = null;
    notifyListeners();
    try {
      final response = await ApiService.post('auth/register', body: {
        'name': name,
        'email': email,
        'password': password,
        'password_confirmation': password,
      });
      await ApiService.setToken(response['token']);
      _user = response['user'];
      _isLoading = false;
      notifyListeners();
      return true;
    } on ApiException catch (e) {
      _error = e.message;
      _isLoading = false;
      notifyListeners();
      return false;
    } catch (e) {
      _error = e.toString();
      _isLoading = false;
      notifyListeners();
      return false;
    }
  }

  Future<void> fetchUser() async {
    try {
      final response = await ApiService.get('auth/me');
      _user = response;
      notifyListeners();
    } catch (e) {
      await logout();
    }
  }

  Future<void> logout() async {
    try {
      await ApiService.post('auth/logout');
    } catch (_) {}
    await ApiService.clearToken();
    _user = null;
    notifyListeners();
  }

  Future<void> updateProfile(Map<String, dynamic> data) async {
    final response = await ApiService.put('auth/profile', body: data);
    _user = response['user'] ?? response;
    notifyListeners();
  }
}
