<?php

namespace App\Controllers\Admin;
use App\Controllers\BaseController;
use App\Models\Materimodel;
class Materi extends BaseController
{
    protected $materimodel;
    public function __construct()
	{
		$this->session = \Config\Services::session();
        $this->materimodel = new Materimodel();
	}


    public function index()
    {
        if ($this->session->get("user_nm") == "") {
			return redirect('/');
		} else {
            // $data = [
            //     'materi' => $this->materimodel->getjawAllJMateri()->getResult(),
            //     'level' => $this->materimodel->getLevelSoal()->getResult()
            // ];
            return view('admin/materi');
        }
        
    }

    public function showmateri() {
        $ret = $this->materimodel->getMateri()->getResult();
        echo json_encode($ret);
    }

    public function simpanmateri() {
        $materi_nm = $this->request->getPost("materi_nm");

        $data = [
            "materi_nm" => $materi_nm
        ];

        $res = $this->materimodel->simpanmateri($data);
        if ($res) {
            $ret = "berhasil";
        } else {
            $ret = "gagal";
        }
        echo json_encode($ret);
    }

    public function editmateri() {
        $materi_id = $this->request->getPost("materi_id");
        $res = $this->materimodel->getMateriById($materi_id)->getResult();
        
        echo json_encode($res);
    }

    public function updatemateri() {
        $materi_id = $this->request->getPost("materi_id");
        $materi_nm = $this->request->getPost("materi_nm");

        $data = [
            "materi_nm" => $materi_nm
        ];

        $res = $this->materimodel->updatemateri($materi_id,$data);
        if ($res) {
            $ret = "berhasil";
        } else {
            $ret = "gagal";
        }
        echo json_encode($ret);
    }

    public function hapusmateri() {
        $materi_id = $this->request->getPost("materi_id");

        $data = [
            "status_cd" => "nullified"
        ];

        $res = $this->materimodel->updatemateri($materi_id,$data);
        if ($res) {
            $ret = "berhasil";
        } else {
            $ret = "gagal";
        }
        echo json_encode($ret);
    }
}
