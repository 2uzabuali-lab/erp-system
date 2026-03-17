import 'package:flutter_test/flutter_test.dart';

import 'package:erp_frontend/main.dart';

void main() {
  testWidgets('App builds without error', (WidgetTester tester) async {
    await tester.pumpWidget(const ERPApp());
    expect(find.text('ERP System'), findsAny);
  });
}
