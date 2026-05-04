<section class="py-5">
	<div class="container">
		<div class="section-title">
			<h2>Alle Praesidia</h2>
		</div>
		<div class="row justify-content-center">
			<div class="col-lg-10">
				<?php 
				$x = 0;
				$years = array_count_values(array_column($praesidia,"verkregen"));
				foreach($years as $year => $yearCount ){
					echo "<div class='mb-5'>";
					echo "<h3 class='text-center mb-4' style='color: var(--color-gold);'>" . $year . "-" . ($year + 1) . "</h3>";
					echo "<div class='row g-3 justify-content-center text-center'>";
					for($i = 1; $i <= $yearCount; $i++){
						$p = $praesidia[$x + $i -1];
						echo "<div class='col-lg-2 col-md-3 col-4'>";
						echo "<div class='thor-card p-3'>";
						echo "<img class='profile mb-2' src='". URL . "img/personen/" . $p->voornaam . "_" . $p->achternaam . ".jpg' alt='" . $p->cleanName . "' />";
						echo "<h6 style='color: var(--color-gold); font-size: 0.8rem;'>" . $p->cleanName . "</h6>";
						echo "<div class='heading-line'></div>";
						echo "<p class='mb-0' style='font-size: 0.8rem;'>" . $p->voornaam . " " . $p->achternaam . "</p>";
						echo "</div>";
						echo "</div>";
					}
					echo "</div>";
					echo "</div>";
					$x = $x + $i -1;
				}
				?>
			</div>
		</div>
	</div>
</section>
