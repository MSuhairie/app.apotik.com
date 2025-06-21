<?php
session_start();
session_destroy();
?>

<!DOCTYPE html>
<html>
<head>
  <title>Logout</title>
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
<body>
<script src="../assets/sweetalert2@11.js"></script>
<script>
  Swal.fire({
    icon: 'success',
    title: 'Anda telah logout',
    text: 'Sampai jumpa lagi!',
    showConfirmButton: false,
    timer: 1500
  }).then(() => {
    window.location.href = '../auth/login.php';
  });
</script>

</body>
</html>


