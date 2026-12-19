<?php
// ======================================================
// DATA DARI CONTROLLER
// ======================================================

$programStudi =
    $data["programStudi"]
    ?? [];

$errors =
    $data["errors"]
    ?? [];

$old =
    $data["old"]
    ?? [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Mahasiswa &middot; Portal Mahasiswa</title>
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
            <p class="eyebrow">Mahasiswa Baru</p>
            <h1>Tambah Mahasiswa</h1>
            <p class="sub">Isi data di bawah ini. NIM akan dibuat otomatis.</p>
        </div>
    </div>

    <?php require __DIR__ . "/../partials/errors.php"; ?>

    <form
        class="card form-card reveal"
        method="POST"
        action="index.php?action=mahasiswa-store"
        data-validate
        novalidate
    >
        <!--
            NIM tidak perlu diinput.
            NIM akan dibuat otomatis oleh sistem:
            kd_prodi + angkatan + nomor urut
        -->
        <div class="nim-card" id="nim-preview">
            <div>
                <div class="label">NIM</div>
                <div class="value" id="nim-value"><span class="dim">——&nbsp;————&nbsp;•••</span></div>
            </div>
            <p class="note" id="nim-note">
                Akan dibuat otomatis oleh sistem. Pilih program studi dan
                angkatan untuk melihat perkiraan awalan NIM.
            </p>
        </div>

        <div class="field">
            <label for="nama">Nama</label>
            <input
                type="text"
                id="nama"
                name="nama"
                placeholder="Nama lengkap"
                data-required="Nama wajib diisi."
                value="<?= htmlspecialchars($old["nama"] ?? "") ?>"
            >
        </div>

        <div class="field">
            <label for="email">Email</label>
            <input
                type="email"
                id="email"
                name="email"
                placeholder="nama@student.kampus.ac.id"
                data-required="Email wajib diisi."
                data-email="Format email tidak valid."
                value="<?= htmlspecialchars($old["email"] ?? "") ?>"
            >
        </div>

        <div class="field">
            <label for="password">Password</label>
            <div class="pw-wrap">
                <input
                    type="password"
                    id="password"
                    name="password"
                    autocomplete="new-password"
                    data-required="Password wajib diisi."
                >
                <button type="button" class="pw-toggle" data-toggle-password="password">Lihat</button>
            </div>
            <div class="pw-meter" id="pw-meter" data-level="0"><span></span><span></span><span></span><span></span></div>
            <div class="hint" id="pw-hint">Gunakan kombinasi huruf, angka, dan simbol.</div>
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
                                ($old["id_prodi"] ?? "")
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
                    placeholder="<?= date("Y") ?>"
                    data-required="Angkatan wajib diisi."
                    data-year="Angkatan harus terdiri dari 4 digit (2000-2100)."
                    value="<?= htmlspecialchars((string) ($old["angkatan"] ?? "")) ?>"
                >
            </div>
        </div>

        <div class="form-actions">
            <a class="btn btn-ghost" href="index.php?action=mahasiswa">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
    </form>

</main>

<?php require __DIR__ . "/../partials/footer.php"; ?>

</body>
</html>
