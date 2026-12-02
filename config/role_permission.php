<?php

use App\Enums\Portal\PortalPermission;
use App\Enums\User\UserRole;

return [

    /* ===============================
     | IT SUPPORT (SUPERADMIN)
     =============================== */
    UserRole::IT_SUPPORT->value => PortalPermission::cases(),

    /* ===============================
     | SISTEM MANAGEMENT (ROOT SYSTEM)
     =============================== */
    UserRole::SYSTEM_MANAGEMENT->value => PortalPermission::cases(),

    /* ===============================
     | ADMIN
     =============================== */
    UserRole::ADMIN->value => [
        // ANNOUNCEMENT
        PortalPermission::ADMIN_ANNOUNCEMENT_READ,
        PortalPermission::ADMIN_ANNOUNCEMENT_CREATE,

        // REMINDER
        PortalPermission::ADMIN_REMINDER_READ,
        PortalPermission::ADMIN_REMINDER_SEND,

        // BLAST
        PortalPermission::ADMIN_BLAST_READ,
        PortalPermission::ADMIN_BLAST_SEND,

        // BLAST RECIPIENT
        PortalPermission::BLAST_RECIPIENT_READ,
        PortalPermission::BLAST_RECIPIENT_CREATE,
        PortalPermission::BLAST_RECIPIENT_UPDATE,
        PortalPermission::BLAST_RECIPIENT_IMPORT,
        PortalPermission::BLAST_RECIPIENT_DELETE,

        // BLAST TEMPLATE
        PortalPermission::BLAST_TEMPLATE_READ,
        PortalPermission::BLAST_TEMPLATE_CREATE,
        PortalPermission::BLAST_TEMPLATE_UPDATE,
        PortalPermission::BLAST_TEMPLATE_DELETE,
    ],

    /* ===============================
     | BLASTING (BLAST ONLY)
     =============================== */
    UserRole::BLASTING->value => [
        // BLAST
        PortalPermission::ADMIN_BLAST_READ,
        PortalPermission::ADMIN_BLAST_SEND,

        // BLAST RECIPIENT
        PortalPermission::BLAST_RECIPIENT_READ,
        PortalPermission::BLAST_RECIPIENT_CREATE,
        PortalPermission::BLAST_RECIPIENT_UPDATE,
        PortalPermission::BLAST_RECIPIENT_IMPORT,
        PortalPermission::BLAST_RECIPIENT_DELETE,

        // BLAST TEMPLATE
        PortalPermission::BLAST_TEMPLATE_READ,
        PortalPermission::BLAST_TEMPLATE_CREATE,
        PortalPermission::BLAST_TEMPLATE_UPDATE,
        PortalPermission::BLAST_TEMPLATE_DELETE,
    ],

    /* ===============================
     | ASSET MANAGER
     =============================== */
    UserRole::ASSET_MANAGER->value => [
        PortalPermission::ASSET_MANAGEMENT_READ,
        PortalPermission::ASSET_MANAGEMENT_CREATE,
        PortalPermission::ASSET_MANAGEMENT_UPDATE,
        PortalPermission::ASSET_MANAGEMENT_DELETE,
        PortalPermission::MAINTENANCE_REPORT_READ,
        PortalPermission::MAINTENANCE_REPORT_UPDATE,
        PortalPermission::MAINTENANCE_REPORT_UPDATE_STATUS,
        PortalPermission::MAINTENANCE_REPORT_DELETE,
    ],

    /* ===============================
     | FINANCE
     =============================== */
    UserRole::FINANCE->value => [
        PortalPermission::ASSET_MANAGEMENT_READ,
        PortalPermission::ASSET_MANAGEMENT_CREATE,
        PortalPermission::ASSET_MANAGEMENT_UPDATE,
        PortalPermission::ASSET_MANAGEMENT_DELETE,
        PortalPermission::FINANCE_DEPRECIATION_READ,
        PortalPermission::FINANCE_DEPRECIATION_CALCULATE,
        PortalPermission::FINANCE_REPORT_READ,
        PortalPermission::FINANCE_REPORT_GENERATE,
        PortalPermission::FINANCE_BALANCE_SHEET_READ,
        PortalPermission::FINANCE_PROFIT_LOSS_READ,
        PortalPermission::FINANCE_GENERAL_LEDGER_READ,
        PortalPermission::FINANCE_INVOICE_READ,
        PortalPermission::FINANCE_INVOICE_CREATE,
        PortalPermission::FINANCE_INVOICE_UPDATE,
        PortalPermission::FINANCE_INVOICE_DELETE,
        PortalPermission::FINANCE_INVOICE_NOTE,
    ],

    /* ===============================
     | PEMBINA (READ-ONLY ALL FEATURES)
     =============================== */
    UserRole::PEMBINA->value => [
        PortalPermission::ASSET_MANAGEMENT_READ,
        PortalPermission::MAINTENANCE_REPORT_READ,
        PortalPermission::USER_MANAGEMENT_READ,
        PortalPermission::FINANCE_DEPRECIATION_READ,
        PortalPermission::FINANCE_REPORT_READ,
        PortalPermission::FINANCE_BALANCE_SHEET_READ,
        PortalPermission::FINANCE_PROFIT_LOSS_READ,
        PortalPermission::FINANCE_GENERAL_LEDGER_READ,
        PortalPermission::FINANCE_INVOICE_READ,
        PortalPermission::ADMIN_ANNOUNCEMENT_READ,
        PortalPermission::ADMIN_REMINDER_READ,
        PortalPermission::ADMIN_BLAST_READ,
        PortalPermission::BLAST_RECIPIENT_READ,
        PortalPermission::BLAST_TEMPLATE_READ,
        PortalPermission::KOPERASI_DASHBOARD_READ,
        PortalPermission::KOPERASI_ANGGOTA_READ,
        PortalPermission::KOPERASI_SIMPANAN_READ,
        PortalPermission::KOPERASI_PINJAMAN_READ,
        PortalPermission::KOPERASI_KAS_USAHA_READ,
        PortalPermission::KOPERASI_LAPORAN_READ,
        PortalPermission::KOPERASI_PENGAWAS_READ,
        PortalPermission::KOPERASI_ACTIVITY_LOG_READ,
    ],

    /* ===============================
     | QC (READ-ONLY ASSET & MAINTENANCE REPORT)
     =============================== */
    UserRole::QC->value => [
        PortalPermission::ASSET_MANAGEMENT_READ,
        PortalPermission::MAINTENANCE_REPORT_READ,
    ],

    /* ===============================
     | ADMIN KOPERASI (ISOLATED TO KOPERASI)
     =============================== */
    UserRole::ADMIN_KOPERASI->value => [
        PortalPermission::KOPERASI_DASHBOARD_READ,
        PortalPermission::KOPERASI_ANGGOTA_READ,
        PortalPermission::KOPERASI_ANGGOTA_WRITE,
        PortalPermission::KOPERASI_SIMPANAN_READ,
        PortalPermission::KOPERASI_SIMPANAN_WRITE,
        PortalPermission::KOPERASI_PINJAMAN_READ,
        PortalPermission::KOPERASI_PINJAMAN_WRITE,
        PortalPermission::KOPERASI_PELUNASAN_READ,
        PortalPermission::KOPERASI_PELUNASAN_WRITE,
        PortalPermission::KOPERASI_KAS_USAHA_READ,
        PortalPermission::KOPERASI_KAS_USAHA_WRITE,
        PortalPermission::KOPERASI_LAPORAN_READ,
        PortalPermission::KOPERASI_PENGATURAN_READ,
        PortalPermission::KOPERASI_PENGATURAN_WRITE,
        PortalPermission::KOPERASI_VERIFIKASI_READ,
        PortalPermission::KOPERASI_VERIFIKASI_WRITE,
        PortalPermission::KOPERASI_SURAT_KETENTUAN_READ,
        PortalPermission::KOPERASI_SURAT_KETENTUAN_WRITE,
        PortalPermission::KOPERASI_ACTIVITY_LOG_READ,
    ],

    /* ===============================
     | ADMIN PELUNASAN KOPERASI
     =============================== */
    UserRole::ADMIN_PELUNASAN->value => [
        PortalPermission::KOPERASI_PELUNASAN_READ,
        PortalPermission::KOPERASI_PELUNASAN_WRITE,
    ],

    /* ===============================
     | PENGAWAS KOPERASI (READ-ONLY KOPERASI)
     =============================== */
    UserRole::PENGAWAS_KOPERASI->value => [
        PortalPermission::KOPERASI_PENGAWAS_READ,
    ],

    /* ===============================
     | ANGGOTA KOPERASI (PORTAL ANGGOTA)
     =============================== */
    UserRole::ANGGOTA_KOPERASI->value => [
        PortalPermission::KOPERASI_MEMBER_READ,
        PortalPermission::KOPERASI_MEMBER_WRITE,
    ],
];
