import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../config/theme.dart';
import '../l10n/app_localizations.dart';
import '../providers/auth_provider.dart';
import '../providers/theme_provider.dart';
import '../providers/locale_provider.dart';
import 'dashboard/dashboard_screen.dart';
import 'university/university_screen.dart';
import 'restaurant/restaurant_screen.dart';
import 'delivery/delivery_screen.dart';
import 'sales/sales_screen.dart';
import 'inventory/inventory_screen.dart';
import 'accounting/accounting_screen.dart';
import 'hr/hr_screen.dart';
import 'crm/crm_screen.dart';
import 'pos/pos_screen.dart';

class MainShell extends StatefulWidget {
  const MainShell({super.key});

  @override
  State<MainShell> createState() => _MainShellState();
}

class _MainShellState extends State<MainShell> {
  int _selectedIndex = 0;

  static final List<_NavItem> _navItems = [
    _NavItem(icon: Icons.dashboard, labelKey: 'dashboard'),
    _NavItem(icon: Icons.school, labelKey: 'university'),
    _NavItem(icon: Icons.restaurant, labelKey: 'restaurant'),
    _NavItem(icon: Icons.local_shipping, labelKey: 'delivery'),
    _NavItem(icon: Icons.point_of_sale, labelKey: 'sales'),
    _NavItem(icon: Icons.inventory, labelKey: 'inventory'),
    _NavItem(icon: Icons.account_balance, labelKey: 'accounting'),
    _NavItem(icon: Icons.people, labelKey: 'hr'),
    _NavItem(icon: Icons.contacts, labelKey: 'crm'),
    _NavItem(icon: Icons.storefront, labelKey: 'pos'),
  ];

  Widget _getScreen(int index) {
    switch (index) {
      case 0: return const DashboardScreen();
      case 1: return const UniversityScreen();
      case 2: return const RestaurantScreen();
      case 3: return const DeliveryScreen();
      case 4: return const SalesScreen();
      case 5: return const InventoryScreen();
      case 6: return const AccountingScreen();
      case 7: return const HRScreen();
      case 8: return const CRMScreen();
      case 9: return const PosScreen();
      default: return const DashboardScreen();
    }
  }

  @override
  Widget build(BuildContext context) {
    final loc = AppLocalizations.of(context);
    final auth = context.watch<AuthProvider>();
    final themeProvider = context.watch<ThemeProvider>();
    final localeProvider = context.watch<LocaleProvider>();
    final isWide = MediaQuery.of(context).size.width > 800;

    return Scaffold(
      appBar: AppBar(
        title: Text(loc.get(_navItems[_selectedIndex].labelKey)),
        flexibleSpace: Container(decoration: BoxDecoration(gradient: AppTheme.primaryGradient)),
        actions: [
          IconButton(
            icon: Icon(themeProvider.isDark ? Icons.light_mode : Icons.dark_mode),
            onPressed: themeProvider.toggleTheme,
            tooltip: loc.get('dark_mode'),
          ),
          IconButton(
            icon: const Icon(Icons.language),
            onPressed: localeProvider.toggleLocale,
            tooltip: loc.get('language'),
          ),
          PopupMenuButton<String>(
            icon: const CircleAvatar(
              radius: 16,
              child: Icon(Icons.person, size: 20),
            ),
            itemBuilder: (context) => [
              PopupMenuItem(
                enabled: false,
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(auth.userName, style: const TextStyle(fontWeight: FontWeight.bold)),
                    Text(auth.userEmail, style: const TextStyle(fontSize: 12)),
                  ],
                ),
              ),
              const PopupMenuDivider(),
              PopupMenuItem(
                value: 'logout',
                child: Row(
                  children: [
                    const Icon(Icons.logout, color: Colors.red),
                    const SizedBox(width: 8),
                    Text(loc.get('logout')),
                  ],
                ),
              ),
            ],
            onSelected: (value) {
              if (value == 'logout') auth.logout();
            },
          ),
          const SizedBox(width: 8),
        ],
      ),
      drawer: isWide ? null : _buildDrawer(loc, auth),
      body: Row(
        children: [
          if (isWide)
            NavigationRail(
              selectedIndex: _selectedIndex,
              onDestinationSelected: (i) => setState(() => _selectedIndex = i),
              labelType: NavigationRailLabelType.all,
              backgroundColor: AppTheme.primaryNavy,
              destinations: _navItems.map((item) => NavigationRailDestination(
                icon: Icon(item.icon),
                label: Text(loc.get(item.labelKey), style: const TextStyle(fontSize: 11)),
              )).toList(),
            ),
          Expanded(child: _getScreen(_selectedIndex)),
        ],
      ),
      bottomNavigationBar: isWide ? null : BottomNavigationBar(
        currentIndex: _selectedIndex < 5 ? _selectedIndex : 0,
        onTap: (i) => setState(() => _selectedIndex = i),
        type: BottomNavigationBarType.fixed,
        selectedItemColor: AppTheme.accentBlue,
        items: _navItems.take(5).map((item) => BottomNavigationBarItem(
          icon: Icon(item.icon),
          label: loc.get(item.labelKey),
        )).toList(),
      ),
    );
  }

  Widget _buildDrawer(AppLocalizations loc, AuthProvider auth) {
    return Drawer(
      child: Container(
        color: Theme.of(context).drawerTheme.backgroundColor,
        child: Column(
          children: [
            Container(
              width: double.infinity,
              padding: const EdgeInsets.fromLTRB(16, 48, 16, 16),
              decoration: BoxDecoration(gradient: AppTheme.primaryGradient),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  const CircleAvatar(
                    radius: 30,
                    backgroundColor: Colors.white24,
                    child: Icon(Icons.person, color: Colors.white, size: 32),
                  ),
                  const SizedBox(height: 12),
                  Text(auth.userName, style: const TextStyle(color: Colors.white, fontSize: 18, fontWeight: FontWeight.bold)),
                  Text(auth.userEmail, style: TextStyle(color: Colors.white.withValues(alpha: 0.8), fontSize: 13)),
                ],
              ),
            ),
            Expanded(
              child: ListView(
                padding: EdgeInsets.zero,
                children: _navItems.asMap().entries.map((entry) {
                  final isSelected = entry.key == _selectedIndex;
                  return ListTile(
                    leading: Icon(entry.value.icon,
                        color: isSelected ? AppTheme.accentBlue : Colors.white70),
                    title: Text(loc.get(entry.value.labelKey),
                        style: TextStyle(
                          color: isSelected ? AppTheme.accentBlue : Colors.white,
                          fontWeight: isSelected ? FontWeight.bold : FontWeight.normal,
                        )),
                    selected: isSelected,
                    selectedTileColor: AppTheme.accentBlue.withValues(alpha: 0.15),
                    onTap: () {
                      setState(() => _selectedIndex = entry.key);
                      Navigator.pop(context);
                    },
                  );
                }).toList(),
              ),
            ),
          ],
        ),
      ),
    );
  }
}

class _NavItem {
  final IconData icon;
  final String labelKey;
  const _NavItem({required this.icon, required this.labelKey});
}
