<?php
defined('BASEPATH') or exit('No direct script access allowed');

class User_model extends CI_Model
{
    private $table = 'users';

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function get_user_by_username($username)
    {
        return $this->db->get_where($this->table, ['username' => $username])->row();
    }

    public function create_admin($data)
    {
        if (isset($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }
        return $this->db->insert($this->table, $data);
    }

    public function get_by_id($id)
    {
        return $this->db->get_where($this->table, ['id' => $id])->row();
    }

    public function get_by_username($username)
    {
        return $this->get_user_by_username($username);
    }

    public function get_by_email($email)
    {
        return $this->db->get_where($this->table, ['email' => $email])->row();
    }

    public function get_all($filters = [], $limit = null, $offset = null)
    {
        if (!empty($filters['role'])) {
            $this->db->where('role', $filters['role']);
        }

        if (isset($filters['is_active'])) {
            $this->db->where('is_active', $filters['is_active']);
        }

        if (!empty($filters['search'])) {
            $this->db->group_start();
            $this->db->like('username', $filters['search']);
            $this->db->or_like('nama', $filters['search']);
            $this->db->or_like('email', $filters['search']);
            $this->db->group_end();
        }

        if ($limit !== null && $offset !== null) {
            $this->db->limit($limit, $offset);
        }

        $this->db->order_by('created_at', 'DESC');
        return $this->db->get($this->table)->result();
    }

    public function count_all($filters = [])
    {
        if (!empty($filters['role'])) {
            $this->db->where('role', $filters['role']);
        }

        if (isset($filters['is_active'])) {
            $this->db->where('is_active', $filters['is_active']);
        }

        if (!empty($filters['search'])) {
            $this->db->group_start();
            $this->db->like('username', $filters['search']);
            $this->db->or_like('nama', $filters['search']);
            $this->db->or_like('email', $filters['search']);
            $this->db->group_end();
        }

        return $this->db->count_all_results($this->table);
    }

    public function create($data)
    {
        if (isset($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }

        if (isset($data['no_telp'])) {
            $data['no_telp'] = $this->format_phone_number($data['no_telp']);
        }

        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function update($id, $data)
    {
        if (isset($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }

        if (isset($data['no_telp'])) {
            $data['no_telp'] = $this->format_phone_number($data['no_telp']);
        }

        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }

    private function format_phone_number($number)
    {
        $number = preg_replace('/[^0-9]/', '', $number);

        if (substr($number, 0, 1) == '0') {
            $number = '62' . substr($number, 1);
        }

        return $number;
    }

    public function phone_exists($no_telp, $exclude_id = null)
    {
        $this->db->where('no_telp', $no_telp);
        if ($exclude_id) {
            $this->db->where('id !=', $exclude_id);
        }
        return $this->db->get($this->table)->num_rows() > 0;
    }

    public function delete($id)
    {
        return $this->db->update($this->table, ['is_active' => 0], ['id' => $id]);
    }

    public function activate($id)
    {
        return $this->db->update($this->table, ['is_active' => 1], ['id' => $id]);
    }

    public function verify_credentials($username, $password)
    {
        $user = $this->get_by_username($username) ?: $this->get_by_email($username);

        if (!$user || !$user->is_active) {
            return false;
        }

        return password_verify($password, $user->password) ? $user : false;
    }

    public function username_exists($username, $exclude_id = null)
    {
        $this->db->where('username', $username);
        if ($exclude_id) {
            $this->db->where('id !=', $exclude_id);
        }
        return $this->db->get($this->table)->num_rows() > 0;
    }

    public function email_exists($email, $exclude_id = null)
    {
        $this->db->where('email', $email);
        if ($exclude_id) {
            $this->db->where('id !=', $exclude_id);
        }
        return $this->db->get($this->table)->num_rows() > 0;
    }
}
