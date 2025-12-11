<?php
/**
 * @Created by          : Waris Agung Widodo (ido.alit@gmail.com)
 * @Date                : 2019-01-30 20:58
 * @File name           : _member.php
 */

?>

<?php if ($is_login) : ?>

    <div class="member-area">
        <section id="section1 container-fluid">
            <header class="c-header">
                <div class="mask"></div>
              <?php
              // ----------------------------------------------------------------------
              // include navbar part
              // ----------------------------------------------------------------------
              include '_navbar.php'; ?>
            </header>
        </section>

        <div>
          <?php echo $main_content; ?>
        </div>

    </div>

<?php else: ?>

  <div class="result-search page-member-area">
    <section class="inner-hero c-header position-relative">
      <div class="hero-overlay"></div>
      <div class="hero-nav-overlay">
        <div class="container">
          <?php include '_navbar.php'; ?>
        </div>
      </div>
      <div class="container position-relative">
        <div class="row align-items-center hero-content pt-5">
          <div class="col-lg-6">
            <p class="eyebrow text-light mb-2"><?= __('Member Area'); ?></p>
            <h1 class="display-5 font-weight-semibold mb-3"><?= __('Kelola akun perpustakaan Anda'); ?></h1>
            <p class="lead text-light opacity-80 mb-0"><?= __('Akses ke peminjaman, pemesanan, dan riwayat transaksi dalam satu tempat.'); ?></p>
          </div>
          <div class="col-lg-6 mt-4 mt-lg-0">
            <div class="floating-search">
              <?php include '_search-form-simple.php'; ?>
            </div>
          </div>
        </div>
      </div>
    </section>

    <div class="container py-5">
      <div class="row">
        <div class="col-md-8">
          <?php echo $main_content; ?>
        </div>
        <div class="col-md-4"></div>
      </div>
    </div>
  </div>

<?php endif; ?>
