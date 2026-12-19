<?php
// ======================================================
// DATA DARI CONTROLLER
// ======================================================

$mahasiswa =
    $data["mahasiswa"]
    ?? [];

$programStudi =
    $data["programStudi"]
    ?? [];

$errors =
    $data["errors"]
    ?? [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Mahasiswa &middot; Portal Mahasiswa</title>
    <?php require __DIR__ . "/../partials/head.php"; ?>
</head>
<body>

<?php require __DIR__ . "/../partials/navbar.php"; ?>

<main class="container narrow">

    <a class="breadcrumb" href="index.php?action=mahasiswa">
        <svg><use href="#i-back"/></svg>
        Kembali ke daftar
    </a>

    <div class="page-head reveal">
        <div>
            <p class="eyebrow">Perbarui Data</p>
            <h1>Edit Mahasiswa</h1>
            <p class="sub">
                <?= htmlspecialchars($mahasiswa["nama"] ?? "") ?>
            </p>
        </div>
    </div>

    <?php require __DIR__ . "/../partials/errors.php"; ?>

    <form
        class="card form-card reveal"
        method="POST"
        action="index.php?action=mahasiswa-update&id=<?= (int) ($mahasiswa["id"] ?? 0) ?>"
        data-validate
        novalidate
    >
        <!--
            NIM hanya ditampilkan.
            User tidak boleh mengedit NIM secara manual.
            Jika Program Studi atau Angkatan berubah,
            Model akan membuat NIM baru otomatis.
        -->
        <div class="nim-card" id="nim-preview" data-original-nim="<?= htmlspecialchars($mahasiswa["nim"] ?? "") ?>">
            <div>
                <div class="label">NIM</div>
                <div class="value" id="nim-value"><?= htmlspecialchars($mahasiswa["nim"] ?? "") ?></div>
            </div>
            <p class="note" id="nim-note">
                NIM tidak dapat diedit manual. NIM baru dibuat otomatis
                bila program studi atau angkatan diubah.
            </p>
        </div>

        <div class="field">
            <label for="nama">Nama</label>
            <input
                type="text"
                id="nama"
                name="nama"
                data-required="Nama wajib diisi."
                value="<?= htmlspecialchars($mahasiswa["nama"] ?? "") ?>"
            >
        </div>

        <div class="field">
            <label for="email">Email</label>
            <input
                type="email"
                id="email"
                name="email"
                data-required="Email wajib diisi."
                data-email="Format email tidak valid."
                value="<?= htmlspecialchars($mahasiswa["email"] ?? "") ?>"
            >
        </div>

        <div class="grid-2">
            <div class="field">
                <label for="id_prodi">Program Studi</label>
                <select
                    id="id_prodi"
                    name="id_prodi"
                    data-required="Program studi wajib dipilih."
                >
                    <option value="">-- Pilih Program Studi --</option>
                    <?php foreach ($programStudi as $prodi): ?>
                        <option
                            value="<?= $prodi["id_prodi"] ?>"
                            data-kd="<?= htmlspecialchars($prodi["kd_prodi"]) ?>"
                            <?= (
                                ($mahasiswa["id_prodi"] ?? "")
                                == $prodi["id_prodi"]
                            ) ? "selected" : "" ?>
                        >
                            <?= htmlspecialchars(
                                $prodi["kd_prodi"] . " - " . $prodi["nama_prodi"]
                            ) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="field">
                <label for="angkatan">Angkatan</label>
                <input
                    type="number"
                    id="angkatan"
                    name="angkatan"
                    min="2000"
                    max="2100"
                    data-required="Angkatan wajib diisi."
                    data-year="Angkatan harus terdiri dari 4 digit (2000-2100)."
                    value="<?= htmlspecialchars((string) ($mahasiswa["angkatan"] ?? "")) ?>"
                >
            </div>
        </div>

        <div class="form-actions">
            <a class="btn btn-ghost" href="index.php?action=mahasiswa">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
    </form>

</main>

<?php require __DIR__ . "/../partials/footer.php"; ?>

</body>
</html>
