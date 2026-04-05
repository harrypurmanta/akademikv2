<?php

namespace App\Controllers\Admin;
use App\Controllers\BaseController;
use App\Models\Levelmodel;
use App\Models\Materimodel;
class Level extends BaseController
{
    protected $levelmodel;
    protected $materimodel;
    public function __construct()
	{
		$this->session = \Config\Services::session();
        $this->levelmodel = new Levelmodel();
        $this->materimodel = new Materimodel();
	}


    public function index()
    {
        if ($this->session->get("user_nm") == "") {
			return redirect('/');
		} else {
            $data = [
                'materi' => $this->materimodel->getMateri()->getResult(),
            //     'level' => $this->levelmodel->getLevelSoal()->getResult()
            ];
            return view('admin/level',$data);
        }
        
    }

    public function showlevel() {
        $materi_id = $this->request->getPost("materi_id");
        $this->session->set("materi_id",$materi_id);
        $ret = $this->levelmodel->getlevelByMateriId($materi_id)->getResult();
        echo json_encode($ret);
    }

    public function simpanlevel() {
        $level_nm = $this->request->getPost("level_nm");
        $materi_id = $this->request->getPost("materi_id");
        $newName = "";
        $imagefile = $this->request->getFiles();
        // print_r($imagefile);exit;
        if (!empty($imagefile)) {
            foreach($imagefile['video'] as $img){
                if ($img->isValid() && ! $img->hasMoved()){
                     $newName = $img->getClientName();
                     $img->move("./video/soal/materi/$materi_id/level/$level_nm", $newName);
                    }
              }
              $data = [
                "materi_id" => $materi_id,
                "level_nm" => $level_nm,
                "video" => $newName
            ];
            $res = $this->levelmodel->simpanlevel($data);
            if ($res) {
                $ret = "berhasil";
            } else {
                $ret = "gagal";
            }
        } else {
            $ret = "kosong";
        }
        
        echo json_encode($ret);
    }

    public function editlevel() {
        $level_id = $this->request->getPost("level_id");
        $res = $this->levelmodel->getLevelById($level_id)->getResult();
        
        echo json_encode($res);
    }

    public function updatelevel() {
        $level_id = $this->request->getPost("level_id");
        $level_nm = $this->request->getPost("level_nm");
        $materi_id = $this->request->getPost("materi_id");
        $newName = "";
        $imagefile = $this->request->getFiles();
        // print_r($imagefile);exit;
        if (!empty($imagefile)) {
            foreach($imagefile['video'] as $img){
                if ($img->isValid() && ! $img->hasMoved()){
                     $newName = $img->getClientName();
                     $img->move("./video/soal/materi/$materi_id/level/$level_nm", $newName);
                    }
              }
              $data = [
                "materi_id" => $materi_id,
                "level_nm" => $level_nm,
                "video" => $newName
            ];
            $res = $this->levelmodel->updatelevel($level_id,$data);
            if ($res) {
                $ret = "berhasil";
            } else {
                $ret = "gagal";
            }
        } else {
            $ret = "kosong";
        }
        echo json_encode($ret);
    }

    public function hapuslevel() {
        $level_id = $this->request->getPost("level_id");

        $data = [
            "status_cd" => "nullified"
        ];

        $res = $this->levelmodel->updatelevel($level_id,$data);
        if ($res) {
            $ret = "berhasil";
        } else {
            $ret = "gagal";
        }
        echo json_encode($ret);
    }
}
