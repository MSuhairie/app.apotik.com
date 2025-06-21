<nav class="topnav navbar navbar-light">
    <button type="button" class="navbar-toggler text-muted mt-2 p-0 mr-3 collapseSidebar">
        <i class="fe fe-menu navbar-toggler-icon"></i>
    </button>
    <ul class="nav">
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle text-muted pr-0" href="#" id="navbarDropdownMenuLink" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <span class="avatar avatar-sm mt-2">
                    <img src="assets/assets/avatars/212.png" alt="..." class="avatar-img rounded-circle">
                </span>
                <span style="margin: 0px 5px 0px 5px; font-weight: bold; color: white;">M. Suhairie</span>
            </a>
            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdownMenuLink">
                <a class="dropdown-item" href="?page=user/detail&id_user=<?= $_SESSION['id_user'] ?>">Profile</a>
                <a class="dropdown-item" href="#" id="logoutLink">Logout</a>
            </div>
        </li>
    </ul>
</nav>

<script>
  document.getElementById('logoutLink').addEventListener('click', function (e) {
    e.preventDefault(); // cegah redirect langsung
    Swal.fire({
      title: 'Yakin ingin logout <?= $_SESSION['nama_lengkap'] ?> ?',
      text: "Kamu akan keluar dari sesi ini.",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Ya, Logout',
      cancelButtonText: 'Batal'
    }).then((result) => {
      if (result.isConfirmed) {
        // Redirect ke logout.php jika user konfirmasi
        window.location.href = 'auth/logout.php';
      }
    });
  });
</script>