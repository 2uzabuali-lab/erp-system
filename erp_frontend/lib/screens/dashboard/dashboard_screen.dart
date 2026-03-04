import 'package:flutter/material.dart';
import '../../config/theme.dart';
import '../../l10n/app_localizations.dart';
import '../../services/api_service.dart';
import '../../widgets/common_widgets.dart';

class DashboardScreen extends StatefulWidget {
  const DashboardScreen({super.key});

  @override
  State<DashboardScreen> createState() => _DashboardScreenState();
}

class _DashboardScreenState extends State<DashboardScreen> {
  Map<String, dynamic>? _data;
  bool _loading = true;

  @override
  void initState() {
    super.initState();
    _loadData();
  }

  Future<void> _loadData() async {
    setState(() => _loading = true);
    try {
      _data = await ApiService.get('dashboard');
    } catch (_) {}
    if (mounted) setState(() => _loading = false);
  }

  @override
  Widget build(BuildContext context) {
    final loc = AppLocalizations.of(context);

    if (_loading) return const LoadingWidget();

    return RefreshIndicator(
      onRefresh: _loadData,
      child: SingleChildScrollView(
        physics: const AlwaysScrollableScrollPhysics(),
        padding: const EdgeInsets.all(16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            // Welcome Header
            Container(
              width: double.infinity,
              padding: const EdgeInsets.all(24),
              decoration: BoxDecoration(
                gradient: AppTheme.primaryGradient,
                borderRadius: BorderRadius.circular(20),
                boxShadow: [
                  BoxShadow(color: AppTheme.primaryNavy.withValues(alpha: 0.3), blurRadius: 12, offset: const Offset(0, 6)),
                ],
              ),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(loc.get('dashboard'),
                      style: const TextStyle(color: Colors.white, fontSize: 28, fontWeight: FontWeight.bold)),
                  const SizedBox(height: 8),
                  Text(loc.get('app_name'),
                      style: TextStyle(color: Colors.white.withValues(alpha: 0.8), fontSize: 16)),
                ],
              ),
            ),
            const SizedBox(height: 20),

            // Stats Grid
            LayoutBuilder(
              builder: (context, constraints) {
                int crossCount = constraints.maxWidth > 800 ? 4 : (constraints.maxWidth > 500 ? 3 : 2);
                return GridView.count(
                  crossAxisCount: crossCount,
                  shrinkWrap: true,
                  physics: const NeverScrollableScrollPhysics(),
                  mainAxisSpacing: 12,
                  crossAxisSpacing: 12,
                  childAspectRatio: 1.3,
                  children: [
                    StatCard(
                      title: loc.get('total_sales'),
                      value: '\$${_fmt(_data?['total_sales'])}',
                      icon: Icons.trending_up,
                      color: AppTheme.success,
                    ),
                    StatCard(
                      title: loc.get('total_purchases'),
                      value: '\$${_fmt(_data?['total_purchases'])}',
                      icon: Icons.shopping_cart,
                      color: AppTheme.info,
                    ),
                    StatCard(
                      title: loc.get('total_customers'),
                      value: '${_data?['total_customers'] ?? 0}',
                      icon: Icons.people,
                      color: AppTheme.accentBlue,
                    ),
                    StatCard(
                      title: loc.get('total_products'),
                      value: '${_data?['total_products'] ?? 0}',
                      icon: Icons.inventory_2,
                      color: AppTheme.warning,
                    ),
                    StatCard(
                      title: loc.get('total_employees'),
                      value: '${_data?['total_employees'] ?? 0}',
                      icon: Icons.badge,
                      color: AppTheme.primaryBlue,
                    ),
                    StatCard(
                      title: loc.get('low_stock'),
                      value: '${_data?['low_stock_count'] ?? 0}',
                      icon: Icons.warning_amber,
                      color: AppTheme.error,
                    ),
                    StatCard(
                      title: loc.get('pending_deals'),
                      value: '${_data?['pending_deals'] ?? 0}',
                      icon: Icons.handshake,
                      color: Colors.purple,
                    ),
                    StatCard(
                      title: loc.get('businesses'),
                      value: '${_data?['businesses_count'] ?? 0}',
                      icon: Icons.business,
                      color: Colors.teal,
                    ),
                  ],
                );
              },
            ),
            const SizedBox(height: 20),

            // Recent Sales
            SectionHeader(title: loc.get('recent_sales')),
            if (_data?['recent_sales'] != null)
              ...(_data!['recent_sales'] as List).map((sale) => DataListItem(
                    title: sale['invoice_number'] ?? '#',
                    subtitle: '\$${sale['total']} - ${sale['customer']?['name'] ?? 'N/A'}',
                    leading: CircleAvatar(
                      backgroundColor: AppTheme.success.withValues(alpha: 0.2),
                      child: const Icon(Icons.receipt, color: AppTheme.success),
                    ),
                    trailing: StatusBadge(status: sale['status'] ?? 'pending'),
                  )),
            if (_data?['recent_sales'] == null || (_data!['recent_sales'] as List).isEmpty)
              Padding(
                padding: const EdgeInsets.all(32),
                child: EmptyState(message: loc.get('no_data')),
              ),
          ],
        ),
      ),
    );
  }

  String _fmt(dynamic value) {
    if (value == null) return '0';
    final num n = value is num ? value : num.tryParse(value.toString()) ?? 0;
    if (n >= 1000000) return '${(n / 1000000).toStringAsFixed(1)}M';
    if (n >= 1000) return '${(n / 1000).toStringAsFixed(1)}K';
    return n.toStringAsFixed(n.truncateToDouble() == n ? 0 : 2);
  }
}
