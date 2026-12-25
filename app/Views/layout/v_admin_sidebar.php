<?php
$uri      = service('uri');
$seg1     = strtolower((string) $uri->getSegment(1));
$role     = (string) (session()->get('role') ?? '');
$isActive = static fn (array $segs): bool => in_array($seg1, $segs, true);

$groups = [
    [
        'label' => 'Ikhtisar',
        'items' => [
            ['route' => 'monitoring', 'match' => ['monitoring'], 'icon' => 'bi-speedometer2', 'title' => 'Monitoring Kelengkapan'],
        ],
    ],
];

if ($role === 'admin') {
    $groups[] = [
        'label' => 'Keuangan & Anggaran',
        'items' => [
            ['route' => 'dipa', 'match' => ['dipa'], 'icon' => 'bi-file-earmark-ruled', 'title' => 'DIPA'],
            ['route' => 'rkakl', 'match' => ['rkakl'], 'icon' => 'bi-clipboard2-data', 'title' => 'RKA-KL'],
            ['route' => 'neraca', 'match' => ['neraca'], 'icon' => 'bi-bank', 'title' => 'Neraca Keuangan'],
            ['route' => 'calk', 'match' => ['calk'], 'icon' => 'bi-journal-bookmark', 'title' => 'CALK'],
            ['route' => 'realisasianggaran', 'match' => ['realisasianggaran'], 'icon' => 'bi-bar-chart-line', 'title' => 'Realisasi Anggaran'],
            ['route' => 'realisasipnbp', 'match' => ['realisasipnbp'], 'icon' => 'bi-cash-stack', 'title' => 'Realisasi PNBP'],
            ['route' => 'keuangan', 'match' => ['keuangan'], 'icon' => 'bi-wallet2', 'title' => 'Laporan Keuangan'],
        ],
    ];
    $groups[] = [
        'label' => 'Perkara & Publik',
        'items' => [
            ['route' => 'biayaperkara', 'match' => ['biayaperkara'], 'icon' => 'bi-receipt', 'title' => 'Biaya Perkara'],
            ['route' => 'keuanganperkara', 'match' => ['keuanganperkara'], 'icon' => 'bi-file-earmark-spreadsheet', 'title' => 'Keuangan Perkara'],
            ['route' => 'informasipublik', 'match' => ['informasipublik', 'permohonaninformasi'], 'icon' => 'bi-megaphone', 'title' => 'Informasi Publik (PPID)'],
            ['route' => 'pengaduan', 'match' => ['pengaduan'], 'icon' => 'bi-chat-square-text', 'title' => 'Pelayanan Pengaduan'],
        ],
    ];
    $groups[] = [
        'label' => 'Kinerja & Kepatuhan',
        'items' => [
            ['route' => 'tahunan', 'match' => ['tahunan'], 'icon' => 'bi-calendar2-check', 'title' => 'Laporan Tahunan'],
            ['route' => 'lkjip', 'match' => ['lkjip'], 'icon' => 'bi-award', 'title' => 'LKjIP (SAKIP)'],
            ['route' => 'asetinventaris', 'match' => ['asetinventaris'], 'icon' => 'bi-boxes', 'title' => 'Aset & Inventaris'],
            ['route' => 'lhkpn', 'match' => ['lhkpn'], 'icon' => 'bi-shield-check', 'title' => 'LHKPN'],
            ['route' => 'lhkasn', 'match' => ['lhkasn'], 'icon' => 'bi-person-vcard', 'title' => 'LHKASN / LHK'],
        ],
    ];
    $groups[] = [
        'label' => 'Administrasi',
        'items' => [
            ['route' => 'pengguna', 'match' => ['pengguna'], 'icon' => 'bi-people', 'title' => 'Pengguna'],
            ['route' => 'jabatan', 'match' => ['jabatan'], 'icon' => 'bi-diagram-3', 'title' => 'Jabatan'],
            ['route' => 'pangkatgol', 'match' => ['pangkatgol'], 'icon' => 'bi-layers', 'title' => 'Pangkat & Golongan'],
            ['route' => 'rating', 'match' => ['rating'], 'icon' => 'bi-star-half', 'title' => 'Penilaian Masyarakat'],
            ['route' => 'apikeys', 'match' => ['apikeys'], 'icon' => 'bi-key', 'title' => 'API Keys Mitra'],
        ],
    ];
}
?>
<nav class="sipeta-sidebar-nav" aria-label="Navigasi modul">
    <?php foreach ($groups as $group) : ?>
        <div class="sipeta-sidebar-group">
            <div class="sipeta-sidebar-label"><?= esc($group['label']) ?></div>
            <?php foreach ($group['items'] as $item) :
                $active = $isActive($item['match']);
            ?>
                <a
                    href="<?= esc(base_url($item['route']), 'attr') ?>"
                    class="sipeta-side-link <?= $active ? 'active' : '' ?>"
                    <?= $active ? 'aria-current="page"' : '' ?>
                    title="<?= esc($item['title'], 'attr') ?>"
                >
                    <i class="bi <?= esc($item['icon'], 'attr') ?>" aria-hidden="true"></i>
                    <span class="sipeta-side-text"><?= esc($item['title']) ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endforeach; ?>
</nav>

<div class="sipeta-sidebar-footer">
    <a href="<?= esc(base_url('api/docs'), 'attr') ?>" class="sipeta-side-link mb-0" title="Dokumentasi REST API v1">
        <i class="bi bi-braces" aria-hidden="true"></i>
        <span class="sipeta-side-text">Dokumentasi API v1</span>
    </a>
</div>

