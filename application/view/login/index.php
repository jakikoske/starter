<?php 
if(!empty($data['errors'])) {
	foreach($data['errors'] as $message) {
		echo "<div class='alert' style='background: rgba(231,76,60,0.1); border: 1px solid rgba(231,76,60,0.3); color: #e74c3c; padding: 0.75rem 1rem; border-radius: 8px; margin-bottom: 1rem;'>".$message[0]."</div>"; 
	}
}
?>

<section class="py-5" style="min-height: 70vh; display: flex; align-items: center;">
	<div class="container">
		<div class="row justify-content-center">
			<div class="col-md-5 col-lg-4">
				<div class="thor-card p-4">
					<div class="text-center mb-4">
						<i class="fa-solid fa-circle-user" style="font-size: 3rem; color: var(--color-gold);"></i>
						<h3 class="mt-2" style="color: var(--color-gold);">Login</h3>
						<div class="gold-divider"></div>
					</div>

					<form action="<?php echo URL . 'login/login'; ?>" method="post">
						<div class="mb-3">
							<label for="email" class="form-label">Email</label>
							<input id="email" name="email" type="text" class="form-control" placeholder="je@email.com" value="<?php if(isset($_POST['email'])) { echo $_POST['email']; } ?>">
						</div>
						<div class="mb-3">
							<label for="username" class="form-label">Wachtwoord</label>
							<input id="username" name="password" type="password" class="form-control" placeholder="••••••••" autocomplete="off">
						</div>
						<div class="mb-3 form-check">
							<input id="remember" name="remember" type="checkbox" value="1" class="form-check-input" style="width: auto;">
							<label for="remember" class="form-check-label" style="display: inline;">Ingelogd blijven</label>
						</div>
						<button class="btn btn-gold w-100 py-2" type="submit">
							<i class="fa-solid fa-right-to-bracket me-1"></i> Inloggen
						</button>
						<div class="text-center mt-3">
							<a href="<?php echo URL; ?>login/forgot" style="font-size: 0.85rem;">Wachtwoord vergeten?</a>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
</section>
