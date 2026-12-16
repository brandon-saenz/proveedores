<?php
/*
 * Formulario de registro de proveedor.
 * Se define una sola vez y se reutiliza en las vistas que lo necesitan
 * (antes estaba duplicado en el index y en forgot).
 */
if (!function_exists('vx_form_registro')) {
	function vx_form_registro() {
?>
		<div class="login-signup">
			<div class="vx-head">
				<h1 class="vx-title">Registro de proveedor</h1>
				<p class="vx-sub">Introduce tus datos para crear tu cuenta.</p>
			</div>

			<form class="form" action="" method="post" id="kt_login_signup_form">
				<div class="form-group">
					<label class="vx-label">Nombre del proveedor <span class="vx-req">*</span></label>
					<input type="text" class="form-control vx-input mayusculas" name="nombre" required />
				</div>

				<div class="form-row">
					<div class="form-group col-md-6">
						<label class="vx-label">RFC <span class="vx-req">*</span></label>
						<input type="text" class="form-control vx-input mayusculas" name="rfc" maxlength="13" required />
					</div>
					<div class="form-group col-md-6">
						<label class="vx-label">Tipo de proveedor <span class="vx-req">*</span></label>
						<select class="form-control vx-input" name="tipo" required>
							<option value="">Selecciona opción...</option>
							<option value="1">PERSONA FÍSICA</option>
							<option value="2">PERSONA MORAL</option>
							<option value="3">CONTRATISTA DE PROYECTO Y OBRAS</option>
						</select>
					</div>
				</div>

				<div class="form-row">
					<div class="form-group col-md-6">
						<label class="vx-label">Nombre del contacto <span class="vx-req">*</span></label>
						<input type="text" class="form-control vx-input mayusculas" name="contacto" required />
					</div>
					<div class="form-group col-md-6">
						<label class="vx-label">Teléfono <span class="vx-req">*</span></label>
						<input type="text" class="form-control vx-input phone_with_ddd" id="mask-telefono" name="telefono" required />
					</div>
				</div>

				<div class="form-group">
					<label class="vx-label">Correo electrónico <span class="vx-req">*</span></label>
					<input type="email" class="form-control vx-input" name="correo" required />
					<span class="vx-hint">Con este correo iniciarás sesión en la plataforma.</span>
				</div>

				<div class="form-row">
					<div class="form-group col-md-6">
						<label class="vx-label">Contraseña <span class="vx-req">*</span></label>
						<input type="password" class="form-control vx-input" name="contrasena1" required />
					</div>
					<div class="form-group col-md-6">
						<label class="vx-label">Confirmar contraseña <span class="vx-req">*</span></label>
						<input type="password" class="form-control vx-input" name="contrasena2" required />
					</div>
				</div>

				<div class="vx-actions">
					<button type="submit" name="registro" class="btn vx-btn vx-btn-primary">Registrarme</button>
					<button id="kt_login_signup_cancel" class="btn vx-btn vx-btn-light">Cancelar</button>
				</div>
			</form>
		</div>
<?php
	}
}
?>
<!DOCTYPE html>
<html lang="es">
	<head>
		<base href="<?php echo STASIS; ?>/">
		<meta charset="utf-8" />
		<title>Proveedores Grupo Valcas</title>
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
		<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Montserrat:wght@400;500;800&display=swap" />
		<link href="assets/plugins/global/plugins.bundle.css" rel="stylesheet" type="text/css" />
		<link href="assets/plugins/custom/prismjs/prismjs.bundle.css" rel="stylesheet" type="text/css" />
		<link href="assets/css/style.bundle.css" rel="stylesheet" type="text/css" />
		<link href="assets/css/themes/layout/header/base/light.css" rel="stylesheet" type="text/css" />
		<link href="assets/css/themes/layout/header/menu/light.css" rel="stylesheet" type="text/css" />
		<link href="assets/css/themes/layout/brand/dark.css" rel="stylesheet" type="text/css" />
		<link href="assets/css/themes/layout/aside/dark.css" rel="stylesheet" type="text/css" />
		<link rel="apple-touch-icon" sizes="180x180" href="img/apple-touch-icon.png">
		<link rel="icon" type="image/png" sizes="32x32" href="img/favicon-32x32.png">
		<link rel="icon" type="image/png" sizes="16x16" href="img/favicon-16x16.png">
		<link rel="manifest" href="/site.webmanifest">
		<link href="assets/css/style.css" rel="stylesheet" type="text/css" />
		<style type="text/css">
			:root {
				--vx-brand: #83AB29;
				--vx-brand-hover: #719523;
				--vx-brand-soft: #F1F6E4;
				--vx-brand-deep: #2F4410;
				--vx-text: #071437;
				--vx-text-2: #4B5675;
				--vx-muted: #78829D;
				--vx-border: #DBDFE9;
				--vx-bg: #F6F7F9;
			}

			.mayusculas { text-transform: uppercase; }

			html, body { height: 100%; }
			body.vx-body {
				font-family: 'Inter', 'Poppins', sans-serif;
				background: var(--vx-bg);
				color: var(--vx-text);
				-webkit-font-smoothing: antialiased;
			}

			/* ---------- Estructura ---------- */
			.vx-wrapper { min-height: 100vh; display: flex; }

			.vx-form-side {
				flex: 1 1 50%;
				display: flex;
				flex-direction: column;
				min-height: 100vh;
				padding: 2rem;
				background: var(--vx-bg);
			}
			.vx-form-center {
				flex: 1;
				display: flex;
				align-items: center;
				justify-content: center;
				padding: 1.5rem 0;
			}
			.vx-box {
				width: 100%;
				max-width: 460px;
				background: #fff;
				border-radius: .75rem;
				padding: 2.5rem 2.25rem;
				box-shadow: 0 10px 40px -10px rgba(7, 20, 55, .18), 0 2px 8px rgba(7, 20, 55, .06);
			}
			.login-signup-on .vx-box { max-width: 620px; }

			.vx-logo { margin-bottom: 2.25rem; }
			.vx-logo img { height: 48px; width: auto; }

			/* ---------- Encabezados ---------- */
			.vx-head { margin-bottom: 1.75rem; }
			.vx-title {
				font-size: 1.75rem;
				line-height: 1.25;
				font-weight: 600;
				letter-spacing: -0.02em;
				color: var(--vx-text);
				margin: 0 0 .5rem;
			}
			.vx-sub { margin: 0; font-size: 1rem; color: var(--vx-muted); line-height: 1.5; }
			.vx-badge {
				display: inline-block;
				vertical-align: middle;
				margin-left: .5rem;
				padding: .2rem .55rem;
				font-size: .7rem;
				font-weight: 600;
				border-radius: .35rem;
				background: #FFF8DD;
				color: #B38600;
			}

			/* ---------- Toggle login / registro ---------- */
			#kt_login .login-signup { display: none; }
			#kt_login.login-signup-on .login-signup { display: block; }
			#kt_login.login-signup-on .login-signin { display: none; }
			#kt_login .login-signin { display: block; }

			/* ---------- Campos ---------- */
			.vx-label {
				display: block;
				margin-bottom: .5rem;
				font-size: .9rem;
				font-weight: 500;
				color: var(--vx-text);
			}
			.vx-req { color: #F8285A; }
			.vx-hint { display: block; margin-top: .4rem; font-size: .8rem; color: var(--vx-muted); }

			.vx-input {
				height: calc(1.5em + 1.5rem + 2px);
				padding: .75rem 1rem;
				font-size: .975rem;
				font-weight: 500;
				color: var(--vx-text);
				background: #FCFCFC;
				border: 1px solid var(--vx-border);
				border-radius: .5rem;
				box-shadow: none;
				transition: border-color .15s ease, box-shadow .15s ease, background-color .15s ease;
			}
			.vx-input::placeholder { color: #A1A5B7; font-weight: 400; }
			.vx-input:hover { border-color: #C4CADA; }
			.vx-input:focus {
				background: #fff;
				border-color: var(--vx-brand);
				box-shadow: 0 0 0 4px rgba(131, 171, 41, .16);
				color: var(--vx-text);
			}
			select.vx-input { padding-right: 2rem; }

			/* Input con icono */
			.vx-field { position: relative; }
			.vx-field > i.vx-icon {
				position: absolute;
				left: 1rem;
				top: 50%;
				transform: translateY(-50%);
				font-size: 1.25rem;
				color: #A1A5B7;
				pointer-events: none;
				transition: color .15s ease;
			}
			.vx-field .vx-input { padding-left: 2.85rem; }
			.vx-field:focus-within > i.vx-icon { color: var(--vx-brand); }
			.vx-field .vx-input.has-toggle { padding-right: 2.85rem; }
			.vx-toggle {
				position: absolute;
				right: .35rem;
				top: 50%;
				transform: translateY(-50%);
				width: 2.4rem;
				height: 2.4rem;
				display: flex;
				align-items: center;
				justify-content: center;
				border: 0;
				background: transparent;
				color: #A1A5B7;
				border-radius: .4rem;
				cursor: pointer;
				font-size: 1.2rem;
			}
			.vx-toggle:hover { color: var(--vx-text-2); background: #F1F1F4; }
			.vx-toggle:focus { outline: 0; box-shadow: 0 0 0 3px rgba(131,171,41,.25); }

			/* ---------- Recordarme / enlaces ---------- */
			.vx-row {
				display: flex;
				flex-wrap: wrap;
				align-items: center;
				justify-content: space-between;
				gap: .75rem;
				margin: 1.25rem 0 1.5rem;
			}
			.vx-check { display: inline-flex; align-items: center; margin: 0; cursor: pointer; font-size: .9rem; color: var(--vx-text-2); }
			.vx-check input { width: 1.1rem; height: 1.1rem; margin: 0 .55rem 0 0; accent-color: var(--vx-brand); }
			.vx-link { color: var(--vx-brand-hover); font-weight: 500; font-size: .9rem; text-decoration: none; }
			.vx-link:hover { color: var(--vx-brand-deep); text-decoration: underline; }

			/* ---------- Botones ---------- */
			.vx-btn {
				display: inline-flex;
				align-items: center;
				justify-content: center;
				padding: .8rem 1.5rem;
				font-size: .975rem;
				font-weight: 600;
				line-height: 1.5;
				border-radius: .5rem;
				border: 1px solid transparent;
				transition: background-color .15s ease, box-shadow .15s ease, color .15s ease;
			}
			.vx-btn:focus { outline: 0; box-shadow: 0 0 0 4px rgba(131,171,41,.25); }
			.vx-btn-primary { background: var(--vx-brand); color: #fff; }
			.vx-btn-primary:hover { background: var(--vx-brand-hover); color: #fff; }
			.vx-btn-light { background: #F1F1F4; color: var(--vx-text-2); }
			.vx-btn-light:hover { background: #E4E6EF; color: var(--vx-text); }
			.vx-btn-block { width: 100%; }
			.vx-actions { display: flex; gap: .75rem; margin-top: 1.75rem; }
			.vx-actions .vx-btn { flex: 1; }

			/* ---------- Pie de formulario ---------- */
			.vx-alt { margin-top: 1.75rem; text-align: center; font-size: .95rem; color: var(--vx-muted); }
			.vx-alt a { font-weight: 600; color: var(--vx-brand-hover); text-decoration: none; }
			.vx-alt a:hover { text-decoration: underline; }
			.vx-legal { margin-top: 1rem; text-align: center; font-size: .85rem; color: var(--vx-muted); }
			.vx-legal a { color: var(--vx-text-2); text-decoration: underline; text-underline-offset: 2px; }
			.vx-legal a:hover { color: var(--vx-brand-hover); }

			.vx-copy { text-align: center; font-size: .8rem; color: #A1A5B7; padding-top: 1rem; }

			/* ---------- Alertas (mensajes de PHP) ---------- */
			.vx-box .alert { border-radius: .5rem; border: 0; font-size: .9rem; margin-bottom: 1.25rem; text-align: left; }

			/* ---------- Panel de marca ---------- */
			.vx-brand-side {
				flex: 1 1 50%;
				position: relative;
				overflow: hidden;
				display: flex;
				flex-direction: column;
				justify-content: flex-end;
				padding: 4rem;
				color: #fff;
				background:
					radial-gradient(900px 500px at 85% -10%, rgba(197, 228, 110, .55), transparent 60%),
					radial-gradient(700px 500px at -10% 110%, rgba(20, 38, 6, .75), transparent 60%),
					linear-gradient(155deg, #7EA326 0%, #5B7F1A 48%, #2F4410 100%);
			}
			/* Patrón de cuadrícula tenue */
			.vx-brand-side::before {
				content: "";
				position: absolute;
				inset: 0;
				background-image:
					linear-gradient(rgba(255,255,255,.07) 1px, transparent 1px),
					linear-gradient(90deg, rgba(255,255,255,.07) 1px, transparent 1px);
				background-size: 56px 56px;
				-webkit-mask-image: radial-gradient(ellipse at 70% 20%, #000 0%, transparent 70%);
				mask-image: radial-gradient(ellipse at 70% 20%, #000 0%, transparent 70%);
			}
			/* Círculos decorativos */
			.vx-ring {
				position: absolute;
				border-radius: 50%;
				border: 1px solid rgba(255,255,255,.18);
			}
			.vx-ring.r1 { width: 520px; height: 520px; top: -180px; right: -160px; }
			.vx-ring.r2 { width: 360px; height: 360px; top: -90px; right: -70px; border-color: rgba(255,255,255,.12); }
			.vx-ring.r3 { width: 200px; height: 200px; top: -10px; right: 10px; background: rgba(255,255,255,.06); border-color: rgba(255,255,255,.1); }

			.vx-brand-content { position: relative; max-width: 100%; }
			.vx-brand-title {
				/* El panel mide 50vw; "PROVEEDORES" ocupa ~8.8em. Se reserva el padding (8rem) */
				font-size: clamp(2rem, calc((50vw - 8rem) / 8.8), 5.5rem);
				line-height: 1.15;
				font-weight: 800;
				letter-spacing: 0.075em;
				overflow-wrap: anywhere;
				margin: 0 0 1rem;
				font-family: 'Montserrat',sans-serif;
				white-space: nowrap;
			}
			.vx-brand-text { font-family: 'Montserrat',sans-serif; font-size: clamp(1rem, 1.6vw, 2.05rem); line-height: 1.6; color: rgba(255,255,255,.82); margin: 0; }

			/* ---------- Hero móvil (oculto en escritorio) ---------- */
			.vx-mobile-hero { display: none; }

			/* ---------- Responsivo ---------- */
			@media (max-width: 991.98px) {
				.vx-brand-side { display: none; }

				.vx-form-side {
					flex-basis: 100%;
					padding: 0;
					background:
						radial-gradient(500px 300px at 90% 0%, rgba(197, 228, 110, .5), transparent 60%),
						linear-gradient(160deg, #7EA326 0%, #5B7F1A 45%, #2F4410 100%);
					background-attachment: fixed;
				}

				/* Encabezado de marca */
				.vx-mobile-hero {
					display: block;
					position: relative;
					overflow: hidden;
					padding: 2.75rem 1.75rem 5.5rem;
					color: #fff;
					text-align: center;
				}
				.vx-mobile-hero::before {
					content: "";
					position: absolute;
					inset: 0;
					background-image:
						linear-gradient(rgba(255,255,255,.08) 1px, transparent 1px),
						linear-gradient(90deg, rgba(255,255,255,.08) 1px, transparent 1px);
					background-size: 40px 40px;
					-webkit-mask-image: radial-gradient(ellipse at 50% 0%, #000 0%, transparent 75%);
					mask-image: radial-gradient(ellipse at 50% 0%, #000 0%, transparent 75%);
				}
				.vx-mobile-hero .vx-ring.r1 { width: 320px; height: 320px; top: -140px; right: -110px; }
				.vx-mobile-hero .vx-ring.r2 { width: 200px; height: 200px; top: -60px; right: -40px; }
				.vx-mobile-hero .vx-ring.r3 { width: 120px; height: 120px; top: -10px; right: 0; }
				.vx-mobile-hero-inner { position: relative; max-width: 420px; margin: 0 auto; }
				.vx-mobile-hero h2 {
					font-size: 2.3rem;
					font-weight: 600;
					letter-spacing: 0.075em;
					margin: 0 0 .8rem;
					font-family: 'Montserrat',sans-serif;
				}
				.vx-mobile-hero p { margin: 0; font-size: .95rem; line-height: 1.55; color: rgba(255,255,255,.85); }

				/* Tarjeta flotante */
				.vx-form-center {
					align-items: flex-start;
					padding: 0 1rem;
					margin-top: -3.25rem;
				}
				.vx-box {
					background: #fff;
					border-radius: .75rem;
					padding: 1.75rem 3.5rem 1.5rem;
					box-shadow: 0 20px 50px -12px rgba(16, 28, 4, .45), 0 2px 6px rgba(16, 28, 4, .12);
				}
				.vx-logo { margin-bottom: 1.5rem; }
				.vx-logo img { height: 42px; }
				.vx-head { margin-bottom: 1.5rem; }
				.vx-copy { color: rgba(255,255,255,.7); padding: 1.5rem 1rem 1.25rem; }

				/* Evita el zoom automático de iOS al enfocar un campo */
				.vx-input { font-size: 1rem; }
			}

			@media (max-width: 575.98px) {
				.vx-mobile-hero { padding: 2.25rem 1.5rem 5rem; }
				.vx-mobile-hero h2 { font-size: 1.45rem; }
				.vx-title { font-size: 1.4rem; }
				.vx-sub { font-size: .925rem; }
				.vx-actions { flex-direction: column-reverse; }
				.vx-btn { padding: .9rem 1.5rem; }
				.vx-row { margin: 1rem 0 1.25rem; }
			}

			@media (prefers-reduced-motion: reduce) {
				* { transition: none !important; animation: none !important; }
			}
		</style>
	</head>
	<body id="kt_body" class="vx-body page-loading">
		<div class="d-flex flex-column flex-root">
			<div class="login login-signin-on" id="kt_login">
				<div class="vx-wrapper">

					<!-- ========== Lado del formulario ========== -->
					<div class="vx-form-side">
						<div class="vx-mobile-hero">
							<span class="vx-ring r1"></span>
							<span class="vx-ring r2"></span>
							<span class="vx-ring r3"></span>
							<div class="vx-mobile-hero-inner">
								<h2>PORTAL PROVEEDORES</h2>
								<p>Mantén tu información al día y trabaja con Grupo Valcas de forma ágil y segura.</p>
							</div>
						</div>

						<div class="vx-form-center">
							<div class="vx-box">

								<div class="vx-logo text-center">
									<img src="img/gvalcas.png" alt="Grupo Valcas" />
								</div>

								<?php
								if(isset($index)){
								?>

								<!-- ===== Inicio de sesión ===== -->
								<div class="login-signin">
									<div class="vx-head text-center">
										<h1 class="vx-title">Iniciar Sesión<?php if (!empty($test)) { ?><span class="vx-badge"><?php echo $test; ?></span><?php } ?></h1>
										<p class="vx-sub">Ingresa con tu correo y contraseña para continuar.</p>
									</div>

									<form class="form" action="" method="post" id="kt_login_signin_form">
										<div class="form-group">
											<label class="vx-label">Correo electrónico</label>
											<div class="vx-field">
												<i class="vx-icon la la-envelope"></i>
												<input type="text" class="form-control vx-input" name="nombreUsuario" placeholder="correo@empresa.com" autocomplete="username">
											</div>
										</div>

										<div class="form-group mb-0">
											<label class="vx-label">Contraseña</label>
											<div class="vx-field">
												<i class="vx-icon la la-lock"></i>
												<input type="password" class="form-control vx-input has-toggle" name="contrasena" placeholder="Tu contraseña" autocomplete="current-password">
												<button type="button" class="vx-toggle" data-toggle-pass aria-label="Mostrar u ocultar contraseña">
													<i class="la la-eye"></i>
												</button>
											</div>
										</div>

										<div class="vx-row">
											<label class="vx-check">
												<input type="checkbox" name="remember" />Recordarme
											</label>
											<a href="<?php echo STASIS; ?>/login/forgot" class="vx-link">¿Olvidaste tu contraseña?</a>
										</div>

										<?php if ($mensaje) echo $mensaje; ?>

										<button type="submit" name="login" class="btn vx-btn vx-btn-primary vx-btn-block">Ingresar</button>
									</form>

									<div class="vx-alt">
										¿Deseas registrarte como proveedor?
										<a href="javascript:;" id="kt_login_signup">Regístrate</a>
									</div>
									<div class="vx-legal">
										Consulta nuestro <a href="<?php echo STASIS; ?>/avisoprivacidad">Aviso de Privacidad</a>.
									</div>
								</div>

								<?php vx_form_registro(); ?>

								<?php
								} elseif(isset($forgot)){
								?>

								<!-- ===== Olvidé mi contraseña ===== -->
								<div class="login-signin">
									<div class="vx-head text-center">
										<h1 class="vx-title">Restablecer contraseña</h1>
										<p class="vx-sub">Te enviaremos un enlace para restablecerla al correo que captures a continuación.</p>
									</div>

									<form class="form" action="" method="post" id="kt_login_signin_form">
										<?php
											if ($mensaje) {
												echo $mensaje;
										?>
										<a href="<?php echo STASIS; ?>" class="btn vx-btn vx-btn-primary vx-btn-block">Iniciar sesión</a>
										<?php
											}else{
										?>
										<div class="form-group">
											<label class="vx-label">Correo electrónico</label>
											<div class="vx-field">
												<i class="vx-icon la la-envelope"></i>
												<input type="text" class="form-control vx-input" name="nombreUsuario" placeholder="correo@empresa.com" autocomplete="username">
											</div>
										</div>

										<div class="vx-actions">
											<a href="<?php echo STASIS; ?>" class="btn vx-btn vx-btn-light">Iniciar sesión</a>
											<button type="submit" name="forgot" class="btn vx-btn vx-btn-primary">Enviar enlace</button>
										</div>
										<?php
											}
										?>
									</form>

									<div class="vx-alt">
										¿Deseas registrarte como proveedor?
										<a href="javascript:;" id="kt_login_signup">Regístrate</a>
									</div>
									<div class="vx-legal">
										Consulta nuestro <a href="<?php echo STASIS; ?>/avisoprivacidad">Aviso de Privacidad</a>.
									</div>
								</div>

								<?php vx_form_registro(); ?>

								<?php
								} elseif(isset($restore_password_page)){
								?>

								<!-- ===== Nueva contraseña ===== -->
								<div class="login-signin">
									<div class="vx-head text-center">
										<h1 class="vx-title">Restablecer contraseña</h1>
										<?php if($validarTempID){ ?>
										<p class="vx-sub">Captura la nueva contraseña dos veces para continuar.</p>
										<?php } ?>
									</div>

									<?php
										if($validarTempID){
									?>
									<form class="form" action="" method="post" id="kt_login_signin_form">
										<div class="form-group">
											<label class="vx-label">Nueva contraseña</label>
											<div class="vx-field">
												<i class="vx-icon la la-lock"></i>
												<input type="password" class="form-control vx-input has-toggle" name="pass_1" autocomplete="new-password">
												<button type="button" class="vx-toggle" data-toggle-pass aria-label="Mostrar u ocultar contraseña">
													<i class="la la-eye"></i>
												</button>
											</div>
										</div>
										<div class="form-group">
											<label class="vx-label">Confirmar contraseña</label>
											<div class="vx-field">
												<i class="vx-icon la la-lock"></i>
												<input type="password" class="form-control vx-input has-toggle" name="pass_2" autocomplete="new-password">
												<button type="button" class="vx-toggle" data-toggle-pass aria-label="Mostrar u ocultar contraseña">
													<i class="la la-eye"></i>
												</button>
											</div>
										</div>

										<?php if ($mensaje) echo $mensaje; ?>

										<div class="vx-actions">
											<a href="<?php echo STASIS; ?>" class="btn vx-btn vx-btn-light">Iniciar sesión</a>
											<button type="submit" name="restore" class="btn vx-btn vx-btn-primary">Restablecer</button>
										</div>
									</form>

									<?php
										}else{
									?>
									<form class="form" action="" method="post" id="kt_login_signin_form">
										<div class="alert alert-custom alert-light-info" role="alert">
											<div class="alert-icon"><i class="fa fa-info-circle"></i></div>
											<div class="alert-text">Este enlace ya ha sido utilizado o ha expirado.</div>
										</div>
										<a href="<?php echo STASIS; ?>" class="btn vx-btn vx-btn-primary vx-btn-block">Iniciar sesión</a>
									</form>
									<?php
										}
									?>

									<div class="vx-legal">
										Consulta nuestro <a href="<?php echo STASIS; ?>/avisoprivacidad">Aviso de Privacidad</a>.
									</div>
								</div>

								<?php
								}
								?>

							</div>
						</div>

						<div class="vx-copy">&copy; <?php echo date('Y'); ?> Grupo Valcas</div>
					</div>

					<!-- ========== Panel de marca ========== -->
					<div class="vx-brand-side">
						<span class="vx-ring r1"></span>
						<span class="vx-ring r2"></span>
						<span class="vx-ring r3"></span>
						<div class="vx-brand-content">
							<h2 class="vx-brand-title">PORTAL<br>PROVEEDORES</h2>
							<br>
							<p class="vx-brand-text">Un solo lugar para mantener tu información al día y trabajar con nosotros de forma ágil y segura.</p>
							<br>
						</div>
					</div>

				</div>
			</div>
		</div>

		<script>var KTAppSettings = { "breakpoints": { "sm": 576, "md": 768, "lg": 992, "xl": 1200, "xxl": 1400 }, "colors": { "theme": { "base": { "white": "#ffffff", "primary": "#3699FF", "secondary": "#E5EAEE", "success": "#1BC5BD", "info": "#8950FC", "warning": "#FFA800", "danger": "#F64E60", "light": "#E4E6EF", "dark": "#181C32" }, "light": { "white": "#ffffff", "primary": "#E1F0FF", "secondary": "#EBEDF3", "success": "#C9F7F5", "info": "#EEE5FF", "warning": "#FFF4DE", "danger": "#FFE2E5", "light": "#F3F6F9", "dark": "#D6D6E0" }, "inverse": { "white": "#ffffff", "primary": "#ffffff", "secondary": "#3F4254", "success": "#ffffff", "info": "#ffffff", "warning": "#ffffff", "danger": "#ffffff", "light": "#464E5F", "dark": "#ffffff" } }, "gray": { "gray-100": "#F3F6F9", "gray-200": "#EBEDF3", "gray-300": "#E4E6EF", "gray-400": "#D1D3E0", "gray-500": "#B5B5C3", "gray-600": "#7E8299", "gray-700": "#5E6278", "gray-800": "#3F4254", "gray-900": "#181C32" } }, "font-family": "Inter" };</script>
		<script src="assets/plugins/global/plugins.bundle.js"></script>
		<script src="assets/plugins/custom/prismjs/prismjs.bundle.js"></script>
		<script src="assets/js/scripts.bundle.js"></script>
		<script src="assets/js/pages/custom/login/login-general.js"></script>
		<script src="assets/js/pages/crud/forms/widgets/jquery-mask.js"></script>
		<script>
			$(function(){
				$('#mask-telefono').mask('(000) 000-0000', {
					placeholder: "(999) 999-9999"
				});

				// Mostrar / ocultar contraseña
				$('[data-toggle-pass]').on('click', function(){
					var $input = $(this).siblings('input');
					var show = $input.attr('type') === 'password';
					$input.attr('type', show ? 'text' : 'password');
					$(this).find('i').toggleClass('la-eye', !show).toggleClass('la-eye-slash', show);
				});
			});
		</script>
	</body>
</html>