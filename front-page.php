<?php get_header(); ?>

<!-- HERO -->
<section class="relative min-h-[70vh] flex items-end text-white overflow-hidden">
	<img src="https://images.unsplash.com/photo-1541888946425-d81bb19240f5?auto=format&fit=crop&w=1600&q=80" alt="Program Pelatihan" class="absolute inset-0 w-full h-full object-cover">
	<div class="absolute inset-0 bg-gradient-to-t from-navy/90 via-navy/50 to-navy/30"></div>
	<div class="relative max-w-7xl mx-auto px-4 sm:px-6 py-16 w-full">
		<p class="reveal text-sm font-semibold text-brand mb-2">Program Pelatihan</p>
		<h1 class="reveal border-l-4 border-brand pl-4 text-3xl sm:text-4xl lg:text-5xl font-extrabold leading-tight max-w-3xl">
			Kembangkan Kompetensi, Siapkan Diri untuk Tantangan Profesional
		</h1>
		<div class="mt-8 flex flex-wrap gap-4">
			<a href="<?php echo esc_url( home_url( '/pendaftaran/' ) ); ?>" class="inline-flex bg-brand hover:bg-brandDark text-white font-semibold px-8 py-4 rounded-full transition shadow-lg shadow-brand/30 text-lg">
				Daftar Sekarang
			</a>
			<a href="#sertifikasi" class="inline-flex bg-white/10 hover:bg-white/20 backdrop-blur text-white font-semibold px-8 py-4 rounded-full transition border border-white/30 text-lg">
				Lihat Pelatihan
			</a>
		</div>
	</div>
</section>

<!-- SEARCH + FILTER -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 py-10">
	<form role="search" method="get" class="flex flex-col sm:flex-row gap-3">
		<div class="relative flex-1">
			<svg class="w-5 h-5 absolute left-4 top-1/2 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="currentColor"><path d="M15.5 14h-.79l-.28-.27a6.5 6.5 0 1 0-.7.7l.27.28v.79l5 4.99L20.49 19zM9.5 14A4.5 4.5 0 1 1 14 9.5 4.5 4.5 0 0 1 9.5 14z"/></svg>
			<input type="search" name="s" placeholder="Cari pelatihan atau kompetensi..." class="w-full pl-12 pr-4 py-3 rounded-full border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition">
		</div>
		<button type="submit" class="bg-brand hover:bg-brandDark text-white font-semibold px-6 py-3 rounded-full transition whitespace-nowrap">Cari Pelatihan</button>
	</form>
	<div class="flex flex-wrap gap-2 mt-4">
		<?php foreach ( array( 'Kategori', 'Metode', 'Sertifikasi', 'Lokasi', 'Urutan' ) as $chip ) : ?>
		<button class="filter-chip flex items-center gap-1 px-4 py-2 rounded-full border border-slate-200 bg-white text-sm font-medium hover:border-brand hover:text-brand transition" data-chip="<?php echo esc_attr( $chip ); ?>">
			<?php echo esc_html( $chip ); ?>
			<svg class="w-3 h-3" viewBox="0 0 24 24" fill="currentColor"><path d="M7 10l5 5 5-5z"/></svg>
		</button>
		<?php endforeach; ?>
	</div>
</section>

<!-- GRID SERTIFIKASI -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 py-8">
	<h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mb-6">Sertifikasi</h2>
	<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
		<?php
		for ( $i = 0; $i < 12; $i++ ) :
			$args = array( 'title' => $i === 0 ? 'Pembinaan dan Sertifikasi Tenaga Kerja Bangunan Tinggi ...' : 'Pelatihan Ahli K3 Umum' );
			get_template_part( 'template-parts/card-pelatihan', null, $args );
		endfor;
		?>
	</div>
	<nav class="flex items-center justify-center gap-2 mt-10" aria-label="Navigasi halaman">
		<button class="w-9 h-9 grid place-items-center rounded-full bg-brand text-white hover:bg-brandDark transition" aria-label="Sebelumnya"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M15.41 7.41 14 6l-6 6 6 6 1.41-1.41L10.83 12z"/></svg></button>
		<?php for ( $p = 1; $p <= 5; $p++ ) : ?>
		<button class="w-9 h-9 rounded-full text-sm font-semibold transition <?php echo $p === 2 ? 'bg-brand text-white' : 'bg-white text-slate-600 border border-slate-200 hover:border-brand hover:text-brand'; ?>"><?php echo $p; ?></button>
		<?php endfor; ?>
		<button class="w-9 h-9 grid place-items-center rounded-full bg-brand text-white hover:bg-brandDark transition" aria-label="Berikutnya"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M8.59 16.59 10 18l6-6-6-6-1.41 1.41L13.17 12z"/></svg></button>
	</nav>
</section>

<!-- GRID NON SERTIFIKASI -->
<section class="bg-gradient-to-br from-surface to-blue-100 py-12 mt-8">
	<div class="max-w-7xl mx-auto px-4 sm:px-6">
		<h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mb-6">Non Sertifikasi</h2>
		<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
			<?php for ( $i = 0; $i < 12; $i++ ) : ?>
			<?php get_template_part( 'template-parts/card-pelatihan', null, array( 'title' => 'Pelatihan Ahli K3 Umum' ) ); ?>
			<?php endfor; ?>
		</div>
		<nav class="flex items-center justify-center gap-2 mt-10" aria-label="Navigasi halaman">
			<button class="w-9 h-9 grid place-items-center rounded-full bg-brand text-white hover:bg-brandDark transition" aria-label="Sebelumnya"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M15.41 7.41 14 6l-6 6 6 6 1.41-1.41L10.83 12z"/></svg></button>
			<?php for ( $p = 1; $p <= 5; $p++ ) : ?>
			<button class="w-9 h-9 rounded-full text-sm font-semibold transition <?php echo $p === 2 ? 'bg-brand text-white' : 'bg-white text-slate-600 border border-slate-200 hover:border-brand hover:text-brand'; ?>"><?php echo $p; ?></button>
			<?php endfor; ?>
			<button class="w-9 h-9 grid place-items-center rounded-full bg-brand text-white hover:bg-brandDark transition" aria-label="Berikutnya"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M8.59 16.59 10 18l6-6-6-6-1.41 1.41L13.17 12z"/></svg></button>
		</nav>
	</div>
</section>

<?php get_footer(); ?>