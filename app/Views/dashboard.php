<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="row">

    <!-- Kotak Dashboard -->
    <div class="col-lg-4 col-12">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>01</h3>
                <p>Dashboard</p>
            </div>
            <div class="icon">
                <i class="fas fa-home"></i>
            </div>
        </div>
    </div>

    <!-- Kotak Profil -->
    <div class="col-lg-4 col-12">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>02</h3>
                <p>Profil Mahasiswa</p>
            </div>
            <div class="icon">
                <i class="fas fa-user"></i>
            </div>
        </div>
    </div>

    <!-- Kotak Tahun -->
    <div class="col-lg-4 col-12">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>2026</h3>
                <p>Tahun Akademik</p>
            </div>
            <div class="icon">
                <i class="fas fa-calendar"></i>
            </div>
        </div>
    </div>

</div>

<!-- Informasi Dashboard -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Selamat Datang</h3>
    </div>

    <div class="card-body">
        <h5>Dashboard Mahasiswa</h5>

        <p>
            Selamat datang di halaman Dashboard Mahasiswa.
            Website ini dibuat menggunakan CodeIgniter 4
            dan template AdminLTE.
        </p>
    </div>
</div>

<?= $this->endSection() ?>
