// formulirjadwal.php -> tambah; formulirjadwal.php?id=1 -> edit. Data dari api/*.php
const TODAY = new Date();
const JADWAL_ID = Number(new URLSearchParams(location.search).get("id")) || null;
const HARI = ["Minggu", "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu"];
const BULAN = ["Januari","Februari","Maret","April","Mei","Juni","Juli","Agustus","September","Oktober","November","Desember"];

const pad = (n) => String(n).padStart(2, "0");
const parseDate = (s) => { const [y, m, d] = s.split("-").map(Number); return new Date(y, m - 1, d); };
const toMin = (t) => { const [h, m] = t.split(".").map(Number); return h * 60 + m; };

// Waktu dalam format "19.00", setiap 30 menit, 06.00–22.00
const TIMES = [];
for (let m = 6 * 60; m <= 22 * 60; m += 30) TIMES.push(`${pad(Math.floor(m / 60))}.${pad(m % 60)}`);

const $ = (id) => document.getElementById(id);

function toast(msg) {
  const t = $("toast");
  t.textContent = msg;
  t.classList.add("show");
  clearTimeout(toast.timer);
  toast.timer = setTimeout(() => t.classList.remove("show"), 2400);
}

// items: [{ value, text }]
function fillSelect(sel, items, placeholder) {
  sel.innerHTML = "";
  sel.append(new Option(placeholder, ""));
  items.forEach((it) => sel.append(new Option(it.text, it.value)));
}

// Membuat formulir dari template untuk mode "tambah" atau "edit"
function buildForm(courses, initial) {
  const form = $("tpl-form").content.firstElementChild.cloneNode(true);
  const q = (s) => form.querySelector(s);
  const f = form.elements;
  const isEdit = !!initial;

  q(".f-title").textContent = isEdit ? "Edit jadwal belajar" : "Tambah jadwal belajar";
  q(".f-sub").textContent = isEdit ? `Data saat ini · ${initial.topic}` : "Sesi belajar baru · Isian awal kosong";
  q(".f-submit").textContent = isEdit ? "Simpan perubahan" : "Simpan jadwal";

  // Waktu dari database yang tidak tepat kelipatan 30 menit tetap bisa dipilih
  const times = [...TIMES];
  if (isEdit) [initial.start, initial.end].forEach((t) => { if (!times.includes(t)) times.push(t); });
  times.sort();
  const timeItems = times.map((t) => ({ value: t, text: t }));
  fillSelect(f.start, timeItems, "Pilih waktu");
  fillSelect(f.end, timeItems, "Pilih waktu");
  fillSelect(f.course, courses.map((c) => ({ value: c.id, text: c.name })), "Pilih mata kuliah");

  const blank = { date: todayISO(), start: "", end: "", topic: "", course: "" };
  const base = isEdit ? initial : blank;

  function clearErrors() {
    form.querySelectorAll(".err").forEach((e) => { e.hidden = true; e.textContent = ""; });
    form.querySelectorAll(".invalid").forEach((e) => e.classList.remove("invalid"));
  }
  function showError(name, msg) {
    const e = q(`[data-err="${name}"]`);
    e.textContent = msg; e.hidden = false;
    f[name].classList.add("invalid");
  }

  // Hari mengikuti tanggal, durasi mengikuti waktu
  function refresh() {
    q(".f-day").textContent = f.date.value
      ? `Hari: ${HARI[parseDate(f.date.value).getDay()]} (mengikuti tanggal yang dipilih)`
      : "Hari: – (mengikuti tanggal yang dipilih)";
    const dur = f.start.value && f.end.value ? toMin(f.end.value) - toMin(f.start.value) : 0;
    q(".f-duration").textContent = dur > 0
      ? `Durasi sesi: ${dur} menit.`
      : "Durasi dihitung dari waktu mulai dan selesai.";
  }

  function setValues(v) {
    f.date.value = v.date; f.start.value = v.start; f.end.value = v.end;
    f.topic.value = v.topic; f.course.value = v.course;
    clearErrors(); refresh();
  }

  function validate() {
    clearErrors();
    let ok = true;
    const req = { date: "Pilih tanggal.", start: "Pilih waktu mulai.", end: "Pilih waktu selesai.",
                  topic: "Isi topik belajar.", course: "Pilih mata kuliah." };
    for (const [name, msg] of Object.entries(req)) {
      if (!f[name].value.trim()) { showError(name, msg); ok = false; }
    }
    if (f.start.value && f.end.value && toMin(f.end.value) <= toMin(f.start.value)) {
      showError("end", `Waktu selesai harus setelah ${f.start.value}.`);
      ok = false;
    }
    return ok;
  }

  form.addEventListener("input", refresh);
  form.addEventListener("change", refresh);

  form.addEventListener("submit", async (e) => {
    e.preventDefault();
    if (!validate()) {
      const first = form.querySelector(".invalid");
      if (first) first.focus();
      return;
    }
    const body = {
      tanggal: f.date.value, jam_mulai: f.start.value, jam_selesai: f.end.value,
      topik: f.topic.value.trim(), id_mk: Number(f.course.value),
    };
    try {
      if (isEdit) await api("jadwal.php", { method: "PUT", id: JADWAL_ID, body });
      else await api("jadwal.php", { method: "POST", body });
      location.href = "jadwalbelajar.php";
    } catch (err) {
      const box = q(".f-server");
      box.textContent = err.message;
      box.hidden = false;
    }
  });

  // Batal: kembali ke jadwal belajar tanpa menyimpan
  q(".f-cancel").addEventListener("click", () => { location.href = "jadwalbelajar.php"; });

  setValues(base);
  return form;
}

async function init() {
  const reqs = [api("matkul.php")];
  if (JADWAL_ID) reqs.push(api("jadwal.php", { id: JADWAL_ID }));
  const [mk, jd] = await Promise.all(reqs);
  const courses = mk.map((m) => ({ id: String(m.id_mk), name: m.nama_mk }));
  const initial = jd ? {
    date: jd.tanggal, start: jd.jam_mulai.replace(":", "."), end: jd.jam_selesai.replace(":", "."),
    topic: jd.topik, course: String(jd.id_mk),
  } : null;
  $("forms").append(buildForm(courses, initial));
  if (!courses.length) toast("Belum ada mata kuliah. Tambahkan dahulu di menu Mata kuliah.");
}

$("today-label").textContent =
  `${HARI[TODAY.getDay()]}, ${TODAY.getDate()} ${BULAN[TODAY.getMonth()]} ${TODAY.getFullYear()}`;

init().catch((err) => toast(err.message));
