<?php
/**
 * Template khusus untuk halaman "Pendaftaran" (slug: pendaftaran)
 * Multi-step form + sidebar sticky
 */
get_header();
?>

<section class="bg-surface py-10 sm:py-14">
	<div class="max-w-7xl mx-auto px-4 sm:px-6">
		<div class="reveal">
			<h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 mb-2">Pendaftaran Pelatihan</h1>
			<div class="w-20 h-1 bg-brand rounded-full"></div>
		</div>
	</div>
</section>

<section class="py-10 sm:py-14">
	<div class="max-w-7xl mx-auto px-4 sm:px-6 grid lg:grid-cols-3 gap-8">

		<!-- KOLOM KIRI: FORM MULTI-STEP -->
		<div class="lg:col-span-2">
			<div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">

				<!-- STEP INDICATOR -->
				<div class="flex items-center justify-between mb-2">
					<?php
					$steps = array(
						array('n' => 1, 'label' => 'Data Diri'),
						array('n' => 2, 'label' => 'Detail Pelatihan'),
						array('n' => 3, 'label' => 'Konfirmasi'),
					);
					foreach ( $steps as $i => $s ) : ?>
					<div class="flex items-center <?php echo $i === 0 ? '' : 'flex-1'; ?>">
						<div class="step-dot flex flex-col items-center text-center">
							<span class="step-circle w-10 h-10 grid place-items-center rounded-full font-bold text-sm transition-all duration-300 <?php echo $s['n'] === 1 ? 'bg-brand text-white' : 'bg-slate-200 text-slate-500'; ?>" data-step="<?php echo $s['n']; ?>"><?php echo $s['n']; ?></span>
							<span class="step-label mt-2 text-xs font-semibold <?php echo $s['n'] === 1 ? 'text-brand' : 'text-slate-400'; ?>"><?php echo $s['label']; ?></span>
						</div>
						<?php if ( $i < count( $steps ) - 1 ) : ?>
						<div class="step-line flex-1 h-1 bg-slate-200 rounded-full mx-2 mt-[-1.5rem] transition-all duration-500" data-line="<?php echo $s['n']; ?>"></div>
						<?php endif; ?>
					</div>
					<?php endforeach; ?>
				</div>

				<!-- PROGRESS BAR -->
				<div class="h-1.5 bg-slate-100 rounded-full overflow-hidden mt-6 mb-8">
					<div id="progress-bar" class="h-full bg-brand rounded-full transition-all duration-500" style="width: 33.33%"></div>
				</div>

				<form id="daftar-multi" novalidate>

					<!-- STEP 1: DATA DIRI -->
					<div class="step-panel" data-panel="1">
						<h2 class="text-lg font-bold text-slate-900 mb-1">Langkah 1 dari 3: Data Diri</h2>
						<p class="text-sm text-slate-500 mb-6">Masukkan informasi diri Anda.</p>
						<div class="grid sm:grid-cols-2 gap-4">
							<div class="sm:col-span-2">
								<label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
								<input type="text" name="nama" required class="w-full px-4 py-3 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition" placeholder="Masukkan nama lengkap">
							</div>
							<div>
								<label class="block text-xs font-semibold text-slate-700 mb-1">Email <span class="text-red-500">*</span></label>
								<input type="email" name="email" required class="w-full px-4 py-3 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition" placeholder="email@contoh.com">
							</div>
							<div>
								<label class="block text-xs font-semibold text-slate-700 mb-1">No Hp <span class="text-red-500">*</span></label>
								<input type="tel" name="hp" required class="w-full px-4 py-3 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition" placeholder="08xxxxxxxxxx">
							</div>
							<div class="sm:col-span-2">
								<label class="block text-xs font-semibold text-slate-700 mb-1">Nama Perusahaan <span class="text-red-500">*</span></label>
								<input type="text" name="perusahaan" required class="w-full px-4 py-3 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition" placeholder="Masukkan nama perusahaan">
							</div>
						</div>
					</div>

					<!-- STEP 2: DETAIL PELATIHAN -->
					<div class="step-panel hidden" data-panel="2">
						<h2 class="text-lg font-bold text-slate-900 mb-1">Langkah 2 dari 3: Detail Pelatihan</h2>
						<p class="text-sm text-slate-500 mb-6">Pilih pelatihan yang Anda butuhkan.</p>
						<div class="grid sm:grid-cols-2 gap-4">
							<div class="sm:col-span-2">
								<label class="block text-xs font-semibold text-slate-700 mb-1">Jenis Pelatihan <span class="text-red-500">*</span></label>
								<select name="jenis" required class="w-full px-4 py-3 rounded-lg border border-slate-200 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition">
									<option value="">-- Pilih Pelatihan --</option>
									<option value="Ahli K3 Umum">Ahli K3 Umum</option>
									<option value="TKBT Tingkat 2">TKBT Tingkat 2</option>
									<option value="Ahli K3 Konstruksi">Ahli K3 Konstruksi</option>
									<option value="First Aider">First Aider</option>
								</select>
							</div>
							<div>
								<label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal <span class="text-red-500">*</span></label>
								<input type="date" name="tanggal" required class="w-full px-4 py-3 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition">
							</div>
							<div>
								<label class="block text-xs font-semibold text-slate-700 mb-1">Jumlah Peserta <span class="text-red-500">*</span></label>
								<input type="number" name="jumlah" min="1" required class="w-full px-4 py-3 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition" placeholder="1">
							</div>
							<div class="sm:col-span-2">
								<label class="block text-xs font-semibold text-slate-700 mb-2">Metode <span class="text-red-500">*</span></label>
								<div class="flex flex-wrap gap-3">
									<label class="flex items-center gap-2 px-4 py-2.5 rounded-lg border border-slate-200 cursor-pointer hover:border-brand transition">
										<input type="radio" name="metode" value="Offline" required class="accent-brand"> <span class="text-sm">Tatap Muka</span>
									</label>
									<label class="flex items-center gap-2 px-4 py-2.5 rounded-lg border border-slate-200 cursor-pointer hover:border-brand transition">
										<input type="radio" name="metode" value="Online" class="accent-brand"> <span class="text-sm">Online</span>
									</label>
									<label class="flex items-center gap-2 px-4 py-2.5 rounded-lg border border-slate-200 cursor-pointer hover:border-brand transition">
										<input type="radio" name="metode" value="Hybrid" class="accent-brand"> <span class="text-sm">Hybrid</span>
									</label>
								</div>
							</div>
						</div>
					</div>

					<!-- STEP 3: KONFIRMASI -->
					<div class="step-panel hidden" data-panel="3">
						<h2 class="text-lg font-bold text-slate-900 mb-1">Langkah 3 dari 3: Konfirmasi</h2>
						<p class="text-sm text-slate-500 mb-6">Periksa kembali data Anda sebelum mendaftar.</p>
						<div class="rounded-xl border border-slate-200 bg-surface/50 p-5 space-y-3 text-sm" id="review-box">
							<div class="flex justify-between border-b border-slate-100 pb-2"><span class="text-slate-500">Nama</span><span class="font-semibold text-slate-800" data-review="nama">-</span></div>
							<div class="flex justify-between border-b border-slate-100 pb-2"><span class="text-slate-500">Email</span><span class="font-semibold text-slate-800" data-review="email">-</span></div>
							<div class="flex justify-between border-b border-slate-100 pb-2"><span class="text-slate-500">No Hp</span><span class="font-semibold text-slate-800" data-review="hp">-</span></div>
							<div class="flex justify-between border-b border-slate-100 pb-2"><span class="text-slate-500">Perusahaan</span><span class="font-semibold text-slate-800" data-review="perusahaan">-</span></div>
							<div class="flex justify-between border-b border-slate-100 pb-2"><span class="text-slate-500">Pelatihan</span><span class="font-semibold text-slate-800" data-review="jenis">-</span></div>
							<div class="flex justify-between border-b border-slate-100 pb-2"><span class="text-slate-500">Tanggal</span><span class="font-semibold text-slate-800" data-review="tanggal">-</span></div>
							<div class="flex justify-between border-b border-slate-100 pb-2"><span class="text-slate-500">Peserta</span><span class="font-semibold text-slate-800" data-review="jumlah">-</span></div>
							<div class="flex justify-between"><span class="text-slate-500">Metode</span><span class="font-semibold text-slate-800" data-review="metode">-</span></div>
						</div>
						<label class="flex items-start gap-3 mt-6 text-sm text-slate-600 cursor-pointer">
							<input type="checkbox" name="setuju" required class="mt-0.5 accent-brand">
							<span>Saya menyetujui syarat &amp; ketentuan yang berlaku.</span>
						</label>
					</div>

					<!-- NAVIGASI TOMBOL -->
					<div class="flex items-center justify-between gap-3 mt-8 pt-6 border-t border-slate-100">
						<button type="button" id="btn-prev" class="hidden items-center gap-2 px-6 py-3 rounded-lg border border-slate-200 text-sm font-semibold text-slate-600 hover:bg-surface transition">
							<svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M15.41 7.41 14 6l-6 6 6 6 1.41-1.41L10.83 12z"/></svg>
							Kembali
						</button>
						<button type="button" id="btn-next" class="ml-auto inline-flex items-center gap-2 bg-brand hover:bg-brandDark text-white px-6 py-3 rounded-lg text-sm font-semibold transition shadow-lg shadow-brand/20">
							Lanjut
							<svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M8.59 16.59 10 18l6-6-6-6-1.41 1.41L13.17 12z"/></svg>
						</button>
						<button type="submit" id="btn-submit" class="hidden ml-auto inline-flex items-center gap-2 bg-accent hover:bg-green-700 text-white px-6 py-3 rounded-lg text-sm font-semibold transition shadow-lg shadow-accent/20">
							Daftar Sekarang
							<svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M9 16.17 4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
						</button>
					</div>

				</form>
			</div>
		</div>

		<!-- KOLOM KANAN: SIDEBAR STICKY -->
		<div class="lg:col-span-1">
			<div class="lg:sticky lg:top-24 space-y-4">
				<div class="bg-navy text-white rounded-2xl p-6 shadow-lg">
					<h3 class="font-bold text-lg mb-4">Ringkasan Pendaftaran</h3>
					<p class="text-sm text-slate-300 leading-relaxed mb-4">Lengkapi 3 langkah untuk mendaftar. Data Anda aman dan hanya digunakan untuk keperluan pelatihan.</p>
					<ul class="space-y-2 text-sm">
						<li class="flex items-center gap-2"><span class="w-5 h-5 grid place-items-center rounded-full bg-accent/20 text-accent"><svg class="w-3 h-3" viewBox="0 0 24 24" fill="currentColor"><path d="M9 16.17 4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg></span> Sertifikat resmi KEMNAKER</li>
						<li class="flex items-center gap-2"><span class="w-5 h-5 grid place-items-center rounded-full bg-accent/20 text-accent"><svg class="w-3 h-3" viewBox="0 0 24 24" fill="currentColor"><path d="M9 16.17 4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg></span> Instruktur bersertifikat</li>
						<li class="flex items-center gap-2"><span class="w-5 h-5 grid place-items-center rounded-full bg-accent/20 text-accent"><svg class="w-3 h-3" viewBox="0 0 24 24" fill="currentColor"><path d="M9 16.17 4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg></span> Materi &amp; fasilitas lengkap</li>
					</ul>
				</div>
				<div class="bg-white rounded-2xl border border-slate-200 p-6">
					<h4 class="font-bold text-slate-900 mb-3">Butuh Bantuan?</h4>
					<p class="text-sm text-slate-600 mb-2">(0274) 422-1986</p>
					<p class="text-sm text-slate-600">fresh_consultant@yahoo.com</p>
				</div>
			</div>
		</div>

	</div>
</section>

<?php get_footer(); ?>