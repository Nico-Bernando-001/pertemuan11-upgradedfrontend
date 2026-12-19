<?php
$mahasiswa =
    $data["mahasiswa"]
    ?? null;

if (!$mahasiswa) {
    die(
        "Data mahasiswa tidak tersedia."
    );
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hapus Mahasiswa &middot; Portal Mahasiswa</title>
    <?php require __DIR__ . "/../partials/head.php"; ?>
</head>
<body>

<?php require __DIR__ . "/../partials/navbar.php"; ?>

<main class="container narrow">

    <a class="breadcrumb" href="index.php?action=mahasiswa">
        <svg><use href="#i-back"/></svg>
        Kembali ke daftar
    </a>

    <section class="card danger-card reveal">

        <div class="danger-head">
            <span class="ico"><svg><use href="#i-trash"/></svg></span>
            <div>
                <h2>Hapus Mahasiswa</h2>
                <p>Apakah Anda yakin ingin menghapus data berikut? Tindakan ini tidak dapat dibatalkan.</p>
            </div>
        </div>

        <dl class="detail">
            <div>
                <dt>NIM</dt>
                <dd><span class="nim"><?= htmlspecialchars($mahasiswa["nim"]) ?></span></dd>
            </div>
            <div>
                <dt>Nama</dt>
                <dd><?= htmlspecialchars($mahasiswa["nama"]) ?></dd>
            </div>
            <div>
                <dt>Email</dt>
                <dd><?= htmlspecialchars($mahasiswa["email"]) ?></dd>
            </div>
            <div>
                <dt>Program Studi</dt>
                <dd><?= htmlspecialchars($mahasiswa["nama_prodi"]) ?></dd>
            </div>
        </dl>

        <form
            class="form-actions"
            method="POST"
            action="index.php?action=mahasiswa-destroy&id=<?= $mahasiswa["id"] ?>"
            data-loading
        >
            <a class="btn btn-ghost" href="index.php?action=mahasiswa">Batal</a>
            <button type="submit" class="btn btn-danger">Ya, Hapus</button>
        </form>

    </section>

</main>

<?php require __DIR__ . "/../partials/footer.php"; ?>

</body>
</html>
