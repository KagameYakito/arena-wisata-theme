<?php
// [AI] Struktur kartu pelatihan
// [kamu] Sesuaikan judul/meta kalau ada data asli dari WP_Query nanti
$title    = $args['title']    ?? 'Pelatihan Ahli K3 Umum';
$badge    = $args['badge']    ?? 'Online';
$category = $args['category'] ?? 'K3 & Safety';
$location = $args['location'] ?? 'Yogyakarta';
$date     = $args['date']     ?? '12 September 2026';
?>
<a href="<?php echo esc_url( home_url( '/?p=1' ) ); ?>" class="block">
	<article class="reveal group bg-white rounded-xl shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all duration-300 p-4 flex gap-4 border border-slate-100">
		<div class="relative w-20 h-20 sm:w-24 sm:h-24 shrink-0 rounded-lg overflow-hidden bg-surface">
			<img src="https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=300&q=70" alt="<?php echo esc_attr( $title ); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
			<span class="absolute top-1 left-1 bg-brand text-white text-[10px] font-bold px-2 py-0.5 rounded-full"><?php echo esc_html( $badge ); ?></span>
		</div>
		<div class="flex-1 min-w-0">
			<h3 class="font-bold text-slate-800 text-sm sm:text-base leading-snug line-clamp-2 group-hover:text-brand transition-colors"><?php echo esc_html( $title ); ?></h3>
			<p class="text-xs text-slate-500 mt-1"><?php echo esc_html( $category ); ?> | <?php echo esc_html( $location ); ?></p>
			<p class="text-xs text-slate-400 mt-2 flex items-center gap-1">
				<svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor"><path d="M19 4h-1V2h-2v2H8V2H6v2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm0 16H5V10h14v10z"/></svg>
				<?php echo esc_html( $date ); ?>
			</p>
		</div>
	</article>
</a>