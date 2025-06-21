<?php
session_start();
if ($_SESSION) {
  echo "<script>
         alert('Anda Telah Login')
         window.location='../index.php'
         </script>";
}
?>

<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">
  <link rel="icon" href="favicon.ico">
  <title>Login - Apotek</title>
  <link rel="stylesheet" href="../assets/css/simplebar.css">
  <link href="https://fonts.googleapis.com/css2?family=Overpass:ital,wght@0,100;0,200;0,300;0,400;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/feather.css">
  <link rel="stylesheet" href="../assets/css/daterangepicker.css">
  <link rel="stylesheet" href="../assets/css/app-light.css" id="lightTheme" disabled>
  <link rel="stylesheet" href="../assets/css/app-dark.css" id="darkTheme">
  <style>
    html,
    body {
      width: 100%;
      height: 100%;
    }

    body {
      background: linear-gradient(-45deg, #ee7752, #e73c7e, #23a6d5, #23d5ab);
      background-size: 400% 400%;
      animation: gradient 15s ease infinite;
    }

    @keyframes gradient {
      0% {
        background-position: 0% 50%;
      }

      50% {
        background-position: 100% 50%;
      }

      100% {
        background-position: 0% 50%;
      }
    }
  </style>
</head>

<body class="dark ">
  <div class="wrapper vh-100">
    <div class="row align-items-center h-100">
      <form class="col-lg-3 col-md-4 col-10 mx-auto text-center" action="proses_login.php" method="post">
        <a class="navbar-brand mx-auto mt-2 flex-fill text-center" href="./index.html">
          <svg version="1.1" id="logo" class="navbar-brand-img brand-md" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 120 120" xml:space="preserve">
            <g>
              <polygon class="st0" points="78,105 15,105 24,87 87,87 	" />
              <polygon class="st0" points="96,69 33,69 42,51 105,51 	" />
              <polygon class="st0" points="78,33 15,33 24,15 87,15 	" />
            </g>
          </svg>
        </a>
        <h1 class="h6 mb-2 mt-2">Masukkan Username dan Password</h1>
        <div class="form-group">
          <label for="inputEmail" class="sr-only">Username</label>
          <input type="text" name="username" class="form-control form-control-lg" placeholder="Username" required="" autofocus="">
        </div>
        <div class="form-group">
          <label for="inputPassword" class="sr-only">Password</label>
          <input type="password" name="password" id="inputPassword" class="form-control form-control-lg" placeholder="Password" required="">
        </div>
        <input class="btn btn-lg btn-primary btn-block" type="submit" name="login" value="Login" style="margin-top: 0px;">
        <marquee behavior="alternate" direction="right" scrollamount="2" style="color: white; font-size: 13px; margin: 0px 0px -30px 0px;">Copyright &copy; <script>
          document.write(new Date().getFullYear());
        </script> - Developed by <b>M.'s</b></marquee>
      </form>
    </div>
  </div>
  <script src="../assets/js/jquery.min.js"></script>
  <script src="../assets/js/popper.min.js"></script>
  <script src="../assets/js/moment.min.js"></script>
  <script src="../assets/js/bootstrap.min.js"></script>
  <script src="../assets/js/simplebar.min.js"></script>
  <script src='../assets/js/daterangepicker.js'></script>
  <script src='../assets/js/jquery.stickOnScroll.js'></script>
  <script src="../assets/js/tinycolor-min.js"></script>
  <script src="../assets/js/config.js"></script>
  <script src="../assets/js/apps.js"></script>
</body>

</html>
</body>
</html>