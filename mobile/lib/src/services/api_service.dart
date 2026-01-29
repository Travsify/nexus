import 'package:dio/dio.dart';
import 'package:retrofit/retrofit.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';

part 'api_service.g.dart';

@RestApi(baseUrl: "https://nexus-api.onrender.com/api/v1") // Placeholder URL, should be env var
abstract class ApiService {
  factory ApiService(Dio dio, {String baseUrl}) = _ApiService;

  // Auth
  @POST("/auth/register")
  Future<dynamic> register(@Body() Map<String, dynamic> body);

  @POST("/auth/login")
  Future<dynamic> login(@Body() Map<String, dynamic> body);

  @POST("/auth/logout")
  Future<void> logout();

  // KYC
  @GET("/kyc/status")
  Future<dynamic> getKycStatus();

  @POST("/kyc/submit")
  Future<dynamic> submitKyc(@Body() Map<String, dynamic> body);
}

final dioProvider = Provider<Dio>((ref) {
  final dio = Dio();
  // Add interceptors here (Auth, Logging)
  dio.options.headers['Accept'] = 'application/json';
  dio.options.headers['Content-Type'] = 'application/json';
  return dio;
});

final apiServiceProvider = Provider<ApiService>((ref) {
  final dio = ref.watch(dioProvider);
  return ApiService(dio);
});
