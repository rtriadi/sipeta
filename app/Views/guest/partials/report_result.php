<?php
/** @var array<string, mixed> $result */
$def            = $result['definition'];
$slug           = (string) $def['slug'];
$tahun          = (int) $result['tahun'];
$bulan          = $result['bulan'];
$semester       = $result['semester'];
$items          = $result['items'] ?? [];
$availableYears = $result['available_years'] ?? [];
$detailType     = (string) $def['detail_type'];

$periodLabel = 'Tahun ' . $tahun;
if ($bulan !== null) {
    $periodLabel = 'Bulan ' . $bulan . ' ' . $tahun;
} elseif ($semester !== null) {
    $periodLabel = $semester . ' Tahun ' . $tahun;
}
?>

<?php if ($items === []) : ?>
    <?= view('guest/partials/report_empty', [
        'title'          => $def['title'] . ' (' . $periodLabel . ')',
        'message'        => 'Belum ada dokumen ' . $def['title'] . ' yang dipublikasikan untuk periode ' . $periodLabel . '.',
        'availableYears' => $availableYears,
        'slug'           => $slug,
    ]) ?>
<?php else : ?>
    <div class="sipeta-card overflow-hidden">
        <div class="p-3 p-md-4 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2" style="background-color: var(--sipeta-bg);">
            <div>
                <h3 class="h6 fw-bold mb-0"><?= esc($def['full_title']) ?></h3>
                <p class="small text-secondary-readable mb-0">Periode: <?= esc($periodLabel) ?> &middot; <span class="tabular-nums"><?= esc((string) count($items)) ?> data ditemukan</span></p>
            </div>
            <span class="badge badge-sipeta-ok">
                <i class="bi bi-check-circle-fill me-1" aria-hidden="true"></i><?= esc($periodLabel) ?>
            </span>
        </div>

        <?php if ($detailType === 'anggaran_rows') : ?>
            <?php foreach ($items as $parent) :
                $rows    = $parent['details'] ?? [];
                $summary = $parent['summary'] ?? [];
            ?>
                <div class="p-3 p-md-4 border-bottom">
                    <div class="row g-2 small mb-3">
                        <div class="col-md-4"><span class="text-secondary-readable">Periode:</span> <strong><?= esc($parent['bulan'] . ' ' . $parent['tahun']) ?></strong></div>
                        <div class="col-md-4"><span class="text-secondary-readable">Satuan Kerja:</span> <strong><?= esc($parent['satuan_kerja']) ?></strong></div>
                        <div class="col-md-4"><span class="text-secondary-readable">Unit Organisasi:</span> <strong><?= esc($parent['unit_organisasi']) ?></strong></div>
                    </div>

                    <?php if ($rows === []) : ?>
                        <p class="text-secondary-readable mb-0">Rincian belanja untuk periode ini belum diunggah.</p>
                    <?php else : ?>
                        <div class="table-responsive">
                            <table class="table table-sipeta table-hover">
                                <thead>
                                    <tr>
                                        <th scope="col">No</th>
                                        <th scope="col">Uraian Belanja</th>
                                        <th scope="col" class="num-col">Pagu DIPA (Rp)</th>
                                        <th scope="col" class="num-col">Realisasi s.d. Bulan Lalu (Rp)</th>
                                        <th scope="col" class="num-col">%</th>
                                        <th scope="col" class="num-col">Realisasi Bulan Ini (Rp)</th>
                                        <th scope="col" class="num-col">%</th>
                                        <th scope="col" class="num-col">Realisasi s.d. Bulan Ini (Rp)</th>
                                        <th scope="col" class="num-col">%</th>
                                        <th scope="col" class="num-col">Sisa Dana (Rp)</th>
                                        <th scope="col" class="num-col">%</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($rows as $i => $r) : ?>
                                        <tr>
                                            <td><?= $i + 1 ?></td>
                                            <td><?= esc($r['uraian_belanja']) ?></td>
                                            <td class="num-col"><?= esc(format_rupiah($r['pagu_dipa'])) ?></td>
                                            <td class="num-col"><?= esc(format_rupiah($r['realisasi_sd_bulan_lalu_rp'])) ?></td>
                                            <td class="num-col"><?= esc(format_rupiah($r['realisasi_sd_bulan_lalu_persen'])) ?>%</td>
                                            <td class="num-col"><?= esc(format_rupiah($r['realisasi_bulan_ini_rp'])) ?></td>
                                            <td class="num-col"><?= esc(format_rupiah($r['realisasi_bulan_ini_persen'])) ?>%</td>
                                            <td class="num-col"><?= esc(format_rupiah($r['realisasi_sd_bulan_ini_rp'])) ?></td>
                                            <td class="num-col"><?= esc(format_rupiah($r['realisasi_sd_bulan_ini_persen'])) ?>%</td>
                                            <td class="num-col"><?= esc(format_rupiah($r['sisa_dana_sd_bulan_ini_rp'])) ?></td>
                                            <td class="num-col"><?= esc(format_rupiah($r['sisa_dana_sd_bulan_ini_persen'])) ?>%</td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot>
                                    <tr class="table-light fw-bold">
                                        <td colspan="2">Total (Persentase Terbobot terhadap Pagu)</td>
                                        <td class="num-col"><?= esc(format_rupiah($summary['pagu_dipa'] ?? 0)) ?></td>
                                        <td class="num-col"><?= esc(format_rupiah($summary['realisasi_sd_bulan_lalu_rp'] ?? 0)) ?></td>
                                        <td class="num-col"><?= esc(format_rupiah($summary['realisasi_sd_bulan_lalu_persen'] ?? 0)) ?>%</td>
                                        <td class="num-col"><?= esc(format_rupiah($summary['realisasi_bulan_ini_rp'] ?? 0)) ?></td>
                                        <td class="num-col"><?= esc(format_rupiah($summary['realisasi_bulan_ini_persen'] ?? 0)) ?>%</td>
                                        <td class="num-col"><?= esc(format_rupiah($summary['realisasi_sd_bulan_ini_rp'] ?? 0)) ?></td>
                                        <td class="num-col"><?= esc(format_rupiah($summary['realisasi_sd_bulan_ini_persen'] ?? 0)) ?>%</td>
                                        <td class="num-col"><?= esc(format_rupiah($summary['sisa_dana_sd_bulan_ini_rp'] ?? 0)) ?></td>
                                        <td class="num-col"><?= esc(format_rupiah($summary['sisa_dana_sd_bulan_ini_persen'] ?? 0)) ?>%</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>

        <?php elseif ($detailType === 'pnbp_rows') : ?>
            <?php foreach ($items as $parent) :
                $rows    = $parent['details'] ?? [];
                $summary = $parent['summary'] ?? [];
            ?>
                <div class="p-3 p-md-4 border-bottom">
                    <p class="fw-bold mb-2"><?= esc($parent['semester'] . ' Tahun ' . $parent['tahun']) ?></p>
                    <?php if ($rows === []) : ?>
                        <p class="text-secondary-readable mb-0">Rincian PNBP untuk semester ini belum diunggah.</p>
                    <?php else : ?>
                        <div class="table-responsive">
                            <table class="table table-sipeta table-hover">
                                <thead>
                                    <tr>
                                        <th scope="col">No</th>
                                        <th scope="col">MAP</th>
                                        <th scope="col">Uraian Jenis PNBP</th>
                                        <th scope="col" class="num-col">Umum (Rp)</th>
                                        <th scope="col" class="num-col">Fungsional (Rp)</th>
                                        <th scope="col" class="num-col">Jumlah (Rp)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($rows as $i => $r) : ?>
                                        <tr>
                                            <td><?= $i + 1 ?></td>
                                            <td><?= esc($r['map']) ?></td>
                                            <td><?= esc($r['uraian_jenis_pnbp']) ?></td>
                                            <td class="num-col"><?= esc(format_rupiah($r['umum'])) ?></td>
                                            <td class="num-col"><?= esc(format_rupiah($r['fungsional'])) ?></td>
                                            <td class="num-col fw-semibold"><?= esc(format_rupiah($r['jumlah'])) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot>
                                    <tr class="table-light fw-bold">
                                        <td colspan="3">Total Penerimaan PNBP</td>
                                        <td class="num-col"><?= esc(format_rupiah($summary['umum'] ?? 0)) ?></td>
                                        <td class="num-col"><?= esc(format_rupiah($summary['fungsional'] ?? 0)) ?></td>
                                        <td class="num-col"><?= esc(format_rupiah($summary['jumlah'] ?? 0)) ?></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>

        <?php elseif ($detailType === 'flat_pengaduan') : ?>
            <div class="table-responsive">
                <table class="table table-sipeta table-hover">
                    <thead>
                        <tr>
                            <th scope="col">No</th>
                            <th scope="col">Bulan</th>
                            <th scope="col" class="num-col">Jumlah Pengaduan</th>
                            <th scope="col" class="num-col">Ditindaklanjuti</th>
                            <th scope="col" class="num-col">Terlapor Hakim</th>
                            <th scope="col" class="num-col">Terlapor Non-Hakim</th>
                            <th scope="col">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $i => $row) : ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td class="fw-semibold"><?= esc($row['bulan']) ?></td>
                                <td class="num-col"><?= esc((string) $row['jumlah_pengaduan']) ?></td>
                                <td class="num-col"><?= esc((string) $row['jumlah_tindak_lanjut']) ?></td>
                                <td class="num-col"><?= esc((string) $row['hakim']) ?></td>
                                <td class="num-col"><?= esc((string) $row['non_hakim']) ?></td>
                                <td><?= esc((string) ($row['ket'] ?: '-')) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        <?php elseif ($detailType === 'flat_keuangan_perkara') : ?>
            <div class="table-responsive">
                <table class="table table-sipeta table-hover">
                    <thead>
                        <tr>
                            <th scope="col">No</th>
                            <th scope="col">Bulan</th>
                            <th scope="col" class="num-col">Saldo Awal</th>
                            <th scope="col" class="num-col">Penerimaan</th>
                            <th scope="col" class="num-col">Biaya Panggilan</th>
                            <th scope="col" class="num-col">PNBP Pendaftaran</th>
                            <th scope="col" class="num-col">Pengembalian Panjar</th>
                            <th scope="col" class="num-col">Saldo Akhir</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $i => $row) : ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td class="fw-semibold"><?= esc($row['bulan']) ?></td>
                                <td class="num-col"><?= esc(format_rupiah($row['saldo_awal'])) ?></td>
                                <td class="num-col"><?= esc(format_rupiah($row['penerimaan'])) ?></td>
                                <td class="num-col"><?= esc(format_rupiah($row['biaya_panggilan'])) ?></td>
                                <td class="num-col"><?= esc(format_rupiah($row['pnbp_biaya_pendaftaran'])) ?></td>
                                <td class="num-col"><?= esc(format_rupiah($row['pengembalian_sisa_panjar'])) ?></td>
                                <td class="num-col fw-semibold"><?= esc(format_rupiah($row['saldo_akhir'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        <?php else : ?>
            <div class="table-responsive">
                <table class="table table-sipeta table-hover">
                    <thead>
                        <tr>
                            <th scope="col">No</th>
                            <?php if ($detailType === 'dipa_link') : ?>
                                <th scope="col">Kode DIPA</th>
                            <?php elseif ($detailType === 'dipa_month_link') : ?>
                                <th scope="col">Kode DIPA</th>
                                <th scope="col">Bulan</th>
                            <?php elseif ($detailType === 'month_link') : ?>
                                <th scope="col">Bulan</th>
                            <?php elseif ($detailType === 'flat_semester_link') : ?>
                                <th scope="col">Semester</th>
                            <?php elseif ($detailType === 'lhkpn_person') : ?>
                                <th scope="col">Nama Pejabat</th>
                                <th scope="col">Jabatan</th>
                            <?php else : ?>
                                <th scope="col">Nama Dokumen</th>
                                <th scope="col">Tanggal Unggah</th>
                            <?php endif; ?>
                            <th scope="col" class="text-end">Dokumen</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $i => $row) :
                            $safeUrl = safe_external_url((string) ($row['laporan'] ?? ''));
                            $docName = $def['title'] . ' ' . ($row['dipa'] ?? $row['bulan'] ?? $row['semester'] ?? $row['nama'] ?? '') . ' Tahun ' . $tahun;
                        ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <?php if ($detailType === 'dipa_link') : ?>
                                    <td class="fw-semibold">DIPA <?= esc($row['dipa']) ?></td>
                                <?php elseif ($detailType === 'dipa_month_link') : ?>
                                    <td class="fw-semibold">DIPA <?= esc($row['dipa']) ?></td>
                                    <td><?= esc($row['bulan']) ?></td>
                                <?php elseif ($detailType === 'month_link') : ?>
                                    <td class="fw-semibold"><?= esc($row['bulan']) ?></td>
                                <?php elseif ($detailType === 'flat_semester_link') : ?>
                                    <td class="fw-semibold"><?= esc($row['semester']) ?></td>
                                <?php elseif ($detailType === 'lhkpn_person') : ?>
                                    <td class="fw-semibold"><?= esc($row['nama']) ?></td>
                                    <td><?= esc($row['jabatan']) ?></td>
                                <?php else : ?>
                                    <td class="fw-semibold"><?= esc($row['nama']) ?></td>
                                    <td><?= esc(tgl_indo($row['created_at'] ?? null)) ?></td>
                                <?php endif; ?>
                                <td class="text-end">
                                    <?php if ($safeUrl !== null) : ?>
                                        <a href="<?= esc($safeUrl, 'attr') ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-primary" aria-label="Buka dokumen <?= esc($docName, 'attr') ?> di tab baru">
                                            <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i> Buka Dokumen
                                        </a>
                                    <?php else : ?>
                                        <span class="badge badge-sipeta-warn">Tautan tidak valid</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
<?php endif; ?>
