<?php
// ======================================================
// DATA DARI CONTROLLER
// ======================================================

$message =
    $data["message"]
    ?? null;

$mahasiswa =
    $data["mahasiswa"]
    ?? [];


// ======================================================
// DATA TAMBAHAN UNTUK TAMPILAN (hanya presentasi)
// ======================================================
// Angkatan tidak disimpan di database, jadi dibaca dari NIM:
// NIM = kd_prodi + angkatan(4 digit) + nomor urut.
// ======================================================

$angkatanDari = function (array $row): string {
    return substr(
        $row["nim"],
        strlen($row["kd_prodi"]),
        4
    );
};

$daftarProdi = [];
$daftarAngkatan = [];

foreach ($mahasiswa as $row) {
    $daftarProdi[$row["kd_prodi"]] =
        $row["nama_prodi"];

    $daftarAngkatan[
        $angkatanDari($row)
    ] = true;
}

asort($daftarProdi);
krsort($daftarAngkatan);

$angkatanTerbaru =
    $daftarAngkatan
        ? (string) array_key_first(
            $daftarAngkatan
        )
        : "-";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Mahasiswa &middot; Portal Mahasiswa</title>
    <?php require __DIR__ . "/../partials/head.php"; ?>
</head>
<body>

<?php require __DIR__ . "/../partials/navbar.php"; ?>

<main class="container">

    <div class="page-head reveal">
        <div>
            <p class="eyebrow">Manajemen Data</p>
            <h1>Data Mahasiswa</h1>
            <p class="sub">
                Kelola data seluruh mahasiswa aktif beserta program studinya.
            </p>
        </div>

        <a
            class="btn btn-primary"
            href="index.php?action=mahasiswa-create"
        >
            <svg><use href="#i-plus"/></svg>
            Tambah Mahasiswa
        </a>
    </div>

    <?php if ($message): ?>
        <div
            data-toast="<?= htmlspecialchars($message) ?>"
            hidden
        ></div>
        <noscript>
            <div class="alert" style="background:var(--success-soft);color:var(--success)">
                <strong><?= htmlspecialchars($message) ?></strong>
            </div>
        </noscript>
    <?php endif; ?>

    <section class="stats reveal">
        <div class="stat">
            <div class="stat-label">Total Mahasiswa</div>
            <div class="stat-value"><?= count($mahasiswa) ?></div>
            <div class="stat-note">terdaftar di sistem</div>
        </div>
        <div class="stat">
            <div class="stat-label">Program Studi</div>
            <div class="stat-value"><?= count($daftarProdi) ?></div>
            <div class="stat-note">memiliki mahasiswa</div>
        </div>
        <div class="stat">
            <div class="stat-label">Angkatan Terbaru</div>
            <div class="stat-value"><?= htmlspecialchars($angkatanTerbaru) ?></div>
            <div class="stat-note"><?= count($daftarAngkatan) ?> angkatan tercatat</div>
        </div>
    </section>

    <?php if (count($mahasiswa) > 0): ?>

    <section class="card reveal" id="student-table">

        <div class="toolbar">
            <div class="search">
                <svg><use href="#i-search"/></svg>
                <input
                    type="text"
                    id="filter-search"
                    placeholder="Cari nama, NIM, atau email..."
                    autocomplete="off"
                    aria-label="Cari mahasiswa"
                >
            </div>

            <select id="filter-prodi" aria-label="Filter program studi">
                <option value="">Semua program studi</option>
                <?php foreach ($daftarProdi as $kd => $nama): ?>
                    <option value="<?= htmlspecialchars($kd) ?>">
                        <?= htmlspecialchars($nama) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <select id="filter-angkatan" aria-label="Filter angkatan">
                <option value="">Semua angkatan</option>
                <?php foreach (array_keys($daftarAngkatan) as $th): ?>
                    <option value="<?= htmlspecialchars((string) $th) ?>">
                        Angkatan <?= htmlspecialchars((string) $th) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="table-wrap">
            <table class="data">
                <thead>
                    <tr>
                        <th class="col-no">No</th>
                        <th class="sortable" data-sort="nim">NIM</th>
                        <th class="sortable" data-sort="nama">Mahasiswa</th>
                        <th class="sortable" data-sort="prodi">Program Studi</th>
                        <th class="sortable" data-sort="angkatan">Angkatan</th>
                        <th style="text-align:right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php $no = 1; ?>
                <?php foreach ($mahasiswa as $row): ?>
                    <?php $angkatan = $angkatanDari($row); ?>
                    <tr
                        data-nim="<?= htmlspecialchars($row["nim"]) ?>"
                        data-nama="<?= htmlspecialchars($row["nama"]) ?>"
                        data-email="<?= htmlspecialchars($row["email"]) ?>"
                        data-prodi="<?= htmlspecialchars($row["nama_prodi"]) ?>"
                        data-kd="<?= htmlspecialchars($row["kd_prodi"]) ?>"
                        data-angkatan="<?= htmlspecialchars($angkatan) ?>"
                    >
                        <td class="col-no"><?= $no ?></td>
                        <td>
                            <span class="nim"><?= htmlspecialchars($row["nim"]) ?></span>
                        </td>
                        <td>
                            <div class="person">
                                <span class="avatar" data-avatar="<?= htmlspecialchars($row["nama"]) ?>" data-kd="<?= htmlspecialchars($row["kd_prodi"]) ?>"></span>
                                <div>
                                    <div class="person-name"><?= htmlspecialchars($row["nama"]) ?></div>
                                    <div class="person-mail"><?= htmlspecialchars($row["email"]) ?></div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge"><?= htmlspecialchars($row["nama_prodi"]) ?></span>
                        </td>
                        <td>
                            <span class="badge year"><?= htmlspecialchars($angkatan) ?></span>
                        </td>
                        <td>
                            <div class="actions">
                                <a
                                    class="action"
                                    href="index.php?action=mahasiswa-edit&id=<?= $row["id"] ?>"
                                >
                                    <svg><use href="#i-edit"/></svg>
                                    Edit
                                </a>
                                <a
                                    class="action del"
                                    href="index.php?action=mahasiswa-delete&id=<?= $row["id"] ?>"
                                >
                                    <svg><use href="#i-trash"/></svg>
                                    Hapus
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php $no++; ?>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="empty" id="no-result" hidden>
            <svg><use href="#i-search"/></svg>
            <h3>Tidak ada hasil</h3>
            <p>Coba ubah kata kunci atau filter pencarian.</p>
            <button type="button" class="btn btn-ghost" id="reset-filter">Reset filter</button>
        </div>

        <div class="table-foot">
            <span id="result-info">Menampilkan <?= count($mahasiswa) ?> data</span>
            <div class="pager" id="pager"></div>
        </div>
    </section>

    <?php else: ?>

    <section class="card empty reveal">
        <svg><use href="#i-users"/></svg>
        <h3>Belum ada data mahasiswa</h3>
        <p>Mulai dengan menambahkan mahasiswa pertama.</p>
        <a class="btn btn-primary" href="index.php?action=mahasiswa-create">
            <svg><use href="#i-plus"/></svg>
            Tambah Mahasiswa
        </a>
    </section>

    <?php endif; ?>

</main>

<?php require __DIR__ . "/../partials/footer.php"; ?>

</body>
</html>
