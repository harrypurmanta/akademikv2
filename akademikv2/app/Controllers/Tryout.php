<?php

namespace App\Controllers;
use App\Models\Soalmodel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
class Tryout extends BaseController
{
    protected $soalmodel;
    public function __construct()
	{
		$this->session = \Config\Services::session();
        $this->soalmodel = new Soalmodel();
	}

    public function index()
    {
        $request = \Config\Services::request();
        $materi_id = $request->uri->getSegment(2);
        $data['group'] = $this->soalmodel->getGroup()->getResult();
        $data['soal'] = $this->soalmodel->getSoal(1,1,$materi_id,0)->getResult();
        $data['jawaban'] = $this->soalmodel->getjawaban($data['soal'][0]->soal_id)->getResult();
        $data['total_soal'] = $this->soalmodel->getTotalSoal(1,$request->uri->getSegment(2))->getResult();
        return view('front/tryout',$data);
    }

    public function ujian() {
        $request = \Config\Services::request();
        $materi_id = $request->uri->getSegment(3);
        $data['group'] = $this->soalmodel->getGroup()->getResult();
        $data['soal'] = $this->soalmodel->getSoal(1,$request->uri->getSegment(4),$materi_id,0)->getResult();
        $data['jawaban'] = $this->soalmodel->getjawaban($data['soal'][0]->soal_id)->getResult();
        $data['total_soal'] = $this->soalmodel->getTotalSoal(1,$request->uri->getSegment(3))->getResult();
        return view('front/tryout',$data);
    }
    public function startujian() {
        $request = \Config\Services::request();
        $soal_id = $this->request->getPost("soal_id");
        $jawaban_id = $this->request->getPost("jawaban_id");
        $group_id = $this->request->getPost("group_id");
        $no_soal = $this->request->getPost("no_soal");
        $pilihan_nm = $this->request->getPost("pilihan_nm");
        $kolom_id = $this->request->getPost("kolom_id");
        $materi = $this->request->getPost("materi");
        $proc = $this->request->getPost("proc");
        $waktu = $this->request->getPost("waktu");
        $level_id = $this->request->getPost("level_id");
        $date = date("Y-m-d H:i:s");
        $soal_nm = "";
        $jawaban = "";
        $boxnomorsoal = "";
        $res_ttlsoal = "";
        $sisawaktu = "";
        if ($jawaban_id == "null") {

        } else if ($proc == "next" && $jawaban_id == "") {
            echo json_encode("jawaban_kosong");
        } else {
            // $sl_rt = $this->soalmodel->selectRemainingTime($this->session->user_id,$materi,"tryout")->getResult();
            // if (count($sl_rt)>0) {
            //     if ($sl_rt[0]->isFinish == "proses" && $proc == "start") {
            //         $cnvrt = str_replace(":","",$sl_rt[0]->remaining_time);
            //         $sisawaktu = $cnvrt / 60;
            //     } else {
            //         $data = [
            //             "remaining_time" => $waktu,
            //             "date" => $date,
            //             "status_cd" => "normal"
            //         ];
            //         $this->soalmodel->updateRemainingTime($this->session->user_id,$materi,$data,"tryout");
            //     }
                
            // } else {
            //     $data = [
            //         "remaining_time" => $waktu,
            //         "date" => $date,
            //         "status_cd" => "normal",
            //         "user_id" => $this->session->user_id,
            //         "materi_id" => $materi,
            //         "type" => "tryout",
            //         "isFinish" => "proses"
            //     ];
            //     $this->soalmodel->insertRemainingTime($data);
            // }
            
            if ($proc == "prev" || $proc == "prevsoal" || $proc == "start") {

            } else {
                $getResponByid = $this->soalmodel->getResponByPrev($soal_id,$level_id,$materi,$this->session->user_id)->getResult();
                if (count($getResponByid)>0) {
                    $data = [
                        "pilihan_nm" => $pilihan_nm,
                        "soal_id" => $soal_id,
                        "no_soal" => $no_soal,
                        "level_id" => $level_id,
                        "materi" => $materi,
                        "created_user_id" => $this->session->user_id,
                        "created_dttm" => $date,
                        "used" => 0,
                        "kolom_id" => $kolom_id,
                        // "session" => $this->session->session
                    ];
        
                    $updaterespon = $this->soalmodel->updateResponPrev($soal_id,$jawaban_id,$level_id,$materi,$this->session->user_id,$data);
                } else {
                    if ($jawaban_id !== "null" && isset($soal_id)) {
                        $data = [
                            "jawaban_id" => $jawaban_id,
                            "pilihan_nm" => $pilihan_nm,
                            "soal_id" => $soal_id,
                            "no_soal" => $no_soal,
                            "level_id" => $level_id,
                            "materi" => $materi,
                            "used" => 0,
                            "kolom_id" => $kolom_id,
                            "created_user_id" => $this->session->user_id,
                            "created_dttm" => $date,
                            "status_cd" => "normal"
                        ];
                        
                        $respon_id = $this->soalmodel->simpanRespon($data);
                    }
                }
            }
            
                $getjumlahjawab = $this->soalmodel->getResponCountByMateriUser($level_id,$materi,$this->session->user_id)->getResult();
                    if (count($getjumlahjawab)>0) {
                        $jumlahjawab = $getjumlahjawab[0]->jumlah_jawab;
                    } else {
                        $jumlahjawab = 0;
                    }
                $res_ttlsoal = $this->soalmodel->getTotalSoal($level_id,$materi)->getResult();
                
                if ($jumlahjawab == count($res_ttlsoal)) {
                    $proc = "selesai";
                }
                
                if ($proc == "selesai") {
                    // $data = [
                    //     "remaining_time" => $waktu,
                    //     "date" => $date,
                    //     "status_cd" => "normal",
                    //     "isFinish" => "finish"
                    // ];
                    // $this->soalmodel->updateRemainingTime($this->session->user_id,$materi,$data,"tryout");
                    echo json_encode(array("proc" => $proc));
                } else {
                    if ($proc == "prevsoal") {
                        $no_soal = $no_soal - 1;
                    } else if ($proc == "next") {
                        $no_soal = $no_soal + 1;
                    }
                    $res = $this->soalmodel->getSoal($no_soal,$level_id,$materi,$kolom_id)->getResult();
                    if (count($res)>0) {
                        $soal_nm = $res[0]->soal_nm;
                        $soal_id = $res[0]->soal_id;
                        $level_id = $res[0]->level_id;   
                        $level_nm = $res[0]->level_nm;   
                        $kolom_id = $res[0]->kolom_id;
                        
                        foreach ($res_ttlsoal as $boxsoal) {
                            $getResponBox = $this->soalmodel->getResponBox($boxsoal->soal_id,$level_id,$materi,$this->session->user_id)->getResult();
                            $boxclick = "onclick='setboxsoal($boxsoal->no_soal)'";
                            $boxcursor = "cursor:pointer;";
                            
                            if (count($getResponBox)>0) {
                                $pilihan_nm = " ".$getResponBox[0]->pilihan_nm;
                                $style="border:2px solid #3cce3c;width:14%;height:36px;padding:5px;margin:5px;border-radius:5px;$boxcursor";
                                if ($boxsoal->no_soal == $no_soal) {
                                    $pilihan_nmx = $getResponBox[0]->pilihan_nm;
                                    $style="border:2px solid blue;width:14%;height:36px;padding:5px;margin:5px;border-radius:5px;$boxcursor";
                                }
                            } else {
                                $pilihan_nm = "";
                                $style="border:2px solid red;width:14%;height:36px;padding:5px;margin:5px;border-radius:5px;$boxcursor";
                                if ($boxsoal->no_soal == $no_soal) {
                                    $pilihan_nmx = $pilihan_nm;
                                    $style="border:2px solid blue;width:14%;height:36px;padding:5px;margin:5px;border-radius:5px;$boxcursor";
                                }
                            }
                            $boxnomorsoal .= "<div class='col-md-2' style='$style font-size:12px;' $boxclick>".$boxsoal->no_soal."$pilihan_nm</div>";
            
                            // if (count($getResponBox)>0) {
                            //     $pilihan_nm = " ".$getResponBox[0]->pilihan_nm;
                                
                            //     $style="border:2px solid #3cce3c;width:14%;height:36px;padding:5px;margin:5px;border-radius:5px;";
                            //     if ($boxsoal->no_soal == $no_soal) {
                            //         $pilihan_nmx = $getResponBox[0]->pilihan_nm;
                            //         $style="border:2px solid blue;width:14%;height:36px;padding:5px;margin:5px;border-radius:5px;";
                            //     }
                            // } else {
                            //     $pilihan_nm = "";
                            //     $style="border:2px solid red;width:14%;height:36px;padding:5px;margin:5px;border-radius:5px;";
                            //     if ($boxsoal->no_soal == $no_soal) {
                            //         $pilihan_nmx = $pilihan_nm;
                            //         $style="border:2px solid blue;width:14%;height:36px;padding:5px;margin:5px;border-radius:5px;";
                            //     }
                            // }
                            // $boxnomorsoal .= "<div class='col-md-2' style='$style font-size:12px;'>".$boxsoal->no_soal."$pilihan_nm</div>";
                        }
    
                        if ($res[0]->soal_img == "") {
                            $img_soal = "";
                        } else {
                            $img_soal = "<div class='col-sm-10'>
                            <a href='".base_url()."/images/soal/materi/".$res[0]->materi."/besar/level/".$level_nm."/".$res[0]->soal_img."' data-toggle='lightbox'>
                            <img style='max-width: 350px;max-height: 100%;' src='".base_url()."/images/soal/materi/".$res[0]->materi."/level/".$level_nm."/".$res[0]->soal_img."' class='img-fluid'>
                            </a>
                        </div>";
                        }
        
                        $getjawaban = $this->soalmodel->getjawaban($res[0]->soal_id)->getResult();
                        $jawaban_idx = "";
                                $pilihan_nms = "";
                        foreach ($getjawaban as $key) {
                            if ($pilihan_nmx == $key->pilihan_nm) {
                                $jawaban_idx = $key->jawaban_id;
                                $pilihan_nms = $key->pilihan_nm;
                                $border = "margin-top:10px;margin-bottom:10px;background-color:#aeaebb;border-radius:5px;text-align: left;border: thick solid rgb(0, 166, 90);";
                            } else {
                                $border = "";
                            }
                            
                            if ($key->jawaban_img == null || $key->jawaban_img == "") {
                                $img_jwb = "";
                            } else {
                                $img_jwb = "<img style='max-width:350px;height:100%;' src='".base_url()."/images/jawaban/materi/".$res[0]->materi."/level/$level_id/".$key->jawaban_img."'>";
                            }
                            
                            $jawaban .= "<div id='dv_jawaban_".$key->jawaban_id."' onclick='selectJawaban(".$key->jawaban_id.",\"".$key->pilihan_nm."\")' class='p-10 col-md-12 jawaban_dv' style='display:flex;padding: 5px;margin-top:10px;margin-bottom:10px;background-color:#aeaebb;border-radius:5px;text-align: left;cursor:pointer;'><label for='pilihan_nm' style='margin-left:10px;'> ".$key->pilihan_nm.".</label> &nbsp;".$key->jawaban_nm."
                            <div>$img_jwb</div>
                                </div>";
                        }
                        $button = "";
                        $button .= "<div class='col-md-9'>";
                        $button .= "<button onclick='startujian(\"prevsoal\")' style='font-size:16px;padding-left:25px;padding-right:25px;' class='btn btn-success'>Previous</button> ";
                            
                        $button .= "<button onclick='startujian(\"next\")' style='font-size:16px;padding-left:25px;padding-right:25px;' class='btn btn-success'>Next</button>";
                        $button .= "</div>";
                        
                       
                        
                        if ($jumlahjawab == count($res_ttlsoal) - 1 || $jumlahjawab == count($res_ttlsoal)) {
                            $button .= "<button onclick='startujian(\"selesai\")' style='font-size:16px;padding-left:25px;padding-right:25px;' class='btn btn-primary'>Selesai</button>";
                        }
                        
                        
                        
                            
                        
                        echo json_encode(array("soal_id"=>$soal_id, "soal_nm" => $soal_nm,"no_soal"=>$no_soal, "level_id"=>$level_id,"kolom_id"=>$kolom_id, "jawaban_nm" => $jawaban, "boxnomorsoal" => $boxnomorsoal, "button" => $button, "proc" => $proc, "img_soal"=>$img_soal,"jawaban_idx"=>$jawaban_idx,"pilihan_nms"=>$pilihan_nms));
                    } else {
                        $proc = "belumadasoal";
                        echo json_encode(array("proc" => $proc));
                    }
                }
        }
        
    }

    public function hasiltryout() {
        $request = \Config\Services::request();
        $user_id = $this->session->user_id;
        $materi_id = $request->uri->getSegment(3);
        $level_id = $request->uri->getSegment(4);
        $benar = 0;
        $salah = 0;
        $nilai = 0;
        $getRespon = $this->soalmodel->getRespon($materi_id,$level_id,$this->session->user_id)->getResult();
        if (count($getRespon)>0) {
            foreach ($getRespon as $key) {
                // $soal_terjawab = $soal_terjawab + 1;
                if ($key->pilihan_nm == $key->kunci) {
                    $benar = $benar + 1;
                } else {
                    $salah = $salah + 1;
                }
            }
            $nilai = $benar * 2;
            $data = [
                "nilai" => $nilai,
                "benar" => $benar,
                "salah" => $salah
            ];
        } else {
            $data = [
                "nilai" => $nilai,
                "benar" => $benar,
                "salah" => $salah
            ];
        }
        
        return view('front/hasiltryout',$data);
    }

}