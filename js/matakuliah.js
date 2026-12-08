const STATUS = ["Belum Mulai", "Dikerjakan", "Selesai"];
const DEFAULT_NOTICE =
  "Mata kuliah yang masih memiliki tugas atau jadwal belajar tidak dapat dihapus; pindahkan atau hapus data terkait terlebih dahulu.";

// Diisi dari database (api/matkul.php dan api/tugas.php)
let courses = [];
let selectedId = null;
let editingId = null;
let showTasks = false;

const $ = (s) => document.querySelector(s);
const esc = (t) => String(t).replace(/[&<>"']/g, (c) => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c]));
const byId = (id) => courses.find((c) => c.id === id);

async function loadData() {
  const [mk, tg] = await Promise.all([api("matkul.php"), api("tugas.php")]);
  courses = mk.map((m) => ({
    id: m.id_mk, kode: m.kode_mk, nama: m.nama_mk, dosen: m.dosen, jadwal: m.jumlah_jadwal,
    tugas: tg.filter((t) => t.id_mk === m.id_mk).map((t) => ({ id: t.id_tugas, judul: t.judul, status: t.status })),
  }));
  if (!byId(selectedId)) selectedId = courses[0]?.id ?? null;
}

function setNotice(text, warn = false) {
  const n = $("#notice");
  n.textContent = text;
  n.classList.toggle("warn", warn);
}

function renderTable() {
  const body = $("#tbody");
  if (!courses.length) {
    body.innerHTML = '<tr><td class="empty" colspan="5">Belum ada mata kuliah. Pilih "+ Tambah mata kuliah" untuk memulai.</td></tr>';
  } else {
    body.innerHTML = courses.map((c) => `
      <tr data-id="${c.id}" class="${c.id === selectedId ? "selected" : ""}">
        <td class="kode">${esc(c.kode)}</td>
        <td>${esc(c.nama)}</td>
        <td>${esc(c.dosen)}</td>
        <td>${c.tugas.length}</td>
        <td>
          <button class="link" data-act="view">Lihat</button><span class="sep">·</span>
          <button class="link" data-act="edit">Edit</button><span class="sep">·</span>
          <button class="link" data-act="delete">Hapus</button>
        </td>
      </tr>`).join("");
  }
  $("#subtitle").textContent = `${courses.length} mata kuliah terdaftar · ${$("#subtitle").dataset.semester}.`;
}

function renderDetail() {
  const c = byId(selectedId);
  const box = $("#detail");
  if (!c) {
    box.innerHTML = '<p class="muted">Pilih "Lihat" pada salah satu mata kuliah untuk melihat detailnya.</p>';
    return;
  }
  const counts = STATUS.map((s) => [s, c.tugas.filter((t) => t.status === s).length]).filter(([, n]) => n > 0);
  const summary = c.tugas.length
    ? `${c.tugas.length} tugas: ${counts.map(([s, n]) => `${n} ${s}`).join(", ")} · ${c.jadwal} jadwal belajar terkait`
    : `Belum ada tugas · ${c.jadwal} jadwal belajar terkait`;
  const names = c.tugas.length ? c.tugas.map((t) => esc(t.judul)).join(" · ") : "Belum ada tugas";

  box.innerHTML = `
    <h3>Detail mata kuliah · ${esc(c.nama)}</h3>
    <div class="fields">
      <div><small>Kode mata kuliah</small><strong>${esc(c.kode)}</strong></div>
      <div><small>Nama mata kuliah</small><strong>${esc(c.nama)}</strong></div>
      <div><small>Dosen</small><strong>${esc(c.dosen)}</strong></div>
    </div>
    <p class="info">Tugas terkait: ${names}</p>
    <p class="info muted">${summary}</p>
    ${showTasks && c.tugas.length ? `<ul class="task-list">${c.tugas.map((t) =>
      `<li><a href="../tugas/detailtugas.php?id=${t.id}">${esc(t.judul)}</a><span class="tag">${t.status}</span></li>`).join("")}</ul>` : ""}
    <div class="actions">
      <button class="btn btn-primary" data-act="edit">Edit mata kuliah</button>
      <button class="btn" data-act="delete">Hapus mata kuliah</button>
      <button class="btn" data-act="tasks">${showTasks ? "Sembunyikan tugas" : "Lihat tugas terkait →"}</button>
    </div>`;
}

function render() { renderTable(); renderDetail(); }

function selectCourse(id) {
  selectedId = id;
  showTasks = false;
  const c = byId(id);
  setNotice(`${c.nama} dipilih. ${DEFAULT_NOTICE}`);
  render();
}

async function deleteCourse(id) {
  const c = byId(id);
  if (c.tugas.length || c.jadwal) {
    setNotice(`${c.nama} tidak dapat dihapus karena masih memiliki ${c.tugas.length} tugas dan ${c.jadwal} jadwal belajar. Pindahkan atau hapus data terkait terlebih dahulu.`, true);
    return;
  }
  if (!confirm(`Hapus mata kuliah ${c.nama}?`)) return;
  try {
    await api("matkul.php", { method: "DELETE", id });
    await loadData();
    setNotice(`${c.nama} dihapus.`);
    render();
  } catch (err) {
    setNotice(err.message, true);
  }
}

/* Dialog tambah / edit */
const dlg = $("#dlg");
function openForm(id = null) {
  editingId = id;
  const c = id ? byId(id) : null;
  $("#dlg-title").textContent = c ? "Edit mata kuliah" : "Tambah mata kuliah";
  $("#f-kode").value = c ? c.kode : "";
  $("#f-nama").value = c ? c.nama : "";
  $("#f-dosen").value = c && c.dosen !== "-" ? c.dosen : "";
  $("#form-error").hidden = true;
  dlg.showModal();
  $("#f-kode").focus();
}

$("#form").addEventListener("submit", async (e) => {
  e.preventDefault();
  const kode = $("#f-kode").value.trim().toUpperCase();
  const dosen = $("#f-dosen").value.trim();
  const nama = $("#f-nama").value.trim();
  const err = $("#form-error");
  let msg = "";
  if (!kode || !nama) msg = "Kode dan nama mata kuliah wajib diisi.";
  else if (courses.some((c) => c.kode === kode && c.id !== editingId)) msg = `Kode ${kode} sudah dipakai mata kuliah lain.`;
  if (msg) { err.textContent = msg; err.hidden = false; return; }

  const body = { kode_mk: kode, nama_mk: nama, dosen };
  try {
    if (editingId) {
      await api("matkul.php", { method: "PUT", id: editingId, body });
      setNotice(`${nama} berhasil diperbarui.`);
    } else {
      const saved = await api("matkul.php", { method: "POST", body });
      selectedId = saved.id_mk;
      setNotice(`${nama} berhasil ditambahkan.`);
    }
    showTasks = false;
    dlg.close();
    await loadData();
    render();
  } catch (ex) {
    err.textContent = ex.message;
    err.hidden = false;
  }
});
$("#btn-cancel").addEventListener("click", () => dlg.close());
$("#btn-add").addEventListener("click", () => openForm());

/* Klik pada tabel dan panel detail */
$("#tbody").addEventListener("click", (e) => {
  const tr = e.target.closest("tr[data-id]");
  if (!tr) return;
  const id = Number(tr.dataset.id);
  const act = e.target.dataset.act;
  if (act === "edit") { selectedId = id; render(); openForm(id); }
  else if (act === "delete") { deleteCourse(id); }
  else { selectCourse(id); }
});

$("#detail").addEventListener("click", (e) => {
  const act = e.target.dataset.act;
  if (!act || !selectedId) return;
  if (act === "edit") openForm(selectedId);
  if (act === "delete") deleteCourse(selectedId);
  if (act === "tasks") { showTasks = !showTasks; renderDetail(); }
});

/* Tanggal hari ini */
const today = new Date().toLocaleDateString("id-ID", { weekday: "long", day: "numeric", month: "long", year: "numeric" });
$("#today").textContent = today;
$("#foot-date").textContent = "Data per " + new Date().toLocaleDateString("id-ID", { day: "numeric", month: "short", year: "numeric" });

loadData()
  .then(render)
  .catch((err) => setNotice(err.message, true));