// Helper bersama untuk memanggil api/*.php. Dimuat sebelum script halaman.
const API_BASE = new URL("../api/", document.currentScript.src);

async function api(file, { method = "GET", id, body } = {}) {
  const url = new URL(file, API_BASE);
  if (id) url.searchParams.set("id", id);
  const res = await fetch(url, {
    method,
    headers: body ? { "Content-Type": "application/json" } : {},
    body: body ? JSON.stringify(body) : undefined,
  });
  const data = await res.json().catch(() => ({}));
  if (!res.ok) throw new Error(data.error || `Permintaan gagal (${res.status}).`);
  return data;
}

// Tanggal hari ini dalam format YYYY-MM-DD (waktu lokal).
function todayISO() {
  const d = new Date();
  return `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, "0")}-${String(d.getDate()).padStart(2, "0")}`;
}
