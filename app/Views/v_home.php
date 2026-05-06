<?= $this->extend('layout_clear') ?>
<?= $this->section('content') ?>

<section class="section">
  <div class="container mt-5">

    <!-- CARD DASHBOARD -->
    <div class="card shadow">
      <div class="card-body text-center">

        <h3 class="mt-3">📚 Selamat Datang di PustakaHub</h3>
        <p class="text-muted">Sistem Informasi Manajemen Perpustakaan Digital</p>

        <hr>

        <!-- INFO USER -->
        <h5>
          Halo, 
          <strong><?= session()->get('username') ?? 'User' ?></strong>
        </h5>

        <p class="text-muted">
          Role: <?= session()->get('role') ?? '-' ?>
        </p>

        <hr>

        <!-- MENU SEMENTARA -->
        <div class="d-flex justify-content-center gap-3 mt-3">

          <a href="#" class="btn btn-primary">
            📚 Kelola Buku
          </a>

          <a href="#" class="btn btn-success">
            👤 Anggota
          </a>

          <a href="#" class="btn btn-warning">
            📊 Laporan
          </a>

        </div>

        <hr>

        <!-- LOGOUT -->
        <a href="<?= base_url('logout') ?>" class="btn btn-danger mt-3">
          🚪 Logout
        </a>

      </div>
    </div>

  </div>
</section>

<?= $this->endSection() ?>