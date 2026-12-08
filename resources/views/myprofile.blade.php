<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>My Profile | {{ config('app.name') }}</title>
	<style>
		:root { --ink: #172033; --muted: #748096; --line: #e8edf4; --primary: #536dfe; }
		* { box-sizing: border-box; }
		body { margin: 0; min-height: 100vh; background: #f5f7fb; color: var(--ink); font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; }
		.topbar { height: 72px; background: #fff; border-bottom: 1px solid var(--line); display: flex; align-items: center; justify-content: space-between; padding: 0 clamp(20px, 6vw, 88px); }
		.brand { display: flex; align-items: center; gap: 11px; color: var(--ink); font-weight: 750; text-decoration: none; }
		.brand-mark { width: 36px; height: 36px; display: grid; place-items: center; border-radius: 11px; background: linear-gradient(135deg, #7182ff, #4355e8); color: #fff; }
		.nav { display: flex; align-items: center; gap: 12px; }
		.nav-link { color: #66728a; text-decoration: none; font-size: 14px; font-weight: 600; padding: 10px 12px; border-radius: 9px; }
		.nav-link:hover { background: #f3f5fa; color: var(--ink); }
		.logout { border: 1px solid #e3e7ef; border-radius: 9px; background: #fff; color: #39445a; padding: 10px 15px; font: inherit; font-size: 14px; font-weight: 650; cursor: pointer; }
		.logout:hover { border-color: #efc4c8; background: #fff8f8; color: #b83240; }
		main { width: min(1000px, calc(100% - 40px)); margin: 48px auto; }
		.heading { margin-bottom: 24px; }
		.eyebrow { color: var(--primary); text-transform: uppercase; letter-spacing: .12em; font-size: 11px; font-weight: 800; }
		h1 { margin: 7px 0 6px; font-size: clamp(27px, 4vw, 34px); letter-spacing: -.04em; }
		.subtitle { margin: 0; color: var(--muted); font-size: 15px; }
		.card { display: grid; grid-template-columns: 280px 1fr; overflow: hidden; background: #fff; border: 1px solid var(--line); border-radius: 18px; box-shadow: 0 12px 35px rgba(30, 45, 80, .055); }
		.identity { padding: 34px 25px; text-align: center; background: linear-gradient(160deg, #f8f9ff, #f1f4ff); border-right: 1px solid var(--line); }
		.avatar { width: 92px; height: 92px; margin: 0 auto 17px; display: grid; place-items: center; border: 5px solid white; border-radius: 50%; background: linear-gradient(135deg, #8794ff, #5264ef); color: white; font-size: 34px; font-weight: 750; box-shadow: 0 5px 18px #5264ef33; }
		.identity h2 { margin: 0 0 5px; font-size: 19px; }
		.identity p { margin: 0; color: var(--muted); font-size: 13px; overflow-wrap: anywhere; }
		.status { display: inline-flex; align-items: center; gap: 7px; margin-top: 21px; padding: 7px 11px; border-radius: 20px; background: #eaf8f0; color: #25814c; font-size: 12px; font-weight: 700; }
		.status::before { content: ""; width: 7px; height: 7px; border-radius: 50%; background: #38ad68; }
		.details { padding: 31px clamp(22px, 5vw, 46px); }
		.details-head { display: flex; align-items: center; justify-content: space-between; padding-bottom: 19px; border-bottom: 1px solid var(--line); }
		.details-head h2 { margin: 0; font-size: 17px; }
		.details-head span { color: var(--muted); font-size: 12px; }
		.grid { display: grid; grid-template-columns: 1fr 1fr; gap: 0 28px; }
		.field { min-width: 0; padding: 21px 0; border-bottom: 1px solid var(--line); }
		.label { display: block; margin-bottom: 8px; color: var(--muted); font-size: 12px; font-weight: 650; }
		.value { color: #253149; font-size: 15px; font-weight: 600; overflow-wrap: anywhere; }
		.footer { display: flex; justify-content: flex-end; padding-top: 23px; }
		@media (max-width: 680px) {
			.topbar { height: 66px; padding: 0 18px; }
			.nav-link { display: none; }
			main { margin: 32px auto; }
			.card { grid-template-columns: 1fr; }
			.identity { padding: 27px 20px; border-right: 0; border-bottom: 1px solid var(--line); }
			.grid { grid-template-columns: 1fr; }
			.details-head span { display: none; }
		}
	</style>
</head>
<body>
	@php($profileUser = $user ?? auth()->user())
	<header class="topbar">
		<a class="brand" href="{{ route('dashboard') }}">
			<span class="brand-mark">{{ strtoupper(substr(config('app.name', 'A'), 0, 1)) }}</span>
			<span>{{ config('app.name', 'Dashboard') }}</span>
		</a>
		<nav class="nav" aria-label="Main navigation">
			<a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a>
			<form method="POST" action="{{ route('logout') }}">
				@csrf
				<button class="logout" type="submit">Log out</button>
			</form>
		</nav>
	</header>

	<main>
		<div class="heading">
			<span class="eyebrow">Account</span>
			<h1>My profile</h1>
			<p class="subtitle">View your personal information and account details.</p>
		</div>

		<section class="card" aria-label="Profile information">
			<aside class="identity">
				<div class="avatar" aria-hidden="true">{{ strtoupper(substr($profileUser->name ?? 'U', 0, 1)) }}</div>
				<h2>{{ $profileUser->name ?? 'User' }}</h2>
				<p>{{ $profileUser->email ?? '' }}</p>
				<span class="status">Account active</span>
			</aside>
			<div class="details">
				<div class="details-head">
					<h2>Personal information</h2>
					<span>Your account details</span>
				</div>
				<div class="grid">
					<div class="field"><span class="label">Full name</span><div class="value">{{ $profileUser->name ?? '—' }}</div></div>
					<div class="field"><span class="label">Email address</span><div class="value">{{ $profileUser->email ?? '—' }}</div></div>
					<div class="field"><span class="label">Email verification</span><div class="value">{{ $profileUser->email_verified_at ? 'Verified' : 'Not verified' }}</div></div>
					<div class="field"><span class="label">Member since</span><div class="value">{{ $profileUser->created_at ? $profileUser->created_at->format('F j, Y') : '—' }}</div></div>
				</div>
				<div class="footer">
					<form method="POST" action="{{ route('logout') }}">
						@csrf
						<button class="logout" type="submit">Log out</button>
					</form>
				</div>
			</div>
		</section>
	</main>
</body>
</html>
