<section class="py-5">
	<div class="container">
		<div class="section-title">
			<h2>Songs</h2>
		</div>

		<!-- Add Song Form -->
		<div class="row justify-content-center mb-5">
			<div class="col-lg-6">
				<div class="thor-card p-4">
					<h4 style="color: var(--color-gold);">Song Toevoegen</h4>
					<div class="gold-divider mb-3" style="margin: 0;"></div>
					<form action="<?php echo URL; ?>songs/addsong" method="POST">
						<div class="mb-3">
							<label class="form-label">Artiest</label>
							<input type="text" name="artist" class="form-control" required />
						</div>
						<div class="mb-3">
							<label class="form-label">Track</label>
							<input type="text" name="track" class="form-control" required />
						</div>
						<div class="mb-3">
							<label class="form-label">Link</label>
							<input type="text" name="link" class="form-control" />
						</div>
						<button type="submit" name="submit_add_song" class="btn btn-gold">
							<i class="fa-solid fa-plus me-1"></i> Toevoegen
						</button>
					</form>
				</div>
			</div>
		</div>

		<!-- Songs List -->
		<div class="row justify-content-center">
			<div class="col-lg-10">
				<div class="d-flex justify-content-between align-items-center mb-3">
					<h4 style="color: var(--color-gold);" class="mb-0">Alle Songs</h4>
					<span class="thor-badge"><?php echo $amount_of_songs; ?> songs</span>
				</div>
				<div class="thor-card p-0" style="overflow: hidden;">
					<table>
						<thead>
							<tr>
								<th>ID</th>
								<th>Artiest</th>
								<th>Track</th>
								<th>Link</th>
								<th style="width: 100px;"></th>
							</tr>
						</thead>
						<tbody>
						<?php foreach ($songs as $song) { ?>
							<tr>
								<td><?php if (isset($song->id)) echo htmlspecialchars($song->id, ENT_QUOTES, 'UTF-8'); ?></td>
								<td><?php if (isset($song->artist)) echo htmlspecialchars($song->artist, ENT_QUOTES, 'UTF-8'); ?></td>
								<td><?php if (isset($song->track)) echo htmlspecialchars($song->track, ENT_QUOTES, 'UTF-8'); ?></td>
								<td>
									<?php if (isset($song->link)) { ?>
										<a href="<?php echo htmlspecialchars($song->link, ENT_QUOTES, 'UTF-8'); ?>" target="_blank">
											<i class="fa-solid fa-external-link-alt"></i>
										</a>
									<?php } ?>
								</td>
								<td class="text-center">
									<a href="<?php echo URL . 'songs/deletesong/' . htmlspecialchars($song->id, ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-sm btn-outline-gold me-1">
										<i class="fa-solid fa-trash"></i>
									</a>
									<a href="<?php echo URL . 'songs/editsong/' . htmlspecialchars($song->id, ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-sm btn-outline-gold">
										<i class="fa-solid fa-pen"></i>
									</a>
								</td>
							</tr>
						<?php } ?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</section>
