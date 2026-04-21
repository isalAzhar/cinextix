<?php
// ============================================================
//  CineXtix — Halaman Blog
// ============================================================
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

$category = filter_input(INPUT_GET, 'kategori', FILTER_SANITIZE_SPECIAL_CHARS) ?? '';
$posts    = getBlogPosts(20, $category);

$pageTitle  = 'Blog CineXtix — Tips, Review & Berita Film';
$extraCss   = 'blog';
$activePage = 'blog';
$rootPath   = '../';
include __DIR__ . '/../includes/header.php';
?>

<div class="blog-page-hdr">
  <div class="blog-page-hdr-inner">
    <div class="blog-page-tag">CineInsider</div>
    <h1 class="blog-page-title">Blog Seputar Film & Bioskop</h1>
    <p class="blog-page-sub">Review film terbaru, tips nonton, rekomendasi, dan berita bioskop terkini dari tim CineXtix.</p>
  </div>
</div>

<!-- CATEGORY FILTER -->
<div class="blog-filter-bar">
  <a class="blog-filter-tab<?= !$category || $category === 'semua' ? ' active' : '' ?>" href="blog.php">Semua</a>
  <a class="blog-filter-tab<?= $category === 'review' ? ' active' : '' ?>" href="blog.php?kategori=review">Review</a>
  <a class="blog-filter-tab<?= $category === 'tips' ? ' active' : '' ?>" href="blog.php?kategori=tips">Tips & Trik</a>
  <a class="blog-filter-tab<?= $category === 'rekomendasi' ? ' active' : '' ?>" href="blog.php?kategori=rekomendasi">Rekomendasi</a>
  <a class="blog-filter-tab<?= $category === 'berita' ? ' active' : '' ?>" href="blog.php?kategori=berita">Berita</a>
</div>

<div class="blog-container">
  <?php if (empty($posts)): ?>
  <div class="blog-empty">
    <div style="font-size:3rem">📰</div>
    <p>Belum ada artikel untuk kategori ini.</p>
    <a href="blog.php" class="blog-back-link">Lihat semua artikel &rarr;</a>
  </div>
  <?php else: ?>

  <!-- Featured post (first) -->
  <?php $featured = array_shift($posts); ?>
  <a class="blog-featured" href="blog_detail.php?slug=<?= urlencode($featured['slug']) ?>">
    <div class="blog-featured-thumb">
      <img src="<?= htmlspecialchars($featured['thumbnail']) ?>"
           alt="<?= htmlspecialchars($featured['title']) ?>"
           onerror="this.src='https://via.placeholder.com/900x500/17171E/F2EFE8?text=CineXtix'">
      <div class="blog-featured-overlay"></div>
    </div>
    <div class="blog-featured-body">
      <div class="blog-cat-pill <?= $featured['category'] ?>"><?= blogCategoryLabel($featured['category']) ?></div>
      <h2 class="blog-featured-title"><?= htmlspecialchars($featured['title']) ?></h2>
      <p class="blog-featured-excerpt"><?= htmlspecialchars($featured['excerpt']) ?></p>
      <div class="blog-post-meta">
        <span>✍ <?= htmlspecialchars($featured['author']) ?></span>
        <span>·</span>
        <span><?= $featured['reading_time'] ?> mnt baca</span>
        <span>·</span>
        <span><?= formatTanggal($featured['created_at']) ?></span>
      </div>
    </div>
  </a>

  <!-- Remaining posts grid -->
  <?php if ($posts): ?>
  <div class="blog-grid">
    <?php foreach ($posts as $post): ?>
    <a class="blog-card" href="blog_detail.php?slug=<?= urlencode($post['slug']) ?>">
      <div class="blog-card-thumb">
        <img src="<?= htmlspecialchars($post['thumbnail']) ?>"
             alt="<?= htmlspecialchars($post['title']) ?>"
             loading="lazy"
             onerror="this.src='https://via.placeholder.com/600x340/17171E/F2EFE8?text=CineXtix'">
        <span class="blog-cat-pill <?= $post['category'] ?>"><?= blogCategoryLabel($post['category']) ?></span>
      </div>
      <div class="blog-card-body">
        <h3 class="blog-card-title"><?= htmlspecialchars($post['title']) ?></h3>
        <p class="blog-card-excerpt"><?= htmlspecialchars(mb_substr($post['excerpt'], 0, 100)) ?>...</p>
        <div class="blog-post-meta small">
          <span><?= htmlspecialchars($post['author']) ?></span>
          <span>·</span>
          <span><?= $post['reading_time'] ?> mnt</span>
          <span>·</span>
          <span><?= number_format($post['views']) ?> 👁</span>
        </div>
      </div>
    </a>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>

  <?php endif; ?>
</div>

<!-- CTA pesan tiket -->
<div class="blog-cta-bar">
  <div class="blog-cta-inner">
    <div class="blog-cta-text">
      <strong>Sudah tahu film yang mau ditonton?</strong>
      <span>Pesan tiketmu sekarang dan pilih kursi terbaik!</span>
    </div>
    <a href="../index.php" class="blog-cta-btn">🎟 Pesan Tiket &rarr;</a>
  </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
