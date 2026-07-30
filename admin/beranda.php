<?php

// Ambil jumlah orangtua
$jumlah_orangtua = $koneksi->query("SELECT COUNT(*) as total FROM orangtua")->fetch_assoc()['total'];

// Ambil jumlah anak
$jumlah_anak = $koneksi->query("SELECT COUNT(*) as total FROM anak")->fetch_assoc()['total'];

// Ambil jumlah anak laki-laki
$jumlah_anak_laki = $koneksi->query("SELECT COUNT(*) as total FROM anak WHERE jeniskelamin='Laki-laki'")->fetch_assoc()['total'];

// Ambil jumlah anak perempuan
$jumlah_anak_perempuan = $koneksi->query("SELECT COUNT(*) as total FROM anak WHERE jeniskelamin='Perempuan'")->fetch_assoc()['total'];

// Ambil jumlah imunisasi yang sudah dilakukan
$jumlah_imunisasi = $koneksi->query("SELECT COUNT(*) as total FROM imunisasi WHERE status='Sudah'")->fetch_assoc()['total'];

// Ambil jumlah perkembangan anak
$jumlah_perkembangan = $koneksi->query("SELECT COUNT(*) as total FROM perkembangan")->fetch_assoc()['total'];
?>

<!-- Dashboard Cards -->
<div class="container-fluid">
    <h1 class="h1 mb-4 text-gray-800" style="font-size: 5.125rem;">Dashboard</h1>

    <div class="row">
        <!-- Jumlah Orangtua -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xl font-weight-bold text-primary text-uppercase mb-1">Jumlah Orangtua</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $jumlah_orangtua ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Imunisasi yang Sudah Dilakukan -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xl font-weight-bold text-danger text-uppercase mb-1">Sudah Imunisasi</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $jumlah_imunisasi ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-syringe fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Perkembangan Anak -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-dark shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xl font-weight-bold text-dark text-uppercase mb-1">Perkembangan Anak</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $jumlah_perkembangan ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Jumlah Anak -->
        <div class="col-xl-6 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xl font-weight-bold text-success text-uppercase mb-1">Jumlah Anak</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $jumlah_anak ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-child fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Anak Laki-laki -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xl font-weight-bold text-info text-uppercase mb-1">Laki-laki</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $jumlah_anak_laki ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-male fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Anak Perempuan -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xl font-weight-bold text-warning text-uppercase mb-1">Perempuan</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $jumlah_anak_perempuan ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-female fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>




    </div>
    <div class="row mb-3">
        <div class="col-md-12">
            <center>
                <img src="../foto/bgdepan.png" width="400px" style="border-radius: 10px">
            </center>
        </div>
    </div>
</div>