<?php
// ============================================================
//  CineXtix — Halaman Utama
// ============================================================
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$nowMovies      = getMovies('now');
$upcomingMovies = getMovies('upcoming');
$blogPreviews   = getBlogPreview(3);

$pageTitle  = 'CineXtix — Pesan Tiket Bioskop Online';
$extraCss   = 'index';
$activePage = 'film';
$rootPath   = '';
include __DIR__ . '/includes/header.php';
?>

<!-- HERO -->
<section class="hero">
  <div class="hero-bg-text">CINEMA</div>
  <div class="hero-dot-grid"></div>
  <div class="hero-content">
    <div class="hero-badge">
      <span class="hero-badge-dot"></span>
      Sedang Tayang
    </div>
    <h1 class="hero-title">PESAN<br>TIKET <em>BIOSKOP</em><br>ONLINE</h1>
    <p class="hero-sub">Nikmati pengalaman menonton terbaik. Pilih film favorit, kursi ideal, dan bayar dalam hitungan menit — langsung dari genggamanmu.</p>
    <div class="hero-cta-row">
      <a href="#now-showing" class="hero-cta-btn">Lihat Film &darr;</a>
      <a href="pages/blog.php" class="hero-cta-outline">Baca Blog &rarr;</a>
    </div>
    <div class="hero-stats">
      <div>
        <div class="hstat-val"><?= count($nowMovies) ?></div>
        <div class="hstat-lbl">Film Tayang</div>
      </div>
      <div>
        <div class="hstat-val">4</div>
        <div class="hstat-lbl">Bioskop</div>
      </div>
      <div>
        <div class="hstat-val">2 Mnt</div>
        <div class="hstat-lbl">Proses Pesan</div>
      </div>
      <div>
        <div class="hstat-val"><?= count($nowMovies) + count($upcomingMovies) ?>+</div>
        <div class="hstat-lbl">Total Film</div>
      </div>
    </div>
  </div>
</section>

<!-- WHY CINEXTIX -->
<section class="why-section">
  <div class="why-inner">
    <div class="why-item">
      <div class="why-icon">🎟</div>
      <div class="why-text">
        <div class="why-title">Pesan Mudah</div>
        <div class="why-desc">Pilih film, jadwal, dan kursi favoritmu dalam 3 langkah sederhana</div>
      </div>
    </div>
    <div class="why-divider"></div>
    <div class="why-item">
      <div class="why-icon">💳</div>
      <div class="why-text">
        <div class="why-title">Bayar Aman</div>
        <div class="why-desc">Didukung GoPay, OVO, Dana, transfer bank & kartu kredit</div>
      </div>
    </div>
    <div class="why-divider"></div>
    <div class="why-item">
      <div class="why-icon">📱</div>
      <div class="why-text">
        <div class="why-title">Tiket Digital</div>
        <div class="why-desc">E-tiket langsung di tanganmu, tidak perlu antre di loket</div>
      </div>
    </div>
    <div class="why-divider"></div>
    <div class="why-item">
      <div class="why-icon">🍿</div>
      <div class="why-text">
        <div class="why-title">Info Film Terkini</div>
        <div class="why-desc">Review, tips nonton, dan berita bioskop terbaru di blog kami</div>
      </div>
    </div>
  </div>
</section>

<!-- FILTER BAR -->
<?php
$allGenres = [];
foreach ($nowMovies as $m) {
    foreach ($m['genres'] as $g) {
        $allGenres[$g] = true;
    }
}
ksort($allGenres);
?>
<div class="filter-bar" id="filter-bar">
  <button class="filter-tab active" data-genre="all">Semua</button>
  <?php foreach (array_keys($allGenres) as $genre): ?>
  <button class="filter-tab" data-genre="<?= htmlspecialchars($genre) ?>"><?= htmlspecialchars($genre) ?></button>
  <?php endforeach; ?>
</div>

<!-- NOW SHOWING -->
<section class="section" id="now-showing">
  <div class="sec-hdr">
    <h2 class="section-title">SEDANG TAYANG</h2>
    <span class="sec-count"><?= count($nowMovies) ?> Film</span>
  </div>
  <div class="movies-grid" id="movies-grid">
    <?php foreach ($nowMovies as $i => $m): ?>
    <a class="movie-card"
       href="pages/detail.php?id=<?= $m['id'] ?>"
       data-genres="<?= htmlspecialchars(implode(',', $m['genres'])) ?>"
       style="animation-delay:<?= $i * 0.06 ?>s">
      <div class="movie-poster-wrap">
        <img class="movie-poster-img"
             src="<?= htmlspecialchars($m['poster']) ?>"
             alt="<?= htmlspecialchars($m['title']) ?>"
             loading="lazy"
             onerror="this.src='https://via.placeholder.com/300x450/17171E/F2EFE8?text=No+Poster'">
        <div class="poster-overlay"></div>
        <div class="poster-badges">
          <?php if ($m['badge'] === 'hot'): ?>
          <span class="badge badge-gold">🔥 Hot</span>
          <?php elseif ($m['badge'] === 'new'): ?>
          <span class="badge badge-red">Baru</span>
          <?php endif; ?>
        </div>
        <div class="poster-rating">★ <?= $m['rating'] ?></div>
        <div class="poster-hover-overlay">
          <span class="poster-hover-btn">Pesan Tiket</span>
        </div>
      </div>
      <div class="movie-info">
        <div class="movie-card-title"><?= htmlspecialchars($m['title']) ?></div>
        <div class="movie-card-meta"><?= $m['duration'] ?> mnt · <?= htmlspecialchars($m['age']) ?></div>
        <div class="movie-card-genres">
          <?php foreach (array_slice($m['genres'], 0, 2) as $g): ?>
          <span class="movie-card-genre"><?= htmlspecialchars($g) ?></span>
          <?php endforeach; ?>
        </div>
        <div class="movie-card-price"><?= formatRupiah($m['price']) ?></div>
      </div>
    </a>
    <?php endforeach; ?>
  </div>
</section>

<!-- BLOG PREVIEW -->
<?php if ($blogPreviews): ?>
<section class="blog-preview-section">
  <div class="blog-preview-inner">
    <div class="blog-preview-hdr">
      <div>
        <div class="blog-preview-label">CineInsider</div>
        <h2 class="blog-preview-heading">Dari Blog Kami</h2>
      </div>
      <a href="pages/blog.php" class="blog-preview-all">Semua Artikel &rarr;</a>
    </div>

    <div class="blog-preview-grid">
      <?php foreach ($blogPreviews as $i => $post): ?>
      <a class="bpc<?= $i === 0 ? ' bpc-featured' : '' ?>"
         href="pages/blog_detail.php?slug=<?= urlencode($post['slug']) ?>">
        <div class="bpc-img-wrap">
          <img src="<?= htmlspecialchars($post['thumbnail']) ?>"
               alt="<?= htmlspecialchars($post['title']) ?>"
               loading="lazy"
               onerror="this.src='https://placehold.co/800x450/17171E/F2EFE8?text=CineXtix'">
          <div class="bpc-overlay"></div>
          <span class="bpc-cat bpc-cat-<?= htmlspecialchars($post['category']) ?>">
            <?= blogCategoryLabel($post['category']) ?>
          </span>
        </div>
        <div class="bpc-body">
          <h3 class="bpc-title"><?= htmlspecialchars($post['title']) ?></h3>
          <p class="bpc-excerpt"><?= htmlspecialchars(mb_substr($post['excerpt'], 0, 110)) ?>...</p>
          <div class="bpc-meta">
            <span class="bpc-author">
              <span class="bpc-author-dot"></span>
              <?= htmlspecialchars($post['author']) ?>
            </span>
            <span class="bpc-dot">&middot;</span>
            <span><?= $post['reading_time'] ?> mnt</span>
            <span class="bpc-dot">&middot;</span>
            <span><?= number_format($post['views']) ?> &#128065;</span>
          </div>
        </div>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- UPCOMING -->
<?php if ($upcomingMovies): ?>
<section class="section" style="padding-top:0">
  <div class="sec-hdr">
    <h2 class="section-title">SEGERA HADIR</h2>
    <span class="sec-count"><?= count($upcomingMovies) ?> Film</span>
  </div>
  <div class="upcoming-strip" id="upcoming-strip">
    <?php foreach ($upcomingMovies as $m): ?>
    <a class="upcoming-card" href="pages/detail.php?id=<?= $m['id'] ?>">
      <div class="upcoming-poster">
        <img src="<?= htmlspecialchars($m['poster']) ?>"
             alt="<?= htmlspecialchars($m['title']) ?>"
             loading="lazy"
             onerror="this.src='https://via.placeholder.com/80x120/17171E/F2EFE8?text=N/A'">
      </div>
      <div class="upcoming-info">
        <div class="upcoming-title"><?= htmlspecialchars($m['title']) ?></div>
        <div class="upcoming-date">📅 <?= htmlspecialchars($m['release_date'] ?? (string)$m['year']) ?></div>
        <div class="upcoming-genres"><?= htmlspecialchars(implode(' · ', $m['genres'])) ?></div>
      </div>
    </a>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<!-- PROMO BANNER -->
<section class="promo-banner-section">
  <div class="promo-banner">
    <div class="promo-banner-content">
      <div class="promo-banner-tag">Promo Spesial</div>
      <h3 class="promo-banner-title">Diskon 10% untuk Setiap Pembelian 3 Tiket</h3>
      <p class="promo-banner-desc">Berlaku setiap Selasa & Rabu. </p>
      <a href="#now-showing" class="promo-banner-btn">Pesan Sekarang &rarr;</a>
    </div>
    <div class="promo-banner-visual">🎬</div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>

<script>
/* ---- Filter genre ---- */
const cards = document.querySelectorAll('.movie-card[data-genres]');

document.getElementById('filter-bar').addEventListener('click', e => {
  const btn = e.target.closest('.filter-tab');
  if (!btn) return;
  document.querySelectorAll('.filter-tab').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');

  const genre = btn.dataset.genre;
  let visible = 0;
  cards.forEach(card => {
    const genres = card.dataset.genres.split(',');
    const show   = genre === 'all' || genres.includes(genre);
    card.style.display = show ? '' : 'none';
    if (show) visible++;
  });

  const grid = document.getElementById('movies-grid');
  const existing = grid.querySelector('.empty-state');
  if (existing) existing.remove();
  if (!visible) {
    grid.insertAdjacentHTML('beforeend',
      '<div class="empty-state"><div class="empty-state-icon">🎬</div>Tidak ada film untuk genre ini.</div>');
  }
});

/* ---- Smooth scroll for hero CTA ---- */
document.querySelector('a[href="#now-showing"]')?.addEventListener('click', e => {
  e.preventDefault();
  document.getElementById('now-showing')?.scrollIntoView({ behavior: 'smooth' });
});
</script>
