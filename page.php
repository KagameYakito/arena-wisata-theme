<?php get_header(); ?>

<section class="min-h-[60vh] flex items-center justify-center bg-surface py-20">
	<div class="max-w-2xl mx-auto px-4 text-center reveal">
		<div class="inline-flex w-16 h-16 items-center justify-center rounded-full bg-brand/10 text-brand mb-6">
			<svg class="w-8 h-8" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
		</div>
		<h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 mb-3"><?php the_title(); ?></h1>
		<p class="text-slate-600 text-sm sm:text-base leading-relaxed">
			Halaman ini sedang dalam tahap pengembangan. Silakan kembali ke beranda untuk melihat pelatihan kami.
		</p>
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="inline-flex mt-8 bg-brand hover:bg-brandDark text-white font-semibold px-6 py-3 rounded-full transition shadow-lg shadow-brand/20">
			Kembali ke Beranda
		</a>
	</div>
</section>

<?php get_footer(); ?>