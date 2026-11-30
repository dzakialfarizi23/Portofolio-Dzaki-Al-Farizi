import './style.css'

/* ---------- Mode gelap / terang ---------- */
const root = document.documentElement

document.querySelectorAll('[data-theme-toggle]').forEach((btn) => {
  const sync = () => btn.setAttribute('aria-pressed', String(root.classList.contains('dark')))
  sync()
  btn.addEventListener('click', () => {
    const dark = root.classList.toggle('dark')
    try {
      localStorage.setItem('theme', dark ? 'dark' : 'light')
    } catch (e) {
      /* abaikan jika penyimpanan tidak tersedia */
    }
    sync()
  })
})

/* ---------- Hamburger menu (mobile) ---------- */
const hamburger = document.getElementById('hamburger')
const mobileMenu = document.getElementById('mobile-menu')

if (hamburger && mobileMenu) {
  const setMenu = (open) => {
    mobileMenu.classList.toggle('hidden', !open)
    hamburger.setAttribute('aria-expanded', String(open))
    hamburger.querySelector('[data-icon-open]').classList.toggle('hidden', open)
    hamburger.querySelector('[data-icon-close]').classList.toggle('hidden', !open)
  }

  hamburger.addEventListener('click', () =>
    setMenu(hamburger.getAttribute('aria-expanded') !== 'true'),
  )
  mobileMenu.querySelectorAll('a').forEach((a) => a.addEventListener('click', () => setMenu(false)))
  document.addEventListener('keydown', (e) => e.key === 'Escape' && setMenu(false))
}

/* ---------- Formulir kontak (validasi sisi klien; belum mengirim ke server) ---------- */
const form = document.getElementById('contact-form')
const status = document.getElementById('form-status')

if (form && status) {
  form.addEventListener('submit', (e) => {
    // Validasi atribut "required" dan type="email" sudah dijalankan browser sebelum event ini.
    e.preventDefault()
    status.textContent =
      'Terima kasih! Isian Anda valid. Pengiriman ke server akan diaktifkan pada milestone API.'
    status.classList.remove('hidden')
    form.reset()
  })
}

/* ---------- Tahun di footer ---------- */
const year = document.getElementById('year')
if (year) year.textContent = new Date().getFullYear()
