(function () {
  "use strict";

  // formulirtugas.php?id=1 -> edit; tanpa id -> tambah
  var TUGAS_ID = Number(new URLSearchParams(location.search).get("id")) || null;
  var MSG_DEADLINE = "Deadline harus sama atau setelah tanggal diberikan.";
  var P = "t";
  var form = document.getElementById("form-tugas");
  var pesan = document.getElementById("pesan");

  function $(id) { return document.getElementById(id); }

  function setError(inputId, errId, text) {
    var el = $(errId);
    var input = $(inputId);
    if (text) {
      el.textContent = text;
      el.hidden = false;
      input.classList.add("invalid-input");
      input.setAttribute("aria-invalid", "true");
    } else {
      el.hidden = true;
      input.classList.remove("invalid-input");
      input.removeAttribute("aria-invalid");
    }
  }

  function validasi() {
    var ok = true;

    var judul = $(P + "-judul").value.trim();
    setError(P + "-judul", P + "-judul-err", judul ? "" : "Judul tugas wajib diisi.");
    if (!judul) ok = false;

    var matkul = $(P + "-matkul").value;
    setError(P + "-matkul", P + "-matkul-err", matkul ? "" : "Mata kuliah wajib dipilih.");
    if (!matkul) ok = false;

    var diberikan = $(P + "-diberikan").value;
    var deadline = $(P + "-deadline").value;
    var msg = "";
    if (!diberikan) msg = "Tanggal diberikan wajib diisi.";
    else if (!deadline) msg = "Deadline wajib diisi.";
    else if (deadline < diberikan) msg = MSG_DEADLINE; // format YYYY-MM-DD bisa dibandingkan sebagai teks
    setError(P + "-deadline", P + "-deadline-err", msg);
    if (msg) ok = false;

    return ok;
  }

  function tampilPesan(text) {
    pesan.textContent = text;
    pesan.hidden = false;
  }

  // Isi pilihan mata kuliah dan (bila edit) nilai tugas dari database
  function muat() {
    var reqs = [api("matkul.php")];
    if (TUGAS_ID) reqs.push(api("tugas.php", { id: TUGAS_ID }));
    return Promise.all(reqs).then(function (res) {
      var sel = $(P + "-matkul");
      sel.textContent = "";
      sel.appendChild(new Option("Pilih mata kuliah", ""));
      res[0].forEach(function (m) { sel.appendChild(new Option(m.nama_mk, m.id_mk)); });
      $(P + "-matkul-hint").textContent = res[0].length
        ? "Pilihan: " + res[0].map(function (m) { return m.nama_mk; }).join(" · ")
        : "Belum ada mata kuliah. Tambahkan dahulu di menu Mata kuliah.";

      if (TUGAS_ID) {
        var t = res[1];
        $(P + "-judul").value = t.judul;
        sel.value = String(t.id_mk);
        $(P + "-diberikan").value = t.tgl_diberikan;
        $(P + "-deadline").value = t.deadline;
        $(P + "-prioritas").value = t.prioritas;
        $(P + "-status").value = t.status;
        $(P + "-catatan").value = t.catatan || "";
        $("state-note").textContent = "Data saat ini · " + t.judul;
      } else {
        $(P + "-diberikan").value = todayISO();
      }
    });
  }

  form.addEventListener("submit", function (e) {
    e.preventDefault();
    if (!validasi()) { pesan.hidden = true; return; }

    var data = {};
    new FormData(form).forEach(function (v, k) { data[k] = v; });
    var req = TUGAS_ID
      ? api("tugas.php", { method: "PUT", id: TUGAS_ID, body: data })
      : api("tugas.php", { method: "POST", body: data });

    req
      .then(function (saved) { location.href = "detailtugas.php?id=" + saved.id_tugas; })
      .catch(function (err) { tampilPesan(err.message); });
  });

  form.querySelector("[data-batal]").addEventListener("click", function () {
    location.href = TUGAS_ID ? "detailtugas.php?id=" + TUGAS_ID : "daftartugas.php";
  });

  // Hapus pesan error saat pengguna mengubah isian
  form.addEventListener("input", function () {
    if (!pesan.hidden) pesan.hidden = true;
    if (form.querySelector(".invalid-input")) validasi();
  });

  muat().catch(function (err) {
    tampilPesan(err.message);
    $("state-note").textContent = "Data tidak dapat dimuat.";
  });
})();
