<?php

namespace App\Controllers\Admin;
use App\Controllers\BaseController;
use App\Models\Soalmodel;
use App\Models\Jawabanmodel;
use App\Models\Levelmodel;
class Soal extends BaseController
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
                'materi' => $this->soalmodel->getAllMateri()->getResult(),
                'level' => $this->levelmodel->getlevelByMateriId($materi_id)->getResult(),
            ];
            return view('admin/soal',$data);
        }
        
    }

    public function getlevelbymateriid() {
        $materi_id = $this->request->getPost('materi_id');
        $res = $this->levelmodel->getlevelByMateriId($materi_id)->getResult();
        
        $ret = ""; 
        if (count($res)>0) {
            $res_soal = $this->soalmodel->getNoSoal($materi_id,$res[0]->level_id)->getResult();
                if ($res_soal[0]->no_soal == null) {
                    $no_soal = 1;
                } else {
                    $no_soal = $res_soal[0]->no_soal + 1;
                }
            foreach ($res as $key) {
                $ret .= "<option value='".$key->level_id."'>".$key->level_nm."</option>";
            }
        } else {
            $no_soal = 0;
            $ret = "<option>Tidak ada data</option>";
        }
        echo json_encode(array("ret"=>$ret,"no_soal"=>$no_soal));
    }

    public function showsoal() {
        $level_id = $this->request->getPost('level_id');
        $materi_id = $this->request->getPost('materi_id');
        $this->session->set("level_id",$level_id);
        $this->session->set("materi_id",$materi_id);
        $ret = $this->soalmodel->getSoalBygrmt($level_id,$materi_id)->getResult();
        echo json_encode($ret);
    }

    public function tambahsoal() {
        if ($this->session->materi_id == "") {
            $materi_id = 1;
        } else {
            $materi_id = $this->session->materi_id;
        }

        if ($this->session->level_id == "") {
            $level_id = 1;
        } else {
            $level_id = $this->session->level_id;
        }
        $data = [
            'no_soal' => $this->soalmodel->getNoSoal($materi_id,$level_id)->getResult(),
            'materi' => $this->soalmodel->getAllMateri()->getResult(),
            'level' => $this->levelmodel->getlevelByMateriId($materi_id)->getResult()
        ];
        return view('admin/tambahsoal',$data);
    }

    public function editsoal() {
        $request = \Config\Services::request();
        $soal_id = $request->uri->getSegment(4);
        if ($this->session->get("user_nm") == "") {
			return redirect('/');
		} else {
            $data = [
                'soal' => $this->soalmodel->getSoalByid($soal_id)->getResult(),
                'materi' => $this->soalmodel->getAllMateri()->getResult(),
                'level' => $this->levelmodel->getlevelByMateriId($this->session->materi_id)->getResult(),
                'jawaban' => $this->jawabanmodel->getJawabanBySoalid($soal_id)->getResult()
            ];
            return view('admin/editsoal',$data);
        }
        
    }

    public function simpansoal() {
        $soal_nm = $this->request->getPost('soal_nm');
        $materi_id = $this->request->getPost('materi_id');
        $kunci = $this->request->getPost('kunci');
        $level_id = $this->request->getPost('level_id');
        $no_soal = $this->request->getPost('no_soal');
        $pembahasan_nm = $this->request->getPost('pembahasan_nm');

        $jawaban_nm_A = $this->request->getPost('jawaban_nm_A');
        $jawaban_nm_B = $this->request->getPost('jawaban_nm_B');
        $jawaban_nm_C = $this->request->getPost('jawaban_nm_C');
        $jawaban_nm_D = $this->request->getPost('jawaban_nm_D');
        $jawaban_nm_E = $this->request->getPost('jawaban_nm_E');

        $this->session->set("group_id",$level_id);
        $this->session->set("materi_id",$materi_id);
        $resLevel = $this->levelmodel->getlevelById($level_id)->getResult();
        $imagefile = $this->request->getFiles();

        $level_nm = $resLevel[0]->level_nm;
        $newName = "";
        $pembahasan_img = "";
        if (isset($imagefile['soal_img'])) {
            foreach($imagefile['soal_img'] as $img){
               if ($img->isValid() && ! $img->hasMoved()){
                    $newName = $img->getClientName();
                    $img->move("./images/soal/materi/$materi_id/level/$level_nm", $newName);
                    copy("./images/soal/materi/$materi_id/level/$level_nm/$newName","../public/images/soal/materi/$materi_id/besar/level/$level_nm/$newName");
                   }
             }
        }

        if (isset($imagefile['pembahasan_img'])) {
             foreach($imagefile['pembahasan_img'] as $imgs){
                if ($imgs->isValid() && ! $imgs->hasMoved()){
                     $pembahasan_img = $imgs->getClientName();
                     $imgs->move("./images/pembahasan/materi/$materi_id/level/$level_nm", $pembahasan_img);
                    //  $imgs->move("../public/images/pembahasan/materi/$materi_id/besar/level/$level_nm", $pembahasan_img);
                    }
              }
        }

        if (isset($imagefile['pembahasan_img']) && isset($imagefile['soal_img'])) {
            $data = [
                'soal_nm' => $soal_nm,
                'level_id' => $level_id,
                'no_soal' => $no_soal,
                'kunci' => $kunci,
                'materi' => $materi_id,
                'soal_img' => $newName,
                'pembahasan_img' => $pembahasan_img,
                'pembahasan_nm' => $pembahasan_nm,
                'status_cd' => 'normal'
            ];
        } else if (isset($imagefile['pembahasan_img']) && !isset($imagefile['soal_img'])) {
            $data = [
                'soal_nm' => $soal_nm,
                'level_id' => $level_id,
                'no_soal' => $no_soal,
                'kunci' => $kunci,
                'materi' => $materi_id,
                // 'soal_img' => $newName,
                'pembahasan_img' => $pembahasan_img,
                'pembahasan_nm' => $pembahasan_nm,
                'status_cd' => 'normal'
            ];
        } else if (!isset($imagefile['pembahasan_img']) && isset($imagefile['soal_img'])) {
            $data = [
                'soal_nm' => $soal_nm,
                'level_id' => $level_id,
                'no_soal' => $no_soal,
                'kunci' => $kunci,
                'materi' => $materi_id,
                'soal_img' => $newName,
                // 'pembahasan_img' => $pembahasan_img,
                'pembahasan_nm' => $pembahasan_nm,
                'status_cd' => 'normal'
            ];
        } else if (!isset($imagefile['pembahasan_img']) && !isset($imagefile['soal_img'])) {
            $data = [
                'soal_nm' => $soal_nm,
                'level_id' => $level_id,
                'no_soal' => $no_soal,
                'kunci' => $kunci,
                'materi' => $materi_id,
                // 'soal_img' => $newName,
                // 'pembahasan_img' => $pembahasan_img,
                'pembahasan_nm' => $pembahasan_nm,
                'status_cd' => 'normal'
            ];
        }

        // $data = [
        //     'soal_nm' => $soal_nm,
        //     'level_id' => $level_id,
        //     'no_soal' => $no_soal,
        //     'kunci' => $kunci,
        //     'materi' => $materi_id,
        //     "soal_img" => $newName,
        //     "pembahasan_img" => $pembahasan_img,
        //     'pembahasan_nm' => $pembahasan_nm,
        //     'status_cd' => 'normal'
        // ];
        $soal_id = $this->soalmodel->simpansoal($data);
        if ($soal_id) {
            if (isset($imagefile['jawaban_img_A'])) {
                $imgA = $imagefile['jawaban_img_A'][0];
                if ($imgA->isValid() && ! $imgA->hasMoved()){
                     $jawaban_img_A = $imgA->getClientName();
                     $imgA->move("./images/jawaban/materi/$materi_id/level/$level_id", $jawaban_img_A);
                 }
                 $dataA = [
                    'soal_id' => $soal_id,
                    'jawaban_nm' => $jawaban_nm_A,
                    'pilihan_nm' => "A",
                    'jawaban_img' => $jawaban_img_A,
                    'status_cd' => 'normal'
                ];
            } else {
                $dataA = [
                    'soal_id' => $soal_id,
                    'jawaban_nm' => $jawaban_nm_A,
                    'pilihan_nm' => "A",
                    'status_cd' => 'normal'
                ];
            }
            $simpanA = $this->jawabanmodel->simpanjawaban($dataA);

            if ($simpanA) {
                if (isset($imagefile['jawaban_img_B'])) {
                    $imgB = $imagefile['jawaban_img_B'][0];
                    if ($imgB->isValid() && ! $imgB->hasMoved()){
                         $jawaban_img_B = $imgB->getClientName();
                         $imgB->move("./images/jawaban/materi/$materi_id/level/$level_id", $jawaban_img_B);
                     }
                     $dataB = [
                        'soal_id' => $soal_id,
                        'jawaban_nm' => $jawaban_nm_B,
                        'pilihan_nm' => "B",
                        'jawaban_img' => $jawaban_img_B,
                        'status_cd' => 'normal'
                    ];
                } else {
                    $dataB = [
                        'soal_id' => $soal_id,
                        'jawaban_nm' => $jawaban_nm_B,
                        'pilihan_nm' => "B",
                        'status_cd' => 'normal'
                    ];
                }
                
                $simpanB = $this->jawabanmodel->simpanjawaban($dataB);
                if ($simpanB) {
                    if (isset($imagefile['jawaban_img_C'])) {
                        $imgC = $imagefile['jawaban_img_C'][0];
                        if ($imgC->isValid() && ! $imgC->hasMoved()){
                             $jawaban_img_C = $imgC->getClientName();
                             $imgC->move("./images/jawaban/materi/$materi_id/level/$level_id", $jawaban_img_C);
                         }
                         $dataC = [
                            'soal_id' => $soal_id,
                            'jawaban_nm' => $jawaban_nm_C,
                            'pilihan_nm' => "C",
                            'jawaban_img' => $jawaban_img_C,
                            'status_cd' => 'normal'
                        ];
                    } else {
                        $dataC = [
                            'soal_id' => $soal_id,
                            'jawaban_nm' => $jawaban_nm_C,
                            'pilihan_nm' => "C",
                            'status_cd' => 'normal'
                        ];
                    }

                    $simpanC = $this->jawabanmodel->simpanjawaban($dataC);
                    if ($simpanC) {
                        if (isset($imagefile['jawaban_img_D'])) {
                            $imgD = $imagefile['jawaban_img_D'][0];
                            if ($imgD->isValid() && ! $imgD->hasMoved()){
                                 $jawaban_img_D = $imgD->getClientName();
                                 $imgD->move("./images/jawaban/materi/$materi_id/level/$level_id", $jawaban_img_D);
                             }
                             $dataD = [
                                'soal_id' => $soal_id,
                                'jawaban_nm' => $jawaban_nm_D,
                                'pilihan_nm' => "D",
                                'jawaban_img' => $jawaban_img_D,
                                'status_cd' => 'normal'
                            ];
                        } else {
                            $dataD = [
                                'soal_id' => $soal_id,
                                'jawaban_nm' => $jawaban_nm_D,
                                'pilihan_nm' => "D",
                                'status_cd' => 'normal'
                            ];
                        }
                        
                        

                        $simpanD = $this->jawabanmodel->simpanjawaban($dataD);
                        if ($simpanD) {
                            if (isset($imagefile['jawaban_img_E'])) {
                                $imgE = $imagefile['jawaban_img_E'][0];
                                if ($imgE->isValid() && ! $imgE->hasMoved()){
                                     $jawaban_img_E = $imgE->getClientName();
                                     $imgE->move("./images/jawaban/materi/$materi_id/level/$level_id", $jawaban_img_E);
                                 }
                                 $dataE = [
                                    'soal_id' => $soal_id,
                                    'jawaban_nm' => $jawaban_nm_E,
                                    'pilihan_nm' => "E",
                                    'jawaban_img' => $jawaban_img_E,
                                    'status_cd' => 'normal'
                                ];
                                $simpanE = $this->jawabanmodel->simpanjawaban($dataE);
                                if ($simpanE) {
                                    $ret = "berhasil";
                                } else {
                                    $ret = "gagalE";
                                }
                            } else if ($jawaban_nm_E != "") {
                                $dataE = [
                                    'soal_id' => $soal_id,
                                    'jawaban_nm' => $jawaban_nm_E,
                                    'pilihan_nm' => "E",
                                    'status_cd' => 'normal'
                                ];
                                $simpanE = $this->jawabanmodel->simpanjawaban($dataE);
                                if ($simpanE) {
                                    $ret = "berhasil";
                                } else {
                                    $ret = "gagalE";
                                }
                            } else {
                                $ret = "berhasil";
                            }

                        } else {
                            $ret = "gagalD";
                        }
                        
                    } else {
                        $ret = "gagaC";
                    }
                    
                } else {
                    $ret = "gagalB";
                }
                
            } else {
                $ret = "gagalA";
            }

        } else {
            $ret = "gagal";
        }
        echo json_encode($ret);
        // echo json_encode($group[0]->group_nm);
    }

    public function updatesoal() {
        $soal_id = $this->request->getPost('soal_id');
        $soal_nm = $this->request->getPost('soal_nm');
        $materi_id = $this->request->getPost('materi_id');
        $kunci = $this->request->getPost('kunci');
        $level_id = $this->request->getPost('level_id');
        $no_soal = $this->request->getPost('no_soal');
        $pembahasan_nm = $this->request->getPost('pembahasan_nm');
        $resLevel = $this->levelmodel->getlevelById($level_id)->getResult();
        $imagefile = $this->request->getFiles();

        $level_nm = $resLevel[0]->level_nm;
        $this->session->set("group_id",$level_id);
        $this->session->set("materi_id",$materi_id);

        $jawaban_id_A = $this->request->getPost('jawaban_id_A');
        $jawaban_id_B = $this->request->getPost('jawaban_id_B');
        $jawaban_id_C = $this->request->getPost('jawaban_id_C');
        $jawaban_id_D = $this->request->getPost('jawaban_id_D');
        $jawaban_id_E = $this->request->getPost('jawaban_id_E');

        $jawaban_nm_A = $this->request->getPost('jawaban_nm_A');
        $jawaban_nm_B = $this->request->getPost('jawaban_nm_B');
        $jawaban_nm_C = $this->request->getPost('jawaban_nm_C');
        $jawaban_nm_D = $this->request->getPost('jawaban_nm_D');
        $jawaban_nm_E = $this->request->getPost('jawaban_nm_E');

        $newName = "";
        if (isset($imagefile['soal_img'])) {
            foreach($imagefile['soal_img'] as $img){
               if ($img->isValid() && ! $img->hasMoved()){
                    $newName = $img->getClientName();
                    $img->move("../public/images/soal/materi/$materi_id/level/$level_nm", $newName);
                   }
             }
        }

        if (isset($imagefile['pembahasan_img'])) {
             foreach($imagefile['pembahasan_img'] as $imgs){
                if ($imgs->isValid() && ! $imgs->hasMoved()){
                     $pembahasan_img = $imgs->getClientName();
                     $imgs->move("../public/images/pembahasan/materi/$materi_id/level/$level_nm", $pembahasan_img);
                    }
              }
        }

        if (isset($imagefile['pembahasan_img']) && isset($imagefile['soal_img'])) {
            $data = [
                'soal_nm' => $soal_nm,
                'level_id' => $level_id,
                'no_soal' => $no_soal,
                'kunci' => $kunci,
                'materi' => $materi_id,
                'soal_img' => $newName,
                'pembahasan_img' => $pembahasan_img,
                'pembahasan_nm' => $pembahasan_nm,
                'status_cd' => 'normal'
            ];
        } else if (isset($imagefile['pembahasan_img']) && !isset($imagefile['soal_img'])) {
            $data = [
                'soal_nm' => $soal_nm,
                'level_id' => $level_id,
                'no_soal' => $no_soal,
                'kunci' => $kunci,
                'materi' => $materi_id,
                // 'soal_img' => $newName,
                'pembahasan_img' => $pembahasan_img,
                'pembahasan_nm' => $pembahasan_nm,
                'status_cd' => 'normal'
            ];
        } else if (!isset($imagefile['pembahasan_img']) && isset($imagefile['soal_img'])) {
            $data = [
                'soal_nm' => $soal_nm,
                'level_id' => $level_id,
                'no_soal' => $no_soal,
                'kunci' => $kunci,
                'materi' => $materi_id,
                'soal_img' => $newName,
                // 'pembahasan_img' => $pembahasan_img,
                'pembahasan_nm' => $pembahasan_nm,
                'status_cd' => 'normal'
            ];
        } else if (!isset($imagefile['pembahasan_img']) && !isset($imagefile['soal_img'])) {
            $data = [
                'soal_nm' => $soal_nm,
                'level_id' => $level_id,
                'no_soal' => $no_soal,
                'kunci' => $kunci,
                'materi' => $materi_id,
                // 'soal_img' => $newName,
                // 'pembahasan_img' => $pembahasan_img,
                'pembahasan_nm' => $pembahasan_nm,
                'status_cd' => 'normal'
            ];
        }
        
        $update = $this->soalmodel->updatesoal($soal_id,$data);
        
        if ($update) {
            if (isset($imagefile['jawaban_img_A'])) {
                $imgA = $imagefile['jawaban_img_A'][0];
                if ($imgA->isValid() && ! $imgA->hasMoved()){
                     $jawaban_img_A = $imgA->getClientName();
                     $imgA->move("../public/images/jawaban/materi/$materi_id/level/$level_id", $jawaban_img_A);
                 }
                 $dataA = [
                    'soal_id' => $soal_id,
                    'jawaban_nm' => $jawaban_nm_A,
                    'pilihan_nm' => "A",
                    'jawaban_img' => $jawaban_img_A,
                    'status_cd' => 'normal'
                ];
            } else {
                $dataA = [
                    'soal_id' => $soal_id,
                    'jawaban_nm' => $jawaban_nm_A,
                    'pilihan_nm' => "A",
                    'status_cd' => 'normal'
                ];
            }
            $updateA = $this->jawabanmodel->updatejawaban($jawaban_id_A,$dataA);
            
            if ($updateA) {
                if (isset($imagefile['jawaban_img_B'])) {
                    $imgB = $imagefile['jawaban_img_B'][0];
                    if ($imgB->isValid() && ! $imgB->hasMoved()){
                         $jawaban_img_B = $imgB->getClientName();
                         $imgB->move("../public/images/jawaban/materi/$materi_id/level/$level_id", $jawaban_img_B);
                     }
                     $dataB = [
                        'soal_id' => $soal_id,
                        'jawaban_nm' => $jawaban_nm_B,
                        'pilihan_nm' => "B",
                        'jawaban_img' => $jawaban_img_B,
                        'status_cd' => 'normal'
                    ];
                } else {
                    $dataB = [
                        'soal_id' => $soal_id,
                        'jawaban_nm' => $jawaban_nm_B,
                        'pilihan_nm' => "B",
                        'status_cd' => 'normal'
                    ];
                }
                
                $updateB = $this->jawabanmodel->updatejawaban($jawaban_id_B,$dataB);
                if ($updateB) {
                    if (isset($imagefile['jawaban_img_C'])) {
                        $imgC = $imagefile['jawaban_img_C'][0];
                        if ($imgC->isValid() && ! $imgC->hasMoved()){
                             $jawaban_img_C = $imgC->getClientName();
                             $imgC->move("../public/images/jawaban/materi/$materi_id/level/$level_id", $jawaban_img_C);
                         }
                         $dataC = [
                            'soal_id' => $soal_id,
                            'jawaban_nm' => $jawaban_nm_C,
                            'pilihan_nm' => "C",
                            'jawaban_img' => $jawaban_img_C,
                            'status_cd' => 'normal'
                        ];
                    } else {
                        $dataC = [
                            'soal_id' => $soal_id,
                            'jawaban_nm' => $jawaban_nm_C,
                            'pilihan_nm' => "C",
                            'status_cd' => 'normal'
                        ];
                    }

                    $updateC = $this->jawabanmodel->updatejawaban($jawaban_id_C,$dataC);
                    if ($updateC) {
                        if (isset($imagefile['jawaban_img_D'])) {
                            $imgD = $imagefile['jawaban_img_D'][0];
                            if ($imgD->isValid() && ! $imgD->hasMoved()){
                                 $jawaban_img_D = $imgD->getClientName();
                                 $imgD->move("../public/images/jawaban/materi/$materi_id/level/$level_id", $jawaban_img_D);
                             }
                             $dataD = [
                                'soal_id' => $soal_id,
                                'jawaban_nm' => $jawaban_nm_D,
                                'pilihan_nm' => "D",
                                'jawaban_img' => $jawaban_img_D,
                                'status_cd' => 'normal'
                            ];
                        } else {
                            $dataD = [
                                'soal_id' => $soal_id,
                                'jawaban_nm' => $jawaban_nm_D,
                                'pilihan_nm' => "D",
                                'status_cd' => 'normal'
                            ];
                        }

                        $updateD = $this->jawabanmodel->updatejawaban($jawaban_id_D,$dataD);
                        if ($updateD) {
                            if (isset($imagefile['jawaban_img_E'])) {
                                $imgE = $imagefile['jawaban_img_E'][0];
                                if ($imgE->isValid() && ! $imgE->hasMoved()){
                                     $jawaban_img_E = $imgE->getClientName();
                                     $imgE->move("../public/images/jawaban/materi/$materi_id/level/$level_id", $jawaban_img_E);
                                 }
                                 $dataE = [
                                    'soal_id' => $soal_id,
                                    'jawaban_nm' => $jawaban_nm_E,
                                    'pilihan_nm' => "E",
                                    'jawaban_img' => $jawaban_img_E,
                                    'status_cd' => 'normal'
                                ];
                            } else if ($jawaban_nm_E != "") {
                                $dataE = [
                                    'soal_id' => $soal_id,
                                    'jawaban_nm' => $jawaban_nm_E,
                                    'pilihan_nm' => "E",
                                    'status_cd' => 'normal'
                                ];
                                $updateE = $this->jawabanmodel->updatejawaban($jawaban_id_E,$dataE);

                                if ($updateE) {
                                    $ret = "berhasil";
                                } else {
                                    $ret = "gagalE";
                                }
                            } else {
                                $ret = "berhasil";
                            }
                        } else {
                            $ret = "gagalD";
                        }
                        
                    } else {
                        $ret = "gagaC";
                    }
                    
                } else {
                    $ret = "gagalB";
                }
                
            } else {
                $ret = "gagalA";
            }
        } else {
            $ret = "gagal";
        }
        
        echo json_encode($ret);
    }

    public function uploadjawabanimg() {
        $file = $this->request->getFile('jawaban_img');
        $jawaban_id = $this->request->getPost('jawaban_id');
        $materi_id = $this->request->getPost('materi_id');
        $level_id = $this->request->getPost('level_id');
        $resLevel = $this->levelmodel->getlevelById($level_id)->getResult();
        if ($file->isValid() && !$file->hasMoved()){
            $newName = $file->getClientName();
            $file->move("../public/images/jawaban/materi/$materi_id/level/".$resLevel[0]->level_nm."", $newName);
            $data = [
                'jawaban_img' => $newName
            ];
            $update = $this->jawabanmodel->updatejawaban($jawaban_id,$data);
            if ($update) {
                $img = "<button onclick='hapusgambar(".$jawaban_id.")' style='position: absolute;' type='button' class='btn btn-sm btn-danger'><i class='fa fa-trash'></i></button><img src='".base_url()."/images/jawaban/materi/$materi_id/level/".$resLevel[0]->level_nm."/$newName' style='width: 250px;max-height:100%;'/>";
                // $rets = "berhasil";
                $ret = array("ret" => "berhasil", "img" => $img);
            } else {
                $ret = "gagal";
            }
        } else {
            $ret = "gagal";
        }

        echo json_encode($ret);
    }

    public function hapusgambar() {
        $jawaban_id = $this->request->getPost('jawaban_id');
        $data = [
            "jawaban_img" => NULL
        ];
        $update = $this->jawabanmodel->hapusgambar($jawaban_id);
        if ($update) {
            $ret = "berhasil";
        } else {
            $ret = "gagal";
        }
        echo json_encode($ret);
    }

    public function hapusgambarsoal() {
        $soal_id = $this->request->getPost('soal_id');
        $data = [
            "soal_img" => NULL
        ];
        $update = $this->soalmodel->hapusgambarsoal($soal_id);
        if ($update) {
            $ret = "berhasil";
        } else {
            $ret = "gagal";
        }
        echo json_encode($ret);
    }

    public function hapusgambarpembsoal() {
        $soal_id = $this->request->getPost('soal_id');
        $data = [
            "pembahasan_img" => NULL
        ];
        $update = $this->soalmodel->hapusgambarpembsoal($soal_id);
        if ($update) {
            $ret = "berhasil";
        } else {
            $ret = "gagal";
        }
        echo json_encode($ret);
    }

    public function viewimg() {
        $jawaban_id = $this->request->getPost('jawaban_id');
        $res = $this->jawabanmodel->getJawabanByid($jawaban_id)->getResult();
        if (count($res)>0) {
            $img = "<img src='".base_url()."/images/jawaban/materi/".$res[0]->materi."/level/".$res[0]->level_nm."/".$res[0]->jawaban_img."' style='width: 100%;max-height:100%;'/>";
        } else {
            $img = "Gambar tidak ada";
        }
        echo json_encode($img);
    }

    public function hapussoal() {
        $soal_id = $this->request->getPost('soal_id');
        $data = [
            'status_cd' => 'nullified'
        ];
        $this->soalmodel->hapussoal($soal_id,$data);
        // echo json_encode(array("soal_id"=>$soal_id,"group_nm"=>$group[0]->group_nm));
        echo json_encode("sukses");
    }
}