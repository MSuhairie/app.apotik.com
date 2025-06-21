<?php

include "../koneksi.php";

if (isset($_POST['login'])) {
	$username = mysqli_real_escape_string($koneksi, $_POST['username']);
	$password = mysqli_real_escape_string($koneksi, $_POST['password']);

	$user = mysqli_query($koneksi, "SELECT * FROM tb_user WHERE username='$username' AND password='$password' AND statusenabled='t'");

	if (mysqli_num_rows($user) > 0) {
		$data = mysqli_fetch_array($user);
		
		session_start();
		$_SESSION['id_user']      = $data['id'];
		$_SESSION['username']     = $data['username'];
		$_SESSION['nama_lengkap'] = $data['nama_lengkap'];
		$_SESSION['id_role']      = $data['id_role'];
?>

		<!DOCTYPE html>
		<html>
			<head>
				<title>Login Berhasil</title>
				<script src="../assets/sweetalert2@11.js"></script>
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
				<script>
					Swal.fire({
						icon: 'success',
						title: 'Login Berhasil!',
						text: 'Selamat datang <?= $_SESSION['nama_lengkap'] ?>',
						showConfirmButton: false,
						timer: 2000
					}).then(() => {
						window.location = '../index.php';
					});
				</script>
			</body>
		</html>

	<?php } else { ?>

		<!DOCTYPE html>
		<html>
			<head>
				<title>Login Gagal</title>
				<script src="../assets/sweetalert2@11.js"></script>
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
				<script>
					Swal.fire({
						icon: 'error',
						title: 'Login Gagal',
						text: 'Username atau Password salah!',
						showConfirmButton: false,
						timer: 2000
					}).then(() => {
						window.location = 'login.php';
					});
				</script>
			</body>
		</html>

<?php }
} ?>