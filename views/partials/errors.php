<?php
// ======================================================
// PARTIAL: DAFTAR ERROR VALIDASI
// ======================================================
// Membutuhkan variabel $errors (array of string).
// ======================================================
if (count($errors) > 0):
?>
    <div class="alert" role="alert">
        <svg><use href="#i-alert"/></svg>
        <div>
            <strong>Terjadi Kesalahan</strong>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
<?php endif; ?>
