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
                            <h1>Level</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="<?= base_url() ?>">Home</a></li>
                                <li class="breadcrumb-item active">Level</li>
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
                                    <div class="row col-md-12">
                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label>Select Materi</label>
                                                <select name="materi" id="materi" class="form-control">
                                                    <?php
                                                        foreach ($materi as $key) {
                                                    ?>
                                                    <option value="<?= $key->materi_id ?>"
                                                        <?= ($key->materi_id==$this->session->materi_id) ? "selected" : "" ?>>
                                                        <?= $key->materi_nm ?>
                                                    </option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <button style="margin-top: 32px;" type="btn" onclick="loadtable()"
                                                    class="btn btn-primary">Tampilkan</button>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <button style="margin-top: 32px;float:right;" type="button"
                                                    class="btn btn-info" onclick="tambahlevel()">Tambah</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <table id="table_level" class="table table-bordered table-hover">
                                        <thead>
                                            <tr>
                                                <th style="text-align:center;width:20px;">No.</th>
                                                <!-- <th style="text-align:center;width:50px;">No. Soal</th> -->
                                                <th style="text-align:center;">Level</th>
                                                <th style="text-align:center;">Video</th>
                                                <th style="text-align:center;width:50px;">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <div class="modal fade" id="modal_level">
                <div class="modal-dialog modal-md">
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
                                            <label>Materi</label>
                                            <div class="form-group">
                                                <select name="materi_id" id="materi_id" class="form-control">
                                                    <?php
                                                        foreach ($materi as $key) {
                                                    ?>
                                                    <option value="<?= $key->materi_id ?>"
                                                        <?= ($key->materi_id==$this->session->materi_id) ? "selected" : "" ?>>
                                                        <?= $key->materi_nm ?>
                                                    </option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class='row'>
                                        <div class='col-sm-12'>
                                            <label>Nama level</label>
                                            <div class="form-group">
                                                <input class="form-control" type="text"
                                                    name="level_nm" id="level_nm" oninput="this.value = this.value.toUpperCase()"/>
                                                <input class="form-control"
                                                    type="hidden" name="level_id" id="level_id" />
                                            </div>
                                        </div>
                                    </div>
                                    <div class='row'>
                                        <div class='col-sm-12'>
                                            <label>Video</label>
                                            <div class="form-group">
                                                <input class="form-control" type="file"
                                                    name="video" id="video" />
                                                <small style="color:red;">Ukuran file harus dibawah 40mb</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button onclick="simpanlevel()" type="button" class="btn btn-sm btn-info">Simpan</button>
                            <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Tutup</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="modal_level_update">
                <div class="modal-dialog modal-md">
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
                                            <label>Materi</label>
                                            <div class="form-group">
                                                <select name="materi_id_update" id="materi_id_update" class="form-control">
                                                    <?php
                                                        foreach ($materi as $key) {
                                                    ?>
                                                    <option value="<?= $key->materi_id ?>"
                                                        <?= ($key->materi_id==$this->session->materi_id) ? "selected" : "" ?>>
                                                        <?= $key->materi_nm ?>
                                                    </option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class='row'>
                                        <div class='col-sm-12'>
                                            <label>Nama level</label>
                                            <div class="form-group">
                                                <input class="form-control" type="text"
                                                    name="level_nm_update" id="level_nm_update" oninput="this.value = this.value.toUpperCase()"/>
                                                <input class="form-control"
                                                    type="hidden" name="level_id_update" id="level_id_update" />
                                            </div>
                                        </div>
                                    </div>
                                    <div class='row'>
                                        <div class='col-sm-12'>
                                            <label>Video</label>
                                            <div class="form-group">
                                                <input class="form-control" type="file"
                                                    name="video_update" id="video" />
                                                <small style="color:red;">Ukuran file harus dibawah 40mb</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button onclick="updatelevel()" type="button" class="btn btn-sm btn-info">Simpan</button>
                            <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Tutup</button>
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
    <script src="<?= base_url() ?>/dist/dist/js/adminlte.min.js"></script>
    <script src="<?= base_url() ?>/dist/js/sweetalert2.js"></script>
    <script>
    $(document).ready(function() {
        loadtable();
    });
    let = tabel_level = "";
    const loadtable = () => {
        let materi_id = $("#materi").val();
        tabel_level = $('#table_level').DataTable({
            "destroy": true,
            "paging": true,
            "lengthChange": false,
            "searching": false,
            "ordering": true,
            "info": false,
            "autoWidth": false,
            "responsive": true,
            ajax: {
                url: '<?= base_url('admin/level/showlevel') ?>',
                method: "POST",
                dataType: "json",
                data: {
                    "materi_id": materi_id
                },
                dataSrc: (json) => {
                    let nomor = 1;
                    json.forEach((row, idx) => {
                        row.nomor = nomor++;
                    });
                    return json;
                }
            },
            columns: [{
                    data: "nomor",
                    className: 'text-center'
                },
                {
                    data: "level_nm",
                    className: 'text-left'
                },
                {
                    data: null,
                    className: 'text-center',
                    render: function(data, type, row) {
                        if (data.video == "") {
                            return ``;
                        } else {
                            return `
                        <video controls style="height: 100px;width:150px;">
                                    <source src="../../public/video/soal/materi/${$("#materi").val()}/level/${data.level_nm}/${data.video}"
                                        type="video/mp4">
                                </video>
						`;
                        }
                        
                    }
                },
                {
                    data: null,
                    className: 'text-center ',
                    render: function(data, type, row) {
                        return `
						<button onclick="editlevel('${data.level_id}')" type="button" class="btn btn-sm btn-warning  btn-sm"><i class="fa fa-edit"></i></button>
                        <button onclick="hapuslevel('${data.level_id}')" type="button" class="btn btn-sm btn-danger  btn-sm"><i class="fa fa-trash"></i></button>
						`;
                    }
                }
            ]
        });
    }

    function tambahlevel() {
        $("#level_nm").val("");
        $("#modal_level").modal("show");
    }

    function simpanlevel() {
        let formData = new FormData();
        let materi_id = $("#materi_id").val();
        let level_nm = $("#level_nm").val();
        jQuery.each($("input[name='video'")[0].files, function(i, file) {
            formData.append('video['+i+']', file);
        });
        
        if (level_nm == "") {
            alert("Nama level kosong");
        } else {
            formData.append('materi_id', materi_id);
            formData.append('level_nm', level_nm);
            $.ajax({
                url: "<?= base_url('admin/level/simpanlevel') ?>",
                type: "post",
                dataType: "json",
                data: formData,
                // cache: false,
                processData: false,
                contentType: false,
                beforeSend: function() {
                    $("#loader-wrapper").removeClass("d-none")
                },
                success: function(data) {
                    if (data == "berhasil") {
                        alert("level berhasil di disimpan");
                    } else if (data == "kosong") {
                        alert("File harus dibawah 40mb");
                    } else {
                        alert("level gagal di disimpan");
                    }
                    loadtable();
                    $("#loader-wrapper").addClass("d-none");
                    $("#modal_level").modal("hide");
                    $("#video").val("");
                },
                error: function() {
                    alert("error");
                    $("#loader-wrapper").addClass("d-none");
                }
            });
        }
    }

    function editlevel(level_id) {
        let level_nm = $("#level_nm").val();
        $.ajax({
            url: "<?= base_url('admin/level/editlevel') ?>",
            type: "post",
            dataType: "json",
            data: {
                "level_id": level_id
            },
            beforeSend: function() {
                $("#loader-wrapper").removeClass("d-none")
            },
            success: function(data) {

                $("#loader-wrapper").addClass("d-none");
                $("#modal_level_update").modal("show");
                $("#level_nm_update").val(data[0].level_nm);
                $("#level_id_update").val(data[0].level_id);
                $("#materi_id_update").val(data[0].materi_id);
            },
            error: function() {
                alert("error");
                $("#loader-wrapper").addClass("d-none");
            }
        });
    }

    function updatelevel() {
        let formData = new FormData();
        let materi_id = $("#materi_id_update").val();
        let level_nm = $("#level_nm_update").val();
        let level_id = $("#level_id_update").val();
        jQuery.each($("input[name='video_update'")[0].files, function(i, file) {
            formData.append('video['+i+']', file);
        });
        if (level_nm == "") {
            alert("Nama level kosong");
        } else {
            formData.append('materi_id', materi_id);
            formData.append('level_nm', level_nm);
            formData.append('level_id', level_id);
            $.ajax({
                url: "<?= base_url('admin/level/updatelevel') ?>",
                type: "post",
                dataType: "json",
                data: formData,
                // cache: false,
                processData: false,
                contentType: false,
                beforeSend: function() {
                    $("#loader-wrapper").removeClass("d-none")
                },
                success: function(data) {
                    if (data == "berhasil") {
                        alert("level berhasil di disimpan");
                    } else {
                        alert("level gagal di disimpan");
                    }
                    loadtable();
                    $("#loader-wrapper").addClass("d-none");
                    $("#modal_level_update").modal("hide");
                },
                error: function() {
                    alert("error");
                    $("#loader-wrapper").addClass("d-none");
                }
            });
        }
    }

    function hapuslevel(level_id) {
        Swal.fire({
            title: "Are you sure?",
            text: "You won't be able to revert this!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, delete it!"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "<?= base_url('admin/level/hapuslevel') ?>",
                    type: "post",
                    dataType: "json",
                    data: {
                        "level_id": level_id
                    },
                    success: function(data) {
                        loadtable();
                    },
                    error: function() {
                        alert("error");
                    }
                });


                Swal.fire({
                    title: "Deleted!",
                    text: "Your file has been deleted.",
                    icon: "success"
                });
            }
        });
    }
    </script>
</body>

</html>