<section class="py-5">
	<div class="container">
		<div class="section-title">
			<h2>Liederen</h2>
		</div>

		<div class="row">
			<!-- Alphabet Sidebar -->
			<div class="col-auto d-none d-md-block">
				<div class="thor-card p-2" style="position: sticky; top: 80px;">
					<ul class="mb-0" style="display: flex; flex-direction: column; gap: 2px;">
						<?php 
						$letters = array_merge(['0'], range('A', 'Z'));
						foreach($letters as $letter) {
							echo "<li><a href='#$letter' style='display: block; padding: 2px 8px; border-radius: 4px; font-size: 0.8rem; text-align: center;'>$letter</a></li>";
						}
						?>
					</ul>
				</div>
			</div>

			<!-- Search + Song List -->
			<div class="col">
				<div class="thor-card p-3 mb-4" style="position: sticky; top: 80px; z-index: 10;">
					<input class="autocomplete form-control" id="lied" name="lied" type="text" placeholder="🔍 Zoek lied..." />
				</div>

				<?php 
					$lied = "'t gastoees";
					$regex = "/[^a-z]/";
					echo '<div id="0" class="mb-4">';
					echo '<h3 style="color: var(--color-gold);">0</h3>';
					echo '<div class="gold-divider" style="margin: 0.5rem 0;"></div>';
					if(true){
						if(preg_match($regex, $lied[0])){
							echo '<a href="'. URL .'cantus/lied/'. $lied .'" class="d-block py-1">'. $lied .'</a>';
						}
						else{
							$char = $lied[0];
							echo '</div>';
							echo '<div id="'. $char .'" class="mb-4">';
							echo '<h3 style="color: var(--color-gold);">'. $char .'</h3>';
							echo '<div class="gold-divider" style="margin: 0.5rem 0;"></div>';
							echo '<a href="'. URL .'cantus/lied/'. $lied .'" class="d-block py-1">'. $lied .'</a>';
							$regex = $lied[0];
						}
					}
				?>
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
