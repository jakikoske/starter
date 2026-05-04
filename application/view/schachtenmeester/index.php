<section class="py-5">
	<div class="container">
		<div class="section-title">
			<h2>Alle Schachten</h2>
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

		<!-- Schachten Table -->
		<div class="row justify-content-center">
			<div class="col-lg-8">
				<div class="thor-card p-0" style="overflow: hidden;">
					<table>
						<thead>
							<tr>
								<th>Voornaam</th>
								<th>Achternaam</th>
								<th>Naam</th>
								<th style="width: 50px;"></th>
							</tr>
						</thead>
						<tbody>
						<?php foreach($schachten as $schacht){
							echo "<tr id='schacht". $schacht->id ."'>";
							echo "<td>" . $schacht->voornaam . "</td>";
							echo "<td>" . $schacht->achternaam . "</td>";
							echo "<td>" . $schacht->naam . "</td>";
							echo "<td class='text-center'><button class='btn btn-sm btn-outline-gold' onclick='fill(\"edit\"," . $schacht->id .")'><i class='fa-solid fa-gear'></i></button></td>";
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
	var links = document.querySelectorAll(".link" + "." + name);
	if(name == "edit"){
		links[0].action = '<?php echo URL; ?>' + 'abactis/editPersoon/' + id;
		var info = document.getElementById("schacht" + id);
		links[1].value = info.cells[0].innerHTML;
		links[2].value = info.cells[1].innerHTML;
		links[3].value = info.cells[2].innerHTML;
	}
	popItUp(name);
}
</script>
