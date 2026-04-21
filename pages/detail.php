<?php
// ============================================================
//  CineXtix — Detail Film & Pilih Jadwal
// ============================================================
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
startSession();

$id    = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$movie = $id ? getMovie($id) : null;

if (!$movie) {
    http_response_code(404);
    $pageTitle = 'Film Tidak Ditemukan — CineXtix';
    $rootPath  = '../';
    include __DIR__ . '/../includes/header.php';
    echo '<div style="padding:4rem;text-align:center;color:var(--text3)">
            Film tidak ditemukan. <a href="../index.php" style="color:var(--red)">Kembali</a>
          </div>';
    include __DIR__ . '/../includes/footer.php';
    exit;
}

$cinemas   = getCinemas();
$timeSlots = TIME_SLOTS;

$pageTitle = $movie['title'] . ' — CineXtix';
$extraCss  = 'detail';
$rootPath  = '../';
include __DIR__ . '/../includes/header.php';
?>

<!-- PAGE HEADER -->
<div class="page-hdr">
  <a class="back-btn" href="../index.php">&#8592;</a>
  <span class="page-hdr-title"><?= htmlspecialchars($movie['title']) ?></span>
</div>

<!-- DETAIL HERO -->
<div class="detail-backdrop">
  <img class="detail-backdrop-img"
       src="<?= htmlspecialchars($movie['backdrop']) ?>"
       alt="<?= htmlspecialchars($movie['title']) ?>">
  <div class="detail-backdrop-overlay"></div>
  <div class="detail-content">
    <div class="detail-poster">
      <img src="<?= htmlspecialchars($movie['poster']) ?>"
           alt="<?= htmlspecialchars($movie['title']) ?>"
           onerror="this.src='https://via.placeholder.com/300x450/17171E/F2EFE8?text=No+Poster'">
    </div>
    <div class="detail-meta">
      <div class="detail-genres-row">
        <?php foreach ($movie['genres'] as $g): ?>
        <span class="gpill"><?= htmlspecialchars($g) ?></span>
        <?php endforeach; ?>
      </div>
      <h1 class="detail-title"><?= htmlspecialchars($movie['title']) ?></h1>
      <p class="detail-tagline">"<?= htmlspecialchars($movie['tagline']) ?>"</p>
      <div class="detail-stats">
        <div class="dstat">
          <div class="dstat-val">★ <?= $movie['rating'] ?></div>
          <div class="dstat-lbl">Rating</div>
        </div>
        <div class="dstat">
          <div class="dstat-val"><?= $movie['duration'] ?></div>
          <div class="dstat-lbl">Menit</div>
        </div>
        <div class="dstat">
          <div class="dstat-val"><?= htmlspecialchars($movie['age']) ?></div>
          <div class="dstat-lbl">Usia</div>
        </div>
        <div class="dstat">
          <div class="dstat-val"><?= $movie['year'] ?></div>
          <div class="dstat-lbl">Tahun</div>
        </div>
      </div>
      <div class="detail-crew">
        <span class="crew-chip"><strong>Sutradara</strong><?= htmlspecialchars($movie['director']) ?></span>
        <?php foreach ($movie['cast_members'] as $actor): ?>
        <span class="crew-chip"><?= htmlspecialchars($actor) ?></span>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</div>

<!-- SYNOPSIS -->
<div class="synopsis-block">
  <div class="block-label">Sinopsis</div>
  <p class="synopsis-text"><?= htmlspecialchars($movie['synopsis']) ?></p>
</div>

<!-- SCHEDULE -->
<div class="schedule-block">
  <div class="block-label">Jadwal Tayang</div>

  <?php if ($movie['status'] === 'upcoming'): ?>
  <div style="padding:1.5rem;color:var(--text3);text-align:center;background:var(--surface2);border-radius:12px;">
    🗓 Film ini akan tayang pada <strong><?= htmlspecialchars($movie['release_date'] ?? 'segera') ?></strong>.
    Pemesanan belum dibuka.
  </div>
  <?php else: ?>

  <?php foreach ($cinemas as $cinema): ?>
  <div class="cinema-card">
    <div class="cinema-name"><?= htmlspecialchars($cinema['name']) ?></div>
    <div class="cinema-city"><?= htmlspecialchars($cinema['city']) ?> &mdash; <?= htmlspecialchars($cinema['address']) ?></div>
    <div class="time-grid">
      <?php foreach ($cinema['formats'] as $fmt):
        $fmtClass = ['2D'=>'fmt-2d','3D'=>'fmt-3d','IMAX'=>'fmt-imax','4DX'=>'fmt-4dx'][$fmt] ?? 'fmt-2d';
        $slots    = $timeSlots[$fmt] ?? [];
        foreach ($slots as $slot): ?>
      <button class="time-btn"
              onclick="selectTime(this,'<?= $cinema['id'] ?>','<?= htmlspecialchars($cinema['name']) ?>','<?= $slot ?>','<?= $fmt ?>')">
        <?= $slot ?><span class="fmt-badge <?= $fmtClass ?>"><?= $fmt ?></span>
      </button>
      <?php endforeach; endforeach; ?>
    </div>
  </div>
  <?php endforeach; ?>
  <?php endif; ?>
</div>

<!-- STICKY PROCEED BAR -->
<?php if ($movie['status'] === 'now'): ?>
<div class="proceed-bar">
  <div class="proceed-info">
    <div class="proceed-movie-name" id="proc-title">Pilih jadwal tayang</div>
    <div class="proceed-detail-txt" id="proc-detail">Belum ada jadwal dipilih</div>
  </div>
  <button class="proceed-btn" id="btn-proceed" disabled onclick="goToSeat()">
    Pilih Kursi &rarr;
  </button>
</div>
<?php endif; ?>

<?php include __DIR__ . '/../includes/footer.php'; ?>

<script>
const STATE = {
  movieId: <?= $movie['id'] ?>,
  cinema: null, cinemaName: null, time: null, format: null
};

function selectTime(btn, cinemaId, cinemaName, time, format) {
  document.querySelectorAll('.time-btn').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
  STATE.cinema     = cinemaId;
  STATE.cinemaName = cinemaName;
  STATE.time       = time;
  STATE.format     = format;
  document.getElementById('btn-proceed').disabled = false;
  document.getElementById('proc-title').textContent  = <?= json_encode($movie['title']) ?>;
  document.getElementById('proc-detail').innerHTML =
    `${cinemaName} &bull; ${time} &bull; <strong>${format}</strong>`;
}

function goToSeat() {
  if (!STATE.cinema) return;
  // Kirim via POST form tersembunyi — lebih aman dari sessionStorage
  const f = document.createElement('form');
  f.method = 'POST';
  f.action = 'seat.php';
  const fields = {
    movie_id:    STATE.movieId,
    cinema_id:   STATE.cinema,
    cinema_name: STATE.cinemaName,
    show_time:   STATE.time,
    show_format: STATE.format,
  };
  for (const [k,v] of Object.entries(fields)) {
    const inp = document.createElement('input');
    inp.type  = 'hidden';
    inp.name  = k;
    inp.value = v;
    f.appendChild(inp);
  }
  document.body.appendChild(f);
  f.submit();
}
</script>
