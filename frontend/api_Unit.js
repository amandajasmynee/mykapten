// ==============================
// UNITS API (port 8002)
// ==============================
const API_UNITS_BASE_URL = "http://localhost:8002/api/units";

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
      console.error("[units] FAIL", { url, status: res.status, body }); throw new Error(`[${res.status}] ${res.statusText}${body ? " - " + body : ""}`);
    }
    return await res.json();
  } finally { clearTimeout(to); }
}

// List + pagination
export async function getUnits(page = 1, perPage = 10) {
  const url = `${API_UNITS_BASE_URL}?page=${page}&per_page=${perPage}`;
  const result = await fetchJson(url);
  return {
    data: result.data || [],
    meta: result.meta || { current_page: 1, last_page: 1, total: 0, per_page: perPage, from: 1, to: 1 },
  };
}

// All (dropdown)
export async function getAllUnits() {
  const url = `${API_UNITS_BASE_URL}/all`;
  const result = await fetchJson(url);
  return { data: result.data || [] };
}

// CRUD
export async function createUnit(data) {
  return await fetchJson(API_UNITS_BASE_URL, { method: "POST", body: JSON.stringify(data) });
}
export async function updateUnit(id, data) {
  const url = `${API_UNITS_BASE_URL}/${id}`;
  return await fetchJson(url, { method: "PUT", body: JSON.stringify(data) }); // server juga support PATCH
}
export async function deleteUnit(id) {
  const url = `${API_UNITS_BASE_URL}/${id}`;
  const result = await fetchJson(url, { method: "DELETE" });
  return result.message;
}
