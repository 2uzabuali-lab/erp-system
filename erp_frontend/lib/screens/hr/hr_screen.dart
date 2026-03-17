import 'package:flutter/material.dart';
import '../../l10n/app_localizations.dart';
import '../../services/api_service.dart';
import '../../widgets/common_widgets.dart';
import '../../config/theme.dart';

class HRScreen extends StatefulWidget {
  const HRScreen({super.key});

  @override
  State<HRScreen> createState() => _HRScreenState();
}

class _HRScreenState extends State<HRScreen> with SingleTickerProviderStateMixin {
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
            Tab(text: loc.get('employees'), icon: const Icon(Icons.badge)),
            Tab(text: loc.get('attendance'), icon: const Icon(Icons.fingerprint)),
            Tab(text: loc.get('leaves'), icon: const Icon(Icons.event_busy)),
            Tab(text: loc.get('payroll'), icon: const Icon(Icons.payments)),
          ],
        ),
        Expanded(
          child: TabBarView(
            controller: _tabController,
            children: const [_EmployeesTab(), _AttendanceTab(), _LeavesTab(), _PayrollTab()],
          ),
        ),
      ],
    );
  }
}

class _EmployeesTab extends StatefulWidget {
  const _EmployeesTab();
  @override
  State<_EmployeesTab> createState() => _EmployeesTabState();
}

class _EmployeesTabState extends State<_EmployeesTab> with AutomaticKeepAliveClientMixin {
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
      final r = await ApiService.get('employees');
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
          final e = _items[i];
          return DataListItem(
            title: e['user']?['name'] ?? e['employee_number'] ?? '',
            subtitle: '${e['position'] ?? ''} - ${e['department'] ?? ''}',
            leading: CircleAvatar(
              backgroundColor: AppTheme.primaryBlue.withValues(alpha: 0.2),
              child: const Icon(Icons.badge, color: AppTheme.primaryBlue),
            ),
            trailing: StatusBadge(status: e['status'] ?? 'active'),
          );
        },
      ),
    );
  }
}

class _AttendanceTab extends StatefulWidget {
  const _AttendanceTab();
  @override
  State<_AttendanceTab> createState() => _AttendanceTabState();
}

class _AttendanceTabState extends State<_AttendanceTab> with AutomaticKeepAliveClientMixin {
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
      final r = await ApiService.get('attendance');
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
          return DataListItem(
            title: a['employee']?['user']?['name'] ?? 'Employee',
            subtitle: '${a['date']} | In: ${a['check_in'] ?? '-'} Out: ${a['check_out'] ?? '-'}',
            leading: CircleAvatar(
              backgroundColor: AppTheme.success.withValues(alpha: 0.2),
              child: const Icon(Icons.fingerprint, color: AppTheme.success),
            ),
            trailing: StatusBadge(status: a['status'] ?? 'present'),
          );
        },
      ),
    );
  }
}

class _LeavesTab extends StatefulWidget {
  const _LeavesTab();
  @override
  State<_LeavesTab> createState() => _LeavesTabState();
}

class _LeavesTabState extends State<_LeavesTab> with AutomaticKeepAliveClientMixin {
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
      final r = await ApiService.get('leaves');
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
          final l = _items[i];
          return DataListItem(
            title: l['employee']?['user']?['name'] ?? 'Employee',
            subtitle: '${l['type']} | ${l['start_date']} → ${l['end_date']}',
            leading: CircleAvatar(
              backgroundColor: AppTheme.warning.withValues(alpha: 0.2),
              child: const Icon(Icons.event_busy, color: AppTheme.warning),
            ),
            trailing: StatusBadge(status: l['status'] ?? 'pending'),
          );
        },
      ),
    );
  }
}

class _PayrollTab extends StatefulWidget {
  const _PayrollTab();
  @override
  State<_PayrollTab> createState() => _PayrollTabState();
}

class _PayrollTabState extends State<_PayrollTab> with AutomaticKeepAliveClientMixin {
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
      final r = await ApiService.get('payrolls');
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
            title: p['employee']?['user']?['name'] ?? 'Employee',
            subtitle: '${p['month']}/${p['year']} | Net: \$${p['net_salary'] ?? 0}',
            leading: CircleAvatar(
              backgroundColor: Colors.green.withValues(alpha: 0.2),
              child: const Icon(Icons.payments, color: Colors.green),
            ),
            trailing: StatusBadge(status: p['status'] ?? 'draft'),
          );
        },
      ),
    );
  }
}
