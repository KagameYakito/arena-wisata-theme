<?php get_header(); ?>

<section class="bg-surface py-10 sm:py-14">
	<div class="max-w-7xl mx-auto px-4 sm:px-6">
		<div class="reveal">
			<h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 mb-2"><?php the_title(); ?></h1>
			<div class="w-20 h-1 bg-brand rounded-full"></div>
		</div>
	</div>
</section>

<section class="py-10 sm:py-14">
	<div class="max-w-4xl mx-auto px-4 sm:px-6">
		<div class="entry-content reveal">
			<?php the_content(); ?>
		</div>
	</div>
</section>

<?php get_footer(); ?>