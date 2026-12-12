// Detail satu tugas: detailtugas.php?id=<id_tugas>. Data dari api/tugas.php.
const TODAY = new Date(); TODAY.setHours(0, 0, 0, 0);
const TASK_ID = Number(new URLSearchParams(location.search).get("id"));

let task = null;     // { title, idMk, course, priority, status, given, deadline, note }
let study = [];      // jadwal belajar untuk mata kuliah tugas ini
let courses = [];    // [{ id, name }] untuk pilihan di form edit

const HARI = ["Minggu", "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu"];
const BULAN = ["Januari","Februari","Maret","April","Mei","Juni","Juli","Agustus","September","Oktober","November","Desember"];

const $ = (id) => document.getElementById(id);

// "2026-10-22" -> Date lokal (hindari geser zona waktu)
const parseDate = (s) => { const [y, m, d] = s.split("-").map(Number); return new Date(y, m - 1, d); };
const fmt = (d) => `${d.getDate()} ${BULAN[d.getMonth()]} ${d.getFullYear()}`;
const fmtLong = (d) => `${HARI[d.getDay()]}, ${fmt(d)}`;
const daysBetween = (a, b) => Math.round((b - a) / 86400000);

async function loadData() {
  const [t, mk] = await Promise.all([api("tugas.php", { id: TASK_ID }), api("matkul.php")]);
  task = {
    title: t.judul, idMk: String(t.id_mk), course: `${t.nama_mk} (${t.kode_mk})`,
    priority: t.prioritas, status: t.status, given: t.tgl_diberikan, deadline: t.deadline, note: t.catatan || "",
  };
  study = t.jadwal;
  courses = mk.map((m) => ({ id: String(m.id_mk), name: m.nama_mk }));
}

function render() {
  const deadline = parseDate(task.deadline);
  const left = daysBetween(TODAY, deadline);
  const done = task.status === "Selesai";

  $("content").hidden = false;
  $("crumb").textContent = task.title;
  $("task-title").textContent = task.title;
  $("task-course").textContent = task.course;
  $("task-priority").textContent = task.priority;
  $("task-given").textContent = fmt(parseDate(task.given));
  $("task-deadline").textContent = fmt(deadline);
  $("task-note").textContent = task.note || "–";

  const badge = $("task-status");
  badge.textContent = task.status;
  badge.dataset.status = task.status;

  // Kartu hitung mundur
  const card = $("countdown-card");
  card.classList.toggle("late", !done && left < 0);
  card.classList.toggle("done", done);
  const dl = `Deadline ${HARI[deadline.getDay()]}, ${fmt(deadline)}.`;
  if (done) {
    $("countdown-title").textContent = "Selesai";
    $("countdown-text").textContent = `${dl} Tugas sudah selesai.`;
  } else if (left < 0) {
    $("countdown-title").textContent = `Terlambat ${Math.abs(left)} hari`;
    $("countdown-text").textContent = `${dl} Tugas belum selesai.`;
  } else if (left === 0) {
    $("countdown-title").textContent = "Hari ini";
    $("countdown-text").textContent = `${dl} Tugas belum selesai.`;
  } else {
    $("countdown-title").textContent = `${left} hari lagi`;
    $("countdown-text").textContent = `${dl} Tugas belum selesai.`;
  }

  // Jadwal belajar terkait
  const box = $("study-list");
  box.textContent = "";
  if (!study.length) {
    const p = document.createElement("p");
    p.className = "muted small";
    p.textContent = "Belum ada jadwal belajar untuk mata kuliah ini.";
    box.appendChild(p);
  }
  study.forEach((s) => {
    const title = document.createElement("p");
    title.className = "strong";
    title.textContent = s.topik;
    const date = document.createElement("p");
    date.textContent = fmtLong(parseDate(s.tanggal));
    const time = document.createElement("p");
    time.textContent = `${s.jam_mulai.replace(":", ".")}–${s.jam_selesai.replace(":", ".")}`;
    box.append(title, date, time);
  });

  document.title = `Detail tugas · ${task.title}`;
}

function toast(msg) {
  const t = $("toast");
  t.textContent = msg;
  t.classList.add("show");
  clearTimeout(toast.timer);
  toast.timer = setTimeout(() => t.classList.remove("show"), 2400);
}

function showError(msg) {
  $("page-desc").textContent = msg;
  $("content").hidden = true;
  $("crumb").textContent = "Tidak ditemukan";
}

// Edit: formulir terisi semua nilai tugas
$("btn-edit").addEventListener("click", () => {
  const f = $("form-edit");
  f.elements.course.textContent = "";
  courses.forEach((c) => f.elements.course.appendChild(new Option(c.name, c.id)));
  f.elements.title.value = task.title;
  f.elements.course.value = task.idMk;
  f.elements.priority.value = task.priority;
  f.elements.status.value = task.status;
  f.elements.given.value = task.given;
  f.elements.deadline.value = task.deadline;
  f.elements.note.value = task.note;
  $("edit-error").hidden = true;
  $("dlg-edit").showModal();
});

$("form-edit").addEventListener("submit", async (e) => {
  e.preventDefault();
  const f = e.target;
  const err = $("edit-error");
  if (!f.elements.title.value.trim()) {
    err.textContent = "Judul tugas wajib diisi."; err.hidden = false; return;
  }
  if (f.elements.deadline.value < f.elements.given.value) {
    err.textContent = "Deadline tidak boleh sebelum tanggal diberikan."; err.hidden = false; return;
  }
  try {
    await api("tugas.php", {
      method: "PUT",
      id: TASK_ID,
      body: {
        judul: f.elements.title.value,
        id_mk: Number(f.elements.course.value),
        prioritas: f.elements.priority.value,
        status: f.elements.status.value,
        tgl_diberikan: f.elements.given.value,
        deadline: f.elements.deadline.value,
        catatan: f.elements.note.value,
      },
    });
    $("dlg-edit").close();
    await loadData();
    render();
    toast("Perubahan disimpan");
  } catch (ex) {
    err.textContent = ex.message;
    err.hidden = false;
  }
});

// Hapus: konfirmasi dulu
$("btn-delete").addEventListener("click", () => {
  $("del-name").textContent = task.title;
  $("dlg-delete").showModal();
});

$("btn-confirm-delete").addEventListener("click", async () => {
  try {
    await api("tugas.php", { method: "DELETE", id: TASK_ID });
    location.href = "daftartugas.php";
  } catch (ex) {
    $("dlg-delete").close();
    toast(ex.message);
  }
});

// Tombol batal
document.querySelectorAll("[data-close]").forEach((b) =>
  b.addEventListener("click", () => $(b.dataset.close).close())
);

$("today-label").textContent = fmtLong(TODAY);

if (!TASK_ID) {
  showError("Tugas belum dipilih. Buka detail tugas dari halaman Daftar tugas.");
} else {
  loadData().then(render).catch((ex) => showError(ex.message));
}
