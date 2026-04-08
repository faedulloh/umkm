<?php $this->load->view('layouts/header'); ?>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-11">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 text-white">Jadwal Cicilan Pembiayaan</h5>
                    <a href="<?= site_url('loan') ?>" class="btn btn-sm btn-light">Kembali</a>
                </div>

                <div class="card-body">
                    <div class="alert alert-secondary d-flex align-items-center">
                        <i class="bi bi-info-circle-fill me-2"></i>
                        <span>Informasi: Cicilan dihitung dengan bunga flat 6% per tahun sesuai ketentuan program.</span>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle">
                            <thead class="table-light text-center">
                                <tr>
                                    <th width="5%">No.</th>
                                    <th>Jatuh Tempo</th>
                                    <th>Nominal Pokok</th>
                                    <th>Nominal Bunga</th>
                                    <th>Total Cicilan</th>
                                    <th>Status</th>
                                    <th width="15%">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php if (!empty($installments)): ?>
                                    <?php foreach ($installments as $row): ?>
                                        <tr class="text-center">
                                            <td>
                                                <?= $row->installment_number; ?>
                                            </td>
                                            <td>
                                                <?= date('d M Y', strtotime($row->jatuh_tempo)); ?>
                                            </td>
                                            <td class="text-start">
                                                Rp <?= number_format($row->nominal_pokok, 0, ',', '.') ?>
                                            </td>
                                            <td class="text-start">
                                                Rp <?= number_format($row->nominal_bunga, 0, ',', '.') ?>
                                            </td>
                                            <td class="fw-bold text-start text-primary">
                                                Rp <?= number_format($row->total_cicilan, 0, ',', '.'); ?>
                                            </td>
                                            <td>
                                                <?php if ($row->status == 'unpaid'): ?>
                                                    <span class='badge bg-warning text-dark'>Belum Bayar</span>
                                                <?php else: ?>
                                                    <span class='badge bg-success'>Lunas</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if ($row->status == 'unpaid'): ?>
                                                    <a href="<?= site_url('installment/pay/' . $row->id . '/' . $loan_id) ?>"
                                                       class="btn btn-sm btn-outline-primary w-100"
                                                       onclick="return confirm('Konfirmasi pembayaran cicilan ke-<?= $row->installment_number ?>?')">
                                                        Bayar Sekarang
                                                    </a>
                                                <?php else: ?>
                                                    <span class="text-success small fw-bold">
                                                        <i class="bi bi-patch-check-fill"></i> Terbayar pada <?= date('d/m/y', strtotime($row->paid_at ?? $row->updated_at)) ?>
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" class="text-center text-muted">Jadwal cicilan belum tersedia.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view('layouts/footer'); ?>