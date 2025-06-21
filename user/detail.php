<?php 
    $id_user = $_GET['id_user'];
    $query = mysqli_query($koneksi, "SELECT *, tu.id AS id_user, tr.id AS id_role FROM tb_user tu JOIN tb_role tr ON tu.id_role = tr.id WHERE tu.id='$id_user'");
    $data = mysqli_fetch_array($query);
?>

<main role="main" class="main-content">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="row align-items-center mb-4">
                    <div class="col">
                        <h2 class="h5 page-title"><small class="text-muted text-uppercase">Id User</small><br /># <?= $data['id_user'] ?></h2>
                    </div>
                </div> <!-- .row -->
                <div class="row my-4">
                    <div class="col-md-12">
                        <div class="card shadow mb-4">
                            <div class="card-header">
                                <strong class="card-title">Detail Data User</strong>
                            </div>
                            <div class="card-body">
                                <dl class="row align-items-center mb-0">
                                    <dt class="col-sm-2 mb-3 text-muted">Nama User</dt>
                                    <dd class="col-sm-4 mb-3">
                                        <strong><?= $data['nama_lengkap'] ?></strong>
                                    </dd>
                                    <dt class="col-sm-2 mb-3 text-muted">Role</dt>
                                    <dd class="col-sm-4 mb-3">
                                        <?php 
                                            if ($data['id_role'] == 1) {
                                        ?>
                                            <span class="badge badge-pill badge-success"><?= $data['nama_role'] ?></span>
                                        <?php } else if ($data['id_role'] == 2) { ?>
                                            <span class="badge badge-pill badge-primary"><?= $data['nama_role'] ?></span>
                                        <?php } ?>
                                    </dd>
                                </dl>
                                <dl class="row mb-0">
                                    <dt class="col-sm-2 mb-3 text-muted">Username</dt>
                                    <dd class="col-sm-4 mb-3"><?= $data['username'] ?></dd>
                                    <dt class="col-sm-2 mb-3 text-muted">Password</dt>
                                    <dd class="col-sm-4 mb-3"><?= $data['password'] ?></dd>
                                </dl>
                            </div> <!-- .card-body -->
                        </div> <!-- .card -->
                    </div> <!-- .col-md -->
                </div> <!-- .col-md -->
            </div>
        </div> <!-- .col-12 -->
    </div> <!-- .row -->
</main> <!-- main -->