// Data diambil dari database lewat api/*.php
const TODAY = new Date(); TODAY.setHours(0, 0, 0, 0);
const WINDOW_DAYS = 3;
const DAY_MS = 86400000;

const MONTHS_FULL = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];
const MONTHS_SHORT = ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Agu", "Sep", "Okt", "Nov", "Des"];
const DAYS = ["Minggu", "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu"];

let courses = []; // [{ id, name }]
let tasks = [];   // [{ id, title, course, due: Date, status }]
let schedule = []; // jadwal hari ini

const $ = (id) => document.getElementById(id);

const parseDate = (s) => { const [y, m, d] = s.split("-").map(Number); return new Date(y, m - 1, d); };
const fmtLong = (d) => `${DAYS[d.getDay()]}, ${d.getDate()} ${MONTHS_FULL[d.getMonth()]} ${d.getFullYear()}`;
const fmtShort = (d) => `${d.getDate()} ${MONTHS_SHORT[d.getMonth()]} ${d.getFullYear()}`;
const daysLeft = (d) => Math.round((d - TODAY) / DAY_MS);

function badgeClass(status) {
  if (status === "Dikerjakan") return "badge doing";
  if (status === "Selesai") return "badge done";
  return "badge";
}

async function loadData() {
  const [mk, tg, jd] = await Promise.all([api("matkul.php"), api("tugas.php"), api("jadwal.php")]);
  courses = mk.map((m) => ({ id: m.id_mk, name: m.nama_mk }));
  tasks = tg.map((t) => ({ id: t.id_tugas, title: t.judul, course: t.nama_mk, due: parseDate(t.deadline), status: t.status }));
  schedule = jd.filter((j) => j.tanggal === todayISO());
}

function renderHeader() {
  const start = new Date(TODAY.getTime() + DAY_MS);
  const limit = new Date(TODAY.getTime() + WINDOW_DAYS * DAY_MS);
  $("today-side").textContent = fmtLong(TODAY);
  $("today-foot").textContent = fmtShort(TODAY);
  $("limit-date").textContent = `${limit.getDate()} ${MONTHS_FULL[limit.getMonth()]} ${limit.getFullYear()}`;
  const range = start.getMonth() === limit.getMonth()
    ? `${start.getDate()}–${limit.getDate()} ${MONTHS_FULL[limit.getMonth()]} ${limit.getFullYear()}`
    : `${fmtShort(start)} – ${fmtShort(limit)}`;
  $("deadline-range").textContent = `${range} · Tugas yang belum selesai · Terdekat lebih dahulu`;
}

function renderStats() {
  const count = (s) => tasks.filter((t) => t.status === s).length;
  const total = tasks.length;
  const done = count("Selesai");
  $("stat-total").textContent = total;
  $("stat-courses").textContent = `${new Set(tasks.map((t) => t.course)).size} mata kuliah`;
  $("stat-todo").textContent = count("Belum Mulai");
  $("stat-doing").textContent = count("Dikerjakan");
  $("stat-done").textContent = done;
  $("stat-percent").textContent = `${total ? Math.round((done / total) * 100) : 0}% dari seluruh tugas`;
}

function upcoming() {
  return tasks
    .filter((t) => t.status !== "Selesai" && daysLeft(t.due) >= 1 && daysLeft(t.due) <= WINDOW_DAYS)
    .sort((a, b) => a.due - b.due);
}

function renderDeadlines() {
  const list = upcoming();
  const body = $("deadline-body");
  const nama = $("greeting").dataset.nama;
  body.innerHTML = "";

  $("greeting").textContent = list.length
    ? `Halo, ${nama}. Ada ${list.length} tugas dengan deadline dalam ${WINDOW_DAYS} hari ke depan.`
    : `Halo, ${nama}. Tidak ada tugas dengan deadline dalam ${WINDOW_DAYS} hari ke depan.`;

  if (!list.length) {
    body.innerHTML = '<tr><td colspan="6" class="empty">Belum ada tugas yang mendekati deadline.</td></tr>';
    return;
  }

  list.forEach((t) => {
    const tr = document.createElement("tr");
    const cells = [t.title, t.course, fmtShort(t.due), `${daysLeft(t.due)} hari lagi`];
    cells.forEach((text) => {
      const td = document.createElement("td");
      td.textContent = text;
      tr.appendChild(td);
    });

    const tdStatus = document.createElement("td");
    const badge = document.createElement("span");
    badge.className = badgeClass(t.status);
    badge.textContent = t.status;
    tdStatus.appendChild(badge);
    tr.appendChild(tdStatus);

    const tdAction = document.createElement("td");
    const link = document.createElement("a");
    link.className = "link-btn";
    link.href = `tugas/detailtugas.php?id=${t.id}`;
    link.textContent = "Lihat →";
    tdAction.appendChild(link);
    tr.appendChild(tdAction);

    body.appendChild(tr);
  });
}

function renderCourses() {
  const ul = $("course-list");
  ul.innerHTML = "";
  if (!courses.length) {
    ul.innerHTML = '<li><span>Belum ada mata kuliah.</span></li>';
    return;
  }
  courses.forEach(({ name }) => {
    const items = tasks.filter((t) => t.course === name);
    const done = items.filter((t) => t.status === "Selesai").length;
    const li = document.createElement("li");
    li.innerHTML = `<strong style="font-weight:400"></strong><span>${items.length} tugas · ${done} selesai</span>`;
    li.firstChild.textContent = name;
    ul.appendChild(li);
  });
}

function renderSchedule() {
  const box = $("today-schedule");
  box.innerHTML = "";
  if (!schedule.length) {
    box.innerHTML = '<p class="muted small">Tidak ada jadwal belajar hari ini.</p>';
    return;
  }
  schedule.forEach((s) => {
    const time = document.createElement("p");
    time.className = "slot";
    time.textContent = `${s.jam_mulai.replace(":", ".")}–${s.jam_selesai.replace(":", ".")} · ${DAYS[TODAY.getDay()]}, ${fmtShort(TODAY)}`;
    const topic = document.createElement("p");
    topic.textContent = s.topik;
    const meta = document.createElement("p");
    meta.className = "muted small";
    meta.textContent = s.nama_mk;
    box.append(time, topic, meta);
  });
}

function renderAll() {
  renderHeader();
  renderStats();
  renderDeadlines();
  renderCourses();
  renderSchedule();
}

// Notifikasi singkat
let toastTimer;
function toast(msg) {
  let el = document.querySelector(".toast");
  if (!el) {
    el = document.createElement("div");
    el.className = "toast";
    el.setAttribute("role", "status");
    document.body.appendChild(el);
  }
  el.textContent = msg;
  clearTimeout(toastTimer);
  toastTimer = setTimeout(() => el.remove(), 2200);
}

// Dialog tambah tugas
const dlg = $("dlg");
const form = $("form-add");

$("btn-add").addEventListener("click", () => {
  if (!courses.length) { toast("Tambahkan mata kuliah terlebih dahulu."); return; }
  form.reset();
  form.elements.course.innerHTML = courses.map((c) => `<option value="${c.id}"></option>`).join("");
  [...form.elements.course.options].forEach((o, i) => { o.textContent = courses[i].name; });
  $("form-error").hidden = true;
  dlg.showModal();
});
$("btn-cancel").addEventListener("click", () => dlg.close());

form.addEventListener("submit", async (e) => {
  e.preventDefault();
  const data = new FormData(form);
  try {
    await api("tugas.php", {
      method: "POST",
      body: {
        judul: data.get("title"),
        id_mk: Number(data.get("course")),
        deadline: data.get("due"),
        status: data.get("status"),
      },
    });
    dlg.close();
    await loadData();
    renderAll();
    toast("Tugas ditambahkan");
  } catch (err) {
    $("form-error").textContent = err.message;
    $("form-error").hidden = false;
  }
});

loadData()
  .then(renderAll)
  .catch((err) => toast(err.message));
