import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:flutter_screenutil/flutter_screenutil.dart';

class TransferPage extends ConsumerStatefulWidget {
  const TransferPage({super.key});

  @override
  ConsumerState<TransferPage> createState() => _TransferPageState();
}

class _TransferPageState extends ConsumerState<TransferPage> {
  final _amountController = TextEditingController();
  String _selectedCurrency = 'GBP';

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Send Money')),
      body: Padding(
        padding: EdgeInsets.all(20.w),
        child: Column(
          children: [
            // Amount Input
            TextField(
              controller: _amountController,
              keyboardType: TextInputType.numberWithOptions(decimal: true),
              decoration: InputDecoration(
                labelText: 'Amount',
                suffixText: _selectedCurrency,
                border: OutlineInputBorder(),
              ),
            ),
            SizedBox(height: 20.h),
            
            // Recipient Selection (Mock)
            ListTile(
              title: const Text('Select Recipient'),
              subtitle: const Text('Choose who to send money to'),
              trailing: const Icon(Icons.chevron_right),
              onTap: () {
                // Navigate to recipient list
              },
            ),
            
            const Spacer(),
            
            SizedBox(
              width: double.infinity,
              child: ElevatedButton(
                onPressed: () {
                  // Navigate to Review Page with args
                },
                child: const Text('Continue'),
              ),
            ),
          ],
        ),
      ),
    );
  }
}
