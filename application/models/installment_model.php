<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class installment_model extends CI_Model
{
    public function get_by_loan($loan_id)
    {
        $this->db->where('loan_id', $loan_id);
        $this->db->order_by('month', 'ASC');
        return $this->db->get('installments')->result();
    }

    public function insert($data)
    {
        return $this->db->insert('installments', $data);
    }

    public function update($installment_id, $data)
    {
        $this->db->where('installment_id', $installment_id);
        return $this->db->update('installments', $data);
    }

   public function generate_schedule($loan_id)
{
    // Fungsi ini dipanggil di dalam transaction Controller
    $this->load->model('loan_model');
    $loan = $this->loan_model->get_by_id($loan_id);

    // Perhitungan Bunga Flat 6% per tahun [cite: 101, 107, 229]
    $total_interest = $loan->amount * 0.06 * ($loan->tenor / 12); 
    $total_repayment = $loan->amount + $total_interest;
    
    $monthly_total = $total_repayment / $loan->tenor;
    $monthly_principal = $loan->amount / $loan->tenor;
    $monthly_interest = $total_interest / $loan->tenor;

    // Insert records cicilan [cite: 102, 255]
    for ($i = 1; $i <= $loan->tenor; $i++) {
        $data_installment = [
            'financing_application_id' => $loan_id,
            'installment_number'       => $i,
            'jatuh_tempo'              => date('Y-m-d', strtotime("+$i month")),
            'nominal_pokok'            => $monthly_principal,
            'nominal_bunga'            => $monthly_interest,
            'total_cicilan'            => $monthly_total,
            'status'                   => 'unpaid',
            'created_at'               => date('Y-m-d H:i:s')
        ];
        $this->db->insert('installments', $data_installment);
    }
}


}