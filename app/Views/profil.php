<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="card card-primary">

    <div class="card-header">
        <h3 class="card-title">Profil Mahasiswa</h3>
    </div>

    <div class="card-body">

        <div class="text-center mb-3">
            <i class="fas fa-user-circle fa-5x text-primary"></i>
            <h4 class="mt-2">Profil Mahasiswa</h4>
        </div>

        <table class="table table-bordered table-striped">

            <tr>
                <th width="30%">Nama</th>
                <td>Muhammad Saeful Romadhona</td>
            </tr>

            <tr>
                <th>NIM</th>
                <td>25.240.0022</td>
            </tr>

            <tr>
                <th>Kelas</th>
                <td>3P42</td>
            </tr>

            <tr>
                <th>Program Studi</th>
                <td>Teknik Informatika</td>
            </tr>

            <tr>
                <th>Kampus</th>
                <td>Institut Widya Pratama</td>
            </tr>

        </table>

    </div>
</div>

<?= $this->endSection() ?>
