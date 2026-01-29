import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:flutter_screenutil/flutter_screenutil.dart';
import 'src/presentation/pages/splash_screen.dart';
import 'src/presentation/pages/onboarding_page.dart';
import 'src/presentation/pages/login_page.dart';
import 'src/presentation/pages/register_page.dart';
import 'src/presentation/pages/home_page.dart';
import 'src/presentation/pages/transfer_page.dart';
import 'src/presentation/pages/review_page.dart';
import 'src/presentation/pages/kyc_page.dart';
import 'src/presentation/pages/transaction_history_page.dart';
import 'src/presentation/pages/recipients_page.dart';
import 'src/presentation/pages/success_page.dart';

void main() {
  runApp(const ProviderScope(child: NexusApp()));
}

class NexusApp extends StatelessWidget {
  const NexusApp({super.key});

  @override
  Widget build(BuildContext context) {
    return ScreenUtilInit(
      designSize: const Size(375, 812),
      minTextAdapt: true,
      splitScreenMode: true,
      builder: (context, child) {
        return MaterialApp(
          title: 'NEXUS',
          debugShowCheckedModeBanner: false,
          theme: ThemeData(
            primarySwatch: Colors.blue,
            useMaterial3: true,
            appBarTheme: const AppBarTheme(
              centerTitle: true,
              elevation: 0,
            ),
            colorScheme: ColorScheme.fromSeed(
              seedColor: const Color(0xFF1A237E),
              primary: const Color(0xFF1A237E),
              secondary: const Color(0xFFFFD700),
            ),
          ),
          initialRoute: '/',
          routes: {
            '/': (context) => const SplashScreen(),
            '/onboarding': (context) => const OnboardingPage(),
            '/login': (context) => const LoginPage(),
            '/register': (context) => const RegisterPage(),
            '/home': (context) => const HomePage(),
            '/transfer': (context) => const TransferPage(),
            '/kyc': (context) => const KycPage(),
            '/history': (context) => const TransactionHistoryPage(),
            '/recipients': (context) => const RecipientsPage(),
            '/success': (context) => const SuccessPage(),
          },
        );
      },
    );
  }
}
