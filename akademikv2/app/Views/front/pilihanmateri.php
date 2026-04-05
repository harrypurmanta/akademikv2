                                                <!DOCTYPE html>
                                                <html>
                                                <head>
                                                    <meta charset="utf-8">
                                                    <meta http-equiv="X-UA-Compatible" content="IE=edge">
                                                    <title>Bintang Timur Prestasi</title>
                                                    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
                                                    <link rel="stylesheet" href="<?= base_url() ?>/bower_components/bootstrap/dist/css/bootstrap.min.css">
                                                    <link rel="stylesheet" href="<?= base_url() ?>/bower_components/font-awesome/css/font-awesome.min.css">
                                                    <link rel="stylesheet" href="<?= base_url() ?>/bower_components/Ionicons/css/ionicons.min.css">
                                                    <link rel="stylesheet" href="<?= base_url() ?>/dist/css/AdminLTE.min.css">
                                                    <link rel="stylesheet" href="<?= base_url() ?>/dist/css/skins/_all-skins.min.css">
                                                    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
                                                </head>
                                                <body class="hold-transition skin-blue layout-top-nav">
                                                    <div class="wrapper">
                                                        <header class="main-header">
                                                            <?= $this->include('front/navbar') ?>
                                                        </header>

                                                        <div class="content-wrapper">
                                                            <div class="container">
                                                                <section class="content">
                                                                    <div class="row">
                                                                        <div class="col-md-12" style="height: 400px;">
                                                                            <div class="bg-gray col-md-8" style="top: 50%;left: 50%;transform: translate(-50%, -50%);height: 300px;position: relative;display: flex;justify-content: center;align-items: center;">
                                                                            <div class="col-lg-3" style="width: 30%;border-radius:10px;">
                                                                                <div class="small-box bg-blue" style="border-radius:10px;">
                                                                                    <div class="inner text-center">
                                                                                        <h4>TRYOUT</h4>
                                                                                    </div>
                                                                                    <a href="<?= base_url() ?>/materi/tryout/<?= $materi_id ?>" class="small-box-footer" style="color:black;">
                                                                                    Pilih Level <i class="fa fa-arrow-circle-right"></i>
                                                                                    </a>    
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-lg-3" style="width: 30%;border-radius:10px;">
                                                                                <div class="small-box bg-blue" style="border-radius:10px;">
                                                                                    <div class="inner text-center">
                                                                                        <h4>PEMBAHASAN</h4>
                                                                                    </div>
                                                                                    <a href="<?= base_url() ?>/materi/pembahasan/<?= $materi_id ?>" class="small-box-footer" style="color:black;">
                                                                                    Pilih Level <i class="fa fa-arrow-circle-right"></i>
                                                                                    </a>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </section>
                                                            </div>
                                                        </div>
                                                        <?= $this->include('front/footer') ?>
                                                    </div>
                                                    <script src="<?= base_url() ?>/bower_components/jquery/dist/jquery.min.js"></script>
                                                    <script src="<?= base_url() ?>/bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
                                                    <script src="<?= base_url() ?>/bower_components/jquery-slimscroll/jquery.slimscroll.min.js"></script>
                                                    <script src="<?= base_url() ?>/bower_components/fastclick/lib/fastclick.js"></script>
                                                    <script src="<?= base_url() ?>/dist/js/adminlte.min.js"></script>
                                                    <script src="<?= base_url() ?>/dist/js/demo.js"></script>
                                                </body>

                                                </html>