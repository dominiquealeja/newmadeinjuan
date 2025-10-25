session_start();
session_destroy(); // end session
header("Location: login.html");
exit;
?>
<!-- Breadcrumbs -->
<nav aria-label="Breadcrumb" class="mb-4">
	<ol class="flex text-sm text-gray-600 space-x-2">
		<li>
			<a href="index.php" class="hover:text-amber-600 font-medium flex items-center">
				<i class="fas fa-home mr-1"></i> Home
			</a>
		</li>
		<li><span class="mx-2 text-gray-400">/</span></li>
		<li>
			<span class="font-semibold text-maroon-800">Logout</span>
		</li>
	</ol>
</nav>
<?php
session_start();
session_destroy(); // end session
header("Location: login.html");
exit;
?>