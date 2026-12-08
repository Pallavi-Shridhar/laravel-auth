<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Sign in</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
	<style>
		body { min-height: 100vh; background: linear-gradient(135deg, #eef2ff, #f8fafc); }
		.login-card { max-width: 440px; border: 0; border-radius: 1rem; }
		.brand-icon { width: 56px; height: 56px; }
		.form-control { padding: .75rem 1rem; }
	</style>
</head>
<body>
	<main class="container min-vh-100 d-flex align-items-center justify-content-center py-5">
		<section class="card login-card shadow-lg w-100">
			<div class="card-body p-4 p-md-5">
				<div class="text-center mb-4">
					<div class="brand-icon rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center mb-3">
						<i class="fa-solid fa-lock fa-lg" aria-hidden="true"></i>
					</div>
					<h1 class="h3 fw-bold mb-2">Welcome back</h1>
					<p class="text-secondary mb-0">Sign in to your account</p>
				</div>

				@if ($errors->any())
					<div class="alert alert-danger" role="alert">
						<i class="fa-solid fa-circle-exclamation me-2" aria-hidden="true"></i>
						{{ $errors->first() }}
					</div>
				@endif

				<form method="POST" action="{{ route('login') }}">
					@csrf

					<div class="mb-3">
						<label for="email" class="form-label fw-semibold">Email address</label>
						<div class="input-group">
							<span class="input-group-text bg-white"><i class="fa-regular fa-envelope text-secondary" aria-hidden="true"></i></span>
							<input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="you@example.com" autocomplete="email" required autofocus>
						</div>
						@error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
					</div>

					<div class="mb-3">
						<label for="password" class="form-label fw-semibold">Password</label>
						<div class="input-group">
							<span class="input-group-text bg-white"><i class="fa-solid fa-key text-secondary" aria-hidden="true"></i></span>
							<input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Enter your password" autocomplete="current-password" required>
						</div>
						@error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
					</div>

					<div class="d-flex justify-content-between align-items-center mb-4">
						<div class="form-check">
							<input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
							<label class="form-check-label text-secondary" for="remember">Remember me</label>
						</div>
						@if (Route::has('password.request'))
							<a class="small text-decoration-none" href="{{ route('password.request') }}">Forgot password?</a>
						@endif
					</div>

					<button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
						<i class="fa-solid fa-right-to-bracket me-2" aria-hidden="true"></i>Sign in
					</button>
				</form>

				@if (Route::has('register'))
					<p class="text-center text-secondary mt-4 mb-0">Don't have an account? <a href="{{ route('register') }}" class="text-decoration-none fw-semibold">Create one</a></p>
				@endif
			</div>
		</section>
	</main>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
