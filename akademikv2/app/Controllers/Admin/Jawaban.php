<?php

namespace App\Controllers\Admin;
use App\Controllers\BaseController;
use App\Models\Soalmodel;
use App\Models\Jawabanmodel;
use App\Models\Levelmodel;
class Jawaban extends BaseController
{
    protected $soalmodel;
    protected $jawabanmodel;
    protected $levelmodel;
    protected $session;
    public function __construct()
	{
		$this->session = \Config\Services::session();
        $this->soalmodel = new Soalmodel();
        $this->jawabanmodel = new Jawabanmodel();
        $this->levelmodel = new Levelmodel();
	}


    public function index()
    {
        if ($this->session->get("user_nm") == "") {
			return redirect('/');
		} else {
            if ($this->session->materi_id == "") {
                $materi_id = 1;
            } else {
                $materi_id = $this->session->materi_id;
            }

            $data = [
                'materi' => $this->soalmodel->getjawAllJMateri()->getResult(),
                'level' => $this->levelmodel->getlevelByMateriId($materi_id)->getResult()
            ];
            return view('admin/jawaban',$data);
        }
        
    }

    public function showjawaban() {
        $level_id   = $this->request->getPost('level_id');
        $materi_id     = $this->request->getPost('materi_id');
        $filter     = $this->request->getPost('filter');
        $this->session->set("level_filter",$level_id);
        $this->session->set("materi_filter",$materi_id);

        $ret = $this->jawabanmodel->getJawbanGroupMateri($level_id,$materi_id)->getResult();
        echo json_encode($ret);
    }
    

    public function tambahjawaban() {
        if ($this->session->get("user_nm") == "") {
			return redirect('/');
		} else {
            $data = [
                'materi' => $this->soalmodel->getjawAllJMateri()->getResult(),
                'level' => $this->soalmodel->getLevelSoal()->getResult()
            ];
            return view('admin/tambahjawaban',$data);
        }
    }

    public function getSoalByLevelMateri() {
        $level_id = $this->request->getPost('level_id');
        $materi_id = $this->request->getPost('materi_id');

        $res = $this->jawabanmodel->getSoalByLevelMateri($level_id,$materi_id)->getResult();
        echo json_encode($res);
    }

    public function editjawaban() {
        $request = \Config\Services::request();
        $jawaban_id = $request->uri->getSegment(4);
        if ($this->session->get("user_nm") == "") {
			return redirect('/');
		} else {
            $data = [
                'jawaban' => $this->jawabanmodel->getJawabanByid($jawaban_id)->getResult(),
                'materi' => $this->soalmodel->getjawAllJMateri()->getResult(),
                'level' => $this->soalmodel->getLevelSoal()->getResult()
            ];
            return view('admin/editjawaban',$data);
        }
    }

    public function simpanjawaban() {
        $jawaban_nm = $this->request->getPost('jawaban_nm');
        $pilihan_nm = $this->request->getPost('pilihan_nm');
        $soal_id = $this->request->getPost('soal_id');
        $materi_id = $this->request->getPost('materi_id');
        $level_id = $this->request->getPost('level_id');
        $newName = "";
        $imagefile = $this->request->getFile('jawaban_img');

        if($imagefile = $this->request->getFiles()){
            foreach($imagefile['jawaban_img'] as $img){
               if ($img->isValid() && ! $img->hasMoved()){
                    $newName = $img->getClientName();
                    $img->move("../public/images/jawaban/materi/$materi_id/level/$level_id", $newName);
                   }
             }
        }

        $data = [
            'soal_id' => $soal_id,
            'jawaban_nm' => $jawaban_nm,
            'pilihan_nm' => $pilihan_nm,
            'jawaban_img' => $newName,
            'status_cd' => 'normal'
        ];
        $simpan = $this->jawabanmodel->simpanjawaban($data);
        if ($simpan) {
            $ret = "berhasil";
        } else {
            $ret = "gagal";
        }
        echo json_encode($ret);
        
        
        // echo json_encode($group[0]->group_nm);
    }

    public function updatejawaban() {
        $jawaban_id = $this->request->getPost('jawaban_id');
        $jawaban_nm = $this->request->getPost('jawaban_nm');
        $pilihan_nm = $this->request->getPost('pilihan_nm');
        $soal_id = $this->request->getPost('soal_id');
        $materi_id = $this->request->getPost('materi_id');
        $level_id = $this->request->getPost('level_id');
        $newName = "";
        if($imagefile = $this->request->getFiles()){
            foreach($imagefile['jawaban_img'] as $img){
               if ($img->isValid() && ! $img->hasMoved()){
                    $newName = $img->getClientName();
                    $img->move("../public/images/jawaban/materi/$materi_id/level/$level_id", $newName);
                        $data = [
                            'soal_id' => $soal_id,
                            'jawaban_nm' => $jawaban_nm,
                            'pilihan_nm' => $pilihan_nm,
                            'jawaban_img' => $newName,
                            'status_cd' => 'normal'
                        ];
                   }
             }
        } else {
            $data = [
                'soal_id' => $soal_id,
                'jawaban_nm' => $jawaban_nm,
                'pilihan_nm' => $pilihan_nm,
                'status_cd' => 'normal'
            ];
        }
        $update = $this->jawabanmodel->updatejawaban($jawaban_id,$data);
        if ($update) {
            $ret = "berhasil";
        } else {
            $ret = "gagal";
        }
        echo json_encode($ret);
    }

    public function hapusjawaban() {
        $jawaban_id = $this->request->getPost('jawaban_id');
        $update = $this->jawabanmodel->hapusjawaban($jawaban_id);
        if ($update) {
            $ret = "berhasil";
        } else {
            $ret = "gagal";
        }
        echo json_encode($ret);
    }
}
