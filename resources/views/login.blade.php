<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Masuk | Sirkula</title>
	<style>
		:root {
			--sage: #718b70;
			--sage-dark: #4f6b52;
			--sage-light: #e7eee4;
			--ink: #26352c;
			--muted: #78847b;
			--cream: #f7f8f3;
		}
		* { box-sizing: border-box; }
		body {
			margin: 0;
			min-height: 100vh;
			display: grid;
			place-items: center;
			padding: 32px 18px;
			color: var(--ink);
			background: var(--cream);
			font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
		}
		.layout {
			width: min(100%, 1000px);
			min-height: 590px;
			display: grid;
			grid-template-columns: 1fr 1fr;
			overflow: hidden;
			border: 1px solid #e8ebe4;
			border-radius: 26px;
			background: #fff;
			box-shadow: 0 24px 70px rgba(48, 69, 51, .10);
		}
		.welcome {
			position: relative;
			display: flex;
			flex-direction: column;
			justify-content: space-between;
			overflow: hidden;
			padding: 42px;
			color: #fff;
			background: var(--sage);
		}
		.welcome::before, .welcome::after {
			position: absolute;
			content: "";
			border: 1px solid rgba(255,255,255,.17);
			border-radius: 50%;
		}
		.welcome::before { width: 360px; height: 360px; right: -150px; top: 125px; }
		.welcome::after { width: 260px; height: 260px; right: -100px; top: 175px; }
		.brand, .welcome-copy, .welcome-note { position: relative; z-index: 1; }
		.brand { display: flex; align-items: center; gap: 12px; font-size: 19px; font-weight: 750; letter-spacing: -.4px; }
		.brand-mark {
			width: 42px; height: 42px; display: grid; place-items: center;
			border: 1px solid rgba(255,255,255,.32); border-radius: 14px;
			background: rgba(255,255,255,.14);
		}
		.brand-mark svg { width: 24px; height: 24px; }
		.eyebrow { margin: 0 0 15px; color: #e4eddf; font-size: 12px; font-weight: 700; letter-spacing: 1.8px; text-transform: uppercase; }
		.welcome h1 { max-width: 390px; margin: 0; font-size: clamp(36px, 5vw, 52px); line-height: 1.08; letter-spacing: -2px; }
		.welcome-copy > p:last-child { max-width: 360px; margin: 20px 0 0; color: #e9efe6; font-size: 15px; line-height: 1.8; }
		.welcome-note { display: flex; align-items: center; gap: 10px; color: #e9efe6; font-size: 12px; }
		.welcome-note span { width: 7px; height: 7px; border-radius: 50%; background: #d7e5b3; }
		.form-side { display: flex; align-items: center; justify-content: center; padding: 48px; }
		.form-wrap { width: 100%; max-width: 350px; }
		.form-wrap h2 { margin: 0 0 8px; font-size: 29px; letter-spacing: -.8px; }
		.subtitle { margin: 0 0 30px; color: var(--muted); font-size: 14px; line-height: 1.6; }
		.field { margin-bottom: 19px; }
		label { display: block; margin-bottom: 8px; font-size: 13px; font-weight: 650; }
		input[type="email"], input[type="password"] {
			width: 100%; height: 49px; padding: 0 14px;
			border: 1px solid #dfe5dc; border-radius: 10px;
			outline: none; background: #fff; color: var(--ink); font: inherit; font-size: 14px;
			transition: border-color .2s, box-shadow .2s;
		}
		input:focus { border-color: var(--sage); box-shadow: 0 0 0 3px rgba(113,139,112,.14); }
		input::placeholder { color: #a4ada5; }
		.form-options { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin: 2px 0 24px; font-size: 12px; }
		.remember { display: inline-flex; align-items: center; gap: 7px; color: #66736a; }
		.remember input { accent-color: var(--sage-dark); }
		a { color: var(--sage-dark); font-weight: 650; text-decoration: none; }
		a:hover { text-decoration: underline; }
		.submit {
			width: 100%; height: 49px; border: 0; border-radius: 10px;
			color: #fff; background: var(--sage-dark); font: inherit; font-size: 14px; font-weight: 700;
			cursor: pointer; transition: background .2s, transform .2s;
		}
		.submit:hover { background: #405943; transform: translateY(-1px); }
		.register { margin: 23px 0 0; color: var(--muted); text-align: center; font-size: 13px; }
		.register a { margin-left: 4px; }
		.error { margin: 0 0 18px; padding: 11px 13px; border-radius: 9px; color: #8c3737; background: #fff0ef; font-size: 13px; }
		@media (max-width: 720px) {
			.layout { max-width: 470px; grid-template-columns: 1fr; }
			.welcome { min-height: 245px; padding: 27px 30px; }
			.welcome-copy { margin: 34px 0 20px; }
			.welcome h1 { font-size: 36px; }
			.welcome-copy > p:last-child { margin-top: 12px; font-size: 13px; }
			.welcome-note { font-size: 11px; }
			.form-side { padding: 36px 30px 40px; }
		}
		@media (max-width: 380px) {
			.form-options { align-items: flex-start; flex-direction: column; }
		}
	</style>
</head>
<body>
	<main class="layout">
		<section class="welcome" aria-label="Tentang Sirkula">
			<div class="brand">
				<span class="brand-mark" aria-hidden="true">
					<svg viewBox="0 0 24 24" fill="none"><path d="M19.2 4.8c-6.1-.4-11.8 1.5-13.6 5.4-1.1 2.4.1 5 2.6 5.7 2.7.8 5.4-1.1 6.2-3.8.5-1.7.2-3.4-.8-4.6 2.1-.8 4.1-.9 5.6-.8Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="M4.6 20c1.8-4.1 4.7-6.9 8.6-8.7" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
				</span>
				<span>Sirkula</span>
			</div>
			<div class="welcome-copy">
				<p class="eyebrow">Sampah jadi berkah</p>
				<h1>Mulai perubahan dari rumah.</h1>
				<p>Kelola sampah dengan lebih bijak dan ubah setiap setoran menjadi nilai yang bermanfaat.</p>
			</div>
			<div class="welcome-note"><span></span> Langkah kecil untuk lingkungan yang lebih baik</div>
		</section>

		<section class="form-side" aria-labelledby="login-title">
			<div class="form-wrap">
				<h2 id="login-title">Selamat datang</h2>
				<p class="subtitle">Masuk ke akun Bank Sampah Digital Anda.</p>

				@if ($errors->any())
					<div class="error" role="alert">{{ $errors->first() }}</div>
				@endif

				<form method="POST" action="">
					@csrf
					<div class="field">
						<label for="email">Alamat email</label>
						<input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="email" required autofocus>
					</div>
					<div class="field">
						<label for="password">Kata sandi</label>
						<input id="password" type="password" name="password" placeholder="Masukkan kata sandi" autocomplete="current-password" required>
					</div>
					<div class="form-options">
						<label class="remember" for="remember"><input id="remember" type="checkbox" name="remember"> Ingat saya</label>
						@if (Route::has('password.request'))
							<a href="{{ route('password.request') }}">Lupa kata sandi?</a>
						@endif
					</div>
					<button class="submit" type="submit">Masuk ke akun</button>
				</form>

				@if (Route::has('register'))
					<p class="register">Belum punya akun?<a href="{{ route('register') }}">Daftar sekarang</a></p>
				@endif
			</div>
		</section>
	</main>
</body>
</html>
