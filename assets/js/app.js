/* ======================================================
   PORTAL MAHASISWA — JAVASCRIPT
   Semua fitur bersifat "progressive enhancement":
   aplikasi tetap berfungsi penuh (validasi & CRUD
   dilakukan server) walaupun JavaScript dimatikan.
   ====================================================== */

(function () {
    "use strict";

    var $ = function (sel, root) { return (root || document).querySelector(sel); };
    var $$ = function (sel, root) { return Array.prototype.slice.call((root || document).querySelectorAll(sel)); };

    /* ---------- 1. Tema terang / gelap ---------- */
    var themeBtn = $("#theme-toggle");
    if (themeBtn) {
        themeBtn.addEventListener("click", function () {
            var root = document.documentElement;
            var next = root.getAttribute("data-theme") === "dark" ? "light" : "dark";
            root.setAttribute("data-theme", next);
            try { localStorage.setItem("theme", next); } catch (e) {}
        });
    }

    /* ---------- 2. Toast (pesan flash dari session) ---------- */
    var stack = $("#toast-stack");

    function toast(text) {
        if (!stack) return;
        var el = document.createElement("div");
        el.className = "toast";
        el.setAttribute("role", "status");
        el.innerHTML =
            '<svg><use href="#i-check"/></svg><span></span>' +
            '<button type="button" aria-label="Tutup">&times;</button>';
        el.querySelector("span").textContent = text;
        stack.appendChild(el);

        var close = function () {
            el.classList.add("out");
            setTimeout(function () { el.remove(); }, 300);
        };
        el.querySelector("button").addEventListener("click", close);
        setTimeout(close, 4500);
    }

    $$("[data-toast]").forEach(function (n) { toast(n.getAttribute("data-toast")); });

    /* ---------- 3. Avatar inisial berwarna ---------- */
    $$("[data-avatar]").forEach(function (el) {
        var parts = el.getAttribute("data-avatar").trim().split(/\s+/);
        var initials = (parts[0][0] || "") + (parts.length > 1 ? parts[parts.length - 1][0] : "");
        el.textContent = initials.toUpperCase();
        // Warna konsisten per kode prodi.
        var kd = parseInt(el.getAttribute("data-kd"), 10) || 0;
        el.style.setProperty("--h", (kd * 47) % 360);
    });

    /* ---------- 4. Tabel: cari, filter, sortir, pagination ---------- */
    var table = $("#student-table");
    if (table) {
        var PER_PAGE = 10;
        var tbody = $("tbody", table);
        var rows = $$("tr", tbody);
        var search = $("#filter-search");
        var fProdi = $("#filter-prodi");
        var fAngkatan = $("#filter-angkatan");
        var pager = $("#pager");
        var info = $("#result-info");
        var empty = $("#no-result");
        var wrap = $(".table-wrap", table);
        var state = { page: 1, sort: null, dir: 1, visible: rows.slice() };

        var norm = function (s) { return (s || "").toLowerCase(); };

        function apply() {
            var q = norm(search.value.trim());
            state.visible = rows.filter(function (tr) {
                var d = tr.dataset;
                if (fProdi.value && d.kd !== fProdi.value) return false;
                if (fAngkatan.value && d.angkatan !== fAngkatan.value) return false;
                if (!q) return true;
                return (norm(d.nim) + " " + norm(d.nama) + " " + norm(d.email) + " " + norm(d.prodi)).indexOf(q) !== -1;
            });

            if (state.sort) {
                var key = state.sort, dir = state.dir;
                state.visible.sort(function (a, b) {
                    return a.dataset[key].localeCompare(b.dataset[key], "id", { numeric: true }) * dir;
                });
            }
            render();
        }

        function render() {
            var total = state.visible.length;
            var pages = Math.max(1, Math.ceil(total / PER_PAGE));
            if (state.page > pages) state.page = pages;

            var start = (state.page - 1) * PER_PAGE;
            var end = start + PER_PAGE;

            // Urutan DOM mengikuti hasil sortir; baris tersembunyi disembunyikan.
            state.visible.forEach(function (tr) { tbody.appendChild(tr); });
            rows.forEach(function (tr) { tr.hidden = true; });
            state.visible.forEach(function (tr, i) {
                tr.hidden = !(i >= start && i < end);
                if (!tr.hidden) $(".col-no", tr).textContent = i + 1;
            });

            wrap.hidden = total === 0;
            empty.hidden = total !== 0;

            info.textContent = total === 0
                ? "Tidak ada data"
                : "Menampilkan " + (start + 1) + "–" + Math.min(end, total) +
                  " dari " + total + " data" + (total !== rows.length ? " (difilter dari " + rows.length + ")" : "");

            buildPager(pages);
        }

        function buildPager(pages) {
            pager.innerHTML = "";
            if (pages <= 1) return;

            var add = function (label, page, opts) {
                opts = opts || {};
                var b = document.createElement("button");
                b.type = "button";
                b.textContent = label;
                if (opts.aria) b.setAttribute("aria-label", opts.aria);
                if (opts.disabled) b.disabled = true;
                if (opts.active) { b.className = "active"; b.setAttribute("aria-current", "page"); }
                b.addEventListener("click", function () { state.page = page; render(); });
                pager.appendChild(b);
            };

            add("‹", state.page - 1, { disabled: state.page === 1, aria: "Halaman sebelumnya" });
            for (var p = 1; p <= pages; p++) add(String(p), p, { active: p === state.page });
            add("›", state.page + 1, { disabled: state.page === pages, aria: "Halaman berikutnya" });
        }

        var timer;
        search.addEventListener("input", function () {
            clearTimeout(timer);
            timer = setTimeout(function () { state.page = 1; apply(); }, 120);
        });
        [fProdi, fAngkatan].forEach(function (el) {
            el.addEventListener("change", function () { state.page = 1; apply(); });
        });

        $$("th.sortable", table).forEach(function (th) {
            th.tabIndex = 0;
            var go = function () {
                var key = th.getAttribute("data-sort");
                state.dir = state.sort === key ? -state.dir : 1;
                state.sort = key;
                $$("th.sortable", table).forEach(function (x) { x.classList.remove("sorted-asc", "sorted-desc"); });
                th.classList.add(state.dir === 1 ? "sorted-asc" : "sorted-desc");
                state.page = 1;
                apply();
            };
            th.addEventListener("click", go);
            th.addEventListener("keydown", function (e) {
                if (e.key === "Enter" || e.key === " ") { e.preventDefault(); go(); }
            });
        });

        $("#reset-filter").addEventListener("click", function () {
            search.value = ""; fProdi.value = ""; fAngkatan.value = "";
            state.page = 1; apply();
        });

        // Tekan "/" untuk langsung fokus ke kolom pencarian.
        document.addEventListener("keydown", function (e) {
            var tag = (document.activeElement || {}).tagName;
            if (e.key === "/" && tag !== "INPUT" && tag !== "SELECT" && tag !== "TEXTAREA") {
                e.preventDefault();
                search.focus();
            }
        });

        apply();
    }

    /* ---------- 5. Form: validasi inline ---------- */
    function fieldOf(input) { return input.closest(".field"); }

    function setError(input, msg) {
        var field = fieldOf(input);
        if (!field) return;
        var old = $(".error-text", field);
        if (old) old.remove();
        field.classList.toggle("invalid", !!msg);
        input.setAttribute("aria-invalid", msg ? "true" : "false");
        if (msg) {
            var p = document.createElement("div");
            p.className = "error-text";
            p.textContent = msg;
            field.appendChild(p);
        }
    }

    function check(input) {
        var v = input.value.trim();
        if (input.hasAttribute("data-required") && v === "") return input.getAttribute("data-required");
        if (v !== "" && input.hasAttribute("data-email") && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v)) return input.getAttribute("data-email");
        if (v !== "" && input.hasAttribute("data-year") && !/^\d{4}$/.test(v)) return input.getAttribute("data-year");
        return "";
    }

    $$("form[data-validate]").forEach(function (form) {
        var inputs = $$("[data-required]", form);

        inputs.forEach(function (input) {
            input.addEventListener("blur", function () { setError(input, check(input)); });
            input.addEventListener("input", function () {
                if (fieldOf(input).classList.contains("invalid")) setError(input, check(input));
            });
        });

        form.addEventListener("submit", function (e) {
            var first = null;
            inputs.forEach(function (input) {
                var msg = check(input);
                setError(input, msg);
                if (msg && !first) first = input;
            });
            if (first) { e.preventDefault(); first.focus(); return; }
            var btn = $("button[type=submit]", form);
            if (btn) btn.classList.add("loading");
        });
    });

    // Tombol hapus: tampilkan indikator loading saat dikirim.
    $$("form[data-loading]").forEach(function (form) {
        form.addEventListener("submit", function () {
            var btn = $("button[type=submit]", form);
            if (btn) btn.classList.add("loading");
        });
    });

    /* ---------- 6. Lihat / sembunyikan password + kekuatan ---------- */
    $$("[data-toggle-password]").forEach(function (btn) {
        btn.addEventListener("click", function () {
            var input = document.getElementById(btn.getAttribute("data-toggle-password"));
            var show = input.type === "password";
            input.type = show ? "text" : "password";
            btn.textContent = show ? "Sembunyi" : "Lihat";
        });
    });

    var pw = $("#password"), meter = $("#pw-meter"), pwHint = $("#pw-hint");
    if (pw && meter) {
        var labels = ["Gunakan kombinasi huruf, angka, dan simbol.", "Lemah", "Cukup", "Baik", "Kuat"];
        pw.addEventListener("input", function () {
            var v = pw.value, score = 0;
            if (v.length >= 8) score++;
            if (/[a-z]/.test(v) && /[A-Z]/.test(v)) score++;
            if (/\d/.test(v)) score++;
            if (/[^A-Za-z0-9]/.test(v)) score++;
            if (!v) score = 0;
            if (v && score === 0) score = 1;
            meter.setAttribute("data-level", score);
            pwHint.textContent = labels[score];
        });
    }

    /* ---------- 7. Pratinjau NIM otomatis ---------- */
    var nimValue = $("#nim-value"), nimNote = $("#nim-note");
    var selProdi = $("#id_prodi"), inpAngkatan = $("#angkatan");
    var nimBox = $("#nim-preview");

    if (nimBox && nimValue && selProdi && inpAngkatan) {
        var original = nimBox.getAttribute("data-original-nim"); // hanya ada di halaman edit
        var originalKd = null, originalYear = null;
        if (original) {
            originalKd = selProdi.options[selProdi.selectedIndex].getAttribute("data-kd");
            originalYear = inpAngkatan.value;
        }

        var updateNim = function () {
            var opt = selProdi.options[selProdi.selectedIndex];
            var kd = opt ? opt.getAttribute("data-kd") : "";
            var yr = inpAngkatan.value;
            var yrOk = /^\d{4}$/.test(yr);

            if (original) {
                var changed = kd !== originalKd || yr !== originalYear;
                if (!changed) {
                    nimValue.textContent = original;
                    nimNote.textContent = "NIM tidak dapat diedit manual. NIM baru dibuat otomatis bila program studi atau angkatan diubah.";
                } else if (kd && yrOk) {
                    nimValue.innerHTML = kd + yr + '<span class="dim">•••</span>';
                    nimNote.textContent = "Program studi/angkatan berubah — NIM baru akan dibuat saat disimpan (nomor urut ditentukan sistem).";
                }
                return;
            }

            if (kd || yrOk) {
                nimValue.innerHTML =
                    (kd || '<span class="dim">——</span>') +
                    (yrOk ? yr : '<span class="dim">————</span>') +
                    '<span class="dim">•••</span>';
            } else {
                nimValue.innerHTML = '<span class="dim">——&nbsp;————&nbsp;•••</span>';
            }
            nimNote.textContent = (kd && yrOk)
                ? "Awalan NIM = kode prodi + angkatan. Tiga digit terakhir (nomor urut) ditentukan sistem saat disimpan."
                : "Akan dibuat otomatis oleh sistem. Pilih program studi dan angkatan untuk melihat perkiraan awalan NIM.";
        };

        selProdi.addEventListener("change", updateNim);
        inpAngkatan.addEventListener("input", updateNim);
        updateNim();
    }
})();
