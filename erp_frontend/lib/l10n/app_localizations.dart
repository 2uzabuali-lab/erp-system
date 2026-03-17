import 'package:flutter/material.dart';

class AppLocalizations {
  final Locale locale;
  AppLocalizations(this.locale);

  static AppLocalizations of(BuildContext context) {
    return Localizations.of<AppLocalizations>(context, AppLocalizations)!;
  }

  static const LocalizationsDelegate<AppLocalizations> delegate = _AppLocalizationsDelegate();

  bool get isArabic => locale.languageCode == 'ar';

  static final Map<String, Map<String, String>> _localizedValues = {
    'en': {
      'app_name': 'ERP System',
      'login': 'Login',
      'register': 'Register',
      'email': 'Email',
      'password': 'Password',
      'name': 'Name',
      'phone': 'Phone',
      'logout': 'Logout',
      'dashboard': 'Dashboard',
      'settings': 'Settings',
      'dark_mode': 'Dark Mode',
      'language': 'Language',
      'arabic': 'Arabic',
      'english': 'English',
      'profile': 'Profile',
      'save': 'Save',
      'cancel': 'Cancel',
      'delete': 'Delete',
      'edit': 'Edit',
      'add': 'Add',
      'search': 'Search',
      'no_data': 'No data available',
      'loading': 'Loading...',
      'error': 'Error',
      'success': 'Success',
      'confirm_delete': 'Are you sure you want to delete?',
      'yes': 'Yes',
      'no': 'No',
      // Modules
      'university': 'University',
      'restaurant': 'Restaurant',
      'delivery': 'Delivery',
      'sales': 'Sales',
      'purchases': 'Purchases',
      'inventory': 'Inventory',
      'accounting': 'Accounting',
      'hr': 'Human Resources',
      'crm': 'CRM',
      'pos': 'Point of Sale',
      'businesses': 'Businesses',
      'users': 'Users',
      'roles': 'Roles & Permissions',
      // University
      'departments': 'Departments',
      'courses': 'Courses',
      'students': 'Students',
      'professors': 'Professors',
      'semesters': 'Semesters',
      'enrollments': 'Enrollments',
      'schedules': 'Schedules',
      // Restaurant
      'menu': 'Menu',
      'menu_categories': 'Menu Categories',
      'menu_items': 'Menu Items',
      'tables': 'Tables',
      'orders': 'Orders',
      'reservations': 'Reservations',
      // Delivery
      'drivers': 'Drivers',
      'shipments': 'Shipments',
      'delivery_zones': 'Delivery Zones',
      'tracking': 'Tracking',
      // Sales
      'customers': 'Customers',
      'suppliers': 'Suppliers',
      'products': 'Products',
      'product_categories': 'Product Categories',
      // Inventory
      'warehouses': 'Warehouses',
      'stock': 'Stock',
      'movements': 'Movements',
      // Accounting
      'accounts': 'Accounts',
      'transactions': 'Transactions',
      'invoices': 'Invoices',
      // HR
      'employees': 'Employees',
      'attendance': 'Attendance',
      'leaves': 'Leaves',
      'payroll': 'Payroll',
      // CRM
      'contacts': 'Contacts',
      'deals': 'Deals',
      'activities': 'Activities',
      // POS
      'sessions': 'Sessions',
      'open_session': 'Open Session',
      'close_session': 'Close Session',
      // Dashboard
      'total_sales': 'Total Sales',
      'total_purchases': 'Total Purchases',
      'total_customers': 'Total Customers',
      'total_products': 'Total Products',
      'total_employees': 'Total Employees',
      'low_stock': 'Low Stock',
      'pending_deals': 'Pending Deals',
      'recent_sales': 'Recent Sales',
      // Status
      'active': 'Active',
      'inactive': 'Inactive',
      'pending': 'Pending',
      'approved': 'Approved',
      'rejected': 'Rejected',
      'completed': 'Completed',
      'cancelled': 'Cancelled',
      'paid': 'Paid',
      'unpaid': 'Unpaid',
      // Auth
      'welcome_back': 'Welcome Back',
      'login_subtitle': 'Sign in to continue',
      'register_subtitle': 'Create a new account',
      'dont_have_account': "Don't have an account?",
      'already_have_account': 'Already have an account?',
      'forgot_password': 'Forgot Password?',
    },
    'ar': {
      'app_name': 'نظام ERP',
      'login': 'تسجيل الدخول',
      'register': 'إنشاء حساب',
      'email': 'البريد الإلكتروني',
      'password': 'كلمة المرور',
      'name': 'الاسم',
      'phone': 'الهاتف',
      'logout': 'تسجيل الخروج',
      'dashboard': 'لوحة التحكم',
      'settings': 'الإعدادات',
      'dark_mode': 'الوضع الليلي',
      'language': 'اللغة',
      'arabic': 'العربية',
      'english': 'الإنجليزية',
      'profile': 'الملف الشخصي',
      'save': 'حفظ',
      'cancel': 'إلغاء',
      'delete': 'حذف',
      'edit': 'تعديل',
      'add': 'إضافة',
      'search': 'بحث',
      'no_data': 'لا توجد بيانات',
      'loading': 'جاري التحميل...',
      'error': 'خطأ',
      'success': 'نجاح',
      'confirm_delete': 'هل أنت متأكد من الحذف؟',
      'yes': 'نعم',
      'no': 'لا',
      // Modules
      'university': 'الجامعة',
      'restaurant': 'المطعم',
      'delivery': 'التوصيل',
      'sales': 'المبيعات',
      'purchases': 'المشتريات',
      'inventory': 'المخزون',
      'accounting': 'المحاسبة',
      'hr': 'الموارد البشرية',
      'crm': 'إدارة العملاء',
      'pos': 'نقطة البيع',
      'businesses': 'الأعمال',
      'users': 'المستخدمون',
      'roles': 'الأدوار والصلاحيات',
      // University
      'departments': 'الأقسام',
      'courses': 'المواد الدراسية',
      'students': 'الطلاب',
      'professors': 'الأساتذة',
      'semesters': 'الفصول الدراسية',
      'enrollments': 'التسجيلات',
      'schedules': 'الجداول',
      // Restaurant
      'menu': 'القائمة',
      'menu_categories': 'أقسام القائمة',
      'menu_items': 'عناصر القائمة',
      'tables': 'الطاولات',
      'orders': 'الطلبات',
      'reservations': 'الحجوزات',
      // Delivery
      'drivers': 'السائقون',
      'shipments': 'الشحنات',
      'delivery_zones': 'مناطق التوصيل',
      'tracking': 'التتبع',
      // Sales
      'customers': 'العملاء',
      'suppliers': 'الموردون',
      'products': 'المنتجات',
      'product_categories': 'أقسام المنتجات',
      // Inventory
      'warehouses': 'المستودعات',
      'stock': 'المخزون',
      'movements': 'الحركات',
      // Accounting
      'accounts': 'الحسابات',
      'transactions': 'المعاملات المالية',
      'invoices': 'الفواتير',
      // HR
      'employees': 'الموظفون',
      'attendance': 'الحضور',
      'leaves': 'الإجازات',
      'payroll': 'الرواتب',
      // CRM
      'contacts': 'جهات الاتصال',
      'deals': 'الصفقات',
      'activities': 'الأنشطة',
      // POS
      'sessions': 'الجلسات',
      'open_session': 'فتح جلسة',
      'close_session': 'إغلاق جلسة',
      // Dashboard
      'total_sales': 'إجمالي المبيعات',
      'total_purchases': 'إجمالي المشتريات',
      'total_customers': 'إجمالي العملاء',
      'total_products': 'إجمالي المنتجات',
      'total_employees': 'إجمالي الموظفين',
      'low_stock': 'مخزون منخفض',
      'pending_deals': 'صفقات معلقة',
      'recent_sales': 'آخر المبيعات',
      // Status
      'active': 'نشط',
      'inactive': 'غير نشط',
      'pending': 'قيد الانتظار',
      'approved': 'معتمد',
      'rejected': 'مرفوض',
      'completed': 'مكتمل',
      'cancelled': 'ملغي',
      'paid': 'مدفوع',
      'unpaid': 'غير مدفوع',
      // Auth
      'welcome_back': 'مرحباً بعودتك',
      'login_subtitle': 'سجل دخولك للمتابعة',
      'register_subtitle': 'أنشئ حساباً جديداً',
      'dont_have_account': 'ليس لديك حساب؟',
      'already_have_account': 'لديك حساب بالفعل؟',
      'forgot_password': 'نسيت كلمة المرور؟',
    },
  };

  String get(String key) {
    return _localizedValues[locale.languageCode]?[key] ?? _localizedValues['en']?[key] ?? key;
  }
}

class _AppLocalizationsDelegate extends LocalizationsDelegate<AppLocalizations> {
  const _AppLocalizationsDelegate();

  @override
  bool isSupported(Locale locale) => ['en', 'ar'].contains(locale.languageCode);

  @override
  Future<AppLocalizations> load(Locale locale) async => AppLocalizations(locale);

  @override
  bool shouldReload(_AppLocalizationsDelegate old) => false;
}
