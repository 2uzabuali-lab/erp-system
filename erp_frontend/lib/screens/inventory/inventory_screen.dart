import 'package:flutter/material.dart';
import '../../l10n/app_localizations.dart';
import '../../services/api_service.dart';
import '../../widgets/common_widgets.dart';
import '../../config/theme.dart';

class InventoryScreen extends StatefulWidget {
  const InventoryScreen({super.key});

  @override
  State<InventoryScreen> createState() => _InventoryScreenState();
}

class _InventoryScreenState extends State<InventoryScreen> with SingleTickerProviderStateMixin {
  late TabController _tabController;

  @override
  void initState() {
    super.initState();
    _tabController = TabController(length: 3, vsync: this);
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
            Tab(text: loc.get('stock'), icon: const Icon(Icons.inventory)),
            Tab(text: loc.get('warehouses'), icon: const Icon(Icons.warehouse)),
            Tab(text: loc.get('movements'), icon: const Icon(Icons.swap_horiz)),
          ],
        ),
        Expanded(
          child: TabBarView(
            controller: _tabController,
            children: const [_StockTab(), _WarehousesTab(), _MovementsTab()],
          ),
        ),
      ],
    );
  }
}

class _StockTab extends StatefulWidget {
  const _StockTab();
  @override
  State<_StockTab> createState() => _StockTabState();
}

class _StockTabState extends State<_StockTab> with AutomaticKeepAliveClientMixin {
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
      final r = await ApiService.get('inventory');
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
          final inv = _items[i];
          final qty = inv['quantity'] ?? 0;
          final minQty = inv['min_quantity'] ?? 0;
          final isLow = minQty > 0 && qty <= minQty;
          return DataListItem(
            title: inv['product']?['name'] ?? 'Product #${inv['product_id']}',
            subtitle: '${inv['warehouse']?['name'] ?? ''} | Qty: $qty',
            leading: CircleAvatar(
              backgroundColor: (isLow ? AppTheme.error : AppTheme.success).withValues(alpha: 0.2),
              child: Icon(Icons.inventory, color: isLow ? AppTheme.error : AppTheme.success),
            ),
            trailing: isLow ? const StatusBadge(status: 'Low') : null,
          );
        },
      ),
    );
  }
}

class _WarehousesTab extends StatefulWidget {
  const _WarehousesTab();
  @override
  State<_WarehousesTab> createState() => _WarehousesTabState();
}

class _WarehousesTabState extends State<_WarehousesTab> with AutomaticKeepAliveClientMixin {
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
      final r = await ApiService.get('warehouses');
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
          final w = _items[i];
          return DataListItem(
            title: w['name'] ?? '',
            subtitle: w['address'] ?? '',
            leading: CircleAvatar(
              backgroundColor: AppTheme.primaryBlue.withValues(alpha: 0.2),
              child: const Icon(Icons.warehouse, color: AppTheme.primaryBlue),
            ),
            trailing: Text('${w['inventories_count'] ?? 0} items'),
          );
        },
      ),
    );
  }
}

class _MovementsTab extends StatefulWidget {
  const _MovementsTab();
  @override
  State<_MovementsTab> createState() => _MovementsTabState();
}

class _MovementsTabState extends State<_MovementsTab> with AutomaticKeepAliveClientMixin {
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
      final r = await ApiService.get('inventory/movements');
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
          final m = _items[i];
          final type = m['type'] ?? 'in';
          final color = type == 'in' ? AppTheme.success : type == 'out' ? AppTheme.error : AppTheme.warning;
          return DataListItem(
            title: m['product']?['name'] ?? 'Product',
            subtitle: '${m['warehouse']?['name'] ?? ''} | Qty: ${m['quantity']}',
            leading: CircleAvatar(
              backgroundColor: color.withValues(alpha: 0.2),
              child: Icon(
                type == 'in' ? Icons.arrow_downward : type == 'out' ? Icons.arrow_upward : Icons.sync,
                color: color,
              ),
            ),
            trailing: StatusBadge(status: type),
          );
        },
      ),
    );
  }
}
