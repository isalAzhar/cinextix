<?php
// ============================================================
//  CineXtix — Helper Functions
// ============================================================
/**
 * Start session dengan konfigurasi aman
 * Wajib dipanggil di setiap halaman yang butuh session
 */
function startSession(): void {
    if (session_status() === PHP_SESSION_NONE) {
        // Konfigurasi session yang lebih aman
        ini_set('session.cookie_httponly', 1);
        ini_set('session.use_only_cookies', 1);
        
        // Untuk development di localhost, bisa non-aktifkan secure dulu
        // if ($_SERVER['HTTPS'] ?? false) {
        //     ini_set('session.cookie_secure', 1);
        // }
        
        session_start();
    }
}
require_once __DIR__ . '/config.php';

// ---- Format rupiah ----
function formatRupiah(int $amount): string {
    return 'Rp ' . number_format($amount, 0, ',', '.');
}

// ---- Generate kode tiket unik ----
function generateTicketCode(): string {
    do {
        $code = 'CX' . strtoupper(bin2hex(random_bytes(4)));
        $stmt = getDB()->prepare('SELECT id FROM bookings WHERE ticket_code = ?');
        $stmt->execute([$code]);
    } while ($stmt->fetch());
    return $code;
}

// ---- Ambil semua film by status ----
function getMovies(string $status = 'now'): array {
    $stmt = getDB()->prepare(
        'SELECT * FROM movies WHERE status = ? ORDER BY badge DESC, rating DESC'
    );
    $stmt->execute([$status]);
    return array_map('decodeMovieJson', $stmt->fetchAll());
}

// ---- Ambil satu film by ID ----
function getMovie(int $id): ?array {
    $stmt = getDB()->prepare('SELECT * FROM movies WHERE id = ?');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    return $row ? decodeMovieJson($row) : null;
}

// ---- Ambil semua bioskop ----
function getCinemas(): array {
    $stmt = getDB()->query('SELECT * FROM cinemas ORDER BY city');
    return array_map(function($c) {
        $c['formats'] = json_decode($c['formats'], true);
        return $c;
    }, $stmt->fetchAll());
}

// ---- Ambil satu bioskop ----
function getCinema(string $id): ?array {
    $stmt = getDB()->prepare('SELECT * FROM cinemas WHERE id = ?');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    if (!$row) return null;
    $row['formats'] = json_decode($row['formats'], true);
    return $row;
}

// ---- Kursi yang sudah terisi ----
function getTakenSeats(int $movieId, string $cinemaId, string $date, string $time, string $format): array {
    $stmt = getDB()->prepare(
        'SELECT seat_code FROM taken_seats
         WHERE movie_id=? AND cinema_id=? AND show_date=? AND show_time=? AND show_format=?'
    );
    $stmt->execute([$movieId, $cinemaId, $date, $time, $format]);
    return array_column($stmt->fetchAll(), 'seat_code');
}

// ---- Simpan booking ke database ----
function saveBooking(array $data): string {
    $db   = getDB();
    $code = generateTicketCode();

    $db->beginTransaction();
    try {
        $stmt = $db->prepare(
            'INSERT INTO bookings
             (ticket_code, movie_id, cinema_id, show_time, show_format,
              seats, customer_name, customer_email, customer_phone,
              payment_method, base_price, format_surcharge, premium_surcharge, total_price, status)
             VALUES (?,?,?,?,?, ?,?,?,?,?, ?,?,?,?,?)'
        );
        $stmt->execute([
            $code,
            $data['movie_id'],
            $data['cinema_id'],
            $data['show_time'],
            $data['show_format'],
            json_encode($data['seats']),
            $data['customer_name'],
            $data['customer_email'],
            $data['customer_phone'] ?? '',
            $data['payment_method'],
            $data['base_price'],
            $data['format_surcharge'],
            $data['premium_surcharge'],
            $data['total_price'],
            'paid',
        ]);
        $bookingId = $db->lastInsertId();

        $seatStmt = $db->prepare(
            'INSERT IGNORE INTO taken_seats
             (cinema_id, movie_id, show_date, show_time, show_format, seat_code, booking_id)
             VALUES (?,?,?,?,?,?,?)'
        );
        $showDate = $data['show_date'] ?? date('Y-m-d');
        foreach ($data['seats'] as $seat) {
            $seatStmt->execute([
                $data['cinema_id'],
                $data['movie_id'],
                $showDate,
                $data['show_time'],
                $data['show_format'],
                $seat,
                $bookingId,
            ]);
        }

        $db->commit();
        return $code;

    } catch (Exception $e) {
        $db->rollBack();
        throw $e;
    }
}

/**
 * Ambil booking by kode tiket
 */
function getBookingByCode(string $code): ?array {
    try {
        $stmt = getDB()->prepare(
            'SELECT b.*, m.title as movie_title, m.poster, m.genres,
                    c.name as cinema_name, c.city as cinema_city
             FROM bookings b
             JOIN movies  m ON m.id = b.movie_id
             JOIN cinemas c ON c.id = b.cinema_id
             WHERE b.ticket_code = ?'
        );
        $stmt->execute([$code]);
        $row = $stmt->fetch();
        
        if (!$row) {
            return null;
        }
        
        // Decode JSON seats
        if (is_string($row['seats'])) {
            $row['seats'] = json_decode($row['seats'], true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                $row['seats'] = [];
            }
        }
        
        // Decode JSON genres
        if (isset($row['genres']) && is_string($row['genres'])) {
            $row['genres'] = json_decode($row['genres'], true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                $row['genres'] = [];
            }
        }
        
        return $row;
        
    } catch (Exception $e) {
        error_log('[CineXtix] getBookingByCode Error: ' . $e->getMessage());
        return null;
    }
}

// ---- Hitung total harga ----
function calcTotal(int $moviePrice, string $format, array $seats): array {
    $formatPrices = FORMAT_PRICE;
    $fmtSurcharge = ($formatPrices[$format] ?? 0) * count($seats);
    $premSurcharge = 0;
    foreach ($seats as $seat) {
        if (in_array($seat[0], PREMIUM_ROWS)) {
            $premSurcharge += PREMIUM_SURCHARGE;
        }
    }
    $base  = $moviePrice * count($seats);
    $total = $base + $fmtSurcharge + $premSurcharge;
    return compact('base', 'fmtSurcharge', 'premSurcharge', 'total');
}

// ---- Validasi input ----
function sanitize(string $val): string {
    return htmlspecialchars(trim($val), ENT_QUOTES, 'UTF-8');
}

// ---- Decode JSON fields dari movie row ----
function decodeMovieJson(array $row): array {
    $row['genres']       = json_decode($row['genres'] ?? '[]', true) ?: [];
    $row['cast_members'] = json_decode($row['cast_members'] ?? '[]', true) ?: [];
    return $row;
}
/**
 * Ambil data booking berdasarkan ticket_code
 */



// ============================================================
//  BLOG FUNCTIONS
// ============================================================

// ---- Ambil semua artikel blog ----
function getBlogPosts(int $limit = 10, string $category = ''): array {
    if ($category && $category !== 'semua') {
        $stmt = getDB()->prepare(
            'SELECT bp.*, m.title as movie_title
             FROM blog_posts bp
             LEFT JOIN movies m ON m.id = bp.movie_id
             WHERE bp.category = ?
             ORDER BY bp.created_at DESC LIMIT ?'
        );
        $stmt->execute([$category, $limit]);
    } else {
        $stmt = getDB()->prepare(
            'SELECT bp.*, m.title as movie_title
             FROM blog_posts bp
             LEFT JOIN movies m ON m.id = bp.movie_id
             ORDER BY bp.created_at DESC LIMIT ?'
        );
        $stmt->execute([$limit]);
    }
    return $stmt->fetchAll();
}

// ---- Ambil artikel terbaru untuk preview di home (jumlah terbatas) ----
function getBlogPreview(int $limit = 3): array {
    $stmt = getDB()->prepare(
        'SELECT bp.*, m.title as movie_title
         FROM blog_posts bp
         LEFT JOIN movies m ON m.id = bp.movie_id
         ORDER BY bp.views DESC, bp.created_at DESC LIMIT ?'
    );
    $stmt->execute([$limit]);
    return $stmt->fetchAll();
}

// ---- Ambil satu artikel by slug ----
function getBlogPost(string $slug): ?array {
    $stmt = getDB()->prepare(
        'SELECT bp.*, m.title as movie_title, m.poster as movie_poster
         FROM blog_posts bp
         LEFT JOIN movies m ON m.id = bp.movie_id
         WHERE bp.slug = ?'
    );
    $stmt->execute([$slug]);
    $row = $stmt->fetch();
    return $row ?: null;
}

// ---- Update view count artikel ----
function incrementBlogViews(int $postId): void {
    getDB()->prepare('UPDATE blog_posts SET views = views + 1 WHERE id = ?')
           ->execute([$postId]);
}

// ---- Format tanggal ke bahasa Indonesia ----
function formatTanggal(string $dateStr): string {
    $bulan = ['','Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
    $ts    = strtotime($dateStr);
    return date('d', $ts) . ' ' . $bulan[(int)date('m', $ts)] . ' ' . date('Y', $ts);
}

// ---- Label kategori blog ----
function blogCategoryLabel(string $cat): string {
    return match($cat) {
        'review'       => 'Review',
        'tips'         => 'Tips & Trik',
        'berita'       => 'Berita',
        'rekomendasi'  => 'Rekomendasi',
        default        => ucfirst($cat),
    };
}
