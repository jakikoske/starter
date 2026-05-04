<section class="py-5">
	<div class="container">
		<div class="row justify-content-center">
			<div class="col-lg-6">
				<div class="thor-card p-4">
					<h3 style="color: var(--color-gold);">Song Bewerken</h3>
					<div class="gold-divider mb-4"></div>
					<form action="<?php echo URL; ?>songs/updatesong" method="POST">
						<div class="mb-3">
							<label class="form-label">Artiest</label>
							<input autofocus type="text" name="artist" class="form-control" value="<?php echo htmlspecialchars($song->artist, ENT_QUOTES, 'UTF-8'); ?>" required />
						</div>
						<div class="mb-3">
							<label class="form-label">Track</label>
							<input type="text" name="track" class="form-control" value="<?php echo htmlspecialchars($song->track, ENT_QUOTES, 'UTF-8'); ?>" required />
						</div>
						<div class="mb-3">
							<label class="form-label">Link</label>
							<input type="text" name="link" class="form-control" value="<?php echo htmlspecialchars($song->link, ENT_QUOTES, 'UTF-8'); ?>" />
						</div>
						<input type="hidden" name="song_id" value="<?php echo htmlspecialchars($song->id, ENT_QUOTES, 'UTF-8'); ?>" />
						<div class="d-flex gap-2">
							<button type="submit" name="submit_update_song" class="btn btn-gold">
								<i class="fa-solid fa-pen me-1"></i> Bijwerken
							</button>
							<a href="<?php echo URL; ?>songs" class="btn btn-outline-gold">
								<i class="fa-solid fa-arrow-left me-1"></i> Terug
							</a>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
</section>
