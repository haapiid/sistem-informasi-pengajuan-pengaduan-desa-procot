<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Rekap_penduduk_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    public function get_all($limit = null, $offset = null, $search = null)
    {
        $this->db->select('*');
        $this->db->from('rekap_penduduk_bulanan');

        if ($search) {
            $this->db->group_start();
            $this->db->like('bulan', $search);
            $this->db->or_like('tahun', $search);
            $this->db->group_end();
        }

        // Order berdasarkan tahun dan bulan, biar urut waktu
        $this->db->order_by('tahun', 'DESC');
        $this->db->order_by('FIELD(bulan, 
        "Januari", "Februari", "Maret", "April", "Mei", "Juni", 
        "Juli", "Agustus", "September", "Oktober", "November", "Desember")', false);

        if ($limit) {
            $this->db->limit($limit, $offset);
        }

        $query = $this->db->get();
        return $query->result();
    }

    public function count_all($search = null)
    {
        if ($search) {
            $this->db->group_start();
            $this->db->like('bulan', $search);
            $this->db->or_like('tahun', $search);
            $this->db->group_end();
        }

        return $this->db->count_all_results('rekap_penduduk_bulanan');
    }


    public function get_by_id($id)
    {
        $this->db->where('id', $id);
        $query = $this->db->get('rekap_penduduk_bulanan');
        return $query->row();
    }

    public function insert($data)
    {
        $this->db->insert('rekap_penduduk_bulanan', $data);
        return $this->db->insert_id();
    }

    public function update($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('rekap_penduduk_bulanan', $data);
    }

    public function delete($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('rekap_penduduk_bulanan');
    }

    public function is_periode_exists($bulan, $tahun, $exclude_id = null)
    {
        $this->db->where('bulan', $bulan);
        $this->db->where('tahun', $tahun);

        if ($exclude_id) {
            $this->db->where('id !=', $exclude_id);
        }

        return $this->db->count_all_results('rekap_penduduk_bulanan') > 0;
    }
}
