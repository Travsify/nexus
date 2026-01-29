import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:flutter_screenutil/flutter_screenutil.dart';

class ReviewPage extends ConsumerWidget {
  final double amount;
  final String currency;
  final String recipientName;

  const ReviewPage({
    super.key,
    required this.amount,
    required this.currency,
    required this.recipientName,
  });

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    // Mock calculations
    final rate = 1450.0;
    final fee = amount * 0.01;
    final total = amount + fee;
    final receiveAmount = amount * rate;

    return Scaffold(
      appBar: AppBar(title: const Text('Review Transfer')),
      body: Padding(
        padding: EdgeInsets.all(20.w),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            _buildRow('Recipient', recipientName),
            const Divider(),
            _buildRow('You Send', '$amount $currency'),
            _buildRow('Fee', '$fee $currency'),
            _buildRow('Total to Pay', '$total $currency', isBold: true),
            const Divider(),
            _buildRow('Exchange Rate', '1 $currency = $rate NGN'),
            _buildRow('Recipient Gets', '$receiveAmount NGN', isBold: true, color: Colors.green),
            
            const Spacer(),
            SizedBox(
              width: double.infinity,
              child: ElevatedButton(
                onPressed: () {
                  // Call API to create transaction
                },
                child: const Text('Confirm & Send'),
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildRow(String label, String value, {bool isBold = false, Color? color}) {
    return Padding(
      padding: EdgeInsets.symmetric(vertical: 8.h),
      child: Row(
        mainAxisAlignment: MainAxisAlignment.spaceBetween,
        children: [
          Text(label, style: TextStyle(fontSize: 14.sp, color: Colors.grey)),
          Text(
            value,
            style: TextStyle(
              fontSize: 16.sp,
              fontWeight: isBold ? FontWeight.bold : FontWeight.normal,
              color: color,
            ),
          ),
        ],
      ),
    );
  }
}
