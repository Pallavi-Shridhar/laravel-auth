<!doctype html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Create Account</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">
	<main class="container min-vh-100 d-flex align-items-center justify-content-center py-5">
		<div class="card border-0 shadow-sm rounded-4 w-100" style="max-width: 480px;">
			<div class="card-body p-4 p-md-5">
				<div class="text-center mb-4">
					<span class="text-primary fs-1"><i class="fa-solid fa-user-plus" aria-hidden="true"></i></span>
					<h1 class="h3 mt-2 mb-1">Create your account</h1>
					<p class="text-secondary mb-0">Sign up to get started</p>
				</div>

				@if ($errors->any())
					<div class="alert alert-danger" role="alert">
						<ul class="mb-0 ps-3">
							@foreach ($errors->all() as $error)
								<li>{{ $error }}</li>
							@endforeach
						</ul>
					</div>
				@endif

				<form method="POST" action="{{ route('register') }}">
					@csrf
					<div class="mb-3">
						<label for="name" class="form-label">Full name</label>
						<div class="input-group">
							<span class="input-group-text"><i class="fa-regular fa-user" aria-hidden="true"></i></span>
							<input id="name" name="name" type="text" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Jane Doe" autocomplete="name" required autofocus>
						</div>
						@error('name')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
					</div>

					<div class="mb-3">
						<label for="email" class="form-label">Email address</label>
						<div class="input-group">
							<span class="input-group-text"><i class="fa-regular fa-envelope" aria-hidden="true"></i></span>
							<input id="email" name="email" type="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="you@example.com" autocomplete="email" required>
						</div>
						@error('email')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
					</div>

					<div class="mb-3">
						<label for="password" class="form-label">Password</label>
						<div class="input-group">
							<span class="input-group-text"><i class="fa-solid fa-lock" aria-hidden="true"></i></span>
							<input id="password" name="password" type="password" class="form-control @error('password') is-invalid @enderror" placeholder="Create a password" autocomplete="new-password" required>
						</div>
						@error('password')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
					</div>

					<div class="mb-4">
						<label for="password_confirmation" class="form-label">Confirm password</label>
						<div class="input-group">
							<span class="input-group-text"><i class="fa-solid fa-lock" aria-hidden="true"></i></span>
							<input id="password_confirmation" name="password_confirmation" type="password" class="form-control" placeholder="Re-enter your password" autocomplete="new-password" required>
						</div>
					</div>

					<button type="submit" class="btn btn-primary w-100 py-2">
						<i class="fa-solid fa-user-check me-2" aria-hidden="true"></i>Create account
					</button>
				</form>

				<p class="text-center text-secondary mt-4 mb-0">Already have an account? <a href="{{ route('login') }}" class="text-decoration-none">Sign in</a></p>
			</div>
		</div>
	</main>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
