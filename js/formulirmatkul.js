// formulirmatkul.php -> tambah; formulirmatkul.php?id=1 -> edit. Data dari api/matkul.php
const TODAY = new Date();
const MATKUL_ID = Number(new URLSearchParams(location.search).get("id")) || null;
const HARI = ["Minggu", "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu"];
const BULAN = ["Januari","Februari","Maret","April","Mei","Juni","Juli","Agustus","September","Oktober","November","Desember"];

const $ = (id) => document.getElementById(id);

function toast(msg) {
  const t = $("toast");
  t.textContent = msg;
  t.classList.add("show");
  clearTimeout(toast.timer);
  toast.timer = setTimeout(() => t.classList.remove("show"), 2400);
}

// courses: semua mata kuliah (untuk cek kode unik); original: data yang diedit atau null
function buildForm(courses, original) {
  const form = $("tpl-form").content.firstElementChild.cloneNode(true);
  const q = (s) => form.querySelector(s);
  const f = form.elements;
  const isEdit = !!original;

  q(".f-title").textContent = isEdit ? "Edit mata kuliah" : "Tambah mata kuliah";
  q(".f-sub").textContent = isEdit ? `Data saat ini · ${original.name}` : "Mata kuliah baru · Isian awal kosong";
  q(".f-submit").textContent = isEdit ? "Simpan perubahan" : "Simpan mata kuliah";
  q(".f-note").textContent = isEdit
    ? "Perubahan kode dan nama diterapkan pada tugas dan jadwal terkait."
    : "Setelah disimpan, mata kuliah tersedia pada formulir tugas dan jadwal belajar.";

  function clearErrors() {
    form.querySelectorAll(".err").forEach((e) => { e.hidden = true; e.textContent = ""; });
    form.querySelectorAll(".invalid").forEach((e) => e.classList.remove("invalid"));
  }
  function showError(name, msg) {
    const e = q(`[data-err="${name}"]`);
    e.textContent = msg; e.hidden = false;
    f[name].classList.add("invalid");
  }

  function validate() {
    clearErrors();
    let ok = true;
    const code = f.code.value.trim().toUpperCase();

    if (!code) { showError("code", "Isi kode mata kuliah."); ok = false; }
    else {
      const dup = courses.find((c) => c.code.toUpperCase() === code && (!isEdit || c.id !== original.id));
      if (dup) { showError("code", `Kode ${code} sudah digunakan oleh ${dup.name}.`); ok = false; }
    }
    if (!f.name.value.trim()) { showError("name", "Isi nama mata kuliah."); ok = false; }
    return ok;
  }

  // Hapus pesan error saat isian diperbaiki
  form.addEventListener("input", (e) => {
    const err = q(`[data-err="${e.target.name}"]`);
    if (err) { err.hidden = true; e.target.classList.remove("invalid"); }
  });

  form.addEventListener("submit", async (e) => {
    e.preventDefault();
    if (!validate()) { const first = form.querySelector(".invalid"); if (first) first.focus(); return; }

    const body = {
      kode_mk: f.code.value.trim().toUpperCase(),
      nama_mk: f.name.value.trim(),
      dosen: f.dosen.value.trim(),
    };
    try {
      if (isEdit) await api("matkul.php", { method: "PUT", id: MATKUL_ID, body });
      else await api("matkul.php", { method: "POST", body });
      location.href = "matakuliah.php";
    } catch (err) {
      const box = q(".f-server");
      box.textContent = err.message;
      box.hidden = false;
    }
  });

  // Batal: kembali ke daftar mata kuliah tanpa menyimpan
  q(".f-cancel").addEventListener("click", () => { location.href = "matakuliah.php"; });

  const v = original || { code: "", name: "", dosen: "" };
  f.code.value = v.code; f.name.value = v.name; f.dosen.value = v.dosen;
  return form;
}

async function init() {
  const rows = await api("matkul.php");
  const courses = rows.map((m) => ({ id: m.id_mk, code: m.kode_mk, name: m.nama_mk }));
  let original = null;
  if (MATKUL_ID) {
    const m = rows.find((r) => r.id_mk === MATKUL_ID);
    if (!m) throw new Error("Mata kuliah tidak ditemukan.");
    original = { id: m.id_mk, code: m.kode_mk, name: m.nama_mk, dosen: m.dosen === "-" ? "" : m.dosen };
  }
  $("forms").append(buildForm(courses, original));
}

$("today-label").textContent =
  `${HARI[TODAY.getDay()]}, ${TODAY.getDate()} ${BULAN[TODAY.getMonth()]} ${TODAY.getFullYear()}`;

init().catch((err) => toast(err.message));
