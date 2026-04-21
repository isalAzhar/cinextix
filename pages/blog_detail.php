<?php
// ============================================================
//  CineXtix — Detail Artikel Blog
// ============================================================
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

$slug = filter_input(INPUT_GET, 'slug', FILTER_SANITIZE_SPECIAL_CHARS);
if (!$slug) {
    header('Location: blog.php');
    exit;
}

$post = getBlogPost($slug);
if (!$post) {
    http_response_code(404);
    $pageTitle = 'Artikel Tidak Ditemukan — CineXtix';
    $rootPath  = '../';
    include __DIR__ . '/../includes/header.php';
    echo '<div style="padding:5rem;text-align:center;color:var(--text3)">
            Artikel tidak ditemukan. <a href="blog.php" style="color:var(--red)">Kembali ke Blog</a>
          </div>';
    include __DIR__ . '/../includes/footer.php';
    exit;
}

// Increment views
incrementBlogViews((int)$post['id']);

// Ambil artikel lain (related)
$relatedPosts = getBlogPosts(4, $post['category']);
$relatedPosts = array_filter($relatedPosts, fn($p) => $p['slug'] !== $slug);
$relatedPosts = array_slice($relatedPosts, 0, 3);

$pageTitle  = htmlspecialchars($post['title']) . ' — CineXtix Blog';
$extraCss   = 'blog';
$activePage = 'blog';
$rootPath   = '../';
include __DIR__ . '/../includes/header.php';
?>

<!-- PAGE HEADER -->
<div class="page-hdr">
  <a class="back-btn" href="blog.php">&#8592;</a>
  <span class="page-hdr-title">Blog CineXtix</span>
</div>

<div class="blog-detail-wrap">

  <!-- ARTICLE HERO -->
  <div class="blog-detail-hero">
    <img class="blog-detail-hero-img"
         src="<?= htmlspecialchars($post['thumbnail']) ?>"
         alt="<?= htmlspecialchars($post['title']) ?>"
         onerror="this.src='https://via.placeholder.com/1200x600/17171E/F2EFE8?text=CineXtix'">
    <div class="blog-detail-hero-overlay"></div>
    <div class="blog-detail-hero-content">
      <span class="blog-cat-pill <?= $post['category'] ?>"><?= blogCategoryLabel($post['category']) ?></span>
      <h1 class="blog-detail-title"><?= htmlspecialchars($post['title']) ?></h1>
      <div class="blog-detail-meta">
        <span>✍ <?= htmlspecialchars($post['author']) ?></span>
        <span>·</span>
        <span>📅 <?= formatTanggal($post['created_at']) ?></span>
        <span>·</span>
        <span>⏱ <?= $post['reading_time'] ?> menit baca</span>
        <span>·</span>
        <span>👁 <?= number_format($post['views']) ?> dibaca</span>
      </div>
    </div>
  </div>

  <!-- CONTENT -->
  <div class="blog-detail-content-wrap">
    <div class="blog-detail-body">
      <!-- Excerpt / lead -->
      <p class="blog-lead"><?= htmlspecialchars($post['excerpt']) ?></p>
      <hr class="blog-hr">
      <!-- Main content (raw HTML from DB) -->
      <div class="blog-content">
        <?= $post['content'] ?>
      </div>

      <?php if ($post['movie_id'] && $post['movie_title']): ?>
      <!-- RELATED MOVIE CTA -->
      <div class="blog-movie-cta">
        <div class="blog-movie-cta-info">
          <div class="blog-movie-cta-label">Film yang dibahas</div>
          <div class="blog-movie-cta-title"><?= htmlspecialchars($post['movie_title']) ?></div>
        </div>
        <a href="detail.php?id=<?= $post['movie_id'] ?>" class="blog-movie-cta-btn">
          🎟 Pesan Tiket
        </a>
      </div>
      <?php endif; ?>

      <!-- SHARE / BACK -->
      <div class="blog-detail-footer">
        <a href="blog.php" class="blog-back-link">&#8592; Kembali ke Blog</a>
        <div class="blog-detail-tags">
          <span class="blog-cat-pill <?= $post['category'] ?>"><?= blogCategoryLabel($post['category']) ?></span>
        </div>
      </div>
    </div>

    <!-- SIDEBAR -->
    <aside class="blog-sidebar">
      <div class="blog-sidebar-cta">
        <div class="blog-sidebar-cta-icon">🎬</div>
        <div class="blog-sidebar-cta-title">Siap nonton?</div>
        <p class="blog-sidebar-cta-desc">Pesan tiket bioskop sekarang dan nikmati pengalaman terbaik!</p>
        <a href="../index.php" class="btn-full" style="margin-top:.75rem">Pesan Tiket &rarr;</a>
      </div>

      <?php if ($relatedPosts): ?>
      <div class="blog-sidebar-related">
        <div class="blog-sidebar-heading">Artikel Terkait</div>
        <?php foreach ($relatedPosts as $rp): ?>
        <a class="blog-related-item" href="blog_detail.php?slug=<?= urlencode($rp['slug']) ?>">
          <img src="<?= htmlspecialchars($rp['thumbnail']) ?>"
               alt="<?= htmlspecialchars($rp['title']) ?>"
               loading="lazy"
               onerror="this.src='https://via.placeholder.com/120x70/17171E/F2EFE8?text=Blog'">
          <div>
            <div class="blog-related-title"><?= htmlspecialchars($rp['title']) ?></div>
            <div class="blog-related-meta"><?= $rp['reading_time'] ?> mnt · <?= number_format($rp['views']) ?> 👁</div>
          </div>
        </a>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </aside>
  </div>

</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
