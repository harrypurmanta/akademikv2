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
                            <h1>Soal</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="<?= base_url() ?>">Home</a></li>
                                <li class="breadcrumb-item active">Soal</li>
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
                                                <select onchange="getlevelbymateriid()" name="materi" id="materi"
                                                    class="form-control">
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
                                                <label>Select Level</label>
                                                <select name="level" id="level" class="form-control">
                                                    <?php
                                                        foreach ($level as $key) {
                                                    ?>
                                                    <option value="<?= $key->level_id ?>"
                                                        <?= ($key->level_id==$this->session->level_id) ? "selected" : "" ?>>
                                                        <?= $key->level_nm ?></option>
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
                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <a style="margin-top: 32px;float:right;"
                                                    href="<?= base_url() ?>/admin/soal/tambahsoal"
                                                    class="btn btn-success">Tambah</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <table id="table_soal" class="table table-bordered table-hover">
                                        <thead>
                                            <tr>
                                                <th style="text-align:center;width:20px;">No.</th>
                                                <!-- <th style="text-align:center;width:50px;">No. Soal</th> -->
                                                <th style="text-align:center;">Soal</th>
                                                <th style="text-align:center;">Pembahasan</th>
                                                <th style="text-align:center;">Level</th>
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
    <script src="<?= base_url() ?>/dist/dist/js/adminlte.min.js"></script>
    <script src="<?= base_url() ?>/dist/js/sweetalert2.js"></script>
    <script>
    $(document).ready(function() {
        loadtable();
    });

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

    let = tabel_soal = "";
    const loadtable = () => {
        let materi_id = $("#materi").val();
        let level_id = $("#level").val();
        tabel_soal = $('#table_soal').DataTable({
            "destroy": true,
            "paging": true,
            "lengthChange": false,
            "searching": true,
            "ordering": true,
            "info": false,
            "autoWidth": false,
            "responsive": true,
            ajax: {
                url: '<?= base_url('soal/showsoal') ?>',
                method: "POST",
                dataType: "json",
                data: {
                    "materi_id": materi_id,
                    "level_id": level_id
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
                    data: null,
                    render: function(data, type, row) {
                        if (data.soal_img == null) {
                            return `<b>${data.no_soal}).</b>${data.soal_nm}`;
                        } else {
                            return `<b>${data.no_soal}).</b>${data.soal_nm}<br> <img style='width: 100px;max-height: 100%;' src='<?= base_url() ?>/images/soal/materi/${materi_id}/level/${data.level_nm}/${data.soal_img}' alt='${data.soal_img}'>`;
                        }
                        
                    }
                },
                {
                    data: null,
                    render: function(data, type, row) {
                        if (data.pembahasan_img == "") {
                            return "<b>(" + data.kunci + ").</b> " + data.pembahasan_nm;
                        } else {
                            return `<b>(${data.kunci}).</b>${data.pembahasan_nm}<img style='width: 100px;max-height: 100%;' src='<?= base_url() ?>/images/pembahasan/materi/${materi_id}/level/${data.level_nm}/${data.pembahasan_img}' alt='${data.pembahasan_img}'>`;
                        }
                    }
                },
                {
                    data: "level_nm",
                    className: 'text-center'
                },
                {
                    data: null,
                    className: 'text-center ',
                    render: function(data, type, row) {
                        return `
						<a href="<?= base_url() ?>/admin/soal/editsoal/${data.soal_id}" type="button" class="btn btn-warning  btn-sm"><i class="fa fa-edit"></i></a>
                        <button onclick="hapussoal('${data.soal_id}')" type="button" class="btn btn-danger  btn-sm"><i class="fa fa-trash"></i></button>
						`;
                    }
                }
            ]
        });
    }

    function hapussoal(soal_id) {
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
                    url: "<?= base_url('soal/hapussoal') ?>",
                    type: "post",
                    dataType: "json",
                    data: {
                        "soal_id": soal_id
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