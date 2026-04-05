<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Pages</title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="<?= base_url() ?>/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="<?= base_url() ?>/dist/dist/css/adminlte.min.css">
</head>

<body class="hold-transition layout-top-nav">
    <div class="wrapper">
        <?= $this->include('admin/navbar') ?>
        <!-- Content Wrapper. Contains page content -->
        <div id="contentwrapper" class="content-wrapper">

            <!-- Main content -->
            <div class="content" style="padding-top: 30px;">
                <div class="container" style="padding:0px;min-width: 90%;">
                    <div class="row">
                        <div class="col-lg-12">
                            <div id="card" class="card">
                                <div class="card-body">
                                    <div id="cardbody">
                                        <!-- END ID CARDBODY -->

                                        <div class="col-md-12 text-center">
                                            <h3 style="margin-bottom: 5px;"><b>Selamat</b></h3>
                                            <h2 style="margin-top: 5px;"><b>Nilai Anda</b></h2>
                                            <?php
                                    if ($nilai >= 61) {
                                        $style = "color:green;";
                                    } else {
                                        $style = "color:red;";
                                    }
                                ?>
                                            <label style="font-size:72px;<?= $style ?>"><?= $nilai ?></label><br>
                                            <?php
                                    if ($nilai >= 61) {
                                        echo "<label style='color:green'>(Memenuhi Syarat - MS)</label>";
                                    } else {
                                        echo "<label style='color:red'>(Tidak Memenuhi Syarat - TMS)</label>";
                                    }
                                ?>
                                            <div class="col-md-12"
                                                style="display: flex;justify-content: center;margin-top:10px;padding-bottom:20px;">
                                                <table class="table" style="width:80%;marign:0 auto;">

                                                    <body>
                                                        <tr>
                                                            <td
                                                                style="font-size:25px;text-align:left;font-weight:bold;border-top:1px solid black;">
                                                                Jawaban Benar</td>
                                                            <td
                                                                style="font-size:25px;text-align:center;font-weight:bold;border-top:1px solid black;">
                                                                <?= $benar ?></td>
                                                        </tr>
                                                        <tr>
                                                            <td
                                                                style="font-size:25px;text-align:left;font-weight:bold;border-top:1px solid black;">
                                                                Jawaban Salah</td>
                                                            <td
                                                                style="font-size:25px;text-align:center;font-weight:bold;border-top:1px solid black;">
                                                                <?= $salah ?></td>
                                                        </tr>
                                                    </body>
                                                </table>
                                            </div>
                                        </div>
                                    </div><!-- END ID CARDBODY -->
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- /.row -->
                </div><!-- /.container-fluid -->
            </div>
            <!-- /.content -->
        </div>
        <!-- /.content-wrapper -->


    </div>
    <!-- ./wrapper -->

    <!-- REQUIRED SCRIPTS -->

    <!-- jQuery -->
    <script src="<?= base_url() ?>/plugins/jquery/jquery.min.js"></script>
    <!-- Bootstrap 4 -->
    <script src="<?= base_url() ?>/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- AdminLTE App -->
    <script src="<?= base_url() ?>/plugins/chart.js/Chart.min.js"></script>
    <script src="<?= base_url() ?>/dist/dist/js/adminlte.min.js"></script>
    <script>
    </script>
</body>

</html>