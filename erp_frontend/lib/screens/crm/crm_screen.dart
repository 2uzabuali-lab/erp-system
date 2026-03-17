import 'package:flutter/material.dart';
import '../../l10n/app_localizations.dart';
import '../../services/api_service.dart';
import '../../widgets/common_widgets.dart';
import '../../config/theme.dart';

class CRMScreen extends StatefulWidget {
  const CRMScreen({super.key});

  @override
  State<CRMScreen> createState() => _CRMScreenState();
}

class _CRMScreenState extends State<CRMScreen> with SingleTickerProviderStateMixin {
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
            Tab(text: loc.get('contacts'), icon: const Icon(Icons.contacts)),
            Tab(text: loc.get('deals'), icon: const Icon(Icons.handshake)),
            Tab(text: loc.get('activities'), icon: const Icon(Icons.event_note)),
          ],
        ),
        Expanded(
          child: TabBarView(
            controller: _tabController,
            children: const [_ContactsTab(), _DealsTab(), _ActivitiesTab()],
          ),
        ),
      ],
    );
  }
}

class _ContactsTab extends StatefulWidget {
  const _ContactsTab();
  @override
  State<_ContactsTab> createState() => _ContactsTabState();
}

class _ContactsTabState extends State<_ContactsTab> with AutomaticKeepAliveClientMixin {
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
      final r = await ApiService.get('contacts');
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
            subtitle: '${c['email'] ?? ''} | ${c['company'] ?? ''}',
            leading: CircleAvatar(
              backgroundColor: AppTheme.accentBlue.withValues(alpha: 0.2),
              child: Text((c['name'] ?? 'C')[0].toUpperCase(),
                  style: const TextStyle(color: AppTheme.accentBlue, fontWeight: FontWeight.bold)),
            ),
            trailing: StatusBadge(status: c['status'] ?? 'lead'),
          );
        },
      ),
    );
  }
}

class _DealsTab extends StatefulWidget {
  const _DealsTab();
  @override
  State<_DealsTab> createState() => _DealsTabState();
}

class _DealsTabState extends State<_DealsTab> with AutomaticKeepAliveClientMixin {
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
      final r = await ApiService.get('deals');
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
            title: d['title'] ?? '',
            subtitle: '\$${d['value'] ?? 0} - ${d['contact']?['name'] ?? ''}',
            leading: CircleAvatar(
              backgroundColor: Colors.purple.withValues(alpha: 0.2),
              child: const Icon(Icons.handshake, color: Colors.purple),
            ),
            trailing: StatusBadge(status: d['stage'] ?? 'lead'),
          );
        },
      ),
    );
  }
}

class _ActivitiesTab extends StatefulWidget {
  const _ActivitiesTab();
  @override
  State<_ActivitiesTab> createState() => _ActivitiesTabState();
}

class _ActivitiesTabState extends State<_ActivitiesTab> with AutomaticKeepAliveClientMixin {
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
      final r = await ApiService.get('crm-activities');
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
          final a = _items[i];
          IconData icon;
          switch (a['type']) {
            case 'call':
              icon = Icons.phone;
              break;
            case 'email':
              icon = Icons.email;
              break;
            case 'meeting':
              icon = Icons.groups;
              break;
            default:
              icon = Icons.event_note;
          }
          return DataListItem(
            title: a['title'] ?? '',
            subtitle: '${a['type']} | ${a['date']} - ${a['contact']?['name'] ?? ''}',
            leading: CircleAvatar(
              backgroundColor: Colors.orange.withValues(alpha: 0.2),
              child: Icon(icon, color: Colors.orange),
            ),
          );
        },
      ),
    );
  }
}
