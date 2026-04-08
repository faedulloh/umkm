<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Approval extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        if (!$this->ion_auth->logged_in() || !$this->ion_auth->in_group('manager')) {
            redirect('auth/login');
        }

        $this->load->model('loan_model');
        $this->load->model('installment_model');
    }

    public function index()
    {
        $data['surveyed_loans'] = $this->loan_model->get_by_status('surveyed');
        $this->load->view('manager/manager_view', $data);
    }

   public function edit($loan_id, $status)
{
    $this->loan_model->update($loan_id, ['status' => $status]);
    
    if ($status == 'approved') {
        $this->installment_model->generate_schedule($loan_id);
        $this->session->set_flashdata('success', 'Pinjaman disetujui & jadwal cicilan dibuat!');
    } else {
        $this->session->set_flashdata('success', 'Pinjaman berhasil ditolak!');
    }

    redirect('approval');
}
public function edit($loan_id, $status)
{
    // 1. Ambil data lama untuk tahu 'status_from'
    $current_loan = $this->loan_model->get_by_id($loan_id);
    
    if (!$current_loan) {
        show_404();
    }

    // Gunakan Transaction agar data sinkron [cite: 232]
    $this->db->trans_start();

    // 2. Update Status Utama [cite: 99, 104]
    $this->loan_model->update($loan_id, ['status' => $status]);

    // 3. Simpan Audit Log [cite: 225, 232]
    $note = ($status == 'approved') ? "Persetujuan final oleh Manager." : "Ditolak dengan alasan tertentu.";
    $this->loan_model->save_log($loan_id, $current_loan->status, $status, $note);

    // 4. Jika Approved, Generate Cicilan Otomatis [cite: 30, 100, 224]
    if ($status == 'approved') {
        $this->installment_model->generate_schedule($loan_id);
        $this->session->set_flashdata('success', 'Status diperbarui & Jadwal Cicilan dibuat!');
    } else {
        $this->session->set_flashdata('success', 'Status pengajuan telah diperbarui.');
    }

    $this->db->trans_complete();

    redirect('approval');
}
}