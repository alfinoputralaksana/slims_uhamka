<?php
/**
 * @Created by          : Waris Agung Widodo (ido.alit@gmail.com)
 * @Date                : 2019-01-29 10:43
 * @File name           : _other.php
 */

?>

<div class="result-search pb-5 page-shell">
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
          <p class="eyebrow text-light mb-2"><?= __('Library Section'); ?></p>
          <h3 class="font-weight-semibold text-white mb-3"><?= $page_title; ?></h3>
          <p class="lead text-light opacity-80 mb-0"><?= __('Informasi dan layanan perpustakaan dalam tampilan yang lebih bersih dan modern.'); ?></p>
        </div>
        <div class="col-lg-6 mt-4 mt-lg-0">
          <div class="floating-search">
            <?php include '_search-form-simple.php'; ?>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="container mt-5">
    <div class="content-card shadow-soft">
      <?php
      if ($_GET['p'] !== 'show_detail') {
        if ($_GET['p'] === 'librarian') {
          echo '<div class="flex flex-row flex-wrap">' . $main_content . '</div>';
        } else {
          echo $main_content;
        }
      } else {
        echo $main_content;
      }
      ?>
    </div>
  </section>
</div>
