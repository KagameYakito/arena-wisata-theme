<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
	<script src="https://cdn.tailwindcss.com"></script>
	<script>
		tailwind.config = {
			theme: { extend: {
				colors: { brand:'#1d4ed8', brandDark:'#1e40af', navy:'#0a1430', accent:'#16a34a', surface:'#f5f7fb' },
				fontFamily: { sans: ['"Plus Jakarta Sans"','sans-serif'] }
			} }
		};
	</script>
</head>
<body <?php body_class( 'font-sans text-slate-800 antialiased' ); ?>>
<a href="#main" class="sr-only focus:not-sr-only">Lewati ke konten</a>
<header class="sticky top-0 z-50 bg-white/95 backdrop-blur border-b border-slate-100">
	<div class="max-w-7xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="leading-none">
			<span class="block text-brand font-extrabold tracking-wide">FRESH</span>
			<span class="block text-navy font-bold italic text-sm">consultant</span>
		</a>
		<nav class="hidden lg:flex items-center gap-6 text-sm font-medium">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-brand">Beranda</a>
			<a href="<?php echo esc_url( get_permalink( get_page_by_path( 'tentang-kami' ) ) ); ?>" class="hover:text-brand">Tentang Kami</a>
			<div class="relative group">
				<button class="flex items-center gap-1 hover:text-brand">Pelatihan
					<svg class="w-3 h-3" viewBox="0 0 24 24" fill="currentColor"><path d="M7 10l5 5 5-5z"/></svg>
				</button>
				<div class="absolute left-0 mt-2 w-44 bg-white rounded-lg shadow-lg border border-slate-100 opacity-0 pointer-events-none group-hover:opacity-100 group-hover:pointer-events-auto transition">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>#sertifikasi" class="block px-4 py-2 text-sm hover:bg-surface">Sertifikasi</a>
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>#non-sertifikasi" class="block px-4 py-2 text-sm hover:bg-surface">Non Sertifikasi</a>
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="block px-4 py-2 text-sm hover:bg-surface">Jadwal</a>
				</div>
			</div>
			<a href="<?php echo esc_url( get_permalink( get_page_by_path( 'artikel' ) ) ); ?>" class="hover:text-brand">Artikel</a>
			<a href="<?php echo esc_url( get_permalink( get_page_by_path( 'aktivitas' ) ) ); ?>" class="hover:text-brand">Aktivitas</a>
			<a href="<?php echo esc_url( get_permalink( get_page_by_path( 'kontak' ) ) ); ?>" class="hover:text-brand">Kontak</a>
		</nav>
		<div class="flex items-center gap-3">
			<button aria-label="Cari" class="w-9 h-9 grid place-items-center rounded-full border border-slate-200 hover:bg-surface">
				<svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M15.5 14h-.79l-.28-.27a6.5 6.5 0 1 0-.7.7l.27.28v.79l5 4.99L20.49 19zM9.5 14A4.5 4.5 0 1 1 14 9.5 4.5 4.5 0 0 1 9.5 14z"/></svg>
			</button>
			<a href="<?php echo esc_url( get_permalink( get_page_by_path( 'pendaftaran' ) ) ); ?>" class="hidden sm:inline-flex bg-brand hover:bg-brandDark text-white text-sm font-semibold px-5 py-2.5 rounded-full transition">Hubungi Kami</a>
			<button id="navToggle" aria-label="Menu" aria-expanded="false" class="lg:hidden w-10 h-10 grid place-items-center rounded-md border border-slate-200">
				<svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M3 6h18v2H3zM3 11h18v2H3zM3 16h18v2H3z"/></svg>
			</button>
		</div>
	</div>
	<div id="navMobile" class="lg:hidden hidden border-t border-slate-100 bg-white px-4 py-3 space-y-1 text-sm font-medium">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="block py-2">Beranda</a>
		<a href="<?php echo esc_url( get_permalink( get_page_by_path( 'tentang-kami' ) ) ); ?>" class="block py-2">Tentang Kami</a>
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>#sertifikasi" class="block py-2">Pelatihan</a>
		<a href="<?php echo esc_url( get_permalink( get_page_by_path( 'artikel' ) ) ); ?>" class="block py-2">Artikel</a>
		<a href="<?php echo esc_url( get_permalink( get_page_by_path( 'aktivitas' ) ) ); ?>" class="block py-2">Aktivitas</a>
		<a href="<?php echo esc_url( get_permalink( get_page_by_path( 'kontak' ) ) ); ?>" class="block py-2">Kontak</a>
		<a href="<?php echo esc_url( get_permalink( get_page_by_path( 'pendaftaran' ) ) ); ?>" class="block mt-2 bg-brand text-white text-center font-semibold px-5 py-2.5 rounded-full">Hubungi Kami</a>
	</div>
</header>
<main id="main">