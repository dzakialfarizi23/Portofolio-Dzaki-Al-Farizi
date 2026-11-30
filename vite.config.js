import { defineConfig } from 'vite'

export default defineConfig({
  // Path relatif agar hasil build (dist/) tetap jalan jika di-host di sub-folder (mis. GitHub Pages)
  base: './',
})
