import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:flutter_screenutil/flutter_screenutil.dart';

class TransactionHistoryPage extends ConsumerWidget {
  const TransactionHistoryPage({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    // Mock transactions
    final transactions = [
      {'recipient': 'John Doe', 'amount': '£100', 'status': 'completed', 'date': 'Jan 28, 2026'},
      {'recipient': 'Jane Smith', 'amount': '£250', 'status': 'processing', 'date': 'Jan 27, 2026'},
      {'recipient': 'Acme Corp', 'amount': '£500', 'status': 'pending', 'date': 'Jan 26, 2026'},
    ];

    return Scaffold(
      appBar: AppBar(title: const Text('Transaction History')),
      body: transactions.isEmpty
          ? Center(
              child: Column(
                mainAxisAlignment: MainAxisAlignment.center,
                children: [
                  Icon(Icons.receipt_long, size: 64.sp, color: Colors.grey),
                  SizedBox(height: 16.h),
                  Text('No transactions yet', style: TextStyle(fontSize: 16.sp, color: Colors.grey)),
                ],
              ),
            )
          : ListView.builder(
              padding: EdgeInsets.all(16.w),
              itemCount: transactions.length,
              itemBuilder: (context, index) {
                final tx = transactions[index];
                return _buildTransactionTile(tx);
              },
            ),
    );
  }

  Widget _buildTransactionTile(Map<String, String> tx) {
    Color statusColor;
    switch (tx['status']) {
      case 'completed':
        statusColor = Colors.green;
        break;
      case 'processing':
        statusColor = Colors.orange;
        break;
      default:
        statusColor = Colors.grey;
    }

    return Card(
      margin: EdgeInsets.only(bottom: 12.h),
      child: ListTile(
        leading: CircleAvatar(
          backgroundColor: Colors.blue.shade50,
          child: Icon(Icons.arrow_upward, color: Colors.blue),
        ),
        title: Text(tx['recipient']!),
        subtitle: Text(tx['date']!),
        trailing: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          crossAxisAlignment: CrossAxisAlignment.end,
          children: [
            Text(tx['amount']!, style: TextStyle(fontWeight: FontWeight.bold, fontSize: 16.sp)),
            Text(
              tx['status']!.toUpperCase(),
              style: TextStyle(color: statusColor, fontSize: 10.sp),
            ),
          ],
        ),
      ),
    );
  }
}
