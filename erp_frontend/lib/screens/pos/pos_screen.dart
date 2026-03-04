import 'package:flutter/material.dart';
import '../../l10n/app_localizations.dart';
import '../../services/api_service.dart';
import '../../widgets/common_widgets.dart';
import '../../config/theme.dart';

class PosScreen extends StatefulWidget {
  const PosScreen({super.key});

  @override
  State<PosScreen> createState() => _PosScreenState();
}

class _PosScreenState extends State<PosScreen> with SingleTickerProviderStateMixin {
  late TabController _tabController;

  @override
  void initState() {
    super.initState();
    _tabController = TabController(length: 2, vsync: this);
  }

  @override
  void dispose() {
    _tabController.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    final loc = AppLocalizations.of(context);
    return Column(
      children: [
        TabBar(
          controller: _tabController,
          tabs: [
            Tab(text: loc.get('sessions'), icon: const Icon(Icons.point_of_sale)),
            Tab(text: loc.get('transactions'), icon: const Icon(Icons.receipt)),
          ],
        ),
        Expanded(
          child: TabBarView(
            controller: _tabController,
            children: const [_SessionsTab(), _TransactionsTab()],
          ),
        ),
      ],
    );
  }
}

class _SessionsTab extends StatefulWidget {
  const _SessionsTab();
  @override
  State<_SessionsTab> createState() => _SessionsTabState();
}

class _SessionsTabState extends State<_SessionsTab> with AutomaticKeepAliveClientMixin {
  List<dynamic> _items = [];
  bool _loading = true;
  @override
  bool get wantKeepAlive => true;

  @override
  void initState() {
    super.initState();
    _load();
  }

  Future<void> _load() async {
    setState(() => _loading = true);
    try {
      final r = await ApiService.get('pos/sessions');
      _items = r['data'] ?? [];
    } catch (_) {
      _items = [];
    }
    if (mounted) setState(() => _loading = false);
  }

  @override
  Widget build(BuildContext context) {
    super.build(context);
    final loc = AppLocalizations.of(context);
    if (_loading) return const LoadingWidget();
    if (_items.isEmpty) return EmptyState(message: loc.get('no_data'));

    return RefreshIndicator(
      onRefresh: _load,
      child: ListView.builder(
        padding: const EdgeInsets.all(8),
        itemCount: _items.length,
        itemBuilder: (context, i) {
          final s = _items[i];
          return DataListItem(
            title: 'Session #${s['id']} - ${s['user']?['name'] ?? ''}',
            subtitle: 'Open: \$${s['opening_balance'] ?? 0} | Sales: \$${s['total_sales'] ?? 0}',
            leading: CircleAvatar(
              backgroundColor: AppTheme.accentBlue.withValues(alpha: 0.2),
              child: const Icon(Icons.point_of_sale, color: AppTheme.accentBlue),
            ),
            trailing: StatusBadge(status: s['status'] ?? 'open'),
          );
        },
      ),
    );
  }
}

class _TransactionsTab extends StatefulWidget {
  const _TransactionsTab();
  @override
  State<_TransactionsTab> createState() => _TransactionsTabState();
}

class _TransactionsTabState extends State<_TransactionsTab> with AutomaticKeepAliveClientMixin {
  List<dynamic> _items = [];
  bool _loading = true;
  @override
  bool get wantKeepAlive => true;

  @override
  void initState() {
    super.initState();
    _load();
  }

  Future<void> _load() async {
    setState(() => _loading = true);
    try {
      final r = await ApiService.get('pos/transactions');
      _items = r['data'] ?? [];
    } catch (_) {
      _items = [];
    }
    if (mounted) setState(() => _loading = false);
  }

  @override
  Widget build(BuildContext context) {
    super.build(context);
    final loc = AppLocalizations.of(context);
    if (_loading) return const LoadingWidget();
    if (_items.isEmpty) return EmptyState(message: loc.get('no_data'));

    return RefreshIndicator(
      onRefresh: _load,
      child: ListView.builder(
        padding: const EdgeInsets.all(8),
        itemCount: _items.length,
        itemBuilder: (context, i) {
          final t = _items[i];
          return DataListItem(
            title: 'TX #${t['id']}',
            subtitle: '\$${t['total']} - ${t['payment_method'] ?? 'cash'}',
            leading: CircleAvatar(
              backgroundColor: AppTheme.success.withValues(alpha: 0.2),
              child: const Icon(Icons.receipt, color: AppTheme.success),
            ),
          );
        },
      ),
    );
  }
}
