
const PROV_CITY_DATA = {
  "DKI Jakarta": ["Jakarta Pusat","Jakarta Utara","Jakarta Barat","Jakarta Selatan","Jakarta Timur"],
  "Jawa Barat": ["Bandung","Bekasi","Depok","Bogor","Cimahi"],
  "Jawa Tengah": ["Semarang","Solo","Magelang","Salatiga"],
  "DI Yogyakarta": ["Kota Yogyakarta","Sleman","Bantul","Kulon Progo","Gunungkidul"],
  "Jawa Timur": ["Surabaya","Malang","Sidoarjo","Gresik","Madiun"]
};

const BLOB_URL = URL.createObjectURL(new Blob([JSON.stringify(PROV_CITY_DATA)], {type:"application/json"}));

const $ = (sel, root=document) => root.querySelector(sel);

async function fetchJSON(url){
  const res = await fetch(url, { cache: "no-store" });
  if (!res.ok) throw new Error(`Fetch gagal (${res.status})`);
  return await res.json();
}
function normalizeProvCity(raw){
  if (!raw) return {};
  if (typeof raw === "object" && !Array.isArray(raw)) return raw;
  return {};
}

async function loadProvinsi(){
  const prov = $("#provinsi");
  if (!prov) return;
  try {
    const raw = await fetchJSON(BLOB_URL);
    const data = normalizeProvCity(raw);

    [...prov.querySelectorAll("option")].slice(1).forEach(o=>o.remove());
    Object.keys(data).forEach(p=>{
      const opt=document.createElement("option"); opt.value=p; opt.textContent=p;
      prov.appendChild(opt);
    });

    window.__PROV_CITY_CACHE__ = data;
  } catch(e){
    console.warn("Gagal memuat provinsi:", e);
  }
}

function fillKotaFromProv(provName){
  const kota = $("#kota");
  if (!kota) return;
  kota.innerHTML = '<option value="">Pilih kota/kab...</option>';
  const list = (window.__PROV_CITY_CACHE__||{})[provName] || [];
  list.forEach(k=>{
    const opt=document.createElement("option"); opt.value=k; opt.textContent=k;
    kota.appendChild(opt);
  });
}

$("#provinsi")?.addEventListener("change", (e)=> fillKotaFromProv(e.target.value));


const berkas = $("#berkas");
const preview = $("#previewImg");
berkas?.addEventListener("change", (e)=>{
  const f = e.target.files?.[0];
  if (!f || !preview) return;
  const url = URL.createObjectURL(f);
  preview.src = url;
  preview.classList.remove("d-none");
});


window.addEventListener("DOMContentLoaded", loadProvinsi);
