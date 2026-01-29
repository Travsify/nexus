import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:flutter_screenutil/flutter_screenutil.dart';

class RecipientsPage extends ConsumerWidget {
  const RecipientsPage({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    // Mock recipients
    final recipients = [
      {'name': 'John Doe', 'bank': 'GTBank - ****1234', 'country': 'NG'},
      {'name': 'Jane Smith', 'bank': 'Access Bank - ****5678', 'country': 'NG'},
      {'name': 'Acme Corp', 'bank': 'Zenith Bank - ****9012', 'country': 'NG'},
    ];

    return Scaffold(
      appBar: AppBar(
        title: const Text('Recipients'),
        actions: [
          IconButton(
            icon: const Icon(Icons.add),
            onPressed: () {
              // Navigate to add recipient
            },
          ),
        ],
      ),
      body: recipients.isEmpty
          ? Center(
              child: Column(
                mainAxisAlignment: MainAxisAlignment.center,
                children: [
                  Icon(Icons.people_outline, size: 64.sp, color: Colors.grey),
                  SizedBox(height: 16.h),
                  Text('No recipients yet', style: TextStyle(fontSize: 16.sp, color: Colors.grey)),
                  SizedBox(height: 16.h),
                  ElevatedButton.icon(
                    onPressed: () {},
                    icon: const Icon(Icons.add),
                    label: const Text('Add Recipient'),
                  ),
                ],
              ),
            )
          : ListView.builder(
              padding: EdgeInsets.all(16.w),
              itemCount: recipients.length,
              itemBuilder: (context, index) {
                final r = recipients[index];
                return Card(
                  margin: EdgeInsets.only(bottom: 12.h),
                  child: ListTile(
                    leading: CircleAvatar(
                      backgroundColor: Colors.blue.shade50,
                      child: Text(r['name']![0], style: TextStyle(color: Colors.blue)),
                    ),
                    title: Text(r['name']!),
                    subtitle: Text(r['bank']!),
                    trailing: const Icon(Icons.chevron_right),
                    onTap: () {
                      // Select recipient and return
                      Navigator.pop(context, r);
                    },
                  ),
                );
              },
            ),
    );
  }
}
