<!doctype html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Dashboard</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
	<style>
		body { background: #f5f7fb; color: #1f2937; }
		.sidebar { width: 250px; min-height: 100vh; background: #111827; }
		.sidebar .nav-link { color: #cbd5e1; border-radius: .5rem; }
		.sidebar .nav-link:hover, .sidebar .nav-link.active { color: #fff; background: #374151; }
		.sidebar .nav-link i { width: 1.5rem; }
		.card { border: 1px solid #e8ebf1; border-radius: .85rem; }
		.metric-icon { width: 46px; height: 46px; display: grid; place-items: center; border-radius: .75rem; background: #eef2ff; color: #4f46e5; }
		@media (max-width: 767.98px) { .sidebar { width: 68px; padding: .75rem !important; } .sidebar .brand-label, .sidebar .link-label { display: none; } .sidebar .nav-link { text-align: center; padding: .75rem .4rem; } .sidebar .nav-link i { width: auto; } }
	</style>
</head>
<body>
<div class="d-flex">
	<aside class="sidebar d-flex flex-column p-3">
		<a href="{{ url('/dashboard') }}" class="text-white text-decoration-none fw-bold fs-5 mb-4 px-2"><i class="fa-solid fa-layer-group me-2"></i><span class="brand-label">Laravel Auth</span></a>
		<nav class="nav nav-pills flex-column gap-2">
			<a href="{{ url('/dashboard') }}" class="nav-link active"><i class="fa-solid fa-gauge-high"></i><span class="link-label">Dashboard</span></a>
			<a href="#activity" class="nav-link"><i class="fa-solid fa-clock-rotate-left"></i><span class="link-label">Activity</span></a>
			<a href="#account" class="nav-link"><i class="fa-solid fa-user-gear"></i><span class="link-label">Account</span></a>
		</nav>
		<form method="POST" action="{{ route('logout') }}" class="mt-auto pt-4">
			@csrf
			<button type="submit" class="nav-link w-100 text-start border-0 bg-transparent"><i class="fa-solid fa-right-from-bracket"></i><span class="link-label">Sign out</span></button>
		</form>
	</aside>

	<main class="flex-grow-1 p-3 p-lg-4">
		<header class="card bg-white p-3 px-lg-4 mb-4 d-flex flex-row justify-content-between align-items-center">
			<div><h1 class="h4 mb-1">Dashboard</h1><p class="text-secondary mb-0">Welcome back, {{ auth()->user()->name ?? 'there' }}.</p></div>
			<div class="d-flex align-items-center gap-3"><button class="btn btn-light" type="button" aria-label="Notifications"><i class="fa-regular fa-bell"></i></button><span class="rounded-circle bg-primary text-white d-grid fw-semibold" style="width:40px;height:40px;place-items:center">{{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}</span></div>
		</header>

		<section class="row g-3 mb-4" aria-label="Dashboard summary">
			<div class="col-12 col-sm-6 col-xl-3"><article class="card bg-white p-3 h-100"><div class="d-flex justify-content-between"><div><p class="text-secondary mb-2">Total users</p><h2 class="h3 mb-0">1,248</h2></div><span class="metric-icon"><i class="fa-solid fa-users"></i></span></div><small class="text-success mt-3"><i class="fa-solid fa-arrow-trend-up me-1"></i>8.2% this month</small></article></div>
			<div class="col-12 col-sm-6 col-xl-3"><article class="card bg-white p-3 h-100"><div class="d-flex justify-content-between"><div><p class="text-secondary mb-2">Active sessions</p><h2 class="h3 mb-0">86</h2></div><span class="metric-icon"><i class="fa-solid fa-signal"></i></span></div><small class="text-success mt-3"><i class="fa-solid fa-arrow-trend-up me-1"></i>4.6% this week</small></article></div>
			<div class="col-12 col-sm-6 col-xl-3"><article class="card bg-white p-3 h-100"><div class="d-flex justify-content-between"><div><p class="text-secondary mb-2">New registrations</p><h2 class="h3 mb-0">32</h2></div><span class="metric-icon"><i class="fa-solid fa-user-plus"></i></span></div><small class="text-success mt-3"><i class="fa-solid fa-arrow-trend-up me-1"></i>12.5% this month</small></article></div>
			<div class="col-12 col-sm-6 col-xl-3"><article class="card bg-white p-3 h-100"><div class="d-flex justify-content-between"><div><p class="text-secondary mb-2">Pending reviews</p><h2 class="h3 mb-0">7</h2></div><span class="metric-icon"><i class="fa-solid fa-clipboard-check"></i></span></div><small class="text-secondary mt-3">Requires attention</small></article></div>
		</section>

		<section class="row g-3 mb-4" id="account">
			<div class="col-12 col-xl-8"><div class="card bg-white p-3 p-lg-4 h-100"><h2 class="h5">Account overview</h2><p class="text-secondary">Your account details and security status.</p><div class="row g-3"><div class="col-md-6"><div class="bg-light rounded-3 p-3 h-100"><i class="fa-solid fa-envelope text-primary me-2"></i><strong>Email address</strong><div class="text-secondary small mt-2">{{ auth()->user()->email ?? 'No email available' }}</div><span class="badge text-bg-success mt-3"><i class="fa-solid fa-check me-1"></i>Verified</span></div></div><div class="col-md-6"><div class="bg-light rounded-3 p-3 h-100"><i class="fa-solid fa-shield-halved text-primary me-2"></i><strong>Account security</strong><div class="text-secondary small mt-2">Your account is protected.</div><div class="progress mt-3" style="height:6px"><div class="progress-bar bg-success" style="width:85%" role="progressbar" aria-label="Security score: 85%" aria-valuenow="85" aria-valuemin="0" aria-valuemax="100"></div></div><small class="text-secondary">Security score: 85%</small></div></div></div></div></div>
		</section>

		<section class="card bg-white p-3 p-lg-4" id="activity"><div class="d-flex justify-content-between align-items-center mb-3"><div><h2 class="h5 mb-1">Recent activity</h2><p class="text-secondary small mb-0">A summary of recent account events.</p></div><a href="#activity" class="small text-decoration-none">View all</a></div><div class="table-responsive"><table class="table align-middle mb-0"><thead><tr class="text-secondary"><th scope="col">Event</th><th scope="col">Date</th><th scope="col">Status</th></tr></thead><tbody><tr><td><i class="fa-solid fa-right-to-bracket text-primary me-2"></i>Successful sign in</td><td class="text-secondary">Today</td><td><span class="badge text-bg-success">Complete</span></td></tr><tr><td><i class="fa-solid fa-user-check text-primary me-2"></i>Account profile updated</td><td class="text-secondary">Yesterday</td><td><span class="badge text-bg-success">Complete</span></td></tr><tr><td><i class="fa-solid fa-shield-halved text-primary me-2"></i>Security check</td><td class="text-secondary">This week</td><td><span class="badge text-bg-light border text-dark">Reviewed</span></td></tr></tbody></table></div></section>
		<footer class="text-center text-secondary small py-4">&copy; {{ date('Y') }} Laravel Auth</footer>
	</main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
