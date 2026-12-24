<!-- Navbar -->
<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
        </li>
<?php if (login_event() === 'tahunbaru') : ?>
        <!-- lencana edisi Januari (assets/nds/tahunbaru/nds-tahunbaru.css) -->
        <li class="nav-item d-none d-sm-flex align-items-center">
            <span class="thb-lencana" aria-hidden="true"><small>HAPPY NEW YEAR</small><b><?= tahun_baru_angka(); ?></b></span>
        </li>
<?php endif; ?>

    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
        <li class="nav-item dropdown">
            <a class="nav-link" data-toggle="dropdown" href="#" id="notifBellBtn">
                <i class="far fa-bell"></i>
                <span class="badge badge-danger navbar-badge" id="notifBadge" style="display:none;">0</span>
            </a>
            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                <span class="dropdown-item dropdown-header">Recent Changes</span>
                <div class="dropdown-item" style="padding-top:4px;padding-bottom:4px;">
                    <input type="text" id="notifSearch" class="form-control form-control-sm" placeholder="Search activity, doc number, user..." autocomplete="off">
                </div>
                <div class="dropdown-divider"></div>
                <div id="notifList" style="max-height:320px;overflow-y:auto;">
                    <span class="dropdown-item text-center text-muted" style="font-size:12px;">Loading...</span>
                </div>
            </div>
        </li>
        <li class="nav-item">
            <a href="<?= base_url('/landingpage'); ?>"  class="nav-link" >
                <i class="fa fa-home" aria-hidden="true"></i>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" data-widget="fullscreen" href="#" role="button">
                <i class="fas fa-expand-arrows-alt"></i>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#" role="button" data-toggle="modal" data-target="#logoutModal">
                <i class="fas fa-user"></i>
            </a>
        </li>
    </ul>
</nav>
<!-- /.navbar -->

<style>
/* ── Sidebar NDS: navy + emas, sama dengan navbar ap_dev (module/css/app-navbar.css) ── */
.main-sidebar {
    background: #0b1d4a !important;
    box-shadow: inset -2px 0 0 rgba(229,169,19,.9), 4px 0 15px rgba(5,15,40,.45) !important;   /* garis emas di tepi kanan */
}

.brand-link {
    background: #0b1d4a !important;
    border-bottom: 1px solid rgba(255,255,255,.06) !important;
    padding: 0 12px !important;
    height: 50px;                      /* = tinggi navbar atas (header.php), supaya garis bawahnya sejajar */
    box-sizing: border-box;
    display: flex !important;
    align-items: center;
    transition: background .25s;
    position: relative;
    overflow: hidden;
}
.brand-link::after {
    content: '';
    position: absolute;
    bottom: 0; left: 0; right: 0;
    height: 2px;
    background: linear-gradient(90deg, transparent, #e5a913, transparent);   /* garis emas di bawah brand */
}
.brand-link:hover { background: #10265e !important; }

/* Logo NDS: ikon di kotak putih membulat (sama dgn navbar ap_dev) */
.brand-link .brand-image {
    background: #fff;
    border: 0 !important;
    border-radius: 8px !important;
    padding: 3px;
    object-fit: contain;
    box-shadow: 0 2px 8px rgba(0,0,0,.28) !important;
    width: 34px !important;
    height: 34px !important;
    max-height: none !important;
    margin-top: 0 !important;
    transition: box-shadow .25s;
}
.brand-link:hover .brand-image {
    box-shadow: 0 0 14px rgba(229,169,19,.55) !important;
}

/* Brand text block */
.brand-text {
    display: inline-flex !important;
    flex-direction: column !important;
    line-height: 1.1 !important;
    vertical-align: middle !important;
}
.brand-name {
    color: #ffffff !important;
    font-size: 16px !important;
    font-weight: 800 !important;
    letter-spacing: 1.5px !important;
    text-transform: uppercase;
}
.brand-sub {
    color: rgba(255,255,255,.6) !important;
    font-size: 9.5px !important;
    font-weight: 400 !important;
    letter-spacing: .8px !important;
    text-transform: uppercase;
    margin-top: 1px;
}

/* Nav header */
.nav-header {
    color: #e5a913 !important;
    font-size: 10px !important;
    font-weight: 700 !important;
    letter-spacing: 1.5px !important;
    text-transform: uppercase !important;
    padding: 10px 16px 4px !important;
}
/* MAIN MENU dibungkus tautan ke ERP -> padding tautannya dibuang supaya tidak dobel */
.nav-sidebar > a.nav-link { padding: 0 !important; margin: 0 6px !important; }
.nav-sidebar > a.nav-link:hover { background: transparent !important; }
.nav-sidebar > a.nav-link:hover .nav-header { color: #f6c445 !important; }
.sidebar nav.mt-2 { margin-top: 2px !important; }

/* Nav link */
.nav-sidebar .nav-link {
    border-radius: 6px !important;
    margin: 1px 6px !important;
    padding: 7px 10px !important;
    color: rgba(255,255,255,.86) !important;
    transition: all .18s ease !important;
    font-size: 14px !important;
}
.nav-sidebar .nav-link:hover {
    background: rgba(255,255,255,.12) !important;
    color: #fff !important;
}
/* menu aktif: latar putih tipis + garis emas di kiri (navbar ap_dev: garis emas di bawah) */
.nav-sidebar .nav-link.active,
.nav-sidebar .nav-item > .nav-link.active {
    background: rgba(255,255,255,.12) !important;
    color: #fff !important;
    box-shadow: inset 3px 0 0 #e5a913 !important;
}
/* submenu = panel navy, makin dalam makin terang (seperti dropdown navbar ap_dev) */
.nav-sidebar .nav-treeview { background: #10265e; border-radius: 8px; margin: 2px 6px 4px; padding: 3px 0; }
.nav-sidebar .nav-treeview .nav-treeview { background: #15306f; }
.nav-sidebar .nav-treeview .nav-treeview .nav-treeview { background: #1a3a80; }

/* Icon warna */
.nav-sidebar .nav-icon { color: rgba(255,255,255,.72) !important; }
.nav-sidebar .nav-link:hover .nav-icon,
.nav-sidebar .nav-link.active .nav-icon { color: #fff !important; }

/* Treeview arrow */
.nav-sidebar .nav-link > .right { color: rgba(255,255,255,.45) !important; transition: transform .2s; }
.nav-sidebar .nav-link:hover > .right, .nav-sidebar .menu-open > .nav-link > .right { color: #e5a913 !important; }

/* Search box: kotak membulat navy, bercahaya emas saat diketik */
.sidebar .form-inline .input-group {
    background: rgba(255,255,255,.06) !important;
    border-radius: 10px !important;
    border: 1px solid rgba(255,255,255,.14) !important;
    box-shadow: inset 0 1px 2px rgba(0,0,0,.25);
    overflow: hidden !important;
    margin: 12px 12px 4px !important;
    width: calc(100% - 24px) !important;
    transition: border-color .15s, box-shadow .15s, background .15s;
}
.sidebar .form-inline .input-group:focus-within {
    background: rgba(255,255,255,.1) !important;
    border-color: rgba(229,169,19,.85) !important;
    box-shadow: 0 0 0 3px rgba(229,169,19,.18);
}
.form-control-sidebar {
    background: transparent !important;
    border: none !important;
    color: #fff !important;
    font-size: 13px !important;
    height: 36px !important;
    padding-left: 12px !important;
}
.form-control-sidebar:focus { box-shadow: none !important; }
.form-control-sidebar::placeholder { color: rgba(255,255,255,.45) !important; }
.btn-sidebar { background: transparent !important; color: rgba(255,255,255,.6) !important; height: 36px; border: 0 !important; }
.sidebar .form-inline .input-group:focus-within .btn-sidebar { color: #e5a913 !important; }

/* Sidebar TETAP di tempat & selalu setinggi layar (PC/laptop): dulu navy-nya bisa berhenti
   sebelum footer di halaman panjang. Isi menu yang lebih panjang dari layar digulir di dalam sidebar.
   Di HP (< 992px) sidebar memakai perilaku geser bawaan AdminLTE. */
@media (min-width: 992px) {
    .main-sidebar { position: fixed !important; top: 0; bottom: 0; height: 100vh !important; min-height: 0 !important; }
    .main-sidebar .sidebar { height: calc(100vh - 50px) !important; overflow-y: auto; overflow-x: hidden; }
}

/* Scrollbar tipis */
.sidebar::-webkit-scrollbar { width: 4px; }
.sidebar::-webkit-scrollbar-track { background: transparent; }
.sidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.15); border-radius: 4px; }

/* ── Sidebar Search Results ── */
.sidebar-search-results .list-group {
    left: 12px !important; right: 12px !important; width: auto !important;
    margin-top: 4px;
    border-radius: 10px;
    overflow: hidden;
    border: 1px solid rgba(229,169,19,.35);
    box-shadow: 0 14px 30px -8px rgba(0,0,0,.65);
}
.sidebar-search-results {
    background: #10265e !important;
    border: 1px solid rgba(255,255,255,.08) !important;
    box-shadow: 0 6px 20px rgba(0,0,0,0.6) !important;
}
.sidebar-search-results .list-group-item {
    background: #10265e !important;
    color: rgba(255,255,255,.86) !important;
    border-color: rgba(255,255,255,.06) !important;
}
.sidebar-search-results .list-group-item { padding: 8px 12px !important; }
.sidebar-search-results .list-group-item:hover,
.sidebar-search-results .list-group-item:focus {
    background: #1d3c8a !important;      /* PADAT, bukan transparan */
    box-shadow: inset 3px 0 0 #e5a913;
    color: #fff !important;
}
.sidebar-search-results .list-group-item .search-title {
    color: #e8eeff !important;
    font-weight: 600 !important;
    font-size: 13px !important;
}
.sidebar-search-results .list-group-item .search-path {
    color: #e5a913 !important;
    font-size: 11px !important;
}
</style>
<?php if (login_event() === 'natal') : ?>
<!-- hiasan edisi Desember/Natal (helpers/tampilan_helper.php) -->
<link rel="stylesheet" href="<?= base_url('assets/nds/natal/nds-natal.css'); ?>?v=<?= @filemtime(FCPATH . 'assets/nds/natal/nds-natal.css'); ?>">
<?php endif; ?>
<?php if (login_event() === 'tahunbaru') : ?>
<!-- hiasan edisi Januari/Tahun Baru (helpers/tampilan_helper.php) -->
<link rel="stylesheet" href="<?= base_url('assets/nds/tahunbaru/nds-tahunbaru.css'); ?>?v=<?= @filemtime(FCPATH . 'assets/nds/tahunbaru/nds-tahunbaru.css'); ?>">
<style>:root { --thb-tahun: "<?= tahun_baru_angka(); ?>"; }</style>
<script src="<?= base_url('assets/nds/tahunbaru/nds-tahunbaru.js'); ?>?v=<?= @filemtime(FCPATH . 'assets/nds/tahunbaru/nds-tahunbaru.js'); ?>" defer></script>
<?php endif; ?>

<!-- Main Sidebar Container -->
<aside class="main-sidebar elevation-4">
    <!-- Brand Logo -->
    <a href="#" class="brand-link">
        <img src="<?= base_url('assets/nds/icon-64.png?v=2') ?>" alt="NDS" class="brand-image">
        <span class="brand-text ml-2">
            <span class="brand-name">NDS</span>
            <span class="brand-sub">Account Receivable</span>
        </span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">


        <!-- SidebarSearch Form -->
        <div class="form-inline">
            <div class="input-group" data-widget="sidebar-search">
                <input class="form-control form-control-sidebar" type="search" placeholder="Search menu..." aria-label="Search menu">
                <div class="input-group-append">
                    <button class="btn btn-sidebar">
                        <i class="fas fa-search fa-fw"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <!-- Add icons to the links using the .nav-icon class
                   with font-awesome or any other icon font library -->
                   <a href="http://10.10.5.62:8080/erp/" class="nav-link"><li class="nav-header">MAIN MENU</li></a>
                   
                   <li class="nav-item has-treeview">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-user-cog"></i>
                        <p>
                            Admin
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>

                    <!-- Submenu user_access_1 -->
                    <ul class="nav nav-treeview" style="margin-left: 8px;">
                        <?php foreach ($user_access_1 as $ua_1) : ?>
                            <li class="nav-item">
                                <a href="<?= base_url($ua_1['base_url']); ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon" style="font-size:8px;"></i>
                                    <p><?= $ua_1['menu']; ?></p>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>

                    <!-- Folder Collapsible untuk Master -->
                    <ul class="nav nav-treeview" style="margin-left: 8px;">
                        <li class="nav-item">
                            <a href="javascript:void(0);" class="nav-link folder-toggle" data-target="menu_master">
                                <i class="fas fa-folder nav-icon" id="icon_menu_master"></i>
                                <p>
                                    Master
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>

                            <ul class="nav nav-treeview collapse folder-content" id="menu_master" style="margin-left: 8px;">
                                <?php foreach ($user_access_7 as $ua_7) : ?>
                                    <li class="nav-item">
                                        <a href="<?= base_url($ua_7['base_url']); ?>" class="nav-link">
                                            <i class="far fa-circle nav-icon" style="font-size:8px;"></i>
                                            <p><?= $ua_7['menu']; ?></p>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </li>
                    </ul>
                </li>


                <li class="nav-item has-treeview">
                    <a href="#" class="nav-link">
                        <i class="fas fa-file-invoice nav-icon"></i>
                        <p>
                            Invoice
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>

                    <ul class="nav nav-treeview" style="margin-left: 8px;">
                        <?php
                        $kategori = [
                            'invoice' => 'Invoice',
                            'proforma_invoice' => 'Proforma Invoice',
                            'return_invoice' => 'Return Invoice',
                            // 'dp_invoice' => 'DP-CBD Invoice',
                            'debitnote' => 'Debit Note',
                            'projection' => 'Projection'
                        ];

                        foreach ($kategori as $key => $label) :
                            $has_access = array_filter($user_access_2, function ($ua) use ($key) {
                                return $ua['ctg_menu'] == $key;
                            });
                            if (!empty($has_access)) :
                                $folderId = "menu_" . $key;
                                ?>
                                <li class="nav-item">
                                    <a href="javascript:void(0);" class="nav-link folder-toggle" data-target="<?= $folderId ?>">
                                        <i class="fas fa-folder nav-icon" id="icon_<?= $folderId ?>"></i>
                                        <p><?= $label ?><i class="fas fa-angle-left right"></i></p>
                                    </a>
                                    <ul class="nav nav-treeview folder-content collapse" id="<?= $folderId ?>" style="margin-left: 8px;">
                                        <?php foreach ($has_access as $ua_2) : ?>
                                            <li class="nav-item">
                                                <a href="<?= base_url($ua_2['base_url']); ?>" class="nav-link">
                                                    <i class="far fa-circle nav-icon" style="font-size:8px;"></i>
                                                    <p><?= $ua_2['menu']; ?></p>
                                                </a>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </li>
                            <?php endif;
                        endforeach; ?>
                    </ul>
                </li>



                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="fas fa-receipt nav-icon"></i>
                        <p>
                            Kwitansi
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <?php foreach ($user_access_5 as $ua_5) : ?>
                        <ul class="nav nav-treeview" style="margin-left: 8px;">
                            <li class="nav-item">
                                <a href="<?= base_url($ua_5['base_url']); ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon" style="font-size:8px;"></i>
                                    <p><?= $ua_5['menu']; ?></p>
                                </a>
                            </li>
                        </ul>
                    <?php endforeach; ?>
                </li>

                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-money-check-alt"></i>
                        <p>
                            Alokasi
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <?php foreach ($user_access_6 as $ua_6) : ?>
                        <ul class="nav nav-treeview" style="margin-left: 8px;">
                            <li class="nav-item">
                                <a href="<?= base_url($ua_6['base_url']); ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon" style="font-size:8px;"></i>
                                    <p><?= $ua_6['menu']; ?></p>
                                </a>
                            </li>
                        </ul>
                    <?php endforeach; ?>
                </li>

                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-thumbs-up"></i>
                        <p>
                            Approval
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview" style="margin-left: 8px;">

                        <!-- First Approve -->
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="fas fa-check-circle nav-icon"></i>
                                <p>
                                    First Approval
                                    <i class="fas fa-angle-left right"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview" style="margin-left: 0;">
                                <li class="nav-item">
                                    <a href="<?= base_url('arnag/first_approvalinvoice'); ?>" class="nav-link">
                                        <i class="far fa-circle nav-icon" style="font-size:8px;"></i>
                                        <p>Approval Invoice</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="<?= base_url('arnag/first_approvalinvoice_manual'); ?>" class="nav-link">
                                        <i class="far fa-circle nav-icon" style="font-size:8px;"></i>
                                        <p>Approval Invoice Manual</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="<?= base_url('arnag/first_approval_debitnote'); ?>" class="nav-link">
                                        <i class="far fa-circle nav-icon" style="font-size:8px;"></i>
                                        <p>Approval Debit Note</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <!-- DP & CBD sudah jadi bagian Proforma Invoice, jadi
                                         approval-nya pun satu layar. -->
                                    <a href="<?= base_url('arnag/first_approval_proformainvoice'); ?>" class="nav-link">
                                        <i class="far fa-circle nav-icon" style="font-size:8px;"></i>
                                        <p>Approval Proforma Invoice</p>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <!-- Secondary Approval -->
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="fas fa-check-double nav-icon"></i>
                                <p>
                                    Second Approval
                                    <i class="fas fa-angle-left right"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview" style="margin-left: 0;">
                                <?php foreach ($user_access_4 as $ua_4) : ?>
                                <li class="nav-item">
                                    <a href="<?= base_url($ua_4['base_url']); ?>" class="nav-link">
                                        <i class="far fa-circle nav-icon" style="font-size:8px;"></i>
                                        <p><?= $ua_4['menu']; ?></p>
                                    </a>
                                </li>
                                <?php endforeach; ?>
                            </ul>
                        </li>

                    </ul>
                </li>

                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-history"></i>
                        <p>
                            Reverse Document
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <?php foreach ($user_access_reverse as $ua_rvs) : ?>
                        <ul class="nav nav-treeview" style="margin-left: 8px;">
                            <li class="nav-item">
                                <a href="<?= base_url($ua_rvs['base_url']); ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon" style="font-size:8px;"></i>
                                    <p><?= $ua_rvs['menu']; ?></p>
                                </a>
                            </li>
                        </ul>
                    <?php endforeach; ?>
                </li>



                <li class="nav-header">REPORT AR</li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-book"></i>
                        <p>
                            Report
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <?php
                    // Unearned Revenue duduk tepat DI ATAS Projection - di bawah
                    // laporan mendatar lainnya. Tempatnya dipastikan di sini, bukan
                    // diserahkan ke urutan baris database: query menunya memang
                    // tidak memakai ORDER BY, jadi urutannya tidak bisa dipegang.
                    //
                    // Markupnya dirakit sekali di sini lalu dicetak di tempatnya;
                    // begitu tercetak isinya dikosongkan, supaya tidak muncul dua
                    // kali kalau nanti ada cabang lain yang ikut mencetaknya.
                    $um_html = '';
                    foreach ($user_access_3 as $ua_cari) {
                        if (strpos($ua_cari['base_url'], 'frm_report_uang_muka') !== false) {
                            $um_html = '<ul class="nav nav-treeview" style="margin-left: 8px;">'
                                . '<li class="nav-item">'
                                . '<a href="' . base_url($ua_cari['base_url']) . '" class="nav-link">'
                                . '<i class="far fa-circle nav-icon" style="font-size:8px;"></i>'
                                . '<p>Unearned Revenue</p>'
                                . '</a></li></ul>';
                            break;
                        }
                    }
                    ?>

                    <?php foreach ($user_access_3 as $ua_3) : ?>
                        <?php if (strpos($ua_3['base_url'], 'projection_report') !== false && strpos($ua_3['base_url'], 'history') === false) : ?>

                        <?= $um_html; ?><?php $um_html = ''; ?>

                        <!-- Projection → 2 sub-menu -->
                        <ul class="nav nav-treeview" style="margin-left: 8px;">
                            <li class="nav-item">
                                <a href="#" class="nav-link">
                                    <i class="fas fa-chart-bar nav-icon"></i>
                                    <p>
                                        Projection
                                        <i class="fas fa-angle-left right"></i>
                                    </p>
                                </a>
                                <ul class="nav nav-treeview" style="margin-left: 0;">
                                    <li class="nav-item">
                                        <a href="<?= base_url($ua_3['base_url']); ?>" class="nav-link">
                                            <i class="far fa-circle nav-icon" style="font-size:8px;"></i>
                                            <p>Projection Report</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="<?= base_url('report/history_projection_report'); ?>" class="nav-link">
                                            <i class="far fa-circle nav-icon" style="font-size:8px;"></i>
                                            <p>History Projection</p>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                        </ul>

                        <?php elseif (strpos($ua_3['base_url'], 'history_projection') !== false) : ?>
                        <?php // sudah ditampilkan di bawah Projection, skip ?>

                        <?php elseif (strpos($ua_3['base_url'], 'frm_report_uang_muka') !== false) : ?>
                        <?php // sudah dicetak tepat di atas Projection - skip ?>

                        <?php else : ?>
                        <ul class="nav nav-treeview" style="margin-left: 8px;">
                            <li class="nav-item">
                                <a href="<?= base_url($ua_3['base_url']); ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon" style="font-size:8px;"></i>
                                    <p><?= $ua_3['menu']; ?></p>
                                </a>
                            </li>
                        </ul>
                        <?php endif; ?>
                    <?php endforeach; ?>
                    <?php // Kalau user-nya tidak punya menu Projection, belum sempat
                          // tercetak di atas - jadi ditaruh di ujung daftarnya. ?>
                    <?= $um_html; ?>
                </li>

                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-book"></i>
                        <p>
                            Corporate Report
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                        <?php foreach ($user_access_corporate as $ua_c) : ?>
                        <ul class="nav nav-treeview" style="margin-left: 8px;">
                            <li class="nav-item">
                                <a href="<?= base_url($ua_c['base_url']); ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon" style="font-size:8px;"></i>
                                    <p><?= $ua_c['menu']; ?></p>
                                </a>
                            </li>
                        </ul>
                    <?php endforeach; ?>
                </li>

            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>

<!-- Control Sidebar -->
<aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
</aside>

<script>
(function() {
    var LS_KEY = 'dsb_notif_last_seen_id';
    var lastSeenId    = parseInt(localStorage.getItem(LS_KEY) || '0', 10);
    var latestKnownId = lastSeenId;
    var unreadCount   = 0;
    var isFirstVisit  = (lastSeenId === 0);

    var notifBadge  = document.getElementById('notifBadge');
    var notifList   = document.getElementById('notifList');
    var notifBtn    = document.getElementById('notifBellBtn');
    var notifSearch = document.getElementById('notifSearch');
    if (!notifBadge || !notifList || !notifBtn) return;

    function fmtTime(dt) {
        try {
            var months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
            var p = dt.split(/[- :]/);
            return p[2] + ' ' + months[parseInt(p[1], 10) - 1] + ' ' + p[0] + ' ' + p[3] + ':' + p[4] + ':' + p[5];
        } catch (e) { return dt; }
    }

    function rowHtml(r) {
        return '<div class="dropdown-item" style="white-space:normal;font-size:12px;border-bottom:1px solid #f0f0f0;">' +
            '<div><b>' + (r.activity || '-') + '</b> &mdash; ' + (r.doc_number || '-') + '</div>' +
            '<div class="text-muted" style="font-size:11px;">' + (r.nama || '-') + ' &middot; ' + fmtTime(r.tanggal_input) + '</div>' +
            '</div>';
    }

    function renderList(rows, emptyMessage) {
        if (!rows.length) {
            notifList.innerHTML = '<span class="dropdown-item text-center text-muted" style="font-size:12px;">' + emptyMessage + '</span>';
            return;
        }
        notifList.innerHTML = rows.map(rowHtml).join('');
    }

    // Daftar normal (terbaru + live update lewat SSE), dicache terpisah dari hasil search
    // supaya waktu kotak search dikosongkan kita bisa balik tanpa fetch ulang.
    var normalRows  = [];
    var searchMode  = false;
    var searchTimer = null;

    function renderInitial(rows) {
        normalRows = rows;
        renderList(normalRows, 'No changes yet.');
    }

    function prependRows(rows) {
        normalRows = rows.concat(normalRows).slice(0, 50);
        if (!searchMode) renderList(normalRows, 'No changes yet.');
    }

    function runSearch(q) {
        notifList.innerHTML = '<span class="dropdown-item text-center text-muted" style="font-size:12px;">Searching...</span>';
        fetch('<?= base_url("landingpage/notif_search"); ?>?q=' + encodeURIComponent(q))
            .then(function(res) { return res.json(); })
            .then(function(res) {
                if (!res.status) return;
                renderList(res.data, 'No matching results.');
            })
            .catch(function() {
                notifList.innerHTML = '<span class="dropdown-item text-center text-muted" style="font-size:12px;">Search failed.</span>';
            });
    }

    if (notifSearch) {
        notifSearch.addEventListener('click', function(e) { e.stopPropagation(); });
        notifSearch.addEventListener('input', function() {
            var q = this.value.trim();
            clearTimeout(searchTimer);
            if (!q) {
                searchMode = false;
                renderList(normalRows, 'No changes yet.');
                return;
            }
            searchTimer = setTimeout(function() {
                searchMode = true;
                runSearch(q);
            }, 300);
        });
    }

    function updateBadge() {
        if (unreadCount > 0) {
            notifBadge.style.display = 'inline-block';
            notifBadge.textContent = unreadCount > 99 ? '99+' : unreadCount;
        } else {
            notifBadge.style.display = 'none';
        }
    }

    fetch('<?= base_url("landingpage/notif_list"); ?>?since_id=' + lastSeenId)
        .then(function(res) { return res.json(); })
        .then(function(res) {
            if (!res.status) return;
            renderInitial(res.data);
            if (res.data.length) {
                latestKnownId = Math.max.apply(null, res.data.map(function(r) { return parseInt(r.id, 10); }));
            }
            if (isFirstVisit) {
                lastSeenId = latestKnownId;
                localStorage.setItem(LS_KEY, lastSeenId);
            } else {
                unreadCount = res.unread;
                updateBadge();
            }
            connectStream();
        })
        .catch(function() {
            notifList.innerHTML = '<span class="dropdown-item text-center text-muted" style="font-size:12px;">Failed to load notifications.</span>';
            connectStream();
        });

    notifBtn.addEventListener('click', function() {
        if (latestKnownId > lastSeenId) {
            lastSeenId = latestKnownId;
            localStorage.setItem(LS_KEY, lastSeenId);
        }
        unreadCount = 0;
        updateBadge();
        if (notifSearch) {
            notifSearch.value = '';
            clearTimeout(searchTimer);
            searchMode = false;
            renderList(normalRows, 'No changes yet.');
        }
    });

    function connectStream() {
        if (!window.EventSource) return;
        var es = new EventSource('<?= base_url("landingpage/notif_stream"); ?>?since_id=' + latestKnownId);
        es.onmessage = function(ev) {
            try {
                var payload = JSON.parse(ev.data);
                if (payload.rows && payload.rows.length) {
                    prependRows(payload.rows);
                    latestKnownId = payload.last_id;
                    unreadCount += payload.rows.length;
                    updateBadge();
                }
            } catch (e) {}
        };
    }
})();
</script>
<!-- /.control-sidebar -->