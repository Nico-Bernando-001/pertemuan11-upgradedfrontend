<?php
// ======================================================
// PARTIAL: ASET <head>
// ======================================================
// Memuat CSS dan menerapkan tema tersimpan SEBELUM
// halaman digambar, supaya tidak berkedip saat mode gelap.
// ======================================================
?>
<meta name="viewport" content="width=device-width, initial-scale=1">
<script>
    try {
        var t = localStorage.getItem("theme");
        if (!t && window.matchMedia("(prefers-color-scheme: dark)").matches) t = "dark";
        if (t) document.documentElement.setAttribute("data-theme", t);
    } catch (e) {}
</script>
<link rel="stylesheet" href="assets/css/style.css">
