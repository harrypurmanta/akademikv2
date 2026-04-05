<?php 
  $this->session = \Config\Services::session();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin | Jawaban</title>
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="<?= base_url() ?>/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="<?= base_url() ?>/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="<?= base_url() ?>/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
    <link rel="stylesheet" href="<?= base_url() ?>/plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
    <link rel="stylesheet" href="<?= base_url() ?>/plugins/select2/css/select2.min.css">
    <link rel="stylesheet" href="<?= base_url() ?>/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">
    <link rel="stylesheet" href="<?= base_url() ?>/plugins/summernote/summernote-bs4.min.css">
    <link rel="stylesheet" href="<?= base_url() ?>/dist/dist/css/adminlte.min.css">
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
                            <h1>Jawaban</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="<?= base_url() ?>">Home</a></li>
                                <li class="breadcrumb-item active">Edit Jawaban</li>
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
                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label>Select Materi</label>
                                                <select onchange="getSoal()" name="materi" id="materi" class="form-control">
                                                    <?php
                                                        foreach ($materi as $key) {
                                                    ?>
                                                    <option value="<?= $key->materi_id ?>" <?= ($key->materi_id==$jawaban[0]->materi?"selected":"") ?>><?= $key->materi_nm ?>
                                                    </option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label>Select Level</label>
                                                <select onchange="getSoal()" name="level" id="level" class="form-control">
                                                    <?php
                                                        foreach ($level as $key) {
                                                    ?>
                                                    <option value="<?= $key->level_id ?>" <?= ($key->level_id==$jawaban[0]->level_id?"selected":"") ?>><?= $key->level_nm ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-2">
                                            <div class="form-group">
                                                <label>No. Soal</label>
                                                <select name="no_soal" id="no_soal" class="form-control select2" style="width: 100%;">
                                                    <option></option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-2">
                                            <label>Pilihan</label>
                                            <div class="form-group">
                                                <input class="form-control" type="text" name="pilihan_nm" id="pilihan_nm"
                                                    value="<?= $jawaban[0]->pilihan_nm ?>">
                                            </div>
                                        </div>

                                    </div>
                                    <div class="row">
                                        <div class="row col-sm-12">
                                            <div class="col-sm-8">
                                                <div class="col-sm-6"><label>Jawaban</label></div>
                                                <div class="card card-outline card-info">
                                                    <!-- /.card-header -->
                                                    <div class="card-body">
                                                        <textarea id="summernote_jawaban" name="summernote_jawaban" row="5"><?= $jawaban[0]->jawaban_nm ?></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group col-sm-4">
                                                <div class="col-sm-12">
                                                    <label>Image</label>
                                                    <div class="form-group">
                                                        <input class="form-control" type="file" name="jawaban_img"
                                                            id="jawaban_img" value="">
                                                    </div>
                                                    <div class="form-group">
                                                        <img style='width: 200px;max-height: 100%;' src="<?= base_url() ?>/images/jawaban/materi/<?= $jawaban[0]->materi ?>/level/<?= $jawaban[0]->level_id ?>/<?= $jawaban[0]->jawaban_img ?>" alt="">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- /.col-->
                                    </div>
                                    <div class="row">
                                        <div class="col-sm-12">
                                            <button type="btn" class="btn btn-primary" onclick="updatejawaban(<?= $jawaban[0]->jawaban_id ?>)">Simpan</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <div class="modal fade" id="modal_soal">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header" style="padding: 0px 10px;">
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div id="modal_body" class="modal-body">
                            <div class='card'>
                                <div class='card-body'>
                                    <div class='row'>
                                        <div class='col-sm-12'>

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
    <script src="<?= base_url() ?>/plugins/select2/js/select2.full.min.js"></script>
    <script src="<?= base_url() ?>/dist/dist/js/adminlte.min.js"></script>
    <script>
    $(function() {
        // Summernote
        $('#summernote_jawaban').summernote();
        getSoal();
        
    })

    function getSoal() {
        let materi_id = $("#materi").val();
        let level_id = $("#level").val();
        $.ajax({
            url: "<?= base_url() ?>/admin/jawaban/getSoalByLevelMateri",
            type: "post",
            dataType: "json",
            data: {
                "materi_id": materi_id,
                "level_id": level_id
            },
            success: function(data) {
                let result = data.map((item)=>{
                    return {
                        id: item.soal_id,
                        text: item.no_soal,
                        html: "<b>"+item.no_soal+").</b>",
                    }
                });
                $('#no_soal').val(null).trigger('change');
                $('#no_soal').select2({
                    allowClear: true,
                    data: result,
                    templateResult: items => [items.html],
                }).on('select2:select', function(evt) {
                    var data = $(".select2 option:selected").text();
                });
                $("#no_soal").val(<?= $jawaban[0]->soal_id ?>).trigger("change");
            },
            error: function() {
                alert("error");
            }
            
        });
    }

    function updatejawaban(jawaban_id) {
        let formData = new FormData();
        let materi_id = $("#materi").val();
        let level_id = $("#level").val();
        let soal_id = $("#no_soal").val();
        let pilihan_nm = $("#pilihan_nm").val();
        let jawaban_nm = $("#summernote_jawaban").val();
        jQuery.each($("input[name='jawaban_img'")[0].files, function(i, file) {
            formData.append('jawaban_img['+i+']', file);
        });
        formData.append('jawaban_id', jawaban_id);
        formData.append('jawaban_nm', jawaban_nm);
        formData.append('pilihan_nm', pilihan_nm);
        formData.append('soal_id', soal_id);
        formData.append('materi_id', materi_id);
        formData.append('level_id', level_id);
        $.ajax({
            url: "<?= base_url('jawaban/updatejawaban') ?>",
            type: "post",
            dataType: "json",
            data: formData,
            cache: false,
            processData: false,
            contentType: false,
            beforeSend: function() {
                $("#loader-wrapper").removeClass("d-none")
            },
            success: function(data) {
                if (data == "berhasil") {
                    alert("Jawaban berhasil di disimpan");
                } else {
                    alert("Jawaban gagal di disimpan");
                }

                $("#loader-wrapper").addClass("d-none");
            },
            error: function() {
                alert("error");
            }
        });
    }
    </script>
</body>

</html>