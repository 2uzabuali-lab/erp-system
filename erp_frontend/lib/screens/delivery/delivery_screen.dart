import 'package:flutter/material.dart';
import '../../l10n/app_localizations.dart';
import '../../services/api_service.dart';
import '../../widgets/common_widgets.dart';
import '../../config/theme.dart';

class DeliveryScreen extends StatefulWidget {
  const DeliveryScreen({super.key});

  @override
  State<DeliveryScreen> createState() => _DeliveryScreenState();
}

class _DeliveryScreenState extends State<DeliveryScreen> with SingleTickerProviderStateMixin {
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
            Tab(text: loc.get('shipments'), icon: const Icon(Icons.local_shipping)),
            Tab(text: loc.get('drivers'), icon: const Icon(Icons.person_pin)),
            Tab(text: loc.get('delivery_zones'), icon: const Icon(Icons.map)),
          ],
        ),
        Expanded(
          child: TabBarView(
            controller: _tabController,
            children: const [_ShipmentsTab(), _DriversTab(), _ZonesTab()],
          ),
        ),
      ],
    );
  }
}

class _ShipmentsTab extends StatefulWidget {
  const _ShipmentsTab();
  @override
  State<_ShipmentsTab> createState() => _ShipmentsTabState();
}

class _ShipmentsTabState extends State<_ShipmentsTab> with AutomaticKeepAliveClientMixin {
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
      final r = await ApiService.get('shipments');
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
            title: s['tracking_number'] ?? '',
            subtitle: '${s['customer_name']} | ${s['delivery_address'] ?? ''}',
            leading: CircleAvatar(
              backgroundColor: AppTheme.accentBlue.withValues(alpha: 0.2),
              child: const Icon(Icons.local_shipping, color: AppTheme.accentBlue),
            ),
            trailing: StatusBadge(status: s['status'] ?? 'pending'),
          );
        },
      ),
    );
  }
}

class _DriversTab extends StatefulWidget {
  const _DriversTab();
  @override
  State<_DriversTab> createState() => _DriversTabState();
}

class _DriversTabState extends State<_DriversTab> with AutomaticKeepAliveClientMixin {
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
      final r = await ApiService.get('drivers');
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
          final d = _items[i];
          return DataListItem(
            title: d['user']?['name'] ?? 'Driver #${d['id']}',
            subtitle: '${d['vehicle_type'] ?? ''} - ${d['vehicle_number'] ?? ''}',
            leading: CircleAvatar(
              backgroundColor: AppTheme.success.withValues(alpha: 0.2),
              child: const Icon(Icons.person_pin, color: AppTheme.success),
            ),
            trailing: StatusBadge(status: d['is_available'] == true ? 'active' : 'inactive'),
          );
        },
      ),
    );
  }
}

class _ZonesTab extends StatefulWidget {
  const _ZonesTab();
  @override
  State<_ZonesTab> createState() => _ZonesTabState();
}

class _ZonesTabState extends State<_ZonesTab> with AutomaticKeepAliveClientMixin {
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
      final r = await ApiService.get('delivery-zones');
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
          final z = _items[i];
          return DataListItem(
            title: z['name'] ?? '',
            subtitle: '\$${z['delivery_fee'] ?? 0} delivery fee',
            leading: CircleAvatar(
              backgroundColor: Colors.teal.withValues(alpha: 0.2),
              child: const Icon(Icons.map, color: Colors.teal),
            ),
          );
        },
      ),
    );
  }
}
