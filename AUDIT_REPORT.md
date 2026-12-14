### 5. Pemilihan 3 Masalah Prioritas

Berdasarkan hasil audit Lighthouse dan pengujian manual pada tampilan **Go Find Your MUA**, berikut adalah 3 masalah prioritas yang paling berdampak langsung terhadap pengalaman pengguna:

1. **Optimasi Ukuran & Dimensi Gambar Portofolio MUA (Kategori: Performance & Best Practices)**
   * **Temuan:** Gambar utama pada bagian *hero* (`KURASI MUA & BEAUTY STUDIO TARAKAN`) serta daftar portofolio MUA menggunakan resolusi tinggi tanpa kompresi modern (WebP) dan belum seluruhnya memiliki atribut `width`, `height`, maupun `loading="lazy"`.
   * **Dampak ke Pengguna:** Memperlambat waktu muat halaman (*Largest Contentful Paint*) terutama pada perangkat *mobile* dan berpotensi menyebabkan pergeseran tata letak (*layout shift*) saat gambar sedang dimuat.

2. **Rasio Kontras Teks Kecil Berwarna Pink Terang pada Latar Putih/Pastel (Kategori: Accessibility)**
   * **Temuan:** Beberapa label teks berukuran kecil seperti sub-judul `FACE & LOOK ARCHI/TECH • TARAKAN`, kategori `BEAUTY BLUEPRINT`, dan keterangan di bawah foto `KURASI MUA & BEAUTY STUDIO TARAKAN` menggunakan warna pink terang di atas latar terang sehingga rasio kontrasnya di bawah standar WCAG AA (4.5:1).
   * **Dampak ke Pengguna:** Menyulitkan keterbacaan bagi pengguna dengan keterbatasan penglihatan atau saat layar perangkat digunakan di luar ruangan dengan cahaya terang.

3. **Kelengkapan Atribut `alt` Deskriptif pada Elemen Gambar `<img>` (Kategori: Accessibility & SEO)**
   * **Temuan:** Beberapa elemen gambar (seperti logo `GYFM` dan foto ilustrasi layanan MUA) belum memiliki deskripsi `alt` yang kontekstual dan informatif.
   * **Dampak ke Pengguna:** Pengguna *screen reader* kehilangan informasi visual penting mengenai layanan yang ditawarkan, sekaligus mengurangi keterbacaan halaman oleh mesin pencari (SEO).