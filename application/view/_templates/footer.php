</main>
<!-- End Main Content -->

<footer class="site-footer">
	<div class="container">
		<div class="row align-items-center">
			<div class="col-md-6 mb-3 mb-md-0">
				<h4 class="mb-1">
					<span class="gold-accent">⚡</span> Studentenclub <span class="gold-accent">THOR</span>
				</h4>
				<p class="mb-0" style="color: var(--color-text-muted); font-size: 0.85rem;">
					Studentikoze vriendenclub — Sinds 2012
				</p>
			</div>
			<div class="col-md-6 text-md-end">
				<a href="mailto:studentenclub.thor@gmail.com" class="contact">
					<i class="fa-solid fa-envelope me-1"></i> Contact
				</a>
			</div>
		</div>
		<hr style="border-color: var(--color-border); margin: 1.5rem 0;">
		<div class="row">
			<div class="col-12 text-center">
				<p class="mb-0" style="color: var(--color-text-muted); font-size: 0.8rem;">
					&copy; <?php echo date('Y'); ?> Studentenclub THOR — Alle rechten voorbehouden
				</p>
			</div>
		</div>
	</div>
</footer>

<!-- Bootstrap 5.3 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Navbar scroll effect -->
<script>
window.addEventListener('scroll', function() {
	const navbar = document.querySelector('.navbar');
	if (window.scrollY > 50) {
		navbar.classList.add('scrolled');
	} else {
		navbar.classList.remove('scrolled');
	}
});
</script>

</body>
</html>
