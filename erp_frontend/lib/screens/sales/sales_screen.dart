import 'package:flutter/material.dart';
import '../../l10n/app_localizations.dart';
import '../../services/api_service.dart';
import '../../widgets/common_widgets.dart';
import '../../config/theme.dart';

class SalesScreen extends StatefulWidget {
  const SalesScreen({super.key});

  @override
  State<SalesScreen> createState() => _SalesScreenState();
}

class _SalesScreenState extends State<SalesScreen> with SingleTickerProviderStateMixin {
  late TabController _tabController;

  @override
  void initState() {
    super.initState();
    _tabController = TabController(length: 5, vsync: this);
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
          isScrollable: true,
          tabAlignment: TabAlignment.start,
          tabs: [
            Tab(text: loc.get('sales'), icon: const Icon(Icons.trending_up)),
            Tab(text: loc.get('purchases'), icon: const Icon(Icons.shopping_cart)),
            Tab(text: loc.get('products'), icon: const Icon(Icons.inventory_2)),
            Tab(text: loc.get('customers'), icon: const Icon(Icons.people)),
            Tab(text: loc.get('suppliers'), icon: const Icon(Icons.local_shipping)),
          ],
        ),
        Expanded(
          child: TabBarView(
            controller: _tabController,
            children: const [_SalesTab(), _PurchasesTab(), _ProductsTab(), _CustomersTab(), _SuppliersTab()],
          ),
        ),
      ],
    );
  }
}

class _SalesTab extends StatefulWidget {
  const _SalesTab();
  @override
  State<_SalesTab> createState() => _SalesTabState();
}

class _SalesTabState extends State<_SalesTab> with AutomaticKeepAliveClientMixin {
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
      final r = await ApiService.get('sales');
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
            title: s['invoice_number'] ?? '#${s['id']}',
            subtitle: '\$${s['total']} - ${s['customer']?['name'] ?? 'Walk-in'}',
            leading: CircleAvatar(
              backgroundColor: AppTheme.success.withValues(alpha: 0.2),
              child: const Icon(Icons.receipt, color: AppTheme.success),
            ),
            trailing: StatusBadge(status: s['payment_status'] ?? 'pending'),
          );
        },
      ),
    );
  }
}

class _PurchasesTab extends StatefulWidget {
  const _PurchasesTab();
  @override
  State<_PurchasesTab> createState() => _PurchasesTabState();
}

class _PurchasesTabState extends State<_PurchasesTab> with AutomaticKeepAliveClientMixin {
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
      final r = await ApiService.get('purchases');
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
          final p = _items[i];
          return DataListItem(
            title: p['reference_number'] ?? '#${p['id']}',
            subtitle: '\$${p['total']} - ${p['supplier']?['name'] ?? ''}',
            leading: CircleAvatar(
              backgroundColor: AppTheme.info.withValues(alpha: 0.2),
              child: const Icon(Icons.shopping_cart, color: AppTheme.info),
            ),
            trailing: StatusBadge(status: p['status'] ?? 'draft'),
          );
        },
      ),
    );
  }
}

class _ProductsTab extends StatefulWidget {
  const _ProductsTab();
  @override
  State<_ProductsTab> createState() => _ProductsTabState();
}

class _ProductsTabState extends State<_ProductsTab> with AutomaticKeepAliveClientMixin {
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
      final r = await ApiService.get('products');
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
          final p = _items[i];
          return DataListItem(
            title: p['name'] ?? '',
            subtitle: '\$${p['price']} - SKU: ${p['sku'] ?? 'N/A'}',
            leading: CircleAvatar(
              backgroundColor: AppTheme.warning.withValues(alpha: 0.2),
              child: const Icon(Icons.inventory_2, color: AppTheme.warning),
            ),
          );
        },
      ),
    );
  }
}

class _CustomersTab extends StatefulWidget {
  const _CustomersTab();
  @override
  State<_CustomersTab> createState() => _CustomersTabState();
}

class _CustomersTabState extends State<_CustomersTab> with AutomaticKeepAliveClientMixin {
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
      final r = await ApiService.get('customers');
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
          final c = _items[i];
          return DataListItem(
            title: c['name'] ?? '',
            subtitle: c['email'] ?? c['phone'] ?? '',
            leading: CircleAvatar(
              backgroundColor: Colors.purple.withValues(alpha: 0.2),
              child: const Icon(Icons.person, color: Colors.purple),
            ),
          );
        },
      ),
    );
  }
}

class _SuppliersTab extends StatefulWidget {
  const _SuppliersTab();
  @override
  State<_SuppliersTab> createState() => _SuppliersTabState();
}

class _SuppliersTabState extends State<_SuppliersTab> with AutomaticKeepAliveClientMixin {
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
      final r = await ApiService.get('suppliers');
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
            title: s['name'] ?? '',
            subtitle: s['email'] ?? s['phone'] ?? '',
            leading: CircleAvatar(
              backgroundColor: Colors.teal.withValues(alpha: 0.2),
              child: const Icon(Icons.local_shipping, color: Colors.teal),
            ),
          );
        },
      ),
    );
  }
}
