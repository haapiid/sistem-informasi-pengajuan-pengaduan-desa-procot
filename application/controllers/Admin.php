<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Admin extends CI_Controller
{

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Pengajuan_model');
		$this->load->model('Pengaduan_model');
		$this->load->model('Rekap_Penduduk_model');
	}

	public function index()
	{
		$user_id = $this->session->userdata('user_id');

		// Ambil semua pengajuan
		$pengajuan = $this->Pengajuan_model->get_all(null, null, null, null);

		// Ambil terbaru dari kedua model
		$pengajuan_terbaru = $this->Pengajuan_model->get_terbaru(2);
		$pengaduan_terbaru = $this->Pengaduan_model->get_terbaru(2);

		// Gabungkan dan urutkan berdasarkan tanggal terbaru
		$semua_terbaru = array_merge($pengajuan_terbaru, $pengaduan_terbaru);

		// Urutkan array gabungan berdasarkan created_at DESC
		usort($semua_terbaru, function ($a, $b) {
			return strtotime($b->created_at) - strtotime($a->created_at);
		});

		// Tambahkan waktu relatif menggunakan time_elapsed_string
		$this->load->helper('my_helper.php'); // Pastikan helper sudah dibuat
		foreach ($semua_terbaru as $item) {
			$item->waktu_relatif = time_elapsed_string($item->created_at);
		}

		$tahun = 2025;
		// Ambil statistik dari kedua model
		$pengajuan_stats = $this->Pengajuan_model->get_statistik($tahun);
		$pengaduan_stats = $this->Pengaduan_model->get_statistik($tahun);

		$total_pengaduan_belum_disetujui = $this->Pengaduan_model->get_total_pengaduan_belum_disetujui();
		$total_pengajuan_belum_disetujui = $this->Pengajuan_model->get_total_pengajuan_belum_disetujui();

		// Gabungkan labels dari kedua model
		$labels = array_unique(array_merge($pengajuan_stats['labels'], $pengaduan_stats['labels']));
		$pengajuan_data = array_fill(0, count($labels), 0);
		$pengaduan_data = array_fill(0, count($labels), 0);

		// Isi data pengajuan sesuai label
		foreach ($pengajuan_stats['labels'] as $index => $label) {
			$key = array_search($label, $labels);
			if ($key !== false) {
				$pengajuan_data[$key] = $pengajuan_stats['data'][$index];
			}
		}


		// Isi data pengaduan sesuai label
		foreach ($pengaduan_stats['labels'] as $index => $label) {
			$key = array_search($label, $labels);
			if ($key !== false) {
				$pengaduan_data[$key] = $pengaduan_stats['data'][$index];
			}
		}

		// Isi data pengaduan sesuai label
		foreach ($pengaduan_stats['labels'] as $index => $label) {
			$key = array_search($label, $labels);
			if ($key !== false) {
				$pengaduan_data[$key] = $pengaduan_stats['data'][$index];
			}
		}

		// Ambil maksimal 5 data terbaru dari gabungan
		$terbaru_limit = array_slice($semua_terbaru, 0, 5);

		// Siapkan data statistik untuk view
		$stats = [
			'labels' => $labels,
			'pengajuan_data' => $pengajuan_data,
			'pengaduan_data' => $pengaduan_data
		];

		$data = [
			'title' => 'Dashboard Admin',
			'terbaru' => $terbaru_limit,
			'pengajuan' => $pengajuan,
			'stats' => $stats,
			'total_pengaduan_belum_disetujui' => $total_pengaduan_belum_disetujui,
			'total_pengajuan_belum_disetujui' => $total_pengajuan_belum_disetujui
		];

		$this->load->view('layouts/admin', $data);
	}


	public function get_statistik($tahun)
	{
		// Ambil statistik dari kedua model
		$pengajuan_stats = $this->Pengajuan_model->get_statistik($tahun);
		$pengaduan_stats = $this->Pengaduan_model->get_statistik($tahun);

		// Gabungkan labels dari kedua model
		$labels = array_unique(array_merge($pengajuan_stats['labels'], $pengaduan_stats['labels']));
		$pengajuan_data = array_fill(0, count($labels), 0);
		$pengaduan_data = array_fill(0, count($labels), 0);

		// Isi data pengajuan sesuai label
		foreach ($pengajuan_stats['labels'] as $index => $label) {
			$key = array_search($label, $labels);
			if ($key !== false) {
				$pengajuan_data[$key] = $pengajuan_stats['data'][$index];
			}
		}

		// Isi data pengaduan sesuai label
		foreach ($pengaduan_stats['labels'] as $index => $label) {
			$key = array_search($label, $labels);
			if ($key !== false) {
				$pengaduan_data[$key] = $pengaduan_stats['data'][$index];
			}
		}

		$stats = [
			'labels' => $labels,
			'pengajuan_data' => $pengajuan_data,
			'pengaduan_data' => $pengaduan_data
		];

		echo json_encode($stats);
	}


	public function data_keluarga()
	{
		// Ambil parameter pencarian
		$search = $this->input->get('search');

		// Konfigurasi pagination
		$config = array();
		$config['total_rows'] = $this->Rekap_Penduduk_model->count_all($search);
		$config['per_page'] = 10;
		$config['uri_segment'] = 3;
		$config['reuse_query_string'] = TRUE;
		$config['full_tag_open'] = '<nav><ul class="pagination">';
		$config['full_tag_close'] = '</ul></nav>';
		$config['first_tag_open'] = '<li class="page-item">';
		$config['first_tag_close'] = '</li>';
		$config['last_tag_open'] = '<li class="page-item">';
		$config['last_tag_close'] = '</li>';
		$config['next_tag_open'] = '<li class="page-item">';
		$config['next_tag_close'] = '</li>';
		$config['prev_tag_open'] = '<li class="page-item">';
		$config['prev_tag_close'] = '</li>';
		$config['cur_tag_open'] = '<li class="page-item active"><a class="page-link" href="#">';
		$config['cur_tag_close'] = '</a></li>';
		$config['num_tag_open'] = '<li class="page-item">';
		$config['num_tag_close'] = '</li>';
		$config['attributes'] = array('class' => 'page-link');

		$this->pagination->initialize($config);

		// Ambil data untuk halaman sekarang
		$page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;

		$data['rekap'] = $this->Rekap_Penduduk_model->get_all(
			$config['per_page'],
			$page,
			$search
		);

		$data['pagination'] = $this->pagination->create_links();
		$data['title'] = 'Rekap Penduduk Bulanan';
		$data['search'] = $search;

		$this->load->view('layouts/datakeluarga', $data);
	}


	public function add_data_keluarga()
	{
		$data['title'] = 'Tambah Rekap Penduduk';

		$this->form_validation->set_rules('periode', 'Periode', 'required');
		$this->form_validation->set_rules('jumlah_laki_laki', 'Jumlah Laki-laki', 'required|numeric');
		$this->form_validation->set_rules('jumlah_perempuan', 'Jumlah Perempuan', 'required|numeric');

		if ($this->form_validation->run() === FALSE) {
			$this->load->view('layouts/tambah_data_keluarga', $data);
		} else {
			$periode = $this->input->post('periode');

			list($tahun, $bulan) = explode('-', $periode);

			if ($this->Rekap_Penduduk_model->is_periode_exists($bulan, $tahun)) {
				$this->session->set_flashdata('error', 'Data untuk bulan dan tahun ini sudah ada');
				redirect('admin/add_data_keluarga');
			}

			$insert_data = [
				'bulan' => $bulan,
				'tahun' => $tahun,
				'jumlah_laki_laki' => $this->input->post('jumlah_laki_laki'),
				'jumlah_perempuan' => $this->input->post('jumlah_perempuan')
			];

			$this->Rekap_Penduduk_model->insert($insert_data);
			$this->session->set_flashdata('success', 'Data berhasil ditambahkan');
			redirect('admin/data_keluarga');
		}
	}

	public function edit_data_keluarga($id)
	{
		$data['title'] = 'Edit Rekap Penduduk';
		$data['rekap'] = $this->Rekap_Penduduk_model->get_by_id($id);

		if (empty($data['rekap'])) {
			show_404();
		}

		$this->form_validation->set_rules('periode', 'Periode', 'required');
		$this->form_validation->set_rules('jumlah_laki_laki', 'Jumlah Laki-laki', 'required|numeric');
		$this->form_validation->set_rules('jumlah_perempuan', 'Jumlah Perempuan', 'required|numeric');

		if ($this->form_validation->run() === FALSE) {
			$data['rekap']->periode = $data['rekap']->tahun . '-' . str_pad($data['rekap']->bulan, 2, '0', STR_PAD_LEFT);
			$this->load->view('layouts/edit_data_keluarga', $data);
		} else {
			$periode = $this->input->post('periode');

			list($tahun, $bulan) = explode('-', $periode);

			if ($this->Rekap_Penduduk_model->is_periode_exists($bulan, $tahun, $id)) {
				$this->session->set_flashdata('error', 'Data untuk periode ini sudah ada');
				redirect('admin/edit_data_keluarga/' . $id);
			}

			$update_data = array(
				'bulan' => $bulan,
				'tahun' => $tahun,
				'jumlah_laki_laki' => $this->input->post('jumlah_laki_laki'),
				'jumlah_perempuan' => $this->input->post('jumlah_perempuan')
			);

			$this->Rekap_Penduduk_model->update($id, $update_data);
			$this->session->set_flashdata('success', 'Data berhasil diperbarui');
			redirect('admin/data_keluarga');
		}
	}

	public function delete_data_keluarga($id)
	{
		if (!$this->session->userdata('logged_in')) {
			redirect('auth/login');
		}

		$this->Rekap_Penduduk_model->delete($id);
		$this->session->set_flashdata('success', 'Data berhasil dihapus');
		redirect('admin/data_keluarga');
	}

	public function data_individu()
	{
		$user_id = $this->session->userdata('user_id');
		$data['title'] = 'Data Individu';

		$this->load->view('layouts/data_individu', $data);
	}

	public function add_data_individu()
	{
		$user_id = $this->session->userdata('user_id');
		$data['title'] = 'Tambah Data Individu';

		$this->load->view('layouts/tambah_data_individu', $data);
	}
	public function data_mutasi()
	{
		$user_id = $this->session->userdata('user_id');
		$data['title'] = 'Data Mutasi';

		$this->load->view('layouts/data_mutasi', $data);
	}

	public function add_data_mutasi()
	{
		$user_id = $this->session->userdata('user_id');
		$data['title'] = 'Tambah Data Mutasi';

		$this->load->view('layouts/tambah_data_mutasi', $data);
	}

	public function add_banner()
	{
		$user_id = $this->session->userdata('user_id');
		$data['title'] = 'Tambah Banner';

		$this->load->view('layouts/tambah_banner', $data);
	}

	public function statistik_penduduk()
	{
		$user_id = $this->session->userdata('user_id');
		$data['title'] = 'Statistik Penduduk';

		$this->load->view('layouts/statistik_penduduk', $data);
	}
}
