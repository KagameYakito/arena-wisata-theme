<?php get_header(); ?>

<!-- HERO DETAIL -->
<section class="bg-surface py-10 sm:py-14">
	<div class="max-w-7xl mx-auto px-4 sm:px-6 grid gap-8 lg:grid-cols-2 items-center">
		<div class="reveal">
			<h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 leading-tight">
				Pembinaan dan Sertifikasi Tenaga Kerja Bangunan Tinggi (TKBT) Tingkat 2 by KEMNAKER RI
			</h1>
			<div class="mt-4 inline-flex items-center gap-2 bg-accent/10 text-accent text-xs sm:text-sm font-semibold px-3 py-2 rounded-lg">
				<svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2 4 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-8-3zm-2 15-4-4 1.41-1.41L10 14.17l6.59-6.59L18 9l-8 8z"/></svg>
				Termasuk Sertifikat Kompetensi KEMNAKER RI (Lulus Ujian Evaluasi)
			</div>
			<div class="mt-6">
                <a href="<?php echo esc_url( home_url( '/pendaftaran/' ) ); ?>" class="inline-flex bg-brand hover:bg-brandDark text-white font-semibold px-6 py-3 rounded-full transition shadow-lg shadow-brand/20">
                    Daftar Pelatihan Sekarang
                </a>
			</div>
		</div>
		<div class="reveal">
			<img src="https://images.unsplash.com/photo-1521791136064-7986c2920216?auto=format&fit=crop&w=1200&q=80" alt="Peserta Pelatihan" class="w-full h-64 sm:h-80 object-cover rounded-2xl shadow-lg">
		</div>
	</div>
</section>

<!-- INFO BAR -->
<section class="border-y border-slate-100 bg-white">
	<div class="max-w-7xl mx-auto px-4 sm:px-6 py-5 grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm">
		<div class="flex items-center gap-3">
			<span class="w-10 h-10 grid place-items-center rounded-full bg-surface text-brand">
				<svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M19 4h-1V2h-2v2H8V2H6v2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm0 16H5V10h14v10z"/></svg>
			</span>
			<div><p class="text-slate-500 text-xs">Tanggal</p><p class="font-semibold text-slate-800">2 - 4 September 2026</p></div>
		</div>
		<div class="flex items-center gap-3">
			<span class="w-10 h-10 grid place-items-center rounded-full bg-surface text-brand">
				<svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M4 6h16v10H4V6zm2 12h12v2H6v-2z"/></svg>
			</span>
			<div><p class="text-slate-500 text-xs">Metode</p><p class="font-semibold text-slate-800">Tatap Muka (Offline)</p></div>
		</div>
		<div class="flex items-center gap-3">
			<span class="w-10 h-10 grid place-items-center rounded-full bg-surface text-brand">
				<svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a7 7 0 0 0-7 7c0 5.25 7 13 7 13s7-7.75 7-13a7 7 0 0 0-7-7zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5z"/></svg>
			</span>
			<div><p class="text-slate-500 text-xs">Lokasi</p><p class="font-semibold text-slate-800">Yogyakarta</p></div>
		</div>
	</div>
</section>

<!-- TAB NAVIGATION -->
<section class="bg-white border-b border-slate-100 sticky top-16 z-40">
	<div class="max-w-7xl mx-auto px-4 sm:px-6">
		<div class="flex gap-1 overflow-x-auto no-scrollbar" role="tablist">
			<?php
			$tabs = array(
				'overview' => 'Overview',
				'kurikulum' => 'Kurikulum',
				'persyaratan' => 'Persyaratan',
				'fasilitas' => 'Fasilitas',
				'method' => 'Training Method',
				'jadwal' => 'Jadwal',
			);
			foreach ( $tabs as $key => $label ) : ?>
			<button role="tab" data-tab="<?php echo esc_attr( $key ); ?>" class="tab-btn whitespace-nowrap px-4 py-3 text-sm font-semibold border-b-2 transition <?php echo $key === 'overview' ? 'border-brand text-brand' : 'border-transparent text-slate-500 hover:text-brand'; ?>">
				<?php echo esc_html( $label ); ?>
			</button>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- MAIN CONTENT (2 kolom) -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 py-10 grid gap-8 lg:grid-cols-3">
	<!-- KOLOM KIRI: Konten -->
	<div class="lg:col-span-2 space-y-10">

		<!-- OVERVIEW -->
		<div data-panel="overview" class="tab-panel">
			<h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 mb-4">Tentang Pelatihan</h2>
			<p class="text-sm sm:text-base text-slate-600 leading-relaxed">
				Terjatuh dari ketinggian adalah salah satu penyebab kematian paling umum di lokasi konstruksi. Pelatihan ini dirancang untuk menyediakan personel dengan kemampuan untuk mengenali potensi cedera serius saat bekerja di ketinggian, serta menentukan metode yang aman untuk meminimalkan risiko.
			</p>
		</div>

		<!-- KURIKULUM (Accordion) -->
		<div data-panel="kurikulum" class="tab-panel hidden">
			<h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 mb-4">Modul yang Dipelajari</h2>
			<div class="space-y-3">
				<div class="accordion rounded-xl border border-slate-200 overflow-hidden">
					<button class="accordion-toggle w-full flex items-center justify-between px-4 py-3 bg-surface font-semibold text-sm text-slate-800">
						Kelompok Dasar
						<svg class="accordion-icon w-4 h-4 transition-transform" viewBox="0 0 24 24" fill="currentColor"><path d="M7 14l5-5 5 5z"/></svg>
					</button>
					<div class="accordion-content px-4 py-3 space-y-2 text-sm text-slate-600">
						<p class="flex items-start gap-2"><svg class="w-4 h-4 text-accent shrink-0 mt-0.5" viewBox="0 0 24 24" fill="currentColor"><path d="M9 16.17 4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>Peraturan Perundang-undangan K3 dalam Pekerjaan Pada Ketinggian (2JP)</p>
						<p class="flex items-start gap-2"><svg class="w-4 h-4 text-accent shrink-0 mt-0.5" viewBox="0 0 24 24" fill="currentColor"><path d="M9 16.17 4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>Karakteristik Lantai Kerja Tetap dan Lantai Kerja Sementara (1JP)</p>
						<p class="flex items-start gap-2"><svg class="w-4 h-4 text-accent shrink-0 mt-0.5" viewBox="0 0 24 24" fill="currentColor"><path d="M9 16.17 4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>Alat Pencegah dan Penahan Jatuh Kolektif serta Alat Pembatas Gerak (1JP)</p>
						<p class="flex items-start gap-2"><svg class="w-4 h-4 text-accent shrink-0 mt-0.5" viewBox="0 0 24 24" fill="currentColor"><path d="M9 16.17 4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>Prinsip Penerapan Faktor Jatuh (JP)</p>
					</div>
				</div>
				<div class="accordion rounded-xl border border-slate-200 overflow-hidden">
					<button class="accordion-toggle w-full flex items-center justify-between px-4 py-3 bg-surface font-semibold text-sm text-slate-800">
						Kelompok Penunjang
						<svg class="accordion-icon w-4 h-4 transition-transform" viewBox="0 0 24 24" fill="currentColor"><path d="M7 14l5-5 5 5z"/></svg>
					</button>
					<div class="accordion-content px-4 py-3 space-y-2 text-sm text-slate-600">
						<p class="flex items-start gap-2"><svg class="w-4 h-4 text-accent shrink-0 mt-0.5" viewBox="0 0 24 24" fill="currentColor"><path d="M9 16.17 4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>Teori dan Praktik Upaya Penyelamatan dalam Keadaan Darurat (2JP)</p>
					</div>
				</div>
			</div>
		</div>

		<!-- PERSYARATAN -->
		<div data-panel="persyaratan" class="tab-panel hidden">
			<h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 mb-4">Persyaratan Peserta</h2>
			<ul class="space-y-2 text-sm text-slate-600">
				<?php foreach ( array( 'Berpendidikan sekurang-kurangnya berpendidikan SD', 'Berbadan sehat', 'Berkepribadian baik', 'Bekerja penuh di instansi yang bersangkutan' ) as $item ) : ?>
				<li class="flex items-start gap-2 rounded-lg border border-slate-100 px-4 py-3 bg-surface/50"><svg class="w-4 h-4 text-accent shrink-0 mt-0.5" viewBox="0 0 24 24" fill="currentColor"><path d="M9 16.17 4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><?php echo esc_html( $item ); ?></li>
				<?php endforeach; ?>
			</ul>
		</div>

		<!-- FASILITAS -->
		<div data-panel="fasilitas" class="tab-panel hidden">
			<h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 mb-4">Fasilitas</h2>
			<ul class="space-y-2 text-sm text-slate-600">
				<?php foreach ( array( 'Training Kit', 'Handout', 'Sertifikat', '1x Makan Siang & 2x Coffee Break', 'Souvenir' ) as $item ) : ?>
				<li class="flex items-start gap-2 rounded-lg border border-slate-100 px-4 py-3 bg-surface/50"><svg class="w-4 h-4 text-accent shrink-0 mt-0.5" viewBox="0 0 24 24" fill="currentColor"><path d="M9 16.17 4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><?php echo esc_html( $item ); ?></li>
				<?php endforeach; ?>
			</ul>
		</div>

		<!-- TRAINING METHOD -->
		<div data-panel="method" class="tab-panel hidden">
			<h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 mb-4">Training Method</h2>
			<ul class="space-y-2 text-sm text-slate-600">
				<?php foreach ( array( 'Pre Test', 'Presentation', 'Discussion', 'Case Study', 'Post Test', 'Evaluation' ) as $item ) : ?>
				<li class="flex items-start gap-2 rounded-lg border border-slate-100 px-4 py-3 bg-surface/50"><svg class="w-4 h-4 text-accent shrink-0 mt-0.5" viewBox="0 0 24 24" fill="currentColor"><path d="M9 16.17 4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><?php echo esc_html( $item ); ?></li>
				<?php endforeach; ?>
			</ul>
		</div>

		<!-- JADWAL (Tabel) -->
		<div data-panel="jadwal" class="tab-panel hidden">
			<h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 mb-4">Jadwal Pelatihan Tersedia</h2>
			<div class="overflow-x-auto rounded-xl border border-slate-200">
				<table class="w-full text-sm">
					<thead class="bg-navy text-white">
						<tr><th class="px-4 py-3 text-left font-semibold">Tanggal</th><th class="px-4 py-3 text-left font-semibold">Tempat</th><th class="px-4 py-3 text-left font-semibold">Kota</th></tr>
					</thead>
					<tbody class="divide-y divide-slate-100">
						<tr><td class="px-4 py-3">12 - 16 Agustus 2026</td><td class="px-4 py-3">-</td><td class="px-4 py-3">Yogyakarta</td></tr>
						<tr><td class="px-4 py-3">2 - 4 September 2026</td><td class="px-4 py-3">-</td><td class="px-4 py-3">Yogyakarta</td></tr>
					</tbody>
				</table>
			</div>
		</div>

	</div>

	<!-- KOLOM KANAN: Form Sticky -->
	<div class="lg:col-span-1">
		<div id="form-daftar" class="lg:sticky lg:top-24 rounded-2xl border border-slate-200 bg-white p-5 sm:p-6 shadow-sm">
			<h3 class="font-bold text-slate-900 mb-4">Daftar Sekarang</h3>
			<form class="space-y-4" id="daftar-form" novalidate>
				<div>
					<label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
					<input type="text" name="nama" required class="w-full px-3 py-2.5 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition" placeholder="Masukkan nama lengkap Anda">
				</div>
				<div>
					<label class="block text-xs font-semibold text-slate-700 mb-1">Nama Perusahaan <span class="text-red-500">*</span></label>
					<input type="text" name="perusahaan" required class="w-full px-3 py-2.5 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition" placeholder="Masukkan nama perusahaan">
				</div>
				<div>
					<label class="block text-xs font-semibold text-slate-700 mb-1">Email <span class="text-red-500">*</span></label>
					<input type="email" name="email" required class="w-full px-3 py-2.5 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition" placeholder="Masukkan email Anda">
				</div>
				<div>
					<label class="block text-xs font-semibold text-slate-700 mb-1">No Hp <span class="text-red-500">*</span></label>
					<input type="tel" name="hp" required class="w-full px-3 py-2.5 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition" placeholder="Masukkan nomor HP Anda">
				</div>
				<div>
					<label class="block text-xs font-semibold text-slate-700 mb-1">Judul Pelatihan <span class="text-red-500">*</span></label>
					<input type="text" name="judul" required class="w-full px-3 py-2.5 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition" placeholder="Masukkan judul pelatihan">
				</div>
				<div>
					<label class="block text-xs font-semibold text-slate-700 mb-1">Pesan <span class="text-red-500">*</span></label>
					<textarea name="pesan" rows="3" required class="w-full px-3 py-2.5 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition" placeholder="Tulis pesan Anda"></textarea>
				</div>
				<button type="submit" class="w-full bg-brand hover:bg-brandDark text-white font-semibold px-5 py-3 rounded-lg transition">Daftar Pelatihan Sekarang</button>
			</form>
		</div>
	</div>
</section>

<!-- RELATED -->
<section class="bg-surface py-12">
	<div class="max-w-7xl mx-auto px-4 sm:px-6">
		<h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 mb-6">Pelatihan yang Mungkin Anda Butuhkan</h2>
		<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
			<?php for ( $i = 0; $i < 3; $i++ ) : ?>
			<?php get_template_part( 'template-parts/card-pelatihan', null, array( 'title' => 'Pelatihan Ahli K3 Umum' ) ); ?>
			<?php endfor; ?>
		</div>
	</div>
</section>

<?php get_footer(); ?>