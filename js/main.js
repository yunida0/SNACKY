// THEME SWITCHER (1 tombol, bergantian Dark / Light)
const btnTheme = document.getElementById("btnTheme");
const htmlEl = document.documentElement;

function getSavedTheme() {
  try {
    return localStorage.getItem("theme") || "light";
  } catch (e) {
    return "light";
  }
}

function saveTheme(theme) {
  try {
    localStorage.setItem("theme", theme);
  } catch (e) {
    // penyimpanan diblokir browser, abaikan saja
  }
}

function applyTheme(theme) {
  //manipulasi CSS: ganti atribut tema di elemen <html>
  htmlEl.setAttribute("data-bs-theme", theme);
  saveTheme(theme);

  //tombol menampilkan tema tujuan berikutnya
  if (btnTheme) {
    const keDark = theme === "light";
    btnTheme.querySelector("i").className = keDark ? "bi bi-moon-stars-fill" : "bi bi-sun-fill";
    btnTheme.title = keDark ? "Mode gelap" : "Mode terang";
  }
}

applyTheme(getSavedTheme());

if (btnTheme) {
  btnTheme.addEventListener("click", function () {
    applyTheme(htmlEl.getAttribute("data-bs-theme") === "dark" ? "light" : "dark");
  });
}

// TANGGAL & JAM (hanya di halaman yang punya #tanggal dan #jam)
function tampilWaktu() {
  const elTanggal = document.getElementById("tanggal");
  const elJam = document.getElementById("jam");
  if (!elTanggal || !elJam) return;

  const waktu = new Date();
  const hari = ["Minggu", "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu"];
  const bulan = [
    "Januari", "Februari", "Maret", "April", "Mei", "Juni",
    "Juli", "Agustus", "September", "Oktober", "November", "Desember",
  ];
  const jam = String(waktu.getHours()).padStart(2, "0");
  const menit = String(waktu.getMinutes()).padStart(2, "0");
  const detik = String(waktu.getSeconds()).padStart(2, "0");

  elTanggal.innerHTML =
    hari[waktu.getDay()] + ", " + waktu.getDate() + " " +
    bulan[waktu.getMonth()] + " " + waktu.getFullYear();
  elJam.innerHTML = "| " + jam + ":" + menit + ":" + detik;
}
tampilWaktu();
setInterval(tampilWaktu, 1000);

// SCROLL TO TOP
const backToTop = document.getElementById("backToTop");
if (backToTop) {
  window.addEventListener("scroll", function () {
    if (window.scrollY > 300) {
      backToTop.classList.remove("d-none");
    } else {
      backToTop.classList.add("d-none");
    }
  });
  backToTop.addEventListener("click", function () {
    window.scrollTo({ top: 0, behavior: "smooth" });
  });
}
