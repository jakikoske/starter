<section class="py-5">
	<div class="container">
		<!-- Search bar -->
		<div class="row mb-4">
			<div class="col-md-6 mx-auto">
				<div class="thor-card p-3">
					<input class="autocomplete form-control" id="lied" name="lied" type="text" placeholder="🔍 Zoek lied..." />
				</div>
			</div>
		</div>

		<div class="row">
			<!-- Song text -->
			<div class="col-lg-7">
				<?php 
				if(isset($naam)){
					$myfile = fopen("files/text/". $naam .".txt", "r") or die("Unable to open file!");
					$start = 0;
					while(!feof($myfile)) {
						$line = utf8_encode(fgets($myfile));
						if($start == 0){
							echo "<div class='section-title'><h2>" . $line . "</h2></div>";
							$start = 1;
							echo "<div class='thor-card p-4'><pre class='liedtekst mb-0'>";
						}
						else{
							echo $line;
						}
					}
					echo "</pre></div>";
					fclose($myfile);
				}
				?>
			</div>

			<!-- Song info sidebar -->
			<div class="col-lg-5">
				<div class="thor-card p-4 text-center" style="position: sticky; top: 80px;">
					<?php
						echo "<img src='" . URL . "img/schild/" . $naam . ".png' class='img-fluid mb-3' style='max-width: 120px; filter: drop-shadow(0 0 10px rgba(201,162,39,0.2));' alt='Schild' />";
					?>
					<p style="color: var(--color-gold); font-size: 0.9rem;"><i class="fa-solid fa-pen-fancy me-1"></i> Auteur: de kixskes</p>
					<p style="color: var(--color-gold); font-size: 0.9rem;"><i class="fa-solid fa-music me-1"></i> Muziek: Urbanus</p>
					<div class="gold-divider my-3"></div>
					<a href="<?php echo URL; ?>Cantus/liederen" class="btn btn-outline-gold btn-sm">
						<i class="fa-solid fa-arrow-left me-1"></i> Alle liederen
					</a>
				</div>
			</div>
		</div>
	</div>
</section>

<script src="<?php echo URL; ?>js/jquery-1.12.4.min.js"></script>
<script src="<?php echo URL; ?>js/jquery.autocomplete.min.js"></script>
<script src="<?php echo URL; ?>js/autocomplete.js"></script>
<script>
	var search = [];
	var searches = [];
	var searcher = [
	<?php if(isset($liederen)){
		foreach($liederen as $lied){
			echo '{ "value": "'. $lied->naam .'" },';
		}
	}
	?>
	];
	searches['lied'] = searcher;
</script>
