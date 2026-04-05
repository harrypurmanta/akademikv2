<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Bintang Timur Prestasi</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="<?= base_url() ?>/plugins/fontawesome-free/css/all.min.css">
  <!-- icheck bootstrap -->
  <link rel="stylesheet" href="<?= base_url() ?>/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="<?= base_url() ?>/dist/dist/css/adminlte.min.css">
  <link rel="stylesheet" href="<?= base_url() ?>/dist/css/sweetalert2.css">
  <style>
    .d-none {
        display: none !important;
    }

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
<body class="hold-transition register-page">
  
<div class="mt-5">
  <div class="card card-outline card-primary">
    <div class="card-header text-center">
      <a href="login/register" class="h1"><b>Daftar member baru</b></a>
    </div>
    <div class="card-body">

        <div class="input-group mb-3">
          <input type="text" class="form-control" placeholder="Nama lengkap" id="person_nm" name="person_nm"/>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-user"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="text" class="form-control" placeholder="Satuan" id="satuan" name="satuan"/>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-location"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <div class="col-5">
            <input type="text" class="form-control" placeholder="Tempat Lahir" id="birth_place" name="birth_place"/>
          </div>
          <div col="col-12">
            <input type="date" class="form-control" name="birth_dttm" id="birth_dttm" />
          </div>
        </div>

        <div class="input-group mb-3">
          <select class="form-control" name="gender_cd" id="gender_cd">
            <option value="m">Laki-laki</option>
            <option value="f">Perempuan</option>
          </select>
        </div>
        <div class="input-group mb-3">
          <input type="text" class="form-control" placeholder="Username" name="user_nm" id="user_nm">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-user"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="text" class="form-control" placeholder="No Handphone" name="cellphone" id="cellphone">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-mobile"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="email" class="form-control" placeholder="Email" name="email" id="email">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-envelope"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <textarea class="form-control" placeholder="Alamat" name="addr_txt" id="addr_txt"></textarea>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-home"></span>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-8">
            
          </div>
          <!-- /.col -->
          <div class="col-4">
            <button onclick="simpanregister()" type="buttton" class="btn btn-primary btn-block">Register</button>
          </div>
          <!-- /.col -->
        </div>

      <a href="/login" class="text-center">I already have a membership</a>
    </div>
    <!-- /.form-box -->
  </div><!-- /.card -->
  <div class="d-none" id='loader-wrapper'>
            <div class="loader"></div>
        </div>
</div>
<!-- /.register-box -->

<!-- jQuery -->
<script src="<?= base_url() ?>/plugins/jquery/jquery.min.js"></script>
<script src="<?= base_url() ?>/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url() ?>/dist/dist/js/adminlte.min.js"></script>
<script src="<?= base_url() ?>/dist/js/sweetalert2.js"></script>
<script>
 
    function simpanregister() {
      var person_nm = $("#person_nm").val();
      var satuan = $("#satuan").val();
      var birth_place = $("#birth_place").val();
      var birth_dttm = $("#birth_dttm").val();
      var cellphone = $("#cellphone").val();
      var addr_txt = $("#addr_txt").val();
      var user_nm = $("#user_nm").val();
      var gender_cd = $("#gender_cd").val();
      var email = $("#email").val();
      if (person_nm == "") {
        Swal.fire("Nama wajib di isi", "", "warning");
        return;
      } else if (satuan == "") {
        Swal.fire("Satuan wajib di isi", "", "warning");
        return;
      } else if (birth_place == "") {
        Swal.fire("Tempat lahir wajib di isi", "", "warning");
        return;
      } else if (birth_dttm == "") {
        Swal.fire("Tanggal lahir wajib di isi", "", "warning");
        return;
      } else if (cellphone == "") {
        Swal.fire("No. Handphone wajib di isi", "", "warning");
        return;
      } else if (addr_txt == "") {
        Swal.fire("Alamat wajib di isi", "", "warning");
        return;
      } else if (user_nm == "") {
        Swal.fire("Username wajib di isi", "", "warning");
        return;
      } else if (email == "") {
        Swal.fire("Email wajib di isi", "", "warning");
        return;
      }
     
      $.ajax({
        url: "<?= base_url('login/simpanregister') ?>",
        type: "post",
        dataType: "json",
        data: {
            "person_nm" : person_nm,
            "satuan" : satuan,
            "birth_place" : birth_place,
            "birth_dttm" : birth_dttm,
            "cellphone" : cellphone,
            "addr_txt" : addr_txt,
            "user_nm" : user_nm,
            "email" : email,
            "gender_cd" : gender_cd
        },
        beforeSend: function() {
                $("#loader-wrapper").removeClass("d-none")
            },
        success: function(data) {
          if (data == "telpada") {
            Swal.fire("No Handphone sudah ada", "", "warning");
          } else if (data == "emailada") {
            Swal.fire("Email sudah di gunakan", "", "warning");
          } else {
            Swal.fire("berhasil", "", "warning");
            location.href = "<?= base_url() ?>/login";
          }
          $("#loader-wrapper").addClass("d-none")
        },
        error: function() {
          alert("error");
        }
      });
    }
    </script>
</body>
</html>
