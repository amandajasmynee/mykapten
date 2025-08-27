// ==============================
// HARGA PAKET API (port 8003)
// ==============================
const API_PAKET_BASE_URL = "http://localhost:8003/api/harga-paket";

// Helpers
const TIMEOUT_MS = 15000;
function withTs(url) { const sep = url.includes("?") ? "&" : "?"; return `${url}${sep}_ts=${Date.now()}`; }
async function fetchJson(url, opts = {}) {
  const controller = new AbortController();
  const to = setTimeout(() => controller.abort(), opts.timeout ?? TIMEOUT_MS);
  const isGet = !opts.method || opts.method.toUpperCase() === "GET";
  const headers = new Headers(opts.headers || {});
  headers.set("Accept", "application/json");
  if (!isGet && !headers.has("Content-Type")) headers.set("Content-Type", "application/json");
  try {
    const res = await fetch(withTs(url), { cache: "no-store", ...opts, headers, signal: controller.signal });
    if (!res.ok) {
      let body = ""; try { const ct = res.headers.get("content-type") || ""; body = ct.includes("application/json") ? JSON.stringify(await res.json()) : await res.text(); } catch {}
      console.error("[paket] FAIL", { url, status: res.status, body }); throw new Error(`[${res.status}] ${res.statusText}${body ? " - " + body : ""}`);
    }
    return await res.json();
  } finally { clearTimeout(to); }
}

// helper flag aktif/enabled di response paket
function isEnabledFlag(p) {
  const v = p?.enable ?? p?.enabled ?? p?.is_enable ?? p?.is_enabled ?? p?.active ?? p?.is_active ?? p?.aktif ?? p?.status;
  if (typeof v === "boolean") return v;
  if (typeof v === "number") return v === 1;
  if (typeof v === "string") { const s = v.trim().toLowerCase(); return ["1","true","on","yes","enable","enabled","active","aktif"].includes(s); }
  return false;
}

// List + pagination
export async function getHargaPaket(page = 1, perPage = 10) {
  const url = `${API_PAKET_BASE_URL}?page=${page}&per_page=${perPage}`;
  try {
    const result = await fetchJson(url);
    return { data: result.data || [], current_page: result.current_page || 1, last_page: result.last_page || 1, total: result.total || 0 };
  } catch (e) {
    console.error("Kesalahan jaringan/server:", e);
    return { data: [], current_page: 1, last_page: 1, total: 0 };
  }
}

// All (enabled only)
export async function getAllHargaPaket() {
  const url = `${API_PAKET_BASE_URL}/all`;
  const result = await fetchJson(url);
  const all = result.data || result || [];
  return { data: (Array.isArray(all) ? all : []).filter(isEnabledFlag) };
}
// alias
export async function getAllHargaPaketEnabled() { return getAllHargaPaket(); }

// Single
export async function getSingleHargaPaket(id) {
  const url = `${API_PAKET_BASE_URL}/${id}`;
  const result = await fetchJson(url);
  return result.data || result;
}

// CRUD
export async function createHargaPaket(data) {
  return await fetchJson(API_PAKET_BASE_URL, { method: "POST", body: JSON.stringify(data) });
}
export async function updateHargaPaket(id, data) {
  const url = `${API_PAKET_BASE_URL}/${id}`;
  return await fetchJson(url, { method: "PUT", body: JSON.stringify(data) });
}
export async function deleteHargaPaket(id) {
  const url = `${API_PAKET_BASE_URL}/${id}`;
  const result = await fetchJson(url, { method: "DELETE" });
  return result.message;
}
