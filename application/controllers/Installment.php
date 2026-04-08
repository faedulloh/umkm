<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Installment extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!$this->ion_auth->logged_in() || !$this->ion_auth->in_group('member')) {
            redirect('auth/login');
        }
        $this->load->model('Installment_model');
    }

    public function index($loan_id)
    {
        $this->Installment_model->apply_penalty($loan_id);

        $data['installments'] = $this->Installment_model->get_by_loan($loan_id);
        $data['loan_id'] = $loan_id;

        $this->load->view('installment/installment_view', $data);
    }

    public function edit($installment_id, $loan_id)
    {
        $this->Installment_model->update($installment_id, ['status' => 'paid']);
        $this->session->set_flashdata('success', 'Pembayaran cicilan berhasil!');
        redirect('installment/index' . $loan_id);
    }

    public function pay($installment_id, $loan_id)
{
    $this->db->trans_start();

    // 1. Update status cicilan jadi paid
    $this->Installment_model->update($installment_id, [
        'status' => 'paid',
        'paid_at' => date('Y-m-d H:i:s')
    ]);

    // 2. Log aktivitas pembayaran
    $this->db->insert('application_logs', [
        'financing_application_id' => $loan_id,
        'status_from' => 'approved',
        'status_to' => 'approved', 
        'role' => 'applicant',
        'user_id' => $this->ion_auth->user()->row()->id,
        'notes' => 'Pembayaran cicilan berhasil dilakukan.',
        'created_at' => date('Y-m-d')
    ]);

    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
        $this->session->set_flashdata('error', 'Gagal memproses pembayaran.');
    } else {
        $this->session->set_flashdata('success', 'Pembayaran berhasil dikonfirmasi!');
    }

    redirect('installment/index/' . $loan_id);
}

public function pay($installment_id, $loan_id) {
    // Keamanan: Hanya role applicant yang bisa bayar [cite: 19]
    if (!$this->ion_auth->in_group('applicant')) {
        show_error('Unauthorized', 403);
    }

    if ($this->installment_model->pay_installment($installment_id, $loan_id)) {
        $this->session->set_flashdata('success', 'Pembayaran Berhasil!');
    } else {
        $this->session->set_flashdata('error', 'Gagal memproses pembayaran.');
    }

    redirect('installment/index/' . $loan_id);
}



}