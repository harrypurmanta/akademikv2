<?php 
  $this->session = \Config\Services::session();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin | Soal</title>
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="<?= base_url() ?>/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="<?= base_url() ?>/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="<?= base_url() ?>/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
    <link rel="stylesheet" href="<?= base_url() ?>/plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
    <link rel="stylesheet" href="<?= base_url() ?>/plugins/summernote/summernote-bs4.min.css">
    <link rel="stylesheet" href="<?= base_url() ?>/dist/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="<?= base_url() ?>/dist/css/sweetalert2.css">
    <style>
    #loader-wrapper {
        display: flex;
        position: fixed;
        z-index: 1060;
        top: 0;
        right: 0;
        bottom: 0;
        left: 0;
        flex-direction: row;
        align-items: center;
        justify-content: center;
        padding: 0.625em;
        overflow-x: hidden;
        transition: background-color 0.1s;
        background-color: rgb(253 253 253 / 58%);
        -webkit-overflow-scrolling: touch;
    }

    .loader {
        border: 10px solid #f3f3f3;
        border-radius: 50%;
        border-top: 10px solid #3af3f5;
        border-bottom: 10px solid #3abcec;
        width: 50px;
        height: 50px;
        -webkit-animation: spin 2s linear infinite;
        animation: spin 2s linear infinite;
        margin: 1.75rem auto;
    }



    @keyframes fadeIn {
        0% {
            opacity: 0;
        }

        100% {
            opacity: 1;
        }
    }

    @-moz-keyframes fadeIn {
        0% {
            opacity: 0;
        }

        100% {
            opacity: 1;
        }
    }

    @-webkit-keyframes fadeIn {
        0% {
            opacity: 0;
        }

        100% {
            opacity: 1;
        }
    }

    @-o-keyframes fadeIn {
        0% {
            opacity: 0;
        }

        100% {
            opacity: 1;
        }
    }

    @-ms-keyframes fadeIn {
        0% {
            opacity: 0;
        }

        100% {
            opacity: 1;
        }
    }

    @-webkit-keyframes spin {
        0% {
            -webkit-transform: rotate(0deg);
        }

        100% {
            -webkit-transform: rotate(360deg);
        }
    }

    @keyframes spin {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }
    </style>
</head>

<body class="hold-transition layout-top-nav">
    <div class="wrapper">
        <?= $this->include('admin/navbar') ?>
        <div class="content-wrapper">
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1>Soal</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="<?= base_url() ?>">Home</a></li>
                                <li class="breadcrumb-item active">Edit Soal</li>
                            </ol>
                        </div>
                    </div>
                </div><!-- /.container-fluid -->
            </section>

            <section class="content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">

                                </div>
                                <div class="card-body">
                                    <div class="row col-sm-12">
                                        <div class="col-sm-2">
                                            <div class="form-group">
                                                <label>Select Materi</label>
                                                <select onchange="getlevelbymateriid()" name="materi" id="materi" class="form-control">
                                                    <?php
                                                        foreach ($materi as $key) {
                                                    ?>
                                                    <option value="<?= $key->materi_id ?>" <?= ($this->session->materi_id == $key->materi_id?"selected":"") ?>><?= $key->materi_nm ?>
                                                    </option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-2">
                                            <div class="form-group">
                                                <label>Select Level</label>
                                                <select name="level" id="level" class="form-control">
                                                    <?php
                                                        foreach ($level as $key) {
                                                    ?>
                                                    <option value="<?= $key->level_id ?>" <?= ($this->session->level_id == $key->level_id?"selected":"") ?>><?= $key->level_nm ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-1">
                                            <label>No. Soal</label>
                                            <div class="form-group">
                                                <input class="form-control" type="number" name="no_soal" id="no_soal" value="<?= $soal[0]->no_soal ?>">
                                            </div>
                                        </div>
                                        <div class="col-sm-1">
                                            <label>Kunci</label>
                                            <div class="form-group">
                                                <input class="form-control" type="text" name="kunci" id="kunci" value="<?= $soal[0]->kunci ?>">
                                            </div>
                                        </div>
                                        <div class="col-sm-3">
                                            <label>Soal Image</label>
                                            <div class="form-group">
                                                <input class="form-control" type="file" name="soal_img" id="soal_img" value="">
                                            </div>
                                            <div class="col-sm-12" id="dv_soalimg">
                                            <?php
                                                foreach ($soal as $key) {
                                                    if ($key->soal_img != "") {
                                                        echo "<div style='position: relative; display: inline-block;'>";
                                                        echo "<img src='".base_url()."/images/soal/materi/".$key->materi."/level/".$key->level_nm."/".$key->soal_img."' style='width: 200px;max-height:100%;'/>";
                                                        echo "<button onclick='hapusgambarsoal(".$key->soal_id.")' style='position: absolute;top: 10px; right: 10px;' type='button' class='btn btn-sm btn-danger'><i class='fa fa-trash'></i></button>";
                                                        echo "</div>";
                                                    }
                                                }
                                            ?>
                                            </div>
                                            
                                        </div>
                                        <div class="col-sm-3">
                                            <label>Pembahasan Image</label>
                                            <div class="form-group">
                                                <input class="form-control" type="file" name="pembahasan_img" id="pembahasan_img" value="">
                                            </div>
                                            <div class="col-sm-12" id="dv_soalpembimg">
                                            <?php
                                                foreach ($soal as $key) {
                                                    if ($key->pembahasan_img != "") {
                                                        echo "<div style='position: relative; display: inline-block;'>";
                                                        echo "<img src='".base_url()."/images/pembahasan/materi/".$key->materi."/level/".$key->level_nm."/".$key->pembahasan_img."' style='width: 300px;max-height:100%;'/>";
                                                        echo "<button onclick='hapusgambarpembsoal(".$key->soal_id.")' style='position: absolute;top: 10px; right: 10px;' type='button' class='btn btn-sm btn-danger'><i class='fa fa-trash'></i></button>";
                                                        echo "</div>";
                                                        
                                                    } 
                                                }
                                            ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row" style="margin-top:10px;">
                                        <div class="row col-sm-12">
                                            <div class="col-sm-6">
                                                <div class="col-sm-6"><label>Soal</label></div>
                                                <div class="card card-outline card-info">
                                                    <!-- /.card-header -->
                                                    <div class="card-body">
                                                        <textarea class="summernote" id="summernote_soal" name="soal" row="5"><?= $soal[0]->soal_nm ?></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="col-sm-12"><label>Pembahasan</label></div>
                                                <div class="card card-outline card-info">
                                                    <!-- /.card-header -->
                                                    <div class="card-body">
                                                        <textarea class="summernote" id="summernote_pembahasan"
                                                            name="pembahasan" row="5"><?= $soal[0]->pembahasan_nm ?></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- /.col-->
                                    </div>
                                    <hr>
                                    <div class="col-sm-12">
                                        <div class="card card-outline card-success">
                                            <div class="card-body">
                                                <!-- <div class=""> -->
                                                    <?php
                                                        foreach ($jawaban as $key) {
                                                            if ($key->pilihan_nm == "A") {
                                                                echo "<div class='row col-sm-12'>
                                                                        <input type='hidden' value='".$key->jawaban_id."' id='jawaban_id_A'/>
                                                                        <div class='col-sm-8'>
                                                                            <div class='col-sm-6'><label>Jawaban A</label></div>
                                                                                <div class='card card-outline card-info'>
                                                                                    <div class='card-body'>
                                                                                        <textarea class='form-control summernote' id='jawaban_nm_A' name='jawaban_nm_A'>".$key->jawaban_nm."</textarea>
                                                                                    </div>
                                                                                </div>
                                                                        </div>
                                                                        <div class='form-group col-sm-4'>
                                                                            <div class='col-sm-12'>
                                                                                <label>Image</label>
                                                                                <div class='form-group'>
                                                                                    <input class='form-control' type='file' name='jawaban_img_A' id='jawaban_img_A'>
                                                                                </div>
                                                                            </div>
                                                                            <div class='col-sm-12' id='dv_jwbimg_".$key->jawaban_id."'>";
                                                                            if ($key->jawaban_img == "") {
                                                                                echo "";
                                                                            } else {
                                                                                echo "<div>";
                                                                                echo "<button onclick='hapusgambar(".$key->jawaban_id.")' style='position: absolute;' type='button' class='btn btn-sm btn-danger'><i class='fa fa-trash'></i></button>";
                                                                                echo "<div onclick='viewimg(".$key->jawaban_id.")'><img src='".base_url()."/images/jawaban/materi/".$this->session->materi_id."/level/".$soal[0]->level_id."/".$key->jawaban_img."' alt='Image Jawaban' style='width: 250px;max-height:100%;'></div>";
                                                                            
                                                                                echo "</div>";
                                                                            }
                                                                            
                                                                echo "</div>
                                                                            </div>
                                                                        </div>";
                                                            } else if ($key->pilihan_nm == "B") {
                                                                echo "<div class='row col-sm-12'>
                                                                <input type='hidden' value='".$key->jawaban_id."' id='jawaban_id_B'/>
                                                                        <div class='col-sm-8'>
                                                                            <div class='col-sm-6'><label>Jawaban B</label></div>
                                                                                <div class='card card-outline card-info'>
                                                                                    <div class='card-body'>
                                                                                        <textarea class='form-control summernote' id='jawaban_nm_B' name='jawaban_nm_B'>".$key->jawaban_nm."</textarea>
                                                                                    </div>
                                                                                </div>
                                                                        </div>
                                                                        <div class='form-group col-sm-4'>
                                                                            <div class='col-sm-12'>
                                                                                <label>Image</label>
                                                                                <div class='form-group'>
                                                                                    <input class='form-control' type='file' name='jawaban_img_B' id='jawaban_img_B'>
                                                                                </div>
                                                                            </div>
                                                                            <div class='col-sm-12' id='dv_jwbimg_".$key->jawaban_id."'>";
                                                                            if ($key->jawaban_img == "") {
                                                                                echo "";
                                                                            } else {
                                                                                echo "<div>";
                                                                                echo "<button onclick='hapusgambar(".$key->jawaban_id.")' style='position: absolute;' type='button' class='btn btn-sm btn-danger'><i class='fa fa-trash'></i></button>";
                                                                                echo "<div onclick='viewimg(".$key->jawaban_id.")'><img src='".base_url()."/images/jawaban/materi/".$this->session->materi_id."/level/".$soal[0]->level_id."/".$key->jawaban_img."' alt='Image Jawaban' style='width: 250px;max-height:100%;'></div>";
                                                                            
                                                                                echo "</div>";
                                                                            }
                                                                            
                                                                echo "</div>
                                                                            </div>
                                                                        </div>";
                                                            } else if ($key->pilihan_nm == "C") {
                                                                echo "<div class='row col-sm-12'>
                                                                <input type='hidden' value='".$key->jawaban_id."' id='jawaban_id_C'/>
                                                                        <div class='col-sm-8'>
                                                                            <div class='col-sm-6'><label>Jawaban C</label></div>
                                                                                <div class='card card-outline card-info'>
                                                                                    <div class='card-body'>
                                                                                        <textarea class='form-control summernote' id='jawaban_nm_C' name='jawaban_nm_C'>".$key->jawaban_nm."</textarea>
                                                                                    </div>
                                                                                </div>
                                                                        </div>
                                                                        <div class='form-group col-sm-4'>
                                                                            <div class='col-sm-12' >
                                                                                <label>Image</label>
                                                                                <div class='form-group'>
                                                                                    <input class='form-control' type='file' name='jawaban_img_C' id='jawaban_img_C'>
                                                                                </div>
                                                                            </div>
                                                                            <div class='col-sm-12' id='dv_jwbimg_".$key->jawaban_id."'>";
                                                                            if ($key->jawaban_img == "") {
                                                                                echo "";
                                                                            } else {
                                                                                echo "<div>";
                                                                                echo "<button onclick='hapusgambar(".$key->jawaban_id.")' style='position: absolute;' type='button' class='btn btn-sm btn-danger'><i class='fa fa-trash'></i></button>";
                                                                                echo "<div onclick='viewimg(".$key->jawaban_id.")'><img src='".base_url()."/images/jawaban/materi/".$this->session->materi_id."/level/".$soal[0]->level_id."/".$key->jawaban_img."' alt='Image Jawaban' style='width: 250px;max-height:100%;'></div>";
                                                                            
                                                                                echo "</div>";
                                                                            }
                                                                            
                                                                echo "</div>
                                                                            </div>
                                                                        </div>";
                                                            } else if ($key->pilihan_nm == "D") {
                                                                echo "<div class='row col-sm-12'>
                                                                <input type='hidden' value='".$key->jawaban_id."' id='jawaban_id_D'/>
                                                                        <div class='col-sm-8'>
                                                                            <div class='col-sm-6'><label>Jawaban D</label></div>
                                                                                <div class='card card-outline card-info'>
                                                                                    <div class='card-body'>
                                                                                        <textarea class='form-control summernote' id='jawaban_nm_D' name='jawaban_nm_D'>".$key->jawaban_nm."</textarea>
                                                                                    </div>
                                                                                </div>
                                                                        </div>
                                                                        <div class='form-group col-sm-4'>
                                                                            <div class='col-sm-12'>
                                                                                <label>Image</label>
                                                                                <div class='form-group'>
                                                                                    <input class='form-control' type='file' name='jawaban_img_D' id='jawaban_img_D'>
                                                                                </div>
                                                                            </div>
                                                                            <div class='col-sm-12' id='dv_jwbimg_".$key->jawaban_id."'>";
                                                                            if ($key->jawaban_img == "") {
                                                                                echo "";
                                                                            } else {
                                                                                echo "<div>";
                                                                                echo "<button onclick='hapusgambar(".$key->jawaban_id.")' style='position: absolute;' type='button' class='btn btn-sm btn-danger'><i class='fa fa-trash'></i></button>";
                                                                                echo "<div onclick='viewimg(".$key->jawaban_id.")'><img src='".base_url()."/images/jawaban/materi/".$this->session->materi_id."/level/".$soal[0]->level_id."/".$key->jawaban_img."' alt='Image Jawaban' style='width: 250px;max-height:100%;'></div>";
                                                                            
                                                                                echo "</div>";
                                                                            }
                                                                            
                                                                echo "</div>
                                                                            </div>
                                                                        </div>";
                                                            } else if ($key->pilihan_nm == "E") {
                                                                echo "<div class='row col-sm-12'>
                                                                <input type='hidden' value='".$key->jawaban_id."' id='jawaban_id_E'/>
                                                                        <div class='col-sm-8'>
                                                                            <div class='col-sm-6'><label>Jawaban E</label></div>
                                                                                <div class='card card-outline card-info'>
                                                                                    <div class='card-body'>
                                                                                        <textarea class='form-control summernote' id='jawaban_nm_E' name='jawaban_nm_E'>".$key->jawaban_nm."</textarea>
                                                                                    </div>
                                                                                </div>
                                                                        </div>
                                                                        <div class='form-group col-sm-4'>
                                                                            <div class='col-sm-12'>
                                                                                <label>Image</label>
                                                                                <div class='form-group'>
                                                                                    <input class='form-control' type='file' name='jawaban_img_E' id='jawaban_img_E'>
                                                                                </div>
                                                                            </div>
                                                                            <div class='col-sm-12' id='dv_jwbimg_".$key->jawaban_id."'>";
                                                                            if ($key->jawaban_img == "") {
                                                                                echo "";
                                                                            } else {
                                                                                echo "<div>";
                                                                                echo "<button onclick='hapusgambar(".$key->jawaban_id.")' style='position: absolute;' type='button' class='btn btn-sm btn-danger'><i class='fa fa-trash'></i></button>";
                                                                                echo "<div onclick='viewimg(".$key->jawaban_id.")'><img src='".base_url()."/images/jawaban/materi/".$this->session->materi_id."/level/".$soal[0]->level_id."/".$key->jawaban_img."' alt='Image Jawaban' style='width: 250px;max-height:100%;'></div>";
                                                                            
                                                                                echo "</div>";
                                                                            }
                                                                            
                                                                echo "</div>
                                                                            </div>
                                                                        </div>";
                                                            } else {
                                                                echo "<div class='row col-sm-12'>
                                                                        <div class='col-sm-8'>
                                                                            <div class='col-sm-6'><label>Jawaban E</label></div>
                                                                                <div class='card card-outline card-info'>
                                                                                    <div class='card-body'>
                                                                                        <textarea class='form-control summernote' id='jawaban_nm_E' name='jawaban_nm_E'></textarea>
                                                                                    </div>
                                                                                </div>
                                                                        </div>
                                                                        <div class='form-group col-sm-4'>
                                                                            <div class='col-sm-12'>
                                                                                <label>Image</label>
                                                                                <div class='form-group'>
                                                                                    <input class='form-control' type='file' name='jawaban_img_E' id='jawaban_img_E'>
                                                                                </div>
                                                                            </div>
                                                                            <div class='col-sm-12' id='dv_jwbimg_".$key->jawaban_id."'>";
                                                                            if ($key->jawaban_img == "") {
                                                                                echo "";
                                                                            } else {
                                                                                echo "<div>";
                                                                                echo "<button onclick='hapusgambar(".$key->jawaban_id.")' style='position: absolute;' type='button' class='btn btn-sm btn-danger'><i class='fa fa-trash'></i></button>";
                                                                                echo "<div onclick='viewimg(".$key->jawaban_id.")'><img src='".base_url()."/images/jawaban/materi/".$this->session->materi_id."/level/".$soal[0]->level_id."/".$key->jawaban_img."' alt='Image Jawaban' style='width: 250px;max-height:100%;'></div>";
                                                                            
                                                                                echo "</div>";
                                                                            }
                                                                            
                                                                echo "</div>
                                                                            </div>
                                                                        </div>";
                                                            }

                                                            
                                                        }
                                                    ?>
                                                <!-- </div> -->
                                                <div class="row">
                                                    <div class="col-sm-12">
                                                        <button type="button" class="btn btn-primary"
                                                            onclick="updatesoal(<?= $key->soal_id ?>)">Simpan</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <div class="modal fade" id="modal_gambar">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-sm-12" id="dv_col" >
                                            
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="d-none" id='loader-wrapper'>
                <div class="loader"></div>
            </div>
        </div>
    </div>
    <!-- ./wrapper -->


    <!-- jQuery -->
    <script src="<?= base_url() ?>/plugins/jquery/jquery.min.js"></script>
    <script src="<?= base_url() ?>/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="<?= base_url() ?>/plugins/datatables/jquery.dataTables.min.js"></script>
    <script src="<?= base_url() ?>/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
    <script src="<?= base_url() ?>/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
    <script src="<?= base_url() ?>/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
    <script src="<?= base_url() ?>/plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
    <script src="<?= base_url() ?>/plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
    <script src="<?= base_url() ?>/plugins/summernote/summernote-bs4.min.js"></script>
    <script src="<?= base_url() ?>/dist/dist/js/adminlte.min.js"></script>
    <script src="<?= base_url() ?>/dist/js/sweetalert2.js"></script>
    <script>
 

    $('.summernote').summernote({
        toolbar: [
            // [groupName, [list of button]]
            ['style', ['bold', 'italic', 'underline', 'clear']],
            ['font', ['strikethrough', 'superscript', 'subscript']],
            ['fontsize', ['fontsize']],
            ['color', ['color']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['height', ['height']]
        ]
    });

    function updatesoal(soal_id) {
        let formData = new FormData();
        let materi_id = $("#materi").val();
        let level_id = $("#level").val();
        let no_soal = $("#no_soal").val();
        let kunci = $("#kunci").val();
        let soal_nm = $("#summernote_soal").val();
        let pembahasan_nm = $("#summernote_pembahasan").val();
        jQuery.each($("input[name='soal_img'")[0].files, function(i, file) {
            formData.append('soal_img['+i+']', file);
        });

        jQuery.each($("input[name='pembahasan_img'")[0].files, function(i, file) {
            formData.append('pembahasan_img['+i+']', file);
        });
        formData.append('soal_id', soal_id);
        formData.append('no_soal', no_soal);
        formData.append('kunci', kunci);
        formData.append('soal_nm', soal_nm);
        formData.append('pembahasan_nm', pembahasan_nm);
        formData.append('materi_id', materi_id);
        formData.append('level_id', level_id);
       
        let jawaban_id_A = $("#jawaban_id_A").val();
        let jawaban_id_B = $("#jawaban_id_B").val();
        let jawaban_id_C = $("#jawaban_id_C").val();
        let jawaban_id_D = $("#jawaban_id_D").val();
        let jawaban_id_E = $("#jawaban_id_E").val();

        let jawaban_nm_A = $("#jawaban_nm_A").val();
        let jawaban_nm_B = $("#jawaban_nm_B").val();
        let jawaban_nm_C = $("#jawaban_nm_C").val();
        let jawaban_nm_D = $("#jawaban_nm_D").val();
        let jawaban_nm_E = $("#jawaban_nm_E").val();

        formData.append('jawaban_id_A', jawaban_id_A);
        formData.append('jawaban_id_B', jawaban_id_B);
        formData.append('jawaban_id_C', jawaban_id_C);
        formData.append('jawaban_id_D', jawaban_id_D);
        formData.append('jawaban_id_E', jawaban_id_E);

        formData.append('jawaban_nm_A', jawaban_nm_A);
        formData.append('jawaban_nm_B', jawaban_nm_B);
        formData.append('jawaban_nm_C', jawaban_nm_C);
        formData.append('jawaban_nm_D', jawaban_nm_D);
        formData.append('jawaban_nm_E', jawaban_nm_E);

        if (document.getElementById('jawaban_img_A') != null) {
            jQuery.each($("input[name='jawaban_img_A'")[0].files, function(i, file) {
                formData.append('jawaban_img_A[' + i + ']', file);
            });
        }

        if (document.getElementById('jawaban_img_B') != null) {
            jQuery.each($("input[name='jawaban_img_B'")[0].files, function(i, file) {
                formData.append('jawaban_img_B[' + i + ']', file);
            });
        }

        if (document.getElementById('jawaban_img_C') != null) {
            jQuery.each($("input[name='jawaban_img_C'")[0].files, function(i, file) {
                formData.append('jawaban_img_C[' + i + ']', file);
            });
        }

        if (document.getElementById('jawaban_img_D') != null) {
            jQuery.each($("input[name='jawaban_img_D'")[0].files, function(i, file) {
                formData.append('jawaban_img_D[' + i + ']', file);
            });
        }

        if (document.getElementById('jawaban_img_E') != null) {
            jQuery.each($("input[name='jawaban_img_E'")[0].files, function(i, file) {
                formData.append('jawaban_img_E[' + i + ']', file);
            });
        } 
        
        $.ajax({
                url: "<?= base_url('soal/updatesoal') ?>",
                type: "post",
                dataType: "json",
                data: formData,
                cache: false,
                processData: false,
                contentType: false,
                success: function(data) {
                    if (data == "berhasil") {
                        Swal.fire("Soal berhasil di disimpan", "", "success");
                        // setTimeout(location.reload(), 3000);
                    } else {
                        Swal.fire("Soal gagal di disimpan", "", "info");
                    }
                },
                error: function() {
                    alert("error");
                }
            });
        
    }

    function hapusgambarpembsoal(soal_id) {
        Swal.fire({
            title: "Apakah anda yakin?",
            text: "data yang tidak bisa di kembalikan lagi!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, delete it!"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "<?= base_url('soal/hapusgambarpembsoal') ?>",
                    type: "post",
                    dataType: "json",
                    data: {
                        "soal_id": soal_id
                    },
                    success: function(data) {
                        $("#dv_soalpembimg").html("");
                    },
                    error: function() {
                        alert("error");
                    }
                });
            }
        });
    }

    function hapusgambarsoal(soal_id) {
        Swal.fire({
            title: "Apakah anda yakin?",
            text: "data yang tidak bisa di kembalikan lagi!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, delete it!"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "<?= base_url('soal/hapusgambarsoal') ?>",
                    type: "post",
                    dataType: "json",
                    data: {
                        "soal_id": soal_id
                    },
                    success: function(data) {
                        $("#dv_soalimg").html("");
                    },
                    error: function() {
                        alert("error");
                    }
                });
            }
        });
    }

    function hapusgambar(jawaban_id) {
        Swal.fire({
            title: "Apakah anda yakin?",
            text: "data yang tidak bisa di kembalikan lagi!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, delete it!"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "<?= base_url('soal/hapusgambar') ?>",
                    type: "post",
                    dataType: "json",
                    data: {
                        "jawaban_id": jawaban_id
                    },
                    success: function(data) {
                        $("#dv_jwbimg_"+jawaban_id).html("");
                    },
                    error: function() {
                        alert("error");
                    }
                });
            }
        });
    }

    function viewimg(jawaban_id) {
        $.ajax({
                url: "<?= base_url('soal/viewimg') ?>",
                type: "post",
                dataType: "json",
                data: {
                    "jawaban_id": jawaban_id
                },
                success: function(data) {
                    $("#modal_gambar").modal("show");
                    $("#dv_col").html(data);
                },
                error: function() {
                    alert("error");
                }
            });
    }

    function uploadJawabanImg(jawaban_id) {
        var fileInput = $('#jawaban_img_'+jawaban_id)[0].files[0];
        var materi_id = $("#materi").val();
        var level_id = $("#level").val();
        var formData = new FormData();
        formData.append('materi_id', materi_id);
        formData.append('level_id', level_id);
        formData.append('jawaban_img', fileInput);
        formData.append('jawaban_id', jawaban_id);
        
        $.ajax({
                url: "<?= base_url('soal/uploadjawabanimg') ?>",
                type: "post",
                dataType: "json",
                data: formData,
                processData: false,
                contentType: false,
                success: function(data) {
                    if (data.ret == "berhasil") {
                        $("#dv_jwbimg_"+jawaban_id).html(data.img);
                        alert("Soal berhasil di update");
                    } else {
                        alert("Soal gagal di update");
                    }
                },
                error: function() {
                    alert("error");
                }
            });
    }

    function getlevelbymateriid() {
        var materi_id = $("#materi").val();
        $.ajax({
            url: "<?= base_url('soal/getlevelbymateriid') ?>",
            type: "post",
            dataType: "json",
            data: {
                "materi_id": materi_id
            },
            beforeSend: function() {
                $("#loader-wrapper").removeClass("d-none")
            },
            success: function(data) {
                $("#level").html(data.ret);
                $("#loader-wrapper").addClass("d-none")
            },
            error: function() {
                alert("error");
            }
        });
    }


    

    function hapusjawaban(jawaban_id) {
        Swal.fire({
            title: "Apakah anda yakin?",
            text: "data yang tidak bisa di kembalikan lagi!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, delete it!"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "<?= base_url('jawaban/hapusjawaban') ?>",
                    type: "post",
                    dataType: "json",
                    data: {
                        "jawaban_id": jawaban_id
                    },
                    success: function(data) {
                        $("#row_"+jawaban_id).remove();
                        Swal.fire({
                            title: "Deleted!",
                            text: "Your file has been deleted.",
                            icon: "success"
                        });
                    },
                    error: function() {
                        alert("error");
                    }
                });
            }
        });
    }
    </script>
</body>

</html>