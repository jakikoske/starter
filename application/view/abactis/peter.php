<section class="py-5">
	<div class="container">
		<div class="section-title">
			<h2>Peter - Meters</h2>
		</div>

		<!-- Admin Controls -->
		<div class="text-end mb-4">
			<button class="btn btn-gold" onclick="popItUp('add')">
				<i class="fa-solid fa-link me-1"></i> Koppelen
			</button>
		</div>

		<!-- Add Modal -->
		<div class="popup Nshows" id="add" onclick="popItUp('add')"></div>
		<div class="col-lg-5 mx-auto myPopup Nshows add" id="add">
			<h3 style="color: var(--color-gold);">Peter / Meter Koppelen</h3>
			<div class="gold-divider mb-4"></div>
			<form action="<?php echo URL . 'abactis/addPeter'; ?>" method="post">
				<div class="mb-3">
					<label for="peter" class="form-label">Peter / Meter *</label>
					<input class="autocomplete form-control" id="persoon" name="peter" type="text" placeholder="Peter/Meter">
				</div>
				<div class="mb-3">
					<label for="kind" class="form-label">Kind *</label>
					<input class="autocomplete form-control" id="persoon" name="kind" type="text" placeholder="Kind">
				</div>
				<p class="mb-3" style="font-size: 0.8rem;">* Verplicht</p>
				<button class="btn btn-gold" type="submit">
					<i class="fa-solid fa-paper-plane me-1"></i> Koppelen
				</button>
			</form>
		</div>

		<!-- Edit Modal -->
		<div class="popup Nshows" id="edit" onclick="popItUp('edit')"></div>
		<div class="col-lg-5 mx-auto myPopup Nshows edit" id="edit">
			<h3 style="color: var(--color-gold);">Peter / Meter Bewerken</h3>
			<div class="gold-divider mb-4"></div>
			<form class="link edit" action="" method="post">
				<div class="mb-3">
					<label for="peter" class="form-label">Peter / Meter *</label>
					<input class="autocomplete form-control link edit" id="persoon" name="peter" type="text">
				</div>
				<div class="mb-3">
					<label for="kind" class="form-label">Kind *</label>
					<input class="autocomplete form-control link edit" id="persoon" name="kind" type="text">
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
			<h3 style="color: var(--color-gold);">Peter / Meter Verwijderen?</h3>
			<div class="gold-divider mb-4"></div>
			<form class="link remove" action="" method="post">
				<p>Verwijder <span class="link remove" style="color: var(--color-gold);"></span> als peter van <span class="link remove" style="color: var(--color-gold);"></span></p>
				<div class="d-flex gap-2 justify-content-center mt-3">
					<button class="btn btn-gold link remove" type="submit">
						<i class="fa-solid fa-check me-1"></i> Ja
					</button>
					<button type="button" class="btn btn-outline-gold" onclick="popItUp('remove')">
						<i class="fa-solid fa-xmark me-1"></i> Nee
					</button>
				</div>
			</form>
		</div>

		<!-- Peters Table -->
		<div class="row justify-content-center">
			<div class="col-lg-10">
				<div class="thor-card p-0" style="overflow: hidden;">
					<table>
						<thead>
							<tr>
								<th colspan="2">Peter / Meter</th>
								<th colspan="2">Pete - Metekind</th>
								<th style="width: 90px;"></th>
							</tr>
						</thead>
						<tbody>
						<?php foreach($peters as $peter){
							echo "<tr id='peter" . $peter->id . "'>";
							echo "<td>" . $peter->voornaam . "</td>";
							echo "<td>" . $peter->achternaam . "</td>";
							echo "<td>" . $peter->kind . "</td>";
							echo "<td>" . $peter->kindNaam . "</td>";
							echo "<td class='text-center'>";
							echo "<button class='btn btn-sm btn-outline-gold me-1' onclick='fill(\"remove\"," . $peter->id . ")'><i class='fa-solid fa-trash'></i></button>";
							echo "<button class='btn btn-sm btn-outline-gold' onclick='fill(\"edit\"," . $peter->id . ")'><i class='fa-solid fa-gear'></i></button>";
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
<script src="<?php echo URL; ?>js/jquery-1.12.4.min.js"></script>
<script src="<?php echo URL; ?>js/jquery.autocomplete.min.js"></script>
<script src="<?php echo URL; ?>js/autocomplete.js"></script>
<script>
var search = [];
var searches = [];
var searcher = [
<?php foreach($personen as $persoon){
	echo '{ "value": "'. $persoon->voornaam ." ". $persoon->achternaam .'" },';
}
?>
];
searches['persoon'] = searcher;

function fill(name, id){
	var links = document.querySelectorAll(".link." + name);
	if(name == "edit"){
		links[0].action = '<?php echo URL; ?>' + 'abactis/editPeter/' + id;
		var info = document.getElementById("peter" + id);
		links[1].value = info.cells[0].innerHTML + " " + info.cells[1].innerHTML;
		links[2].value = info.cells[2].innerHTML + " " + info.cells[3].innerHTML;
	}
	else if(name == "remove"){
		links[0].action = '<?php echo URL; ?>' + 'abactis/deletePeter/' + id;
		var info = document.getElementById("peter" + id);
		links[1].innerHTML = info.cells[0].innerHTML + " " + info.cells[1].innerHTML;
		links[2].innerHTML = info.cells[2].innerHTML + " " + info.cells[3].innerHTML;
	}
	popItUp(name);
}
</script>
