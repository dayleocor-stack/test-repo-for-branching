import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import 'services/api_client.dart';
import 'services/storage_service.dart';
import 'services/auth_service.dart';
import 'services/clamping_service.dart';
import 'services/gps_service.dart';

void main() async {
  WidgetsFlutterBinding.ensureInitialized();

  // Initialize storage
  final storageService = StorageService();
  await storageService.init();

  // Initialize API client
  const baseUrl = 'http://localhost:8000/api'; // Change to your Laravel API URL
  final apiClient = ApiClient(baseUrl: baseUrl);

  // Load stored token if available
  final token = storageService.getToken();
  if (token != null) {
    apiClient.setToken(token);
  }

  runApp(
    VCMSApp(
      apiClient: apiClient,
      storageService: storageService,
    ),
  );
}

class VCMSApp extends StatelessWidget {
  final ApiClient apiClient;
  final StorageService storageService;

  const VCMSApp({
    required this.apiClient,
    required this.storageService,
    super.key,
  });

  @override
  Widget build(BuildContext context) {
    return MultiProvider(
      providers: [
        Provider<ApiClient>(create: (_) => apiClient),
        Provider<StorageService>(create: (_) => storageService),
        Provider<AuthService>(
          create: (context) => AuthService(
            apiClient: context.read<ApiClient>(),
          ),
        ),
        Provider<ClampingService>(
          create: (context) => ClampingService(
            apiClient: context.read<ApiClient>(),
          ),
        ),
        Provider<GpsService>(
          create: (context) => GpsService(
            apiClient: context.read<ApiClient>(),
          ),
        ),
      ],
      child: MaterialApp(
        title: 'VCMS - Vehicle Clamping Management',
        debugShowCheckedModeBanner: false,
        theme: ThemeData(
          colorScheme: ColorScheme.fromSeed(
            seedColor: const Color(0xFF1F5F7F),
            brightness: Brightness.light,
          ),
          useMaterial3: true,
          appBarTheme: const AppBarTheme(
            elevation: 2,
            centerTitle: true,
          ),
        ),
        home: const HomeScreen(),
      ),
    );
  }
}

class HomeScreen extends StatefulWidget {
  const HomeScreen({super.key});

  @override
  State<HomeScreen> createState() => _HomeScreenState();
}

class _HomeScreenState extends State<HomeScreen> {
  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('VCMS Application'),
      ),
      body: Center(
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            const Text(
              'Vehicle Clamping Management System',
              style: TextStyle(fontSize: 24, fontWeight: FontWeight.bold),
            ),
            const SizedBox(height: 20),
            const Text(
              'Mobile Application',
              style: TextStyle(fontSize: 18, color: Colors.grey),
            ),
            const SizedBox(height: 40),
            ElevatedButton(
              onPressed: () {
                ScaffoldMessenger.of(context).showSnackBar(
                  const SnackBar(
                    content: Text('App initialized successfully!'),
                    duration: Duration(seconds: 2),
                  ),
                );
              },
              child: const Text('Get Started'),
            ),
          ],
        ),
      ),
    );
  }
}
