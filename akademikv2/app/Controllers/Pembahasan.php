<?php

namespace App\Controllers;
use App\Models\Soalmodel;
use App\Models\Pembahasanmodel;
use App\Models\Levelmodel;
use App\Models\Usersmodel;
use TCPDF;
class Pembahasan extends BaseController
{
    protected $soalmodel;
    protected $levelmodel;
    protected $pembahasanmodel;
    protected $usersmodel;
    public function __construct()
	{
		$this->session = \Config\Services::session();
        $this->soalmodel = new Soalmodel();
        $this->pembahasanmodel = new Pembahasanmodel();
        $this->levelmodel = new Levelmodel();
        $this->usersmodel = new Usersmodel();
	}


    public function index()
    {
        if ($this->session->get("user_nm") == "") {
			return redirect('/');
		} else {
            $data = [
                'materi' => $this->soalmodel->getjawAllJMateri()->getResult()
            ];
            return view('front/pembahasan/pembahasan',$data);
        }
        
    }

    public function pilihanMateri() {
        $request = \Config\Services::request();
        $data = [
            'level' => $this->levelmodel->getlevelByMateriId($request->uri->getSegment(3))->getResult(),
            'materi_id' => $request->uri->getSegment(3),
            'materi' => $this->soalmodel->getMateriById($request->uri->getSegment(3))->getResult()
        ];
        

        return view('front/pembahasan/pembahasan_pilihanmateri',$data);
    }

    public function ujian() {
        $request = \Config\Services::request();
        $data = [
            'level' => $this->soalmodel->getLevelSoalById($request->uri->getSegment(4))->getResult(),
            'materi_id' => $request->uri->getSegment(3),
            'materi' => $this->soalmodel->getMateriById($request->uri->getSegment(3))->getResult()
        ];
        return view('front/pembahasan/tryout',$data);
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
                // $getResponByid = $this->soalmodel->getResponByPrev($soal_id,$level_id,$materi,$this->session->user_id)->getResult();
                // if (count($getResponByid)>0) {
                //     $data = [
                //         "jawaban_id" => $jawaban_id,
                //         "pilihan_nm" => $pilihan_nm,
                //         "soal_id" => $soal_id,
                //         "no_soal" => $no_soal,
                //         "level_id" => $level_id,
                //         "materi" => $materi,
                //         "created_user_id" => $this->session->user_id,
                //         "created_dttm" => $date,
                //         "used" => 0,
                //         "kolom_id" => $kolom_id,
                //         // "session" => $this->session->session
                //     ];
        
                //     $updaterespon = $this->soalmodel->updateResponPrev($soal_id,$jawaban_id,$level_id,$materi,$this->session->user_id,$data);
                // } else {
                //     if ($jawaban_id !== "null" && isset($soal_id)) {
                //         $data = [
                //             "jawaban_id" => $jawaban_id,
                //             "pilihan_nm" => $pilihan_nm,
                //             "soal_id" => $soal_id,
                //             "no_soal" => $no_soal,
                //             "level_id" => $level_id,
                //             "materi" => $materi,
                //             "used" => 0,
                //             "kolom_id" => $kolom_id,
                //             "created_user_id" => $this->session->user_id,
                //             "created_dttm" => $date,
                //             // "session" => $this->session->session
                //         ];
                        
                //         $respon_id = $this->soalmodel->simpanRespon($data);
                //     }
                // }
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
                        $res_ttlsoal = $this->soalmodel->getTotalSoal($level_id,$materi)->getResult();
                        foreach ($res_ttlsoal as $boxsoal) {
                            $getResponBox = $this->soalmodel->getResponBoxPembahasan($boxsoal->soal_id,$level_id,$materi,$this->session->user_id)->getResult();
                            // if ($group_id == 2) {
                            //     $boxclick = "onclick='setboxsoal($boxsoal->no_soal)'";
                            //     $boxcursor = "cursor:pointer;";
                            // } else {
                            //     $boxclick = "";
                            //     $boxcursor = "";
                            // }
            
                            if (count($getResponBox)>0) {
                                $pilihan_nm = " ".$getResponBox[0]->pilihan_nm;
                                
                                if ($getResponBox[0]->pilihan_nm == $getResponBox[0]->kunci) {
                                    $style="border:2px solid #3cce3c;width:14%;height:36px;padding:5px;margin:5px;border-radius:5px;cursor:pointer;";
                                } else {
                                    $style="border:2px solid red;width:14%;height:36px;padding:5px;margin:5px;border-radius:5px;cursor:pointer;";
                                }
                                
                                if ($boxsoal->no_soal == $no_soal) {
                                    $pilihan_nmx = $getResponBox[0]->pilihan_nm;
                                    $style="border:2px solid blue;width:14%;height:36px;padding:5px;margin:5px;border-radius:5px;cursor:pointer;";
                                }
                            } else {
                                $pilihan_nm = "";
                                $style="border:2px solid red;width:14%;height:36px;padding:5px;margin:5px;border-radius:5px;cursor:pointer;";
                                if ($boxsoal->no_soal == $no_soal) {
                                    $pilihan_nmx = $pilihan_nm;
                                    $style="border:2px solid blue;width:14%;height:36px;padding:5px;margin:5px;border-radius:5px;cursor:pointer;";
                                }
                            }
                            $boxnomorsoal .= "<div class='col-md-2' onclick='setboxsoal(".$boxsoal->no_soal.")' style='$style font-size:12px;'>".$boxsoal->no_soal."$pilihan_nm</div>";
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
                            
                            if ($key->jawaban_img == "") {
                                $img_jwb = "";
                            } else {
                                $img_jwb = "<img style='max-width:350px;height:100%;' src='".base_url()."/images/jawaban/materi/".$res[0]->materi."/level/$level_id/".$key->jawaban_img."'>";
                            }
                            
                            $jawaban .= "<div id='dv_jawaban_".$key->jawaban_id."' onclick='selectJawaban(".$key->jawaban_id.",\"".$key->pilihan_nm."\")' class='col-md-12 jawaban_dv' style='display:flex;padding: 5px;margin-top:10px;margin-bottom:10px;background-color:#aeaebb;border-radius:5px;text-align: left;cursor:pointer;'> <label for='pilihan_nm' style='margin-left:10px;'>".$key->pilihan_nm.". </label> &nbsp; <span>".$key->jawaban_nm."</span>
                            <div>$img_jwb</div>
                                </div>";
                        }

                        // PEMBAHASAN

                $pembahasan = "<div class='col-md-12'>
                <button onclick='if(document.getElementById(\"spoiler\") .style.display==\"none\") {document.getElementById(\"spoiler\") .style.display=\"\"}else{document.getElementById(\"spoiler\") .style.display=\"none\"}' style='margin-bottom:10px;' type='button' class='btn bg-gradient-secondary'>pembahasan</button><br>
                <div id='spoiler' style='display:none;border: 1px solid black;background-color: #8fbc8f;border-radius:5px;'>";
                if ($res[0]->pembahasan_img != "") {
                    $pembahasan .= "<img style='padding:10px;max-height:100%; max-width:100%;' src='/images/pembahasan/materi/".$res[0]->materi."/level/$level_nm/".$res[0]->pembahasan_img."'>";
                } else {
                    $resjawaban_nm = $this->pembahasanmodel->getJawabannm($res[0]->kunci,$res[0]->soal_id)->getResult();
                    $pembahasan .= "<div style='margin: 20px;background-color: white;padding: 10px;'><span>".$resjawaban_nm[0]->pilihan_nm.". ".$resjawaban_nm[0]->jawaban_nm."</span>
                    <br><p>".$res[0]->pembahasan_nm."</p>
                    </div>";
                }
                
        $pembahasan .= "</div>
             </div>";

                        $button = "";
                        if (count($res_ttlsoal) == $no_soal) {
                            $button = "<button onclick='startujian(\"selesai\")' style='font-size:16px;padding-left:25px;padding-right:25px;' class='btn btn-success'>Selesai</button>";
                        } else {
                            if ($group_id == 2) {
                                $button .= "<button onclick='startujian(\"prevsoal\")' style='font-size:16px;padding-left:25px;padding-right:25px;' class='btn btn-success'>Previous</button> ";
                            }
                            
                            $button .= "<button onclick='startujian(\"next\")' style='font-size:16px;padding-left:25px;padding-right:25px;' class='btn btn-success'>Next</button>";
                        }
                        echo json_encode(array("soal_id"=>$soal_id, "soal_nm" => $soal_nm,"no_soal"=>$no_soal, "level_id"=>$level_id,"kolom_id"=>$kolom_id, "jawaban_nm" => $jawaban, "boxnomorsoal" => $boxnomorsoal, "button" => $button, "proc" => $proc, "img_soal"=>$img_soal,"jawaban_idx"=>$jawaban_idx,"pilihan_nms"=>$pilihan_nms,"pembahasan"=>$pembahasan));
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

    public function kirimemail() {
        $mailService = \Config\Services::email();
        $user_id = $this->session->user_id;
        $materi_id = $this->request->getPost("materi");
        $level_id = $this->request->getPost("level_id");
        $benar = 0;
        $salah = 0;
        $nilai = 0;
        $mhs = $this->usersmodel->getbyUserId($user_id)->getResult();
        $getRespon = $this->soalmodel->getResponUntukHasil($materi_id,$level_id,$user_id)->getResult();
        
        if (count($getRespon)>0) {
            foreach ($getRespon as $key) {
                if ($key->pilihan_nm == $key->kunci) {
                    $benar = $benar + 1;
                } else {
                    $salah = $salah + 1;
                }
            }
        }
        $nilai = $benar * 2;
        
        $header = "<table border=\"0\" align=\"center\">
                        <tr><td><h1>".$mhs[0]->person_nm."</h1></td></tr>
                        <tr><td>".$getRespon[0]->materi_nm." - ".$getRespon[0]->level_nm."</td></tr>
                        <tr><td><h2>Skor Anda : $nilai</h2></td></tr>
                    </table>";

        $jumlahjawab = "<table style=\"width: 100%; margin-top:50px; margin-bottom:50px;\">
                            <tr>
                                <td width=\"150\">Jawaban Benar</td>
                                <td width=\"20\" colspan=\"2\" style=\"text-align:center;\">:</td>
                                <td width=\"50\" style=\"text-align:center;\"><label>$benar</label></td>
                            </tr>
                            <tr>
                                <td width=\"150\">Jawaban Salah</td>
                                <td width=\"20\" style=\"text-align:center;\">:</td>
                                <td width=\"50\" style=\"text-align:center;\"><label>$salah</label></td>
                            </tr>
                    </table>";

        $filename = str_replace(" ", "_", $mhs[0]->person_nm)."_".$getRespon[0]->materi_nm."_".str_replace(" ","_",$getRespon[0]->level_nm).".pdf";
        $html = view('admin/hasilpdf',[
			
		]);

        $pdf = new TCPDF('P', PDF_UNIT, 'A4', true, 'UTF-8', false);
        $pdf->SetCreator(PDF_CREATOR);
		$pdf->SetAuthor('Bintang Timur Prestasi');
		$pdf->SetTitle('Hasil Tes');
		$pdf->SetSubject('Hasil Tes');
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->SetMargins(10, 10, 10);
        $pdf->SetAutoPageBreak(TRUE, 10);
        $pdf->SetImageScale(1.25); // Skala gambar
        $pdf->addPage();

        // output the HTML content
        // $pdf->IncludeJS($js);
		$pdf->writeHTML($header, true, false, true, false, '');
        $pdf->SetMargins(10, 10, 10);
		$pdf->writeHTML($jumlahjawab, true, false, true, false, '');
        $pdf->SetMargins(10, 10, 10);
        
        if (count($getRespon)>0) {
            foreach ($getRespon as $key) {
                if ($key->pembahasan_img == null || $key->pembahasan_img == "") {
                    $pembahasan_img = "";
                } else {
                    $pembahasan_img = "<img style=\"padding: 5px; margin: 5px; max-height: 100%; width: 250px; border: 5px solid black;\" src=\"/images/pembahasan/materi/".$key->materi."/level/".$key->level_nm."/".$key->pembahasan_img."\"/>";
                }

                if ($key->soal_img == "") {
                    $img_soal = "";
                } else {
                    $img_soal = "<img style=\"width:250px; max-height: 100%; border: 5px solid black;\" src=\"/images/soal/materi/".$key->materi."/level/".$key->level_nm."/".$key->soal_img."\" class=\"img-fluid\">";
                }

                if ($key->pilihan_nm != $key->kunci) {
                    $soal = "<div style=\"width: 100%; margin-top: 20px;\">
                        <label style=\"margin-top:10px;\"><b>Soal No. ".$key->soal_no."</b></label><br>
                        <table border=\"0\" width=\"100%\">
                            <tr>
                                <td width=\"20%\">Pertanyaan</td>
                                <td width=\"3%\" align=\"center\">:</td>
                                <td width=\"77%\">".$key->soal_nm."
                                    $img_soal   
                                </td>
                            </tr>
                            <tr>
                                <td width=\"20%\">Jawaban</td>
                                <td width=\"3%\" align=\"center\">:</td>
                                <td width=\"77%\">".$key->pilihan_nm."</td>
                            </tr>
                            <tr>
                                <td width=\"20%\">Kunci</td>
                                <td width=\"3%\" align=\"center\">:</td>
                                <td width=\"77%\">".$key->kunci."</td>
                            </tr>
                            <tr>
                                <td width=\"20%\">Pembahasan</td>
                                <td width=\"3%\" align=\"center\">:</td>
                                <td width=\"77%\">".strip_tags($key->pembahasan_nm)." <br>
                                    ".$pembahasan_img."
                                </td>
                            </tr>
                        </table>   
                        </div>";
                    
                    $pdf->writeHTML('<hr>', true, false, true, false, '');
                    $pdf->writeHTML($soal, true, false, true, false, '');
                } 
            }
        }

        // $pdf->IncludeJS($js);
		//line ini penting
		$this->response->setContentType('application/pdf');
		//Close and output PDF document
		$pdf->Output("/home/bint9971/public_html/akm.bintangtimurprestasi.com/akademik/writable/upload/".$filename, 'F');
        // echo json_encode($dlfile);exit;
        
        
        $mailService->setTo($mhs[0]->email);
            $mailService->setFrom('admin@bintangtimurprestasi.com', 'Hasil Try Out');
            $mailService->attach("/home/bint9971/public_html/akm.bintangtimurprestasi.com/akademik/writable/upload/".$filename);
            $mailService->setSubject('Hasil Try Out');
            $mailService->setMessage('Terima kasih telah mengikuti tryout Bintang Timur Prestasi. berikut kami kirimkan hasil try out anda');
            $sendit = $mailService->send();
            echo json_encode($sendit);

    }
}