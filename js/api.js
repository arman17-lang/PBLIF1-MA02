const API_BASE = new URL("../api/", document.currentScript.src);

async function api(file, { method = "GET", id, body } = {}) {
    const url = new URL(file, API_BASE);
    if (id) url.searchParams.set("id", id);
    const sres = await fetch(url, { 
        method,
        headers: body ? { "Content-Type": "application/json" } : {},
        body: body ? JSON.stringify(body) : undefined
    });
    const data = await sres.json().catch(() => ({}));
    if (!sres.ok) throw new Error(data.error || `HTTP ${sres.status}`);
    return data;
}

function todayISO() {
    const d = new Date();
    return `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, "0")}-${String(d.getDate()).padStart(2, "0")}`;
}