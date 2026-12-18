<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');

class SettingToko extends MY_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->title   = 'SettingToko';
        $this->areaUrl = site_url('settingToko/');
        
        $this->load->model([
            'settingTokoModel'
        ]);

        // $this->cekGroup(1);
        
    }

    public function index()
    {
        $this->cek_read();
        
        $this->template('SettingToko/vList');
    }

    public function getDatatable()
    {
        $this->cek_read();
        
        $customActionName = $this->input->post('customActionName');
        $records          = array();

        if ($customActionName == "destroy") 
        {
            $records=$this->destroy();
        }

        $records["data"] = array();

        $t = $this->settingTokoModel->getData();
        $i = $this->input->get_post('start') + 1;

        if ( $t['rows'] ) 
        {
            foreach ($t['rows'] as $d) 
            {
                $id = $d->id_setting_toko;

                $checkbox = '<label class="mt-checkbox mt-checkbox-single mt-checkbox-outline"> <input type="checkbox" class="checkboxes" name="id[]" value="'.$id.'" /> <span></span> </label>';

                $records["data"][] = array(
                    $checkbox,
					btnRead($id, $d->nama_toko),
					$d->alamat_toko,
					$d->telepon_toko,
					$d->nama_pemilik,
					'<a href="'. load_image("setting_toko_logo/".$d->logo_img) .'" target="_blank">
                        <img style="max-width: 50px; max-height: 50px;" src="'. load_image("setting_toko_logo/".$d->logo_img, "thumb") .'"  title="Klik untuk perbesar gambar" alt="image"> </a>',
                    btnEditTable($id)
                );
            }
        }
        $records["draw"]            = $t['draw'];
        $records["recordsTotal"]    = $t['total_rows'];
        $records["recordsFiltered"] = $t['total_rows'];

        $this->output->set_content_type('application/json')->set_output(json_encode($records));
    }

    public function read($id=null)
    {
        $this->cek_read();

        $row = $this->settingTokoModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $this->template('SettingToko/vRead',$data);
        } 
        else 
        {
            show_error('Data tidak ditemukan');
        }
    }    


    public function create()
    {
        $this->cek_create();

        $data['action']    = $this->areaUrl.'store';
        $this->template('SettingToko/vCreate',$data);
    }

    public function store()
    {
        $this->cek_create();

        $res['success'] = false;
        $res['message'] = 'Simpan data gagal';
        
        $this->form_validation->set_rules('nama_toko','nama toko','trim');
        $this->form_validation->set_rules('alamat_toko','alamat toko','trim');
        $this->form_validation->set_rules('telepon_toko','telepon toko','trim');
        $this->form_validation->set_rules('nama_pemilik','nama pemilik','trim');
        $this->form_validation->set_rules('logo_img','logo img','trim');
        // $this->form_validation->set_rules('logo_img','logo img','trim');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $data = array(
                        'nama_toko' => $this->input->post('nama_toko'),
                        'alamat_toko' => $this->input->post('alamat_toko'),
                        'telepon_toko' => $this->input->post('telepon_toko'),
                        'nama_pemilik' => $this->input->post('nama_pemilik'),
                        'set_tgl_manual' => $this->input->post('set_tgl_manual'),
                    );

            if (!empty($_FILES['image']['name']) ) 
            {
                $this->load->model('m_public_function');
                $upload_result = $this->m_public_function->doupload('setting_toko_logo');
                if ($upload_result['success']) 
                {
                    $data['logo_img'] = $upload_result['data']['file_name'];
                } 
                else 
                {
                    $data['logo_img'] = '';
                    $res['message'] = $upload_result['message'];
                }
            }
        
            if ($this->settingTokoModel->insert($data))
            {
                $res['url']     = $this->areaUrl;
                $res['success'] = true;
                $res['message'] = 'Tambah data berhasil';
            }
        }
        
        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    }


    public function edit($id = 0)
    {
        $this->cek_edit();

        $data['action'] = $this->areaUrl.'update';
        $row = $this->settingTokoModel->get($id);

        if ($row) 
        {
            $data['row'] = $row;
            $data['id_setting_toko'] = $row->id_setting_toko;
            $this->template('SettingToko/vEdit',$data);
        } 
        else 
        {
            show_error('Data tidak ditemukan');
        }
    }   

    public function update()
    {
        $this->cek_edit();

        $res['success'] = false;
        $res['message'] = 'Simpan data gagal';

        $id = $this->input->post('id_setting_toko');
        $this->form_validation->set_rules('id_setting_toko','id setting toko','required');
        $this->form_validation->set_rules('nama_toko','nama toko','trim');
        $this->form_validation->set_rules('alamat_toko','alamat toko','trim');
        $this->form_validation->set_rules('telepon_toko','telepon toko','trim');
        $this->form_validation->set_rules('nama_pemilik','nama pemilik','trim');
        $this->form_validation->set_rules('logo_img','logo img','trim');

        if ($this->form_validation->run() == FALSE) 
        {
            $res['message'] = 'Lengkapi inputan dengan benar';
            $res['field_error'] = $this->form_validation->error_array();
        } 
        else 
        {
            $set_tgl_manual = ($this->input->post('set_tgl_manual')=='true') ? 'true' : 'false';
            $data = array(
                        'nama_toko' => $this->input->post('nama_toko'),
                        'alamat_toko' => $this->input->post('alamat_toko'),
                        'telepon_toko' => $this->input->post('telepon_toko'),
                        'nama_pemilik' => $this->input->post('nama_pemilik'),
                        'set_tgl_manual' => $set_tgl_manual,
                    );

            if (!empty($_FILES['image']['name']) ) 
            {
                $this->load->model('m_public_function');
                $upload_result = $this->m_public_function->doupload('setting_toko_logo');
                if ($upload_result['success']) 
                {
                    $data['logo_img'] = $upload_result['data']['file_name'];
                }
                else 
                {
                    $data['logo_img'] = '';
                    $res['message'] = $upload_result['message'];
                }
            }
        

            $row = $this->settingTokoModel->get($id);
            if ($row) 
            {
                if ($this->settingTokoModel->update($data, $id))
                {
                    if (!empty($_FILES['image']['name']) ) delete_image('setting_toko_logo/'.$row->logo_img);
                    $res['url']     = $this->areaUrl;
                    $res['success'] = true;
                    $res['message'] = 'Ubah data berhasil';
                }
            } 
            else 
            {
                $res['success'] = false;
                $res['message'] = 'Data tidak ditemukan';
            }
        }
        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    } 


    public function destroy()
    {
        $this->cek_destroy();

        $ids = $this->input->post('id[]');
        foreach ($ids as $id) 
        {
            $row = $this->settingTokoModel->get($id);

            if ($row) {
                $this->settingTokoModel->delete($id);
            }
        }

        $result["customActionStatus"]  = "OK";
        $result["customActionMessage"] = "Hapus data berhasil";
        
        return $result;
    }
    

}

/* End of file SettingToko.php */
/* Location: ./application/controllers/SettingToko.php */