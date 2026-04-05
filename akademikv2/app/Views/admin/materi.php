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
                            <h1>Materi</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="<?= base_url() ?>">Home</a></li>
                                <li class="breadcrumb-item active">Materi</li>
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
                                    <button type="button" class="btn btn-sm btn-info" onclick="tambahmateri()">Tambah</button>
                                </div>
                                <div class="card-body">
                                    <table id="table_materi" class="table table-bordered table-hover">
                                        <thead>
                                            <tr>
                                                <th style="text-align:center;width:20px;">No.</th>
                                                <!-- <th style="text-align:center;width:50px;">No. Soal</th> -->
                                                <th style="text-align:center;">Materi</th>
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
            <div class="modal fade" id="modal_materi">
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
                                        <label>Nama Materi</label>
                                            <div class="form-group">
                                                <input placeholder="Contoh: Matematika" class="form-control" type="text" name="materi_nm" id="materi_nm"/>
                                                <input placeholder="Contoh: Matematika" class="form-control" type="hidden" name="materi_id" id="materi_id"/>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button onclick="simpanmateri()" type="button" class="btn btn-sm btn-info">Simpan</button>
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
    let = tabel_materi = "";
    const loadtable = () => {
        tabel_materi = $('#table_materi').DataTable({
            "destroy": true,
            "paging": true,
            "lengthChange": false,
            "searching": true,
            "ordering": true,
            "info": false,
            "autoWidth": false,
            "responsive": true,
            ajax: {
                url: '<?= base_url('admin/materi/showmateri') ?>',
                method: "POST",
                dataType: "json",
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
                    data: "materi_nm",
                    className: 'text-left'
                },
                {
                    data: null,
                    className: 'text-center ',
                    render: function(data, type, row) {
                        return `
						<button onclick="editmateri('${data.materi_id}')" type="button" class="btn btn-sm btn-warning  btn-sm"><i class="fa fa-edit"></i></button>
                        <button onclick="hapusmateri('${data.materi_id}')" type="button" class="btn btn-sm btn-danger  btn-sm"><i class="fa fa-trash"></i></button>
						`;
                    }
                }
            ]
        });
    }

    function tambahmateri() {
        $("#materi_nm").val("");
        $("#modal_materi").modal("show");
    }

    function simpanmateri() {
        let materi_nm = $("#materi_nm").val();
        if (materi_nm == "") {
            alert("Nama materi kosong");
        } else {
            $.ajax({
                url: "<?= base_url('admin/materi/simpanmateri') ?>",
                type: "post",
                dataType: "json",
                data: {"materi_nm":materi_nm},
                beforeSend: function() {
                    $("#loader-wrapper").removeClass("d-none")
                },
                success: function(data) {
                    if (data == "berhasil") {
                        alert("materi berhasil di disimpan");
                    } else {
                        alert("materi gagal di disimpan");
                    }
                    loadtable();
                    $("#loader-wrapper").addClass("d-none");
                    $("#modal_materi").modal("hide");
                },
                error: function() {
                    alert("error");
                    $("#loader-wrapper").addClass("d-none");
                }
            });
        }
    }

    function editmateri(materi_id) {
        let materi_nm = $("#materi_nm").val();
        $.ajax({
                url: "<?= base_url('admin/materi/editmateri') ?>",
                type: "post",
                dataType: "json",
                data: {"materi_id":materi_id},
                beforeSend: function() {
                    $("#loader-wrapper").removeClass("d-none")
                },
                success: function(data) {
                    
                    $("#loader-wrapper").addClass("d-none");
                    $("#modal_materi").modal("show");
                    $("#materi_nm").val(data[0].materi_nm);
                    $("#materi_id").val(data[0].materi_id);
                    console.log(data);

                },
                error: function() {
                    alert("error");
                    $("#loader-wrapper").addClass("d-none");
                }
            });
    }

    function updatemateri() {
        let materi_nm = $("#materi_nm").val();
        let materi_id = $("#materi_id").val();
        if (materi_nm == "") {
            alert("Nama materi kosong");
        } else {
            $.ajax({
                url: "<?= base_url('admin/materi/updatemateri') ?>",
                type: "post",
                dataType: "json",
                data: {
                    "materi_nm":materi_nm,
                    "materi_id":materi_id
                },
                beforeSend: function() {
                    $("#loader-wrapper").removeClass("d-none")
                },
                success: function(data) {
                    if (data == "berhasil") {
                        alert("materi berhasil di disimpan");
                    } else {
                        alert("materi gagal di disimpan");
                    }
                    loadtable();
                    $("#loader-wrapper").addClass("d-none");
                    $("#modal_materi").modal("hide");
                },
                error: function() {
                    alert("error");
                    $("#loader-wrapper").addClass("d-none");
                }
            });
        }
    }

    function hapusmateri(materi_id) {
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
                    url: "<?= base_url('admin/materi/hapusmateri') ?>",
                    type: "post",
                    dataType: "json",
                    data: {
                        "materi_id": materi_id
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