import 'package:flutter/material.dart';
import '../../l10n/app_localizations.dart';
import '../../services/api_service.dart';
import '../../widgets/common_widgets.dart';
import '../../config/theme.dart';

class RestaurantScreen extends StatefulWidget {
  const RestaurantScreen({super.key});

  @override
  State<RestaurantScreen> createState() => _RestaurantScreenState();
}

class _RestaurantScreenState extends State<RestaurantScreen> with SingleTickerProviderStateMixin {
  late TabController _tabController;

  @override
  void initState() {
    super.initState();
    _tabController = TabController(length: 4, vsync: this);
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
            Tab(text: loc.get('menu'), icon: const Icon(Icons.restaurant_menu)),
            Tab(text: loc.get('orders'), icon: const Icon(Icons.receipt_long)),
            Tab(text: loc.get('tables'), icon: const Icon(Icons.table_bar)),
            Tab(text: loc.get('reservations'), icon: const Icon(Icons.book_online)),
          ],
        ),
        Expanded(
          child: TabBarView(
            controller: _tabController,
            children: const [
              _MenuTab(),
              _OrdersTab(),
              _TablesTab(),
              _ReservationsTab(),
            ],
          ),
        ),
      ],
    );
  }
}

class _MenuTab extends StatefulWidget {
  const _MenuTab();
  @override
  State<_MenuTab> createState() => _MenuTabState();
}

class _MenuTabState extends State<_MenuTab> with AutomaticKeepAliveClientMixin {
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
      final response = await ApiService.get('menu-items');
      _items = response['data'] ?? [];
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
          final item = _items[i];
          return DataListItem(
            title: item['name'] ?? '',
            subtitle: '\$${item['price']} - ${item['category']?['name'] ?? ''}',
            leading: CircleAvatar(
              backgroundColor: AppTheme.warning.withValues(alpha: 0.2),
              child: const Icon(Icons.fastfood, color: AppTheme.warning),
            ),
            trailing: StatusBadge(status: item['is_available'] == true ? 'active' : 'inactive'),
          );
        },
      ),
    );
  }
}

class _OrdersTab extends StatefulWidget {
  const _OrdersTab();
  @override
  State<_OrdersTab> createState() => _OrdersTabState();
}

class _OrdersTabState extends State<_OrdersTab> with AutomaticKeepAliveClientMixin {
  List<dynamic> _orders = [];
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
      final response = await ApiService.get('restaurant-orders');
      _orders = response['data'] ?? [];
    } catch (_) {
      _orders = [];
    }
    if (mounted) setState(() => _loading = false);
  }

  @override
  Widget build(BuildContext context) {
    super.build(context);
    final loc = AppLocalizations.of(context);
    if (_loading) return const LoadingWidget();
    if (_orders.isEmpty) return EmptyState(message: loc.get('no_data'));

    return RefreshIndicator(
      onRefresh: _load,
      child: ListView.builder(
        padding: const EdgeInsets.all(8),
        itemCount: _orders.length,
        itemBuilder: (context, i) {
          final order = _orders[i];
          return DataListItem(
            title: 'Order #${order['id']} - ${order['order_type'] ?? 'dine_in'}',
            subtitle: '\$${order['total']} - ${order['customer_name'] ?? 'Walk-in'}',
            leading: CircleAvatar(
              backgroundColor: AppTheme.accentBlue.withValues(alpha: 0.2),
              child: const Icon(Icons.receipt, color: AppTheme.accentBlue),
            ),
            trailing: StatusBadge(status: order['status'] ?? 'pending'),
          );
        },
      ),
    );
  }
}

class _TablesTab extends StatefulWidget {
  const _TablesTab();
  @override
  State<_TablesTab> createState() => _TablesTabState();
}

class _TablesTabState extends State<_TablesTab> with AutomaticKeepAliveClientMixin {
  List<dynamic> _tables = [];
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
      final response = await ApiService.get('tables');
      _tables = response['data'] ?? [];
    } catch (_) {
      _tables = [];
    }
    if (mounted) setState(() => _loading = false);
  }

  @override
  Widget build(BuildContext context) {
    super.build(context);
    final loc = AppLocalizations.of(context);
    if (_loading) return const LoadingWidget();
    if (_tables.isEmpty) return EmptyState(message: loc.get('no_data'));

    return RefreshIndicator(
      onRefresh: _load,
      child: GridView.builder(
        padding: const EdgeInsets.all(16),
        gridDelegate: const SliverGridDelegateWithMaxCrossAxisExtent(
          maxCrossAxisExtent: 200, mainAxisSpacing: 12, crossAxisSpacing: 12,
        ),
        itemCount: _tables.length,
        itemBuilder: (context, i) {
          final table = _tables[i];
          final status = table['status'] ?? 'available';
          final color = status == 'available' ? AppTheme.success : status == 'occupied' ? AppTheme.error : AppTheme.warning;
          return Card(
            child: InkWell(
              borderRadius: BorderRadius.circular(16),
              onTap: () {},
              child: Container(
                padding: const EdgeInsets.all(16),
                child: Column(
                  mainAxisAlignment: MainAxisAlignment.center,
                  children: [
                    Icon(Icons.table_bar, size: 40, color: color),
                    const SizedBox(height: 8),
                    Text('Table ${table['number']}', style: const TextStyle(fontWeight: FontWeight.bold)),
                    Text('${table['seats'] ?? '-'} seats', style: const TextStyle(fontSize: 12)),
                    const SizedBox(height: 4),
                    StatusBadge(status: status),
                  ],
                ),
              ),
            ),
          );
        },
      ),
    );
  }
}

class _ReservationsTab extends StatefulWidget {
  const _ReservationsTab();
  @override
  State<_ReservationsTab> createState() => _ReservationsTabState();
}

class _ReservationsTabState extends State<_ReservationsTab> with AutomaticKeepAliveClientMixin {
  List<dynamic> _reservations = [];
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
      final response = await ApiService.get('reservations');
      _reservations = response['data'] ?? [];
    } catch (_) {
      _reservations = [];
    }
    if (mounted) setState(() => _loading = false);
  }

  @override
  Widget build(BuildContext context) {
    super.build(context);
    final loc = AppLocalizations.of(context);
    if (_loading) return const LoadingWidget();
    if (_reservations.isEmpty) return EmptyState(message: loc.get('no_data'));

    return RefreshIndicator(
      onRefresh: _load,
      child: ListView.builder(
        padding: const EdgeInsets.all(8),
        itemCount: _reservations.length,
        itemBuilder: (context, i) {
          final res = _reservations[i];
          return DataListItem(
            title: res['customer_name'] ?? '',
            subtitle: '${res['date']} ${res['time']} - ${res['guests']} guests',
            leading: CircleAvatar(
              backgroundColor: Colors.purple.withValues(alpha: 0.2),
              child: const Icon(Icons.book_online, color: Colors.purple),
            ),
            trailing: StatusBadge(status: res['status'] ?? 'pending'),
          );
        },
      ),
    );
  }
}
