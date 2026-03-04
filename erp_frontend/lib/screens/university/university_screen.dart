import 'package:flutter/material.dart';
import '../../l10n/app_localizations.dart';
import '../../services/api_service.dart';
import '../../widgets/common_widgets.dart';
import '../../config/theme.dart';

class UniversityScreen extends StatefulWidget {
  const UniversityScreen({super.key});

  @override
  State<UniversityScreen> createState() => _UniversityScreenState();
}

class _UniversityScreenState extends State<UniversityScreen> with SingleTickerProviderStateMixin {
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
            Tab(text: loc.get('departments'), icon: const Icon(Icons.apartment)),
            Tab(text: loc.get('courses'), icon: const Icon(Icons.book)),
            Tab(text: loc.get('students'), icon: const Icon(Icons.school)),
            Tab(text: loc.get('professors'), icon: const Icon(Icons.person)),
            Tab(text: loc.get('semesters'), icon: const Icon(Icons.calendar_month)),
          ],
        ),
        Expanded(
          child: TabBarView(
            controller: _tabController,
            children: const [
              _CrudList(endpoint: 'departments', titleKey: 'name', subtitleKey: 'code', icon: Icons.apartment),
              _CrudList(endpoint: 'courses', titleKey: 'name', subtitleKey: 'code', icon: Icons.book),
              _CrudList(endpoint: 'students', titleKey: 'student_number', subtitleKey: 'gpa', icon: Icons.school),
              _CrudList(endpoint: 'professors', titleKey: 'specialization', subtitleKey: 'title', icon: Icons.person),
              _CrudList(endpoint: 'semesters', titleKey: 'name', subtitleKey: 'year', icon: Icons.calendar_month),
            ],
          ),
        ),
      ],
    );
  }
}

class _CrudList extends StatefulWidget {
  final String endpoint;
  final String titleKey;
  final String subtitleKey;
  final IconData icon;

  const _CrudList({required this.endpoint, required this.titleKey, required this.subtitleKey, required this.icon});

  @override
  State<_CrudList> createState() => _CrudListState();
}

class _CrudListState extends State<_CrudList> with AutomaticKeepAliveClientMixin {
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
      final response = await ApiService.get(widget.endpoint);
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
        itemBuilder: (context, index) {
          final item = _items[index];
          return DataListItem(
            title: '${item[widget.titleKey] ?? 'N/A'}',
            subtitle: '${item[widget.subtitleKey] ?? ''}',
            leading: CircleAvatar(
              backgroundColor: AppTheme.primaryBlue.withValues(alpha: 0.2),
              child: Icon(widget.icon, color: AppTheme.primaryBlue),
            ),
            trailing: Text('#${item['id']}', style: const TextStyle(color: Colors.grey)),
          );
        },
      ),
    );
  }
}
