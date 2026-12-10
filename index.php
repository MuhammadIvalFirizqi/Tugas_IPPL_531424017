<?php
session_start();

/**
 * CatatTugas - Aplikasi pencatat tugas kuliah sederhana.
 * Data disimpan di $_SESSION (tanpa database).
 */

// Versi struktur data contoh. Naikkan bila isi data contoh berubah.
const VERSI_DATA_CONTOH = 2;

$dataContoh = [
    [
        'nama' => 'Membuat laporan praktikum',
        'matkul' => 'Pemrograman Web',
        'deadline' => '2026-12-15',
        'detail' => 'Laporan praktikum pertemuan 5-8, dikumpulkan dalam bentuk PDF beserta link repositori.',
    ],
    [
        'nama' => 'Menyusun makalah kelompok',
        'matkul' => 'Basis Data',
        'deadline' => '2026-12-18',
        'detail' => 'Topik: normalisasi database. Dibagi 3 bab, revisi dilakukan sebelum presentasi.',
    ],
    [
        'nama' => 'Belajar untuk kuis',
        'matkul' => 'Algoritma & Struktur Data',
        'deadline' => '2026-12-22',
        'detail' => 'Materi sorting dan searching. Latihan soal dari modul bab 6-7.',
    ],
];

// Isi data contoh saat aplikasi pertama kali dibuka.
if (!isset($_SESSION['tugas'])) {
    $_SESSION['tugas'] = $dataContoh;
    $_SESSION['versi_data_contoh'] = VERSI_DATA_CONTOH;
}

// Lengkapi detail pada data contoh lama yang tersimpan dari sesi versi sebelumnya,
// tanpa menghapus tugas yang sudah ditambahkan pengguna.
if (($_SESSION['versi_data_contoh'] ?? 1) < VERSI_DATA_CONTOH) {
    foreach ($_SESSION['tugas'] as &$tugas) {
        if (($tugas['detail'] ?? '') !== '') {
            continue;
        }
        foreach ($dataContoh as $contoh) {
            if ($contoh['nama'] === $tugas['nama'] && $contoh['matkul'] === $tugas['matkul']) {
                $tugas['detail'] = $contoh['detail'];
                break;
            }
        }
    }
    unset($tugas);
    $_SESSION['versi_data_contoh'] = VERSI_DATA_CONTOH;
}

// Proses form tambah tugas.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama     = trim($_POST['nama'] ?? '');
    $matkul   = trim($_POST['matkul'] ?? '');
    $deadline = $_POST['deadline'] ?? '';
    $detail   = trim($_POST['detail'] ?? '');

    if ($nama !== '' && $matkul !== '' && $deadline !== '') {
        $_SESSION['tugas'][] = [
            'nama'     => $nama,
            'matkul'   => $matkul,
            'deadline' => $deadline,
            'detail'   => $detail,
        ];
    }

    // Redirect agar refresh halaman tidak mengirim ulang data form.
    header('Location: index.php');
    exit;
}

// Urutkan daftar tugas dari tenggat waktu terdekat.
$daftarTugas = $_SESSION['tugas'];
usort($daftarTugas, function ($a, $b) {
    return strcmp($a['deadline'], $b['deadline']);
});

$bulanSingkat = [
    1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun',
    7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
];

function formatTanggal(string $tanggal, array $bulan): string
{
    $waktu = strtotime($tanggal);
    if ($waktu === false) {
        return $tanggal;
    }
    return date('j', $waktu) . ' ' . $bulan[(int) date('n', $waktu)] . ' ' . date('Y', $waktu);
}

// Hitung status tenggat waktu untuk tampilan.
function statusDeadline(string $deadline): array
{
    $hariIni = new DateTime('today');
    $tenggat = new DateTime($deadline);
    $selisih = (int) $hariIni->diff($tenggat)->format('%r%a');

    if ($selisih < 0) {
        return ['class' => 'chip-overdue', 'teks' => 'Terlambat ' . abs($selisih) . ' hari'];
    }
    if ($selisih === 0) {
        return ['class' => 'chip-soon', 'teks' => 'Hari ini'];
    }
    if ($selisih === 1) {
        return ['class' => 'chip-soon', 'teks' => 'Besok'];
    }
    if ($selisih <= 3) {
        return ['class' => 'chip-soon', 'teks' => $selisih . ' hari lagi'];
    }
    return ['class' => 'chip-normal', 'teks' => $selisih . ' hari lagi'];
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CatatTugas - Catatan Tugas Kuliah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --brand: #4f46e5;
            --brand-soft: #eef2ff;
            --ink: #1e1b4b;
        }

        body {
            min-height: 100vh;
            background:
                radial-gradient(circle at 12% 8%, rgba(129, 140, 248, .22), transparent 42%),
                radial-gradient(circle at 88% 92%, rgba(196, 181, 253, .28), transparent 45%),
                #f6f7fc;
            color: #374151;
        }

        .navbar-app {
            background: linear-gradient(120deg, #4338ca, #6366f1 55%, #8b5cf6);
            box-shadow: 0 10px 30px rgba(79, 70, 229, .25);
        }

        .brand-badge {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            background: rgba(255, 255, 255, .18);
            border: 1px solid rgba(255, 255, 255, .25);
        }

        .page-title {
            color: var(--ink);
            letter-spacing: -.02em;
        }

        .btn-brand {
            background: linear-gradient(120deg, #4f46e5, #7c3aed);
            border: 0;
            color: #fff;
            border-radius: .75rem;
            font-weight: 600;
            box-shadow: 0 8px 20px rgba(79, 70, 229, .3);
        }

        .btn-brand:hover,
        .btn-brand:focus {
            background: linear-gradient(120deg, #4338ca, #6d28d9);
            color: #fff;
        }

        .task-card {
            border: 1px solid rgba(99, 102, 241, .12);
            border-radius: 1rem;
            transition: transform .15s ease, box-shadow .15s ease, border-color .15s ease;
        }

        .task-card:hover {
            transform: translateY(-2px);
            border-color: rgba(99, 102, 241, .35);
            box-shadow: 0 .75rem 1.5rem rgba(79, 70, 229, .12) !important;
        }

        .task-index {
            width: 46px;
            height: 46px;
            flex: 0 0 46px;
            border-radius: 14px;
            display: grid;
            place-items: center;
            font-weight: 700;
            color: var(--brand);
            background: var(--brand-soft);
            border: 1px solid rgba(99, 102, 241, .18);
        }

        .task-title {
            color: var(--ink);
            font-weight: 600;
            line-height: 1.35;
            word-break: break-word;
        }

        .task-detail {
            color: #6b7280;
            font-size: .85rem;
            line-height: 1.55;
            margin: .55rem 0 0;
            word-break: break-word;
        }

        .course-pill {
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            padding: .2rem .65rem;
            border-radius: 999px;
            font-size: .78rem;
            font-weight: 500;
            color: #4b5563;
            background: #f3f4f6;
            border: 1px solid #e5e7eb;
        }

        .deadline-chip {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            padding: .35rem .75rem;
            border-radius: 999px;
            font-size: .82rem;
            font-weight: 600;
            white-space: nowrap;
        }

        .chip-normal  { background: var(--brand-soft); color: #4338ca; }
        .chip-soon    { background: #fef3c7; color: #b45309; }
        .chip-overdue { background: #fee2e2; color: #b91c1c; }

        .deadline-note {
            font-size: .75rem;
            margin-top: .35rem;
        }

        .empty-state {
            border: 1px dashed rgba(99, 102, 241, .35);
            border-radius: 1rem;
            background: rgba(255, 255, 255, .7);
        }

        .modal-content {
            border: 0;
            border-radius: 1rem;
            box-shadow: 0 25px 60px rgba(30, 27, 75, .25);
        }

        .form-control {
            border-radius: .65rem;
        }

        .form-control:focus {
            border-color: #a5b4fc;
            box-shadow: 0 0 0 .25rem rgba(99, 102, 241, .15);
        }

        .page-footer {
            color: #9ca3af;
            font-size: .8rem;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-dark navbar-app py-3 mb-4">
    <div class="container">
        <span class="navbar-brand d-flex align-items-center gap-2 mb-0">
            <span class="brand-badge"><i class="bi bi-journal-check fs-5"></i></span>
            <span>
                <span class="fw-bold d-block lh-1">CatatTugas</span>
                <small class="fw-normal opacity-75" style="font-size: .72rem;">Catatan tugas kuliah</small>
            </span>
        </span>
        <span class="navbar-text text-white-50 d-none d-md-inline small">Semua tugas, satu tempat.</span>
    </div>
</nav>

<div class="container pb-5">

    <!-- Judul & tombol tambah -->
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
            <h3 class="page-title fw-bold mb-1">Daftar Tugas Kuliah</h3>
            <p class="text-muted mb-0 small">
                <i class="bi bi-list-check me-1"></i><?= count($daftarTugas) ?> tugas tercatat, diurutkan dari tenggat terdekat.
            </p>
        </div>
        <button type="button" class="btn btn-brand px-3 py-2" data-bs-toggle="modal" data-bs-target="#modalTambahTugas">
            <i class="bi bi-plus-lg me-1"></i>Tambah Tugas Baru
        </button>
    </div>

    <!-- Daftar tugas -->
    <?php if (count($daftarTugas) === 0): ?>
        <div class="empty-state text-center py-5 px-3">
            <i class="bi bi-inbox fs-1 text-secondary opacity-50"></i>
            <p class="text-muted mt-3 mb-0">Belum ada tugas. Silakan tambahkan tugas baru.</p>
        </div>
    <?php else: ?>
        <div class="d-flex flex-column gap-3">
            <?php foreach ($daftarTugas as $index => $tugas): ?>
                <?php $status = statusDeadline($tugas['deadline']); ?>
                <div class="card task-card shadow-sm">
                    <div class="card-body d-flex flex-wrap align-items-center gap-3 py-3">
                        <div class="task-index"><?= $index + 1 ?></div>

                        <div class="flex-grow-1" style="min-width: 190px;">
                            <h6 class="task-title mb-2">
                                <?= htmlspecialchars($tugas['nama'], ENT_QUOTES, 'UTF-8') ?>
                            </h6>
                            <span class="course-pill">
                                <i class="bi bi-journal-bookmark"></i>
                                <?= htmlspecialchars($tugas['matkul'], ENT_QUOTES, 'UTF-8') ?>
                            </span>
                            <?php if (($tugas['detail'] ?? '') !== ''): ?>
                                <p class="task-detail mb-0">
                                    <?= nl2br(htmlspecialchars($tugas['detail'], ENT_QUOTES, 'UTF-8')) ?>
                                </p>
                            <?php endif; ?>
                        </div>

                        <div class="ms-sm-auto text-start text-sm-end">
                            <span class="deadline-chip <?= $status['class'] ?>">
                                <i class="bi bi-calendar-event"></i>
                                <?= htmlspecialchars(formatTanggal($tugas['deadline'], $bulanSingkat), ENT_QUOTES, 'UTF-8') ?>
                            </span>
                            <div class="deadline-note text-muted"><?= htmlspecialchars($status['teks'], ENT_QUOTES, 'UTF-8') ?></div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <p class="page-footer text-center mt-4 mb-0">
        Data tersimpan selama sesi browser aktif.
    </p>
</div>

<!-- Popup form tambah tugas -->
<div class="modal fade" id="modalTambahTugas" tabindex="-1" aria-labelledby="judulModalTambahTugas" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="post" action="index.php">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold" id="judulModalTambahTugas">
                        <i class="bi bi-plus-circle me-2 text-primary"></i>Tambah Tugas Baru
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body pt-3">
                    <div class="mb-3">
                        <label for="nama" class="form-label fw-semibold small">Nama Tugas</label>
                        <input type="text" class="form-control" id="nama" name="nama"
                               placeholder="Contoh: Membuat laporan praktikum" required>
                    </div>
                    <div class="mb-3">
                        <label for="matkul" class="form-label fw-semibold small">Mata Kuliah</label>
                        <input type="text" class="form-control" id="matkul" name="matkul"
                               placeholder="Contoh: Pemrograman Web" required>
                    </div>
                    <div class="mb-3">
                        <label for="detail" class="form-label fw-semibold small">Detail Tugas <span class="text-muted fw-normal">(opsional)</span></label>
                        <textarea class="form-control" id="detail" name="detail" rows="3"
                                  placeholder="Contoh: Laporan pertemuan 5-8, dikumpulkan dalam bentuk PDF."></textarea>
                    </div>
                    <div class="mb-1">
                        <label for="deadline" class="form-label fw-semibold small">Tenggat Waktu</label>
                        <input type="date" class="form-control" id="deadline" name="deadline" required>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-1">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-brand px-3">
                        <i class="bi bi-check2 me-1"></i>Simpan Tugas
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
