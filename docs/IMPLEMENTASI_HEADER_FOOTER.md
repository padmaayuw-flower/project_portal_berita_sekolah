# Implementasi Header & Footer

## Ringkasan
- Header: navigasi utama, dropdown kategori, pencarian, CTA, dark mode, menu mobile.
- Footer: 4 kolom (brand, tautan, kategori, newsletter), CTA sekunder, sosial, back-to-top.

## File yang Diubah
- `resources/views/layouts/partials/navigation.blade.php`
- `resources/views/layouts/partials/footer.blade.php`

## Spesifikasi Header
- Struktur desktop: brand kiri, menu utama, dropdown kategori, pencarian, CTA `Langganan`, dark mode toggle.
- Struktur mobile: tombol hamburger menampilkan menu dan form pencarian.
- Indikator aktif: menggunakan `request()->routeIs(...)` dan `aria-current="page"`.
- Pencarian: form `GET` ke `route('search')` dengan input `name="q"`.
- Dropdown kategori: kueri ringan `Category::select('name','slug')->orderBy('name')`.
- Aksesibilitas: `role="search"`, `aria-label`, `aria-expanded`, escape dengan `@keydown.escape`.

## Spesifikasi Footer
- Kolom brand: deskripsi singkat dan ikon sosial dengan `aria-label`.
- Kolom tautan: link penting dan admin dashboard bila `@auth`.
- Kolom kategori: hingga 8 kategori populer.
- Kolom newsletter: form `POST` ke `route('subscribe')` beserta `@csrf`, input bertanda `label sr-only`.
- CTA sekunder: `Ajukan Berita` ke halaman kontak.
- Back-to-top: ditangani oleh `public/js/footer-enhancements.js`.

## Aksesibilitas (WCAG)
- Fokus dan kontras terjaga melalui kelas Tailwind, `aria-label`, `aria-current`, `aria-expanded`.
- Skip-to-content sudah ada di `layouts/app.blade.php`.
- Dropdown dan menu mobile dapat ditutup dengan Escape.

## Performa
- Query kategori `select(...)` untuk mengurangi payload.
- Komponen ringan berbasis Alpine.js; tidak ada JS tambahan di header.
- Back-to-top diinisiasi sekali dan lazy interaksi.

## Responsif
- Breakpoints Tailwind (`md`, `lg`) untuk menyembunyikan/menampilkan elemen.
- Pencarian disederhanakan di mobile.

## Kustomisasi
- Tambah/hapus item menu di `navigation.blade.php`.
- Ubah CTA dan ikon sosial di footer sesuai brand.
- Ganti brand logo: ubah node brand menjadi `<img src="/images/logo.svg" alt="Brand" ...>` bila aset tersedia.

## Validasi
- Jalankan `npm run build` untuk memastikan aset Vite berhasil dibangun.
- Periksa navigasi, dropdown, pencarian, dan form newsletter di desktop & mobile.

