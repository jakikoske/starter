<section class="py-5">
	<div class="container">
		<div class="section-title">
			<h2>Evenementen</h2>
		</div>

		<?php if(isset($_COOKIE["thorsessionid"])){ ?>
		<!-- Admin Controls -->
		<div class="text-end mb-4">
			<button class="btn btn-gold" onclick="popItUp('add')">
				<i class="fa-solid fa-plus me-1"></i> Nieuw Evenement
			</button>
		</div>

		<!-- Add Event Modal -->
		<div class="popup Nshows" id="add" onclick="popItUp('add')"></div>
		<div class="col-lg-6 mx-auto myPopup Nshows add" id="add">
			<h3 style="color: var(--color-gold);">Evenement Toevoegen</h3>
			<div class="gold-divider mb-4"></div>
			<form action="evenementen/addEvent" method="post">
				<div class="mb-3">
					<label for="naam" class="form-label">Naam *</label>
					<input id="naam" name="naam" type="text" class="form-control" placeholder="Evenement naam">
				</div>
				<div class="mb-3">
					<label for="locatie" class="form-label">Locatie *</label>
					<input id="locatie" name="locatie" type="text" class="form-control" placeholder="Locatie">
				</div>
				<div class="row g-3 mb-3">
					<div class="col-md-6">
						<label for="start" class="form-label">Start</label>
						<input id="start" name="start" type="datetime-local" class="form-control" value="2017-06-01T08:30">
					</div>
					<div class="col-md-6">
						<label for="eind" class="form-label">Einde</label>
						<input id="eind" name="eind" type="datetime-local" class="form-control" value="2017-06-01T08:30">
					</div>
				</div>
				<div class="mb-3">
					<label for="banner" class="form-label">Banner URL</label>
					<input id="banner" name="banner" type="text" class="form-control" placeholder="URL naar banner afbeelding">
				</div>
				<div class="mb-3">
					<label for="tekst" class="form-label">Beschrijving</label>
					<textarea id="tekst" name="tekst" class="form-control" style="height: 150px; resize: vertical;"></textarea>
				</div>
				<p class="mb-3" style="font-size: 0.8rem;">* Verplicht</p>
				<button class="btn btn-gold" type="submit">
					<i class="fa-solid fa-paper-plane me-1"></i> Toevoegen
				</button>
			</form>
		</div>

		<!-- Edit Event Modal -->
		<div class="popup Nshows" id="edit" onclick="popItUp('edit')"></div>
		<div class="col-lg-6 mx-auto myPopup Nshows edit" id="edit">
			<h3 style="color: var(--color-gold);">Evenement Bewerken</h3>
			<div class="gold-divider mb-4"></div>
			<form class="link edit" action="" method="post">
				<div class="mb-3">
					<label for="banner" class="form-label">Banner</label>
					<input id="banner" name="banner" type="text" class="form-control link edit">
				</div>
				<div class="mb-3">
					<label for="naam" class="form-label">Naam *</label>
					<input id="naam" name="naam" type="text" class="form-control link edit">
				</div>
				<div class="mb-3">
					<label for="locatie" class="form-label">Locatie *</label>
					<input id="locatie" name="locatie" type="text" class="form-control link edit">
				</div>
				<div class="row g-3 mb-3">
					<div class="col-md-6">
						<label for="start" class="form-label">Start</label>
						<input id="start" name="start" type="text" class="form-control link edit">
					</div>
					<div class="col-md-6">
						<label for="eind" class="form-label">Einde</label>
						<input id="eind" name="eind" type="text" class="form-control link edit">
					</div>
				</div>
				<div class="mb-3">
					<label for="tekst" class="form-label">Beschrijving</label>
					<textarea id="tekst" name="tekst" class="form-control link edit" style="height: 150px; resize: vertical;"></textarea>
				</div>
				<p class="mb-3" style="font-size: 0.8rem;">* Verplicht</p>
				<button class="btn btn-gold" type="submit">
					<i class="fa-solid fa-pen me-1"></i> Bijwerken
				</button>
			</form>
		</div>

		<!-- Remove Event Modal -->
		<div class="popup Nshows" id="remove" onclick="popItUp('remove')"></div>
		<div class="col-lg-4 mx-auto myPopup Nshows remove" id="remove">
			<h3 style="color: var(--color-gold);">Evenement Verwijderen?</h3>
			<div class="gold-divider mb-4"></div>
			<form class="link remove" action="" method="post">
				<p class="link remove mb-4"></p>
				<div class="d-flex gap-2 justify-content-center">
					<button class="btn btn-gold link remove" type="submit">
						<i class="fa-solid fa-check me-1"></i> Ja
					</button>
					<button type="button" class="btn btn-outline-gold" onclick="popItUp('remove')">
						<i class="fa-solid fa-xmark me-1"></i> Nee
					</button>
				</div>
			</form>
		</div>
		<?php } ?>

		<!-- Events List -->
		<div class="row g-4">
			<?php foreach($events as $event){
				echo "<div class='col-12' id='event". $event->id ."'>";
				echo "<div class='thor-card p-4'>";
				echo "<div class='row align-items-start'>";
				echo "<div class='col-md-4 mb-3 mb-md-0'>";
				echo "<img class='img-fluid' style='border-radius: var(--radius); width: 100%;' src='" . URL . "img/banner/mosselfest.jpg' alt='Event banner' />";
				echo "</div>";
				echo "<div class='col-md-8'>";
				if(isset($_COOKIE["thorsessionid"])){
					echo "<div class='float-end d-flex gap-1'>";
					echo "<button class='btn btn-sm btn-outline-gold' onclick='fill(\"edit\"," . $event->id . ")'><i class='fa-solid fa-pen'></i></button>";
					echo "<button class='btn btn-sm btn-outline-gold' onclick='fill(\"remove\"," . $event->id . ")'><i class='fa-solid fa-trash'></i></button>";
					echo "</div>";
				}
				echo "<h4 class='eventName' style='color: var(--color-gold); padding-top: 0;'>" . $event->naam . "</h4>";
				echo "<p class='mb-1'><i class='fa-solid fa-location-dot me-1' style='color: var(--color-gold);'></i> " . $event->locatie . "</p>";
				echo "<p class='mb-1'><i class='fa-solid fa-clock me-1' style='color: var(--color-gold);'></i> " . $event->start . " - " . $event->eind . "</p>";
				echo "<p class='mt-2'>" . $event->tekst . "</p>";
				echo "</div>";
				echo "</div>";
				echo "</div>";
				echo "</div>";
			}
			?>
		</div>
	</div>
</section>

<script src="<?php echo URL; ?>js/popItUp.js"></script>
