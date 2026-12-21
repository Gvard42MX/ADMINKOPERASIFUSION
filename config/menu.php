<?php

use App\Enums\User\UserRole;

$withFallbackLabel = function (array $item) use (&$withFallbackLabel): array {
    if (!array_key_exists('label', $item) && !empty($item['label_key'])) {
        $item['label'] = (string) $item['label_key'];
    }

    if (!empty($item['children']) && is_array($item['children'])) {
        $item['children'] = array_map($withFallbackLabel, $item['children']);
    }

    return $item;
};

return array_map($withFallbackLabel, [
    [
        'label_key' => 'app.menu.dashboard',
        'icon'  => 'fas fa-tachometer-alt',
        'route' => 'dashboard.index',
        'roles' => [
            UserRole::USER->value,
            UserRole::ADMIN->value,
            UserRole::IT_SUPPORT->value,
            UserRole::ASSET_MANAGER->value,
            UserRole::FINANCE->value,
            UserRole::PEMBINA->value,
            UserRole::BLASTING->value,
            UserRole::QC->value,
            UserRole::SYSTEM_MANAGEMENT->value,
        ],
    ],

    [
        'label_key' => 'app.menu.discussion',
        'icon'  => 'fas fa-comments',
        'route' => 'discussion.index',
        'roles' => [
            UserRole::ADMIN_KOPERASI->value,
            UserRole::ADMIN_PELUNASAN->value,
            UserRole::PENGAWAS_KOPERASI->value,
            UserRole::USER->value,
            UserRole::ADMIN->value,
            UserRole::IT_SUPPORT->value,
            UserRole::ASSET_MANAGER->value,
            UserRole::FINANCE->value,
            UserRole::PEMBINA->value,
            UserRole::BLASTING->value,
            UserRole::QC->value,
            UserRole::SYSTEM_MANAGEMENT->value,
        ],
    ],

    [
        'label' => 'Sistem Management',
        'icon' => 'fas fa-shield-alt',
        'route' => 'system-management.index',
        'active_routes' => ['system-management.*'],
        'open_for_roles' => [UserRole::SYSTEM_MANAGEMENT->value],
        'roles' => [UserRole::SYSTEM_MANAGEMENT->value],
        'children' => [
            [
                'label' => 'Dashboard Sistem',
                'icon' => 'fas fa-th-large',
                'route' => 'system-management.index',
            ],
            [
                'label' => 'Status Sistem',
                'icon' => 'fas fa-server',
                'route' => 'system-management.status',
            ],
            [
                'label' => 'Maintenance Web',
                'icon' => 'fas fa-power-off',
                'route' => 'system-management.maintenance',
            ],
            [
                'label' => 'Alur Blast',
                'icon' => 'fas fa-project-diagram',
                'route' => 'system-management.blast-flow',
            ],
            [
                'label' => 'Audit Akses',
                'icon' => 'fas fa-user-clock',
                'route' => 'system-management.audit',
            ],
            [
                'label' => 'Reset Password',
                'icon' => 'fas fa-key',
                'route' => 'system-management.users',
            ],
            [
                'label' => 'Restrict Role',
                'icon' => 'fas fa-user-lock',
                'route' => 'system-management.permissions',
            ],
            [
                'label' => 'Developer AI',
                'icon' => 'fas fa-robot',
                'route' => 'system-management.ai',
            ],
            [
                'label' => 'Tembak API',
                'icon' => 'fas fa-bolt',
                'route' => 'system-management.api-tester',
            ],
            [
                'label' => 'CMS Web',
                'icon' => 'fas fa-paint-brush',
                'route' => 'system-management.cms',
            ],
            [
                'label' => 'Feature Toggle',
                'icon' => 'fas fa-toggle-on',
                'route' => 'system-management.features',
            ],
            [
                'label' => 'Akses Fitur',
                'icon' => 'fas fa-sliders-h',
                'route' => 'system-management.feature-access',
            ],
            [
                'label' => 'Arsip Log',
                'icon' => 'fas fa-archive',
                'route' => 'system-management.archives',
            ],
        ],
    ],

    [
        'module_name' => 'koperasi_dashboard',
        'label'       => 'Koperasi',
        'icon'        => 'fas fa-hand-holding-usd',
        'route'       => 'koperasi.dashboard',
        'active_routes' => ['koperasi.*'],
        'roles'       => [
            UserRole::IT_SUPPORT->value,
            UserRole::SYSTEM_MANAGEMENT->value,
            UserRole::ADMIN_KOPERASI->value,
            UserRole::PEMBINA->value,
        ],
        'children'    => [
            [
                'module_name' => 'koperasi_dashboard',
                'label'       => 'Dashboard Koperasi',
                'icon'        => 'fas fa-chart-pie',
                'route'       => 'koperasi.dashboard',
            ],
            [
                'module_name' => 'koperasi_anggota',
                'label'       => 'Anggota',
                'icon'        => 'fas fa-users',
                'route'       => 'koperasi.anggota.index',
                'active_routes' => ['koperasi.anggota.*'],
            ],
            [
                'module_name' => 'koperasi_simpanan',
                'label'       => 'Simpanan',
                'icon'        => 'fas fa-wallet',
                'route'       => 'koperasi.simpanan.index',
                'active_routes' => ['koperasi.simpanan.*'],
            ],
            [
                'module_name' => 'koperasi_pinjaman',
                'label'       => 'Pinjaman',
                'icon'        => 'fas fa-credit-card',
                'route'       => 'koperasi.pinjaman.index',
                'active_routes' => ['koperasi.pinjaman.*'],
            ],
            [
                'module_name' => 'koperasi_pelunasan',
                'roles'       => [UserRole::IT_SUPPORT->value, UserRole::SYSTEM_MANAGEMENT->value, UserRole::ADMIN_KOPERASI->value],
                'label'       => 'Pelunasan',
                'icon'        => 'fas fa-check-circle',
                'route'       => 'koperasi.pelunasan.index',
                'active_routes' => ['koperasi.pelunasan.*'],
            ],
            [
                'module_name' => 'koperasi_kas_usaha',
                'label'       => 'Kas Usaha',
                'icon'        => 'fas fa-briefcase',
                'route'       => 'koperasi.kas-usaha.index',
                'active_routes' => ['koperasi.kas-usaha.*'],
            ],
            [
                'module_name' => 'koperasi_laporan',
                'roles'       => [UserRole::IT_SUPPORT->value, UserRole::SYSTEM_MANAGEMENT->value, UserRole::ADMIN_KOPERASI->value],
                'label'       => 'Laporan Koperasi',
                'icon'        => 'fas fa-file-alt',
                'route'       => 'koperasi.laporan.index',
                'active_routes' => ['koperasi.laporan.*'],
            ],
            [
                'module_name' => 'koperasi_pengaturan',
                'roles'       => [UserRole::IT_SUPPORT->value, UserRole::SYSTEM_MANAGEMENT->value, UserRole::ADMIN_KOPERASI->value],
                'label'       => 'Pengaturan Bunga',
                'icon'        => 'fas fa-percent',
                'route'       => 'koperasi.pengaturan-bunga.index',
                'active_routes' => ['koperasi.pengaturan-bunga.*'],
            ],
            [
                'module_name' => 'koperasi_surat_ketentuan',
                'roles'       => [UserRole::IT_SUPPORT->value, UserRole::SYSTEM_MANAGEMENT->value, UserRole::ADMIN_KOPERASI->value],
                'label'       => 'Surat Ketentuan',
                'icon'        => 'fas fa-file-signature',
                'route'       => 'koperasi.surat-ketentuan.index',
                'active_routes' => ['koperasi.surat-ketentuan.*'],
            ],
            [
                'module_name' => 'koperasi_verifikasi',
                'roles'       => [UserRole::IT_SUPPORT->value, UserRole::SYSTEM_MANAGEMENT->value, UserRole::ADMIN_KOPERASI->value],
                'label'       => 'Verifikasi Anggota',
                'icon'        => 'fas fa-user-check',
                'route'       => 'koperasi.verifikasi.index',
                'active_routes' => ['koperasi.verifikasi.*'],
            ],
            [
                'module_name' => 'koperasi_activity_log',
                'label'       => 'Riwayat Transaksi',
                'icon'        => 'fas fa-history',
                'route'       => 'koperasi.activity-logs.index',
                'active_routes' => ['koperasi.activity-logs.*'],
            ],
            [
                'module_name' => 'koperasi_simpanan_saya',
                'label'       => 'Simpanan Saya',
                'icon'        => 'fas fa-piggy-bank',
                'route'       => 'koperasi.simpanan-saya.index',
                'active_routes' => ['koperasi.simpanan-saya.*'],
                'roles'       => [UserRole::PEMBINA->value],
            ],
            [
                'module_name' => 'asset_management',
                'label'       => 'Aset AC',
                'icon'        => 'fas fa-snowflake',
                'route'       => 'asset-management.ac.index',
                'active_routes' => ['asset-management.ac.*'],
                'roles'       => [
                    UserRole::IT_SUPPORT->value,
                    UserRole::SYSTEM_MANAGEMENT->value,
                ],
            ],
        ],
    ],

    [
        'module_name' => 'koperasi_pelunasan',
        'label'       => 'Pelunasan Koperasi',
        'icon'        => 'fas fa-check-circle',
        'route'       => 'koperasi.pelunasan.index',
        'active_routes' => ['koperasi.pelunasan.*'],
        'roles'       => [UserRole::ADMIN_PELUNASAN->value],
    ],

    [
        'module_name' => 'koperasi_pengawas',
        'label'       => 'Pengawas Koperasi',
        'icon'        => 'fas fa-eye',
        'route'       => 'koperasi.pengawas.dashboard',
        'active_routes' => ['koperasi.pengawas.*'],
        'roles'       => [
            UserRole::PENGAWAS_KOPERASI->value,
            UserRole::IT_SUPPORT->value,
            UserRole::SYSTEM_MANAGEMENT->value,
        ],
        'children'    => [
            [
                'module_name' => 'koperasi_pengawas',
                'label'       => 'Dashboard Pengawas',
                'icon'        => 'fas fa-tachometer-alt',
                'route'       => 'koperasi.pengawas.dashboard',
            ],
            [
                'module_name' => 'koperasi_pengawas',
                'label'       => 'Laporan Pengawas',
                'icon'        => 'fas fa-chart-bar',
                'route'       => 'koperasi.pengawas.laporan',
            ],
            [
                'module_name' => 'koperasi_pengawas',
                'label'       => 'Laporan Simpanan',
                'icon'        => 'fas fa-wallet',
                'route'       => 'koperasi.pengawas.laporan.simpanan',
            ],
            [
                'module_name' => 'koperasi_pengawas',
                'label'       => 'Laporan Pinjaman',
                'icon'        => 'fas fa-credit-card',
                'route'       => 'koperasi.pengawas.laporan.pinjaman',
            ],
            [
                'module_name' => 'koperasi_pengawas',
                'label'       => 'Laporan Kas Usaha',
                'icon'        => 'fas fa-briefcase',
                'route'       => 'koperasi.pengawas.laporan.kas-usaha',
            ],
        ],
    ],

    [
        'module_name' => 'koperasi_member',
        'label'       => 'Portal Anggota Koperasi',
        'icon'        => 'fas fa-id-card',
        'route'       => 'koperasi.member.dashboard',
        'active_routes' => ['koperasi.member.*'],
        'roles'       => [UserRole::ANGGOTA_KOPERASI->value],
        'children'    => [
            [
                'module_name' => 'koperasi_member',
                'label'       => 'Dashboard Anggota',
                'icon'        => 'fas fa-home',
                'route'       => 'koperasi.member.dashboard',
            ],
            [
                'module_name' => 'koperasi_member',
                'label'       => 'Simpanan Saya',
                'icon'        => 'fas fa-wallet',
                'route'       => 'koperasi.member.simpanan',
            ],
            [
                'module_name' => 'koperasi_member',
                'label'       => 'Pinjaman Saya',
                'icon'        => 'fas fa-credit-card',
                'route'       => 'koperasi.member.pinjaman',
            ],
            [
                'module_name' => 'koperasi_member',
                'label'       => 'Riwayat Transaksi',
                'icon'        => 'fas fa-history',
                'route'       => 'koperasi.member.riwayat',
            ],
            [
                'module_name' => 'koperasi_member',
                'label'       => 'Surat Ketentuan',
                'icon'        => 'fas fa-file-contract',
                'route'       => 'koperasi.member.surat-ketentuan',
            ],
            [
                'module_name' => 'koperasi_member',
                'label'       => 'Profil Saya',
                'icon'        => 'fas fa-user',
                'route'       => 'koperasi.member.profil',
            ],
        ],
    ],

    [
        'module_name' => 'asset_management',
        'label_key'   => 'app.menu.asset_master_data',
        'icon'        => 'fas fa-list',
        'route'       => 'asset-management.index',
        'active_routes' => ['asset-management.index', 'asset-management.ac.*', 'asset-management.building-infrastructure.*', 'asset-management.electronic.*', 'asset-management.room-inventory.*', 'asset-management.vehicle.*', 'asset-management.computer.*'],
        'roles'       => [
            UserRole::IT_SUPPORT->value,
            UserRole::SYSTEM_MANAGEMENT->value,
            UserRole::ASSET_MANAGER->value,
            UserRole::PEMBINA->value,
            UserRole::QC->value,
        ],
        'children'    => [
            [
                'module_name' => 'asset_management',
                'label_key'   => 'app.menu.asset_category_ac',
                'icon'        => 'fas fa-snowflake',
                'route'       => 'asset-management.ac.index',
                'active_routes' => ['asset-management.ac.*'],
            ],
            [
                'module_name' => 'asset_management',
                'label_key'   => 'app.menu.asset_category_building_infrastructure',
                'icon'        => 'fas fa-building',
                'route'       => 'asset-management.building-infrastructure.index',
                'active_routes' => ['asset-management.building-infrastructure.*'],
            ],
            [
                'module_name' => 'asset_management',
                'label_key'   => 'app.menu.asset_category_electronic',
                'icon'        => 'fas fa-desktop',
                'route'       => 'asset-management.electronic.index',
                'active_routes' => ['asset-management.electronic.*'],
            ],
            [
                'module_name' => 'asset_management',
                'label_key'   => 'app.menu.asset_category_room_inventory',
                'icon'        => 'fas fa-chair',
                'route'       => 'asset-management.room-inventory.index',
                'active_routes' => ['asset-management.room-inventory.*'],
            ],
            [
                'module_name' => 'asset_management',
                'label_key'   => 'app.menu.asset_category_vehicle',
                'icon'        => 'fas fa-car',
                'route'       => 'asset-management.vehicle.index',
                'active_routes' => ['asset-management.vehicle.*'],
            ],
            [
                'module_name' => 'asset_management',
                'label_key'   => 'app.menu.asset_category_computer',
                'icon'        => 'fas fa-desktop',
                'route'       => 'asset-management.computer.index',
                'active_routes' => ['asset-management.computer.*'],
            ],
        ],
    ],

    [
        'module_name' => 'asset_management',
        'label_key'   => 'app.menu.asset_management',
        'icon'        => 'fas fa-boxes',
        'route'       => 'maintenance-report.index',
        'roles'       => [
            UserRole::IT_SUPPORT->value,
            UserRole::SYSTEM_MANAGEMENT->value,
            UserRole::ASSET_MANAGER->value,
            UserRole::PEMBINA->value,
            UserRole::QC->value,
        ],
        'children'    => [
            [
                'module_name' => 'maintenance_report',
                'label_key'   => 'app.menu.maintenance_report',
                'icon'        => 'fas fa-tools',
                'route'       => 'maintenance-report.index',
            ],
            [
                'module_name' => 'user_management',
                'label_key'   => 'app.menu.user_database',
                'icon'        => 'fas fa-users',
                'route'       => 'user-database.index',
            ],
            [
                'module_name' => 'user_management',
                'label_key'   => 'app.menu.login_history',
                'icon'        => 'fas fa-history',
                'route'       => 'user-database.login-history',
                'roles'       => [UserRole::ADMIN->value, UserRole::IT_SUPPORT->value, UserRole::SYSTEM_MANAGEMENT->value],
            ],
        ],
    ],

    [
        'module_name' => 'admin_blast',
        'label_key' => 'app.menu.blast_message',
        'icon'  => 'fas fa-paper-plane',
        'route' => 'admin.blast.index',
        'active_routes' => ['admin.blast.*', 'admin.announcements.*'],
        'open_for_roles' => [UserRole::IT_SUPPORT->value, UserRole::SYSTEM_MANAGEMENT->value],
        'children' => [
            [
                'label_key' => 'app.menu.whatsapp_blast',
                'icon'  => 'fab fa-whatsapp',
                'route' => 'admin.blast.whatsapp',
            ],
            [
                'label_key' => 'app.menu.arrears',
                'icon'  => 'fas fa-money-bill-wave',
                'route' => 'admin.blast.tunggakan.index',
                'module_name' => 'admin_blast',
                'active_routes' => ['admin.blast.tunggakan.*'],
            ],
            [
                'label_key' => 'app.menu.manage_phone',
                'icon'  => 'fas fa-mobile-alt',
                'route' => 'admin.blast.whatsapp.manage',
                'module_name' => 'admin_blast',
                'roles' => [
                    UserRole::IT_SUPPORT->value,
                    UserRole::SYSTEM_MANAGEMENT->value,
                    UserRole::BLASTING->value,
                ],
                'active_routes' => ['admin.blast.whatsapp.manage', 'admin.blast.whatsapp.gateway-*'],
            ],
            [
                'label_key' => 'app.menu.email_blast',
                'icon'  => 'fas fa-envelope',
                'route' => 'admin.blast.email',
            ],
            [
                'label_key' => 'app.menu.manage_email',
                'icon'  => 'fas fa-at',
                'route' => 'admin.blast.email.accounts',
                'module_name' => 'admin_blast',
                'roles' => [UserRole::IT_SUPPORT->value, UserRole::SYSTEM_MANAGEMENT->value],
                'active_routes' => ['admin.blast.email.accounts*'],
            ],
            [
                'label_key' => 'app.menu.recipient_data',
                'icon'  => 'fas fa-users',
                'route' => 'admin.blast.recipients.index',
                'module_name' => 'admin_blast',
                'active_routes' => [
                    'admin.blast.recipients.index',
                    'admin.blast.recipients.create',
                    'admin.blast.recipients.edit',
                ],
            ],
            [
                'label_key' => 'app.menu.recipient_koperasi',
                'icon'  => 'fas fa-id-badge',
                'route' => 'admin.blast.recipients.employees.index',
                'module_name' => 'admin_blast',
                'active_routes' => ['admin.blast.recipients.employees.*'],
            ],
            [
                'label_key' => 'app.menu.recipient_ypik',
                'icon'  => 'fas fa-address-card',
                'route' => 'admin.blast.recipients.employees-ypik.index',
                'module_name' => 'admin_blast',
                'active_routes' => ['admin.blast.recipients.employees-ypik.*'],
            ],
            [
                'label_key' => 'app.menu.recipient_pamjaya',
                'icon'  => 'fas fa-id-card',
                'route' => 'admin.blast.recipients.employees-ypik-pamjaya.index',
                'module_name' => 'admin_blast',
                'active_routes' => ['admin.blast.recipients.employees-ypik-pamjaya.*'],
            ],
            [
                'label_key' => 'app.menu.recipient_general',
                'icon'  => 'fas fa-address-book',
                'route' => 'admin.blast.recipients.general.index',
                'module_name' => 'admin_blast',
                'active_routes' => ['admin.blast.recipients.general.*'],
            ],

            [
                'label_key' => 'app.menu.template_blast',
                'icon'  => 'fas fa-layer-group',
                'route' => 'admin.blast.templates.index',
                'module_name' => 'blast_template',
                'active_routes' => ['admin.blast.templates.*'],
            ],
            [
                'label_key' => 'app.menu.announcement',
                'icon'  => 'fas fa-bullhorn',
                'route' => 'admin.announcements.index',
                'active_routes' => ['admin.announcements.*'],
            ],
        ],
        
    ],
    [
        'module_name' => 'admin_reminder',
        'label_key' => 'app.menu.reminders',
        'icon'  => 'fas fa-bell',
        'route' => 'admin.reminders.index',
    ],

    [
        'label_key' => 'app.menu.website_theme',
        'icon'  => 'fas fa-palette',
        'route' => 'admin.theme.index',
        'active_routes' => ['admin.theme.*'],
        'roles' => [UserRole::IT_SUPPORT->value, UserRole::SYSTEM_MANAGEMENT->value],
    ],
   

    [
        'module_name' => 'finance_report',
        'label_key'   => 'app.menu.finance',
        'icon'        => 'fas fa-chart-line',
        'route'       => 'finance.dashboard',
        'children'    => [
            [
                'label_key' => 'app.menu.finance_dashboard',
                'icon'  => 'fas fa-chart-pie',
                'route' => 'finance.dashboard',
            ],
            [
                'label_key' => 'app.menu.finance_categories',
                'icon'  => 'fas fa-tags',
                'route' => 'finance.categories.index',
                'roles' => [UserRole::IT_SUPPORT->value, UserRole::SYSTEM_MANAGEMENT->value],
            ],
            [
                'label_key' => 'app.menu.asset_depreciation',
                'icon'  => 'fas fa-calculator',
                'route' => 'finance.depreciation.index',
            ],
            [
                'label_key' => 'app.menu.asset_management',
                'icon'  => 'fas fa-boxes',
                'route' => 'asset-management.index',
                'module_name' => 'asset_management',
                'roles' => [UserRole::FINANCE->value],
                'active_routes' => ['asset-management.*'],
            ],
            [
                'label_key' => 'app.menu.input_finance_report',
                'icon'  => 'fas fa-file-invoice',
                'route' => 'finance.report.index',
                'roles' => [UserRole::FINANCE->value, UserRole::IT_SUPPORT->value, UserRole::SYSTEM_MANAGEMENT->value],
            ],
            [
                'label_key' => 'app.menu.balance_sheet',
                'icon'  => 'fas fa-balance-scale',
                'route' => 'finance.report.balance-sheet',
                'module_name' => 'finance_balance_sheet',
            ],
            [
                'label_key' => 'app.menu.profit_loss',
                'icon'  => 'fas fa-chart-area',
                'route' => 'finance.report.profit-loss',
                'module_name' => 'finance_profit_loss',
            ],
            [
                'label_key' => 'app.menu.general_ledger',
                'icon'  => 'fas fa-book-open',
                'route' => 'finance.report.general-ledger',
                'module_name' => 'finance_general_ledger',
            ],
            [
                'label_key' => 'app.menu.chart_of_accounts',
                'icon'  => 'fas fa-sitemap',
                'route' => 'finance.accounts.index',
                'roles' => [UserRole::FINANCE->value, UserRole::IT_SUPPORT->value, UserRole::SYSTEM_MANAGEMENT->value],
            ],
            [
                'label_key' => 'app.menu.snapshot_report',
                'icon'  => 'fas fa-book',
                'route' => 'finance.report.snapshots',
            ],
            [
                'label_key' => 'app.menu.invoice',
                'icon'  => 'fas fa-file-invoice-dollar',
                'route' => 'finance.invoice.index',
            ],
        ],
    ],

    [
        'label' => 'Tirta Jatik Pers',
        'icon'  => 'fas fa-book-open',
        'route' => 'tirta-jatik-pers.dashboard',
        'active_routes' => ['tirta-jatik-pers.*'],
        'roles' => [UserRole::IT_SUPPORT->value, UserRole::SYSTEM_MANAGEMENT->value],
        'children' => [
            [
                'label' => 'Dashboard',
                'icon'  => 'fas fa-th-large',
                'route' => 'tirta-jatik-pers.dashboard',
                'active_routes' => ['tirta-jatik-pers.index', 'tirta-jatik-pers.dashboard'],
            ],
            [
                'label' => 'Review Naskah',
                'icon'  => 'fas fa-file-signature',
                'route' => 'tirta-jatik-pers.review-naskah',
            ],
            [
                'label' => 'Buku Terbit',
                'icon'  => 'fas fa-book',
                'route' => 'tirta-jatik-pers.buku-terbit',
            ],
            [
                'label' => 'Pengguna',
                'icon'  => 'fas fa-users',
                'route' => 'tirta-jatik-pers.pengguna',
            ],
            [
                'label' => 'Kelola Banner',
                'icon'  => 'fas fa-images',
                'route' => 'tirta-jatik-pers.banner',
            ],
            [
                'label' => 'Kelola Langganan',
                'icon'  => 'fas fa-crown',
                'route' => 'tirta-jatik-pers.langganan',
            ],
            [
                'label' => 'Halaman Utama',
                'icon'  => 'fas fa-home',
                'route' => 'tirta-jatik-pers.katalog',
            ],
        ],
    ],

    [
        'label_key' => 'app.menu.logout',
        'icon'  => 'fas fa-sign-out-alt',
        'route' => 'logout',
    ],
]);
