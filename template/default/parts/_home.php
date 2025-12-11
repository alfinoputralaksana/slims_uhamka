<?php
# @Author: Waris Agung Widodo <user>
# @Date:   2018-01-23T11:27:04+07:00
# @Email:  ido.alit@gmail.com
# @Filename: _home.php
# @Last modified by:   user
# @Last modified time: 2018-01-26T18:43:45+07:00

use Carbon\Carbon;
require_once LIB . 'content.inc.php';

// Topic presets for a tidier template
$home_topics = [
    [
        'callnumber' => 8,
        'image'      => assets('images/8-books.png'),
        'label'      => __('Literature'),
        'description'=> __('Fiction, poetry, drama, and literary studies')
    ],
    [
        'callnumber' => 3,
        'image'      => assets('images/3-diploma.png'),
        'label'      => __('Social Sciences'),
        'description'=> __('Sociology, politics, law, and education')
    ],
    [
        'callnumber' => 6,
        'image'      => assets('images/6-blackboard.png'),
        'label'      => __('Applied Sciences'),
        'description'=> __('Engineering, medicine, and technology updates')
    ],
    [
        'callnumber' => 7,
        'image'      => assets('images/7-quill.png'),
        'label'      => __('Art & Recreation'),
        'description'=> __('Design inspirations, music, and creative works')
    ],
];

$news_content = new Content();
$total_news = 0;
$latest_news = $news_content->getContents($dbs, 3, $total_news);
?>

<section class="hero-landing c-header position-relative">
    <div class="hero-overlay"></div>
    <div class="hero-nav-overlay">
        <div class="container">
            <?php include '_navbar.php'; ?>
        </div>
    </div>
    <div class="container position-relative">
        <div class="row align-items-center hero-content">
            <div class="col-lg-6 text-white mb-5 mb-lg-0">
                <div class="hero-pill mb-3 d-inline-flex align-items-center">
                    <span class="badge-dot bg-success mr-2"></span>
                    <span class="text-uppercase small tracking-wide"><?php echo __('Digital Library'); ?></span>
                </div>
                <h1 class="display-5 font-weight-semibold mb-3">
                    <?php echo __('Discover, borrow, and keep learning with UHAMKA Library'); ?>
                </h1>
                <p class="lead text-light opacity-80 mb-4">
                    <?php echo __('Temukan koleksi terbaik kami, dari buku cetak hingga sumber digital, dalam satu tampilan yang rapi dan modern.'); ?>
                </p>
                <div class="d-flex flex-wrap align-items-center">
                    <a href="#topics" class="btn btn-light btn-lg mr-3 mb-2"><?php echo __('Browse Topics'); ?></a>
                    <a href="index.php?p=member" class="btn btn-outline-light btn-lg mb-2"><?php echo __('Member Area'); ?></a>
                </div>
            </div>
            <div class="col-lg-6">
                <?php include '_search-form-simple.php'; ?>
            </div>
        </div>
    </div>
</section>

<div id="slims-home" class="bg-grey-lightest">
<section class="section-shell topics-showcase" id="topics">
    <div class="topics-glow"></div>
    <div class="container">
        <div class="section-header d-flex flex-column flex-lg-row align-items-lg-center justify-content-between mb-4">
            <div>
                <p class="eyebrow text-primary mb-1"><?php echo __('Curated for you'); ?></p>
                <h4 class="mb-2"><?php echo __('Select the topic you are interested in'); ?></h4>
                <p class="text-muted mb-0"><?php echo __('Temukan bidang yang ingin Anda eksplorasi dan mulai jelajahi koleksinya.'); ?></p>
            </div>
            <button class="btn btn-link text-decoration-none text-primary font-weight-semibold px-0" data-toggle="modal" data-target="#exampleModal">
                <?php echo __('See all subjects'); ?> <i class="fas fa-arrow-right ml-2"></i>
            </button>
        </div>
        <div class="topics-grid">
            <?php foreach ($home_topics as $topic) : ?>
                <a href="index.php?callnumber=<?php echo $topic['callnumber']; ?>&search=search" class="topic-card">
                    <div class="topic-icon mb-3">
                        <img src="<?php echo $topic['image']; ?>" alt="<?php echo $topic['label']; ?>" loading="lazy">
                    </div>
                    <div>
                        <div class="topic-label"><?php echo $topic['label']; ?></div>
                        <p class="topic-description mb-3"><?php echo $topic['description']; ?></p>
                    </div>
                    <span class="topic-link">
                        <?php echo __('Explore'); ?>
                        <i class="fas fa-arrow-right ml-2"></i>
                    </span>
                </a>
            <?php endforeach; ?>
            <a href="javascript:void(0)" class="topic-card topic-card-more" data-toggle="modal" data-target="#exampleModal">
                <div class="topic-icon mb-3">
                    <img src="<?php echo assets('images/icon/grid_icon.png'); ?>" alt="<?php echo __('see more..'); ?>" loading="lazy">
                </div>
                <div>
                    <div class="topic-label"><?php echo __('See more subjects'); ?></div>
                    <p class="topic-description mb-3"><?php echo __('Masih banyak subjek menarik lainnya yang bisa Anda telusuri.'); ?></p>
                </div>
                <span class="topic-link">
                    <?php echo __('Browse all'); ?>
                    <i class="fas fa-arrow-right ml-2"></i>
                </span>
            </a>
        </div>
    </div>
</section>

<section class="section-shell">
    <div class="container">
        <div class="section-header d-flex flex-column flex-lg-row align-items-lg-center justify-content-between mb-4">
            <div>
                <p class="eyebrow text-danger mb-1"><?php echo __('Berita Terbaru'); ?></p>
                <h4 class="mb-2"><?php echo __('Informasi terbaru dari perpustakaan'); ?></h4>
                <p class="text-muted mb-0"><?php echo __('Ikuti kabar dan pengumuman terbaru kami.'); ?></p>
            </div>
            <a class="btn btn-link text-decoration-none text-primary font-weight-semibold px-0" href="index.php?p=news">
                <?php echo __('Lihat semua berita'); ?> <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
        <div class="row">
            <?php if (!empty($latest_news)) : ?>
                <?php foreach ($latest_news as $news_item) :
                    $date_string = $news_item['publish_date'] ?? $news_item['last_update'] ?? '';
                    try {
                        $formatted_date = $date_string
                            ? Carbon::parse($date_string)->locale($sysconf['default_lang'])->isoFormat('D MMMM YYYY')
                            : '';
                    } catch (Exception $e) {
                        $formatted_date = '';
                    }
                    $news_summary = Content::createSummary($news_item['content_desc'], 140);
                    ?>
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card border-0 shadow-soft h-100">
                            <div class="card-body d-flex flex-column">
                                <?php if ($formatted_date) : ?>
                                    <div class="text-muted small mb-2"><i class="far fa-clock mr-2"></i><?php echo $formatted_date; ?></div>
                                <?php endif; ?>
                                <h5 class="mb-3"><?php echo htmlspecialchars($news_item['content_title']); ?></h5>
                                <p class="text-muted flex-grow-1 mb-3"><?php echo htmlspecialchars($news_summary); ?>...</p>
                                <a class="stretched-link text-primary font-weight-semibold" href="index.php?p=<?php echo $news_item['content_path']; ?>">
                                    <?php echo __('Baca selengkapnya'); ?> <i class="fas fa-arrow-right ml-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else : ?>
                <div class="col-12">
                    <div class="alert alert-warning mb-0">
                        <?php echo __('Belum ada berita terbaru saat ini.'); ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php if ($sysconf['template']['classic_popular_collection']) : ?>
<section class="section-shell">
    <div class="container">
        <div class="section-header mb-4">
            <p class="eyebrow text-warning mb-1"><?php echo __('Trending now'); ?></p>
            <h4 class="mb-2"><?php echo __('Popular among our collections'); ?></h4>
            <p class="subtitle-section"><?php echo __('Our library\'s line of collection that have been favoured by our users were shown here. Look for them. Borrow them. Hope you also like them');?></p>
        </div>
        <div class="card border-0 shadow-soft home-collection-row">
            <div class="card-body">
                <slims-group-subject url="index.php?p=api/subject/popular"></slims-group-subject>
                <slims-collection url="index.php?p=api/biblio/popular"></slims-collection>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if ($sysconf['template']['classic_new_collection']) : ?>
<section class="section-shell">
    <div class="container">
        <div class="section-header mb-4">
            <p class="eyebrow text-info mb-1"><?php echo __('Fresh picks'); ?></p>
            <h4 class="mb-2"><?php echo __('New collections + updated');?></h4>
            <p class="subtitle-section"><?php echo __('These are new collections list. Hope you like them. Maybe not all of them are new. But in term of time, we make sure that these are fresh from our processing oven');?></p>
        </div>
        <div class="card border-0 shadow-soft home-collection-row">
            <div class="card-body">
                <slims-group-subject url="index.php?p=api/subject/latest"></slims-group-subject>
                <slims-collection url="index.php?p=api/biblio/latest"></slims-collection>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if ($sysconf['template']['classic_top_reader']) : ?>
<section class="section-shell section-contrast">
    <div class="container">
        <div class="section-header mb-4 text-white">
            <p class="eyebrow text-white-50 mb-1"><?php echo __('Community highlight'); ?></p>
            <h4 class="mb-2"><?php echo __('Top reader of the year');?></h4>
            <p class="subtitle-section text-light"><?php echo __('Our best users, readers, so far. Continue to read if you want your name being mentioned here');?></p>
        </div>
        <div class="card border-0 shadow-soft bg-white">
            <div class="card-body">
                <slims-group-member url="index.php?p=api/member/top"></slims-group-member>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if ($sysconf['template']['classic_map']) : ?>
<section class="section-shell">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <div class="embed-responsive rounded-lg overflow-hidden shadow-soft">
                    <iframe class="embed-responsive-item"
                            src="<?= $sysconf['template']['classic_map_link']; ?>"
                            height="420" frameborder="0" style="border:0" allowfullscreen></iframe>
                </div>
            </div>
            <div class="col-lg-6">
                <p class="eyebrow text-primary mb-2"><?php echo __('Visit us'); ?></p>
                <h4 class="mb-3"><?= $sysconf['library_name']; ?></h4>
                <p class="text-muted mb-4"><?= $sysconf['template']['classic_map_desc']; ?></p>
                <div class="d-flex flex-row flex-wrap pt-2 social-links">
                    <a target="_blank" href="<?= $sysconf['template']['classic_fb_link'] ?>" class="btn btn-icon btn-facebook mr-2 mb-2" name="button"><i class="fab fa-facebook-square"></i></a>
                    <a target="_blank" href="<?= $sysconf['template']['classic_twitter_link'] ?>" class="btn btn-icon btn-twitter mr-2 mb-2" name="button"><i class="fab fa-twitter-square"></i></a>
                    <a target="_blank" href="<?= $sysconf['template']['classic_youtube_link'] ?>" class="btn btn-icon btn-youtube mr-2 mb-2" name="button"><i class="fab fa-youtube"></i></a>
                    <a target="_blank" href="<?= $sysconf['template']['classic_instagram_link'] ?>" class="btn btn-icon btn-instagram mr-2 mb-2" name="button"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>
</div>