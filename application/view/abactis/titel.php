<section class="py-5">
	<div class="container">
		<div class="section-title">
			<h2>Titels</h2>
		</div>

		<!-- Admin Controls -->
		<div class="text-end mb-4 d-flex gap-2 justify-content-end">
			<button class="btn btn-gold" onclick="popItUp('link')">
				<i class="fa-solid fa-link me-1"></i> Houder Koppelen
			</button>
			<button class="btn btn-outline-gold" onclick="popItUp('add')">
				<i class="fa-solid fa-plus me-1"></i> Titel Toevoegen
			</button>
			<button class="btn btn-outline-gold" onclick="popItUp('editTitel')">
				<i class="fa-solid fa-pen me-1"></i> Titel Bewerken
			</button>
		</div>

		<!-- Link Houder Modal -->
		<div class="popup Nshows" id="link" onclick="popItUp('link')"></div>
		<div class="col-lg-5 mx-auto myPopup Nshows link" id="link">
			<h3 style="color: var(--color-gold);">Houder Koppelen</h3>
			<div class="gold-divider mb-4"></div>
			<form action="<?php echo URL . 'abactis/addHouder'; ?>" method="post">
				<div class="mb-3">
					<label for="houder" class="form-label">Houder *</label>
					<input class="autocomplete form-control" id="persoon" name="houder" type="text" placeholder="Houder">
				</div>
				<div class="mb-3">
					<label for="titel" class="form-label">Titel *</label>
					<input class="autocomplete form-control" id="titel" name="titel" type="text" placeholder="Titel">
				</div>
				<div class="mb-3">
					<label for="jaar" class="form-label">Jaar *</label>
					<input name="jaar" type="text" class="form-control" placeholder="Jaar" value="<?php echo date('Y'); ?>">
				</div>
				<p class="mb-3" style="font-size: 0.8rem;">* Verplicht</p>
				<button class="btn btn-gold" type="submit">
					<i class="fa-solid fa-paper-plane me-1"></i> Koppelen
				</button>
			</form>
		</div>

		<!-- Add Titel Modal -->
		<div class="popup Nshows" id="add" onclick="popItUp('add')"></div>
		<div class="col-lg-5 mx-auto myPopup Nshows add" id="add">
			<h3 style="color: var(--color-gold);">Titel Toevoegen</h3>
			<div class="gold-divider mb-4"></div>
			<form action="<?php echo URL . 'abactis/addTitel'; ?>" method="post">
				<div class="mb-3">
					<label for="naam" class="form-label">Naam *</label>
					<input class="autocomplete form-control" name="naam" type="text" placeholder="Titel naam">
				</div>
				<p class="mb-3" style="font-size: 0.8rem;">* Verplicht</p>
				<button class="btn btn-gold" type="submit">
					<i class="fa-solid fa-paper-plane me-1"></i> Toevoegen
				</button>
			</form>
		</div>

		<!-- Edit Titel Modal -->
		<div class="popup Nshows" id="editTitel" onclick="popItUp('editTitel')"></div>
		<div class="col-lg-5 mx-auto myPopup Nshows editTitel" id="editTitel">
			<h3 style="color: var(--color-gold);">Titel Bewerken</h3>
			<div class="gold-divider mb-4"></div>
			<form action="<?php echo URL . 'abactis/editTitel'; ?>" method="post">
				<div class="mb-3">
					<label for="naam" class="form-label">Naam *</label>
					<input class="autocomplete form-control" id="titel" name="naam" type="text" placeholder="Titel naam">
				</div>
				<p class="mb-3" style="font-size: 0.8rem;">* Verplicht</p>
				<button class="btn btn-gold" type="submit">
					<i class="fa-solid fa-pen me-1"></i> Bijwerken
				</button>
			</form>
		</div>

		<!-- Edit Houder Modal -->
		<div class="popup Nshows" id="edit" onclick="popItUp('edit')"></div>
		<div class="col-lg-5 mx-auto myPopup Nshows edit" id="edit">
			<h3 style="color: var(--color-gold);">Houder Bewerken</h3>
			<div class="gold-divider mb-4"></div>
			<form class="link edit" action="" method="post">
				<div class="mb-3">
					<label for="houder" class="form-label">Houder *</label>
					<input class="autocomplete form-control link edit" id="persoon" name="houder" type="text" placeholder="Houder">
				</div>
				<div class="mb-3">
					<label for="titel" class="form-label">Titel *</label>
					<input class="autocomplete form-control link edit" id="titel" name="titel" type="text" placeholder="Titel">
				</div>
				<div class="mb-3">
					<label for="jaar" class="form-label">Jaar *</label>
					<input class="form-control link edit" name="jaar" type="text" placeholder="Jaar">
				</div>
				<div class="mb-3 form-check">
					<input class="form-check-input link edit" name="uitgedaan" type="checkbox" style="width: auto;">
					<label class="form-check-label" for="uitgedaan" style="display: inline;">Uitgedaan</label>
				</div>
				<p class="mb-3" style="font-size: 0.8rem;">* Verplicht</p>
				<button class="btn btn-gold" type="submit">
					<i class="fa-solid fa-pen me-1"></i> Bijwerken
				</button>
			</form>
		</div>

		<!-- Remove Houder Modal -->
		<div class="popup Nshows" id="remove" onclick="popItUp('remove')"></div>
		<div class="col-lg-4 mx-auto myPopup Nshows remove" id="remove">
			<h3 style="color: var(--color-gold);">Houder Verwijderen?</h3>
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

		<!-- Titels Table -->
		<div class="row justify-content-center">
			<div class="col-lg-10">
				<?php if(isset($titels)){
					foreach($titels as $titel){
						echo "<div class='thor-card p-4 mb-4'>";
						echo "<h4 style='color: var(--color-gold);'>" . $titel->naam . "</h4>";
						echo "<div class='gold-divider' style='margin: 0.5rem 0 1rem;'></div>";
						if(isset($titel->houders)){
							echo "<div class='table-responsive'><table>";
							echo "<thead><tr><th>Houder</th><th>Jaar</th><th>Status</th><th style='width:90px;'></th></tr></thead><tbody>";
							foreach($titel->houders as $houder){
								echo "<tr id='houder" . $houder->id . "'>";
								echo "<td>" . $houder->voornaam . " " . $houder->achternaam . "</td>";
								echo "<td>" . $houder->jaar . "</td>";
								echo "<td>" . ($houder->uitgedaan ? "<span style='color: var(--color-text-muted);'>Uitgedaan</span>" : "<span style='color: var(--color-gold);'>Actief</span>") . "</td>";
								echo "<td class='text-center'>";
								echo "<button class='btn btn-sm btn-outline-gold me-1' onclick='fillHouder(\"remove\"," . $houder->id . ")'><i class='fa-solid fa-trash'></i></button>";
								echo "<button class='btn btn-sm btn-outline-gold' onclick='fillHouder(\"edit\"," . $houder->id . ")'><i class='fa-solid fa-gear'></i></button>";
								echo "</td>";
								echo "</tr>";
							}
							echo "</tbody></table></div>";
						}
						echo "</div>";
					}
				}
				?>
			</div>
		</div>
	</div>
</section>

<script src="<?php echo URL; ?>js/popItUp.js"></script>
<script src="<?php echo URL; ?>js/jquery-1.12.4.min.js"></script>
<script src="<?php echo URL; ?>js/jquery.autocomplete.min.js"></script>
<script src="<?php echo URL; ?>js/autocomplete.js"></script>
<script>
var search = [];
var searches = [];
var searcher = [
<?php if(isset($personen)){
	foreach($personen as $persoon){
		echo '{ "value": "'. $persoon->voornaam ." ". $persoon->achternaam .'" },';
	}
}
?>
];
searches['persoon'] = searcher;

var titelSearcher = [
<?php if(isset($titels)){
	foreach($titels as $titel){
		echo '{ "value": "'. $titel->naam .'" },';
	}
}
?>
];
searches['titel'] = titelSearcher;

function fillHouder(name, id){
	var links = document.querySelectorAll(".link." + name);
	if(name == "edit"){
		links[0].action = '<?php echo URL; ?>' + 'abactis/editHouder/' + id;
		var info = document.getElementById("houder" + id);
		if(info) {
			links[1].value = info.cells[0].innerHTML;
			links[2].value = "";
			links[3].value = info.cells[1].innerHTML;
		}
	}
	else if(name == "remove"){
		links[0].action = '<?php echo URL; ?>' + 'abactis/deleteHouder/' + id;
		var info = document.getElementById("houder" + id);
		if(info) {
			links[1].innerHTML = info.cells[0].innerHTML;
		}
	}
	popItUp(name);
}
</script>
