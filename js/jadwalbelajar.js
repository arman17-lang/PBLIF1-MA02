(function () {
  "use strict";

  var HARI = ["Minggu", "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu"];
  var BULAN = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];
  var HARI_INI = todayISO();

  // Diisi dari database (api/jadwal.php, api/matkul.php)
  var data = [];
  var matkulList = []; // [{ id, name }]
  var selectedId = null;
  var editingId = null;

  function $(id) { return document.getElementById(id); }

  function loadData() {
    return Promise.all([api("jadwal.php"), api("matkul.php")]).then(function (res) {
      data = res[0].map(function (j) {
        return {
          id: j.id_jadwal, tanggal: j.tanggal, mulai: j.jam_mulai, selesai: j.jam_selesai,
          topik: j.topik, matkul: j.nama_mk, code: j.kode_mk, idMk: j.id_mk
        };
      });
      matkulList = res[1].map(function (m) { return { id: m.id_mk, name: m.nama_mk }; });
    });
  }

  function fillSelect(sel, items, placeholder, selected) {
    sel.textContent = "";
    sel.appendChild(new Option(placeholder, ""));
    items.forEach(function (it) { sel.appendChild(new Option(it.text, it.value)); });
    sel.value = selected == null ? "" : String(selected);
  }

  function fillMatkul(selected) {
    fillSelect($("f-matkul"), matkulList.map(function (m) { return { value: m.id, text: m.name }; }), "Pilih mata kuliah", selected);
  }

  /* ---------- Tanggal & waktu ---------- */
  function parse(iso) { var p = iso.split("-"); return new Date(+p[0], +p[1] - 1, +p[2]); }
  function toIso(d) {
    var m = String(d.getMonth() + 1).padStart(2, "0");
    var t = String(d.getDate()).padStart(2, "0");
    return d.getFullYear() + "-" + m + "-" + t;
  }
  function addDays(d, n) { var x = new Date(d); x.setDate(x.getDate() + n); return x; }
  function mondayOf(d) { var x = new Date(d); var dow = (x.getDay() + 6) % 7; x.setDate(x.getDate() - dow); return x; }
  function tglPendek(iso) { var d = parse(iso); return HARI[d.getDay()] + ", " + d.getDate() + " " + BULAN[d.getMonth()].slice(0, 3) + " " + d.getFullYear(); }
  function tglPanjang(iso) { var d = parse(iso); return HARI[d.getDay()] + ", " + d.getDate() + " " + BULAN[d.getMonth()] + " " + d.getFullYear(); }
  function jam(t) { return t.replace(":", "."); }
  function menit(t) { var p = t.split(":"); return +p[0] * 60 + +p[1]; }
  function durasi(s) { return menit(s.selesai) - menit(s.mulai); }

  var weekStart = mondayOf(parse(HARI_INI));

  function labelRentang() {
    var a = weekStart, b = addDays(weekStart, 6);
    if (a.getMonth() === b.getMonth()) return a.getDate() + "–" + b.getDate() + " " + BULAN[b.getMonth()] + " " + b.getFullYear();
    return a.getDate() + " " + BULAN[a.getMonth()].slice(0, 3) + " – " + b.getDate() + " " + BULAN[b.getMonth()].slice(0, 3) + " " + b.getFullYear();
  }

  function sesiMinggu() {
    var awal = toIso(weekStart), akhir = toIso(addDays(weekStart, 6));
    return data
      .filter(function (s) { return s.tanggal >= awal && s.tanggal <= akhir; })
      .sort(function (a, b) { return (a.tanggal + a.mulai).localeCompare(b.tanggal + b.mulai); });
  }

  /* ---------- Render ---------- */
  function el(tag, text, cls) {
    var e = document.createElement(tag);
    if (text !== undefined) e.textContent = text;
    if (cls) e.className = cls;
    return e;
  }

  function tombolAksi(label, aksi, id) {
    var b = el("button", label, "link-btn");
    b.type = "button";
    b.addEventListener("click", function (ev) { ev.stopPropagation(); aksi(id); });
    return b;
  }

  function render() {
    var list = sesiMinggu();
    $("rentang").textContent = labelRentang();
    $("jumlah").textContent = "Tampilan daftar · " + list.length + " sesi belajar";

    var tbody = $("tbody");
    tbody.textContent = "";

    if (!list.length) {
      var tr0 = el("tr"), td0 = el("td", "Belum ada sesi belajar minggu ini. Pilih + Tambah jadwal untuk membuat sesi.", "kosong");
      td0.colSpan = 5;
      tr0.appendChild(td0);
      tbody.appendChild(tr0);
    }

    list.forEach(function (s) {
      var tr = el("tr");
      if (s.id === selectedId) tr.className = "selected";
      tr.appendChild(el("td", tglPendek(s.tanggal), "tgl"));
      tr.appendChild(el("td", jam(s.mulai) + "–" + jam(s.selesai)));
      tr.appendChild(el("td", s.topik));
      tr.appendChild(el("td", s.matkul));

      var aksi = el("td", "", "aksi");
      aksi.appendChild(tombolAksi("Lihat", pilih, s.id));
      aksi.appendChild(el("span", "·", "sep"));
      aksi.appendChild(tombolAksi("Edit", bukaEdit, s.id));
      aksi.appendChild(el("span", "·", "sep"));
      aksi.appendChild(tombolAksi("Hapus", hapus, s.id));
      tr.appendChild(aksi);

      tr.addEventListener("click", function () { pilih(s.id); });
      tbody.appendChild(tr);
    });

    renderDetail();
  }

  function renderDetail() {
    var box = $("detail");
    box.textContent = "";
    var s = data.find(function (x) { return x.id === selectedId; });
    var tampil = s && sesiMinggu().indexOf(s) !== -1;

    if (!tampil) {
      box.appendChild(el("p", "Pilih sesi dari daftar untuk melihat detail jadwal.", "kosong-detail"));
      return;
    }

    box.appendChild(el("h3", "Detail jadwal · " + s.topik));

    var dl = el("dl", "", "detail-grid");
    function item(label, nilai) {
      var d = el("div");
      d.appendChild(el("dt", label));
      d.appendChild(el("dd", nilai));
      dl.appendChild(d);
    }
    item("Hari / tanggal", tglPanjang(s.tanggal));
    item("Waktu mulai–selesai", jam(s.mulai) + "–" + jam(s.selesai) + " (" + durasi(s) + " menit)");
    item("Mata kuliah", s.matkul + " (" + s.code + ")");
    box.appendChild(dl);

    var act = el("div", "", "actions");
    var be = el("button", "Edit jadwal", "btn btn-primary"); be.type = "button";
    var bh = el("button", "Hapus jadwal", "btn btn-secondary"); bh.type = "button";
    be.addEventListener("click", function () { bukaEdit(s.id); });
    bh.addEventListener("click", function () { hapus(s.id); });
    act.appendChild(be); act.appendChild(bh);
    box.appendChild(act);
  }

  /* ---------- Aksi ---------- */
  function pilih(id) { selectedId = id; render(); }

  function hapus(id) {
    var s = data.find(function (x) { return x.id === id; });
    if (!s || !confirm("Hapus jadwal \"" + s.topik + "\"?")) return;
    api("jadwal.php", { method: "DELETE", id: id })
      .then(loadData)
      .then(function () {
        if (selectedId === id) selectedId = null;
        render();
      })
      .catch(function (err) { alert(err.message); });
  }

  /* ---------- Navigasi minggu ---------- */
  $("btn-prev").addEventListener("click", function () { weekStart = addDays(weekStart, -7); render(); });
  $("btn-next").addEventListener("click", function () { weekStart = addDays(weekStart, 7); render(); });
  $("btn-hari-ini").addEventListener("click", function () { weekStart = mondayOf(parse(HARI_INI)); render(); });

  /* ---------- Dialog tambah / edit ---------- */
  var dialog = $("dialog");

  function setError(inputId, errId, text) {
    var e = $(errId), i = $(inputId);
    e.hidden = !text;
    e.textContent = text || "";
    i.classList.toggle("invalid-input", !!text);
  }

  function resetError() {
    setError("f-topik", "f-topik-err", "");
    setError("f-matkul", "f-matkul-err", "");
    setError("f-tanggal", "f-tanggal-err", "");
    setError("f-selesai", "f-waktu-err", "");
    $("f-server-err").hidden = true;
  }

  function bukaTambah() {
    if (!matkulList.length) { alert("Tambahkan mata kuliah terlebih dahulu di menu Mata kuliah."); return; }
    editingId = null;
    $("dialog-judul").textContent = "Tambah jadwal";
    $("f-topik").value = "";
    fillMatkul(null);
    $("f-tanggal").value = toIso(weekStart <= parse(HARI_INI) && parse(HARI_INI) <= addDays(weekStart, 6) ? parse(HARI_INI) : weekStart);
    $("f-mulai").value = "19:00";
    $("f-selesai").value = "20:00";
    resetError();
    dialog.showModal();
    $("f-topik").focus();
  }

  function bukaEdit(id) {
    var s = data.find(function (x) { return x.id === id; });
    if (!s) return;
    editingId = id;
    $("dialog-judul").textContent = "Edit jadwal";
    $("f-topik").value = s.topik;
    fillMatkul(s.idMk);
    $("f-tanggal").value = s.tanggal;
    $("f-mulai").value = s.mulai;
    $("f-selesai").value = s.selesai;
    resetError();
    dialog.showModal();
    $("f-topik").focus();
  }

  $("btn-tambah").addEventListener("click", bukaTambah);
  $("btn-batal").addEventListener("click", function () { dialog.close(); });

  $("form").addEventListener("submit", function (e) {
    e.preventDefault();
    resetError();
    var ok = true;

    var topik = $("f-topik").value.trim();
    var matkul = $("f-matkul").value;
    var tanggal = $("f-tanggal").value;
    var mulai = $("f-mulai").value;
    var selesai = $("f-selesai").value;

    if (!topik) { setError("f-topik", "f-topik-err", "Topik wajib diisi."); ok = false; }
    if (!matkul) { setError("f-matkul", "f-matkul-err", "Mata kuliah wajib dipilih."); ok = false; }
    if (!tanggal) { setError("f-tanggal", "f-tanggal-err", "Tanggal wajib diisi."); ok = false; }
    if (!mulai || !selesai) { setError("f-selesai", "f-waktu-err", "Waktu mulai dan selesai wajib diisi."); ok = false; }
    else if (menit(selesai) <= menit(mulai)) { setError("f-selesai", "f-waktu-err", "Waktu selesai harus setelah waktu mulai."); ok = false; }

    if (!ok) return;

    var body = {
      id_mk: Number(matkul), topik: topik,
      tanggal: tanggal, jam_mulai: mulai, jam_selesai: selesai
    };
    var req = editingId === null
      ? api("jadwal.php", { method: "POST", body: body })
      : api("jadwal.php", { method: "PUT", id: editingId, body: body });

    req
      .then(function (saved) {
        selectedId = saved.id_jadwal;
        // Pindah ke minggu yang memuat sesi tersebut agar langsung terlihat
        weekStart = mondayOf(parse(tanggal));
        dialog.close();
        return loadData();
      })
      .then(render)
      .catch(function (err) {
        $("f-server-err").textContent = err.message;
        $("f-server-err").hidden = false;
      });
  });

  loadData()
    .then(function () {
      // Pilih sesi pertama minggu ini (bila ada) agar panel detail terisi
      var list = sesiMinggu();
      if (list.length) selectedId = list[0].id;
      render();
    })
    .catch(function (err) { alert(err.message); });
})();