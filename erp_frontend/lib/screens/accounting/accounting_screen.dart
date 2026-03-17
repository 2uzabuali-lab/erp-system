import 'package:flutter/material.dart';
import '../../l10n/app_localizations.dart';
import '../../services/api_service.dart';
import '../../widgets/common_widgets.dart';
import '../../config/theme.dart';

class AccountingScreen extends StatefulWidget {
  const AccountingScreen({super.key});

  @override
  State<AccountingScreen> createState() => _AccountingScreenState();
}

class _AccountingScreenState extends State<AccountingScreen> with SingleTickerProviderStateMixin {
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
            Tab(text: loc.get('accounts'), icon: const Icon(Icons.account_balance)),
            Tab(text: loc.get('transactions'), icon: const Icon(Icons.swap_horiz)),
            Tab(text: loc.get('invoices'), icon: const Icon(Icons.receipt_long)),
          ],
        ),
        Expanded(
          child: TabBarView(
            controller: _tabController,
            children: const [_AccountsTab(), _TransactionsTab(), _InvoicesTab()],
          ),
        ),
      ],
    );
  }
}

class _AccountsTab extends StatefulWidget {
  const _AccountsTab();
  @override
  State<_AccountsTab> createState() => _AccountsTabState();
}

class _AccountsTabState extends State<_AccountsTab> with AutomaticKeepAliveClientMixin {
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
      final r = await ApiService.get('accounts');
      if (r['data'] != null) {
        _items = r['data'] is List ? r['data'] : [];
      } else {
        _items = r.values.whereType<List>().expand((e) => e).toList();
        if (_items.isEmpty && r.isNotEmpty) _items = [r];
      }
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
            title: a['name'] ?? '',
            subtitle: '${a['type'] ?? ''} | Balance: \$${a['balance'] ?? 0}',
            leading: CircleAvatar(
              backgroundColor: AppTheme.primaryBlue.withValues(alpha: 0.2),
              child: const Icon(Icons.account_balance, color: AppTheme.primaryBlue),
            ),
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
      final r = await ApiService.get('transactions');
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
          final isDebit = t['type'] == 'debit';
          return DataListItem(
            title: t['description'] ?? t['reference'] ?? 'Transaction #${t['id']}',
            subtitle: '\$${t['amount']} - ${t['date'] ?? ''}',
            leading: CircleAvatar(
              backgroundColor: (isDebit ? AppTheme.success : AppTheme.error).withValues(alpha: 0.2),
              child: Icon(isDebit ? Icons.arrow_downward : Icons.arrow_upward,
                  color: isDebit ? AppTheme.success : AppTheme.error),
            ),
            trailing: StatusBadge(status: t['type'] ?? ''),
          );
        },
      ),
    );
  }
}

class _InvoicesTab extends StatefulWidget {
  const _InvoicesTab();
  @override
  State<_InvoicesTab> createState() => _InvoicesTabState();
}

class _InvoicesTabState extends State<_InvoicesTab> with AutomaticKeepAliveClientMixin {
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
      final r = await ApiService.get('invoices');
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
          return DataListItem(
            title: inv['invoice_number'] ?? '#${inv['id']}',
            subtitle: '\$${inv['total']} - ${inv['type'] ?? ''}',
            leading: CircleAvatar(
              backgroundColor: AppTheme.warning.withValues(alpha: 0.2),
              child: const Icon(Icons.receipt_long, color: AppTheme.warning),
            ),
            trailing: StatusBadge(status: inv['status'] ?? 'draft'),
          );
        },
      ),
    );
  }
}
