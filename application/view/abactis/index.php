<section class="py-5">
	<div class="container">
		<div class="section-title">
			<h2>Alle Personen</h2>
		</div>

		<!-- Admin Controls -->
		<div class="text-end mb-4">
			<button class="btn btn-gold" onclick="popItUp('add')">
				<i class="fa-solid fa-plus me-1"></i> Persoon Toevoegen
			</button>
		</div>

		<!-- Add Modal -->
		<div class="popup Nshows" id="add" onclick="popItUp('add')"></div>
		<div class="col-lg-5 mx-auto myPopup Nshows add" id="add">
			<h3 style="color: var(--color-gold);">Persoon Toevoegen</h3>
			<div class="gold-divider mb-4"></div>
			<form action="<?php echo URL . 'abactis/addPersoon/'; ?>" method="post">
				<div class="mb-3">
					<label for="voornaam" class="form-label">Voornaam *</label>
					<input id="voornaam" name="voornaam" type="text" class="form-control" placeholder="Voornaam">
				</div>
				<div class="mb-3">
					<label for="naam" class="form-label">Naam *</label>
					<input id="naam" name="naam" type="text" class="form-control" placeholder="Naam">
				</div>
				<div class="mb-3">
					<label for="email" class="form-label">Email</label>
					<input id="email" name="email" type="text" class="form-control" placeholder="Email">
				</div>
				<p class="mb-3" style="font-size: 0.8rem;">* Verplicht</p>
				<button class="btn btn-gold" type="submit">
					<i class="fa-solid fa-paper-plane me-1"></i> Toevoegen
				</button>
			</form>
		</div>

		<!-- Edit Modal -->
		<div class="popup Nshows" id="edit" onclick="popItUp('edit')"></div>
		<div class="col-lg-5 mx-auto myPopup Nshows edit" id="edit">
			<h3 style="color: var(--color-gold);">Persoon Bewerken</h3>
			<div class="gold-divider mb-4"></div>
			<form class="link edit" action="" method="post">
				<div class="mb-3">
					<label for="voornaam" class="form-label">Voornaam *</label>
					<input id="voornaam" name="voornaam" type="text" class="form-control link edit">
				</div>
				<div class="mb-3">
					<label for="naam" class="form-label">Naam *</label>
					<input id="naam" name="naam" type="text" class="form-control link edit">
				</div>
				<div class="mb-3">
					<label for="email" class="form-label">Email</label>
					<input id="email" name="email" type="text" class="form-control link edit">
				</div>
				<p class="mb-3" style="font-size: 0.8rem;">* Verplicht</p>
				<button class="btn btn-gold" type="submit">
					<i class="fa-solid fa-pen me-1"></i> Bijwerken
				</button>
			</form>
		</div>

		<!-- Remove Modal -->
		<div class="popup Nshows" id="remove" onclick="popItUp('remove')"></div>
		<div class="col-lg-4 mx-auto myPopup Nshows remove" id="remove">
			<h3 style="color: var(--color-gold);">Persoon Verwijderen?</h3>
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

		<!-- Persons Table -->
		<div class="row justify-content-center">
			<div class="col-lg-10">
				<div class="thor-card p-0" style="overflow: hidden;">
					<table>
						<thead>
							<tr>
								<th>ID</th>
								<th>Voornaam</th>
								<th>Achternaam</th>
								<th class="hide">Email</th>
								<th style="width: 90px;"></th>
							</tr>
						</thead>
						<tbody>
						<?php foreach($personen as $persoon){
							echo "<tr id='peter". $persoon->id ."'>";
							echo "<td>" . $persoon->id . "</td>";
							echo "<td>" . $persoon->voornaam . "</td>";
							echo "<td>" . $persoon->achternaam . "</td>";
							echo "<td class='hide'>" . $persoon->email . "</td>";
							echo "<td class='text-center'>";
							echo "<button class='btn btn-sm btn-outline-gold me-1' onclick='fill(\"remove\"," . $persoon->id . ")'><i class='fa-solid fa-trash'></i></button>";
							echo "<button class='btn btn-sm btn-outline-gold' onclick='fill(\"edit\"," . $persoon->id . ")'><i class='fa-solid fa-gear'></i></button>";
							echo "</td>";
							echo "</tr>";
						}
						?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</section>

<script src="<?php echo URL; ?>js/popItUp.js"></script>
<script>
function fill(name, id){
	var links = document.querySelectorAll(".link." + name);
	if(name == "edit"){
		links[0].action = '<?php echo URL; ?>' + 'abactis/editPersoon/' + id;
		var info = document.getElementById("peter" + id);
		links[1].value = info.cells[1].innerHTML;
		links[2].value = info.cells[2].innerHTML;
		links[3].value = info.cells[3].innerHTML;
	}
	else if(name == "remove"){
		links[0].action = '<?php echo URL; ?>' + 'abactis/deletePersoon/' + id;
		var info = document.getElementById("peter" + id);
		links[1].innerHTML = info.cells[1].innerHTML + " " + info.cells[2].innerHTML;
	}
	popItUp(name);
}
</script>
