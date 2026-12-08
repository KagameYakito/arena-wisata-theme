# FRESH Consultant - Custom WordPress Theme

Tema WordPress custom yang dikembangkan untuk PT FRESH GALANG MANDIRI, perusahaan konsultan Keselamatan dan Kesehatan Kerja (K3). Website ini berfungsi sebagai company profile dan portal pendaftaran pelatihan.

## 🎥 Video Demo

[Link Video Demo Google Drive akan ditambahkan di sini]

## 🛠️ Tech Stack

- **CMS:** WordPress 7.1.5 (Custom Theme)
- **Backend:** PHP (Template Hierarchy, Custom Queries)
- **Styling:** Tailwind CSS (via CDN) + Custom CSS
- **Frontend Logic:** Vanilla JavaScript (Multi-step form, pagination, toast notifications)
- **Local Dev Environment:** MAMP

## ✨ Fitur Utama

- **Form Pendaftaran Multi-step:** 3 langkah dengan progress bar, validasi real-time, dan sticky sidebar.
- **Halaman Detail Pelatihan:** Tab menu interaktif (Overview, Kurikulum, Instruktur) dengan sticky registration form.
- **Pagination Interaktif:** Navigasi kartu pelatihan tanpa reload halaman.
- **Responsive Design:** Layout adaptif untuk desktop, tablet, dan mobile (mobile-first approach).
- **Micro-interactions:** Fade-up animations on scroll, hover effects, dan toast notifications untuk feedback user.

## 📦 Cara Setup Lokal

Karena ini adalah custom theme WordPress, Anda perlu menginstalnya di dalam environment WordPress lokal (seperti MAMP, XAMPP, atau LocalWP).

1. **Clone repository ini** ke dalam folder `wp-content/themes/` di instalasi WordPress Anda:

	cd /path/to/wordpress/wp-content/themes
	git clone https://github.com/KagameYakito/arena-wisata-theme.git

2. **Aktifkan Tema:** Masuk ke **WP Admin → Appearance → Themes**, lalu aktifkan "FRESH Consultant Theme".

3. **Buat Halaman (Pages):** Buat halaman baru di **WP Admin → Pages** dengan judul dan slug berikut:
	- Tentang Kami (`tentang-kami`)
	- Artikel (`artikel`)
	- Aktivitas (`aktivitas`)
	- Kontak (`kontak`)
	- Pendaftaran (`pendaftaran`) — isi dengan blok Custom HTML untuk form multi-step (kode referensi ada di `page-pendaftaran.php`).

4. **Konfigurasi Homepage:** Masuk ke **Settings → Reading**, set "Your homepage displays" ke **A static page**, lalu pilih halaman "Beranda".

5. **Konfigurasi Permalink:**
	- Untuk **Local Development (MAMP default):** gunakan format **Plain** (`?page_id=XX`) di **Settings → Permalinks** jika server lokal tidak mendukung `mod_rewrite`.
	- Untuk **Production:** gunakan format **Post name** (`/%postname%/`) untuk URL yang lebih SEO-friendly.

## 📁 Struktur Folder

	arena-wisata-theme/
	├── assets/
	│   ├── css/
	│   │   └── custom.css
	│   └── js/
	│       └── main.js
	├── template-parts/
	│   └── card-pelatihan.php
	├── footer.php
	├── front-page.php
	├── functions.php
	├── header.php
	├── index.php
	├── page-pendaftaran.php
	├── page.php
	├── single.php
	├── style.css
	└── README.md

## 🤖 Transparansi Penggunaan AI

Dalam pengembangan proyek ini, saya menggunakan **Qwen (AI Assistant)** sebagai alat bantu untuk mempercepat proses development. Berikut adalah pembagian peran yang jelas:

**Peran AI:**
- Men-generate boilerplate struktur file tema WordPress.
- Membantu menulis utility classes Tailwind CSS untuk styling cepat.
- Membantu debugging masalah routing dan template hierarchy.

**Peran Saya (Developer):**
- Merancang arsitektur UX (alur multi-step form, logika sticky sidebar, sistem toast).
- Menulis dan mereview logika JavaScript murni (vanilla JS) untuk interaktivitas.
- Mengintegrasikan kode ke dalam struktur tema WordPress dan memastikan kompatibilitas.
- Menulis seluruh konten website (copywriting halaman Tentang Kami, Artikel, dll).
- Melakukan testing, debugging, dan perbaikan responsive design di environment lokal.

AI digunakan sebagai *coding assistant*, bukan pengganti. Saya memahami dan bertanggung jawab penuh atas setiap baris kode yang ada di repository ini.

## 👨‍💻 Author

**Gabriel Arelius Rahadhyan**
- GitHub: [@KagameYakito](https://github.com/KagameYakito)