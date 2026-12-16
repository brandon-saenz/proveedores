<?php
require_once(APP . '/vistas/inc/encabezado.php');

/* =========================================================
 * 1. HELPERS
 * ========================================================= */

if (!function_exists('e')) {
	function e($valor) {
		return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
	}
}

/** Crea un requisito del expediente. */
function exp_req($clave, $titulo, $descripcion, $icono) {
	return array(
		'clave'  => $clave,
		'titulo' => $titulo,
		'desc'   => $descripcion,
		'icono'  => $icono,
		'ok'     => false,
	);
}

/**
 * Arma los grupos de requisitos según el tipo de proveedor.
 * $tipo: 1 Física, 2 Moral, 3 Contratista
 */
function exp_grupos($tipo) {
	$grupos = array();

	// --- Datos de la empresa
	$grupos['Datos de la empresa'] = array(
		exp_req('principales',     'Perfil de proveedor', 'Datos generales y de contacto', 'la-id-card'),
		exp_req('logo',            'Logo de la empresa', 'Imagen que te identifica', 'la-image'),
		exp_req('referencias',     $tipo == 3 ? 'Recomendaciones comerciales' : 'Referencias comerciales', 'Clientes que respaldan tu trabajo', 'la-handshake'),
		exp_req('certificaciones', 'Certificaciones', 'Acreditaciones vigentes', 'la-certificate'),
	);

	// --- Documentos legales y fiscales
	$docs = array(
		$tipo == 1
			? exp_req('ine', 'Identificación Oficial', 'Del proveedor', 'la-address-card')
			: exp_req('iorl', 'Identificación del Representante Legal', 'Identificación oficial', 'la-address-card'),
		exp_req('csf',    'Constancia de Situación Fiscal', $tipo == 1 ? 'Persona Física o Actividad Empresarial' : 'Persona Moral', 'la-file-invoice'),
		exp_req('cdd',    'Comprobante de Domicilio', 'Recibo de servicios', 'la-home'),
		exp_req('edocta', 'Estado de Cuenta Bancario', 'Carátula para comprobar cuenta y CLABE', 'la-university'),
		exp_req('opcs',   'Opinión de Cumplimiento', 'Opinión positiva emitida por el SAT', 'la-check-circle'),
	);
	if ($tipo == 2 || $tipo == 3) {
		$docs[] = exp_req('ac',   'Acta Constitutiva', 'Documento de la sociedad', 'la-landmark');
		$docs[] = exp_req('pnrl', 'Poder Notarial', 'Del Representante Legal', 'la-gavel');
	}
	$grupos['Documentos legales y fiscales'] = $docs;

	// --- Requisitos exclusivos de contratista
	if ($tipo == 3) {
		$grupos['Requisitos de contratista'] = array(
			exp_req('upp',            'Pagos provisionales', 'Último pago de ISR, IVA y retención de sueldos y salarios', 'la-receipt'),
			exp_req('eoss',           'Seguro Social (IMSS)', 'Comprobante de pago (outsourcing) y lista de personal registrado', 'la-users'),
			exp_req('repse',          'REPSE', 'Registro de servicios especializados', 'la-clipboard-check'),
			exp_req('recom_sec_cons', 'Recomendaciones de construcción', 'Dentro del sector', 'la-hard-hat'),
			exp_req('cat_trab_prev',  'Catálogo de trabajos', 'Proyectos realizados', 'la-folder-open'),
		);
	}

	// --- Conformidad
	$firmas = array();
	if ($tipo == 3) {
		$firmas[] = exp_req('firma_conform',  'Firma de conformidad', 'Aceptación de requisitos', 'la-signature');
		$firmas[] = exp_req('firma_reg_disen', 'Reglas de Diseño', 'Firma del Reglamento de Construcción', 'la-drafting-compass');
	}
	$firmas[] = exp_req('ce', 'Código de ética', 'Aceptar de conformidad', 'la-balance-scale');
	$grupos['Conformidad'] = $firmas;

	return $grupos;
}

/**
 * Marca cada requisito como completado/pendiente y calcula totales.
 * Devuelve array(grupos, total, listos, siguiente).
 */
function exp_resumen($grupos, $datos) {
	$total = 0;
	$listos = 0;
	$siguiente = null;

	foreach ($grupos as $nombre => $items) {
		foreach ($items as $k => $item) {
			$ok = (isset($datos[$item['clave']]) && $datos[$item['clave']] == 1);
			$grupos[$nombre][$k]['ok'] = $ok;
			$total++;
			if ($ok) {
				$listos++;
			} elseif ($siguiente === null) {
				$siguiente = $item['clave'];
			}
		}
	}

	return array($grupos, $total, $listos, $siguiente);
}

/** Estado del proveedor: array(etiqueta, color, mensaje). */
function exp_estado($datos) {
	$status = isset($datos['status']) ? $datos['status'] : 0;
	$porcentaje = isset($datos['porcentaje']) ? $datos['porcentaje'] : 0;

	if ($status == 3) {
		return array('Autorizado', 'success', 'Ya puedes cargar los archivos PDF y XML de tus facturas.');
	}
	if ($status == 2) {
		return array('Revisado', 'primary', 'Falta la firma de autorización para que puedas cargar facturas.');
	}
	if ($status == 1 && $porcentaje == 100) {
		return array('En revisión', 'info', 'Estamos revisando tu información. Al terminar podrás subir tus facturas.');
	}
	return array('Pendiente', 'warning', 'Completa tu expediente para activarte como proveedor.');
}

/** Fecha límite: array(fecha en español, días restantes o null). */
function exp_fecha_limite($fecha) {
	if ($fecha == '') {
		return array('', null);
	}

	$ts = strtotime(preg_replace('/\b(del|de)\b/', '', $fecha));
	$dias = $ts ? (int) floor(($ts - strtotime('today')) / 86400) : null;

	$fecha = strtr($fecha, array(
		'Monday' => 'lunes', 'Tuesday' => 'martes', 'Wednesday' => 'miércoles', 'Thursday' => 'jueves',
		'Friday' => 'viernes', 'Saturday' => 'sábado', 'Sunday' => 'domingo',
		'January' => 'enero', 'February' => 'febrero', 'March' => 'marzo', 'April' => 'abril',
		'May' => 'mayo', 'June' => 'junio', 'July' => 'julio', 'August' => 'agosto',
		'September' => 'septiembre', 'October' => 'octubre', 'November' => 'noviembre', 'December' => 'diciembre',
	));

	return array($fecha, $dias);
}

/** Texto de los días restantes. */
function exp_texto_dias($dias) {
	if ($dias < 0)  return 'Plazo vencido';
	if ($dias == 0) return 'Vence hoy';
	if ($dias == 1) return 'Queda 1 día';
	return 'Quedan ' . $dias . ' días';
}

/** Dibuja la tarjeta de un requisito. */
function exp_render_item($item, $esSiguiente) {
	$estado = $item['ok'] ? 'done' : 'pending';
	$url = STASIS . '/perfil/datos/' . $item['clave'];
	?>
	<div class="col-md-6 col-xl-4 mb-5 exp-col" data-ok="<?php echo $item['ok'] ? 1 : 0; ?>">
		<a href="<?php echo e($url); ?>" class="exp-item exp-item--<?php echo $estado; ?>">
			<span class="exp-icon mr-4">
				<i class="la <?php echo e($item['icono']); ?>"></i>
				<?php if ($item['ok']) { ?><i class="la la-check-circle exp-icon-check"></i><?php } ?>
			</span>
			<span class="flex-grow-1 mr-3">
				<span class="d-block font-weight-bolder text-dark font-size-lg"><?php echo e($item['titulo']); ?></span>
				<span class="d-block text-muted"><?php echo e($item['desc']); ?></span>
			</span>
			<span class="exp-estado">
				<?php if ($item['ok']) { ?>
					<span class="label label-inline font-weight-bold label-light-success">Listo</span>
					<span class="exp-accion text-muted">Ver o editar</span>
				<?php } else { ?>
					<span class="label label-inline font-weight-bold label-warning"><?php echo $esSiguiente ? 'Siguiente' : 'Pendiente'; ?></span>
					<span class="exp-accion text-primary font-weight-bold">Completar</span>
				<?php } ?>
			</span>
		</a>
	</div>
	<?php
}

/* =========================================================
 * 2. DATOS DE LA VISTA
 * ========================================================= */

$tipo = $_SESSION['login_tipo']; // 1 Física, 2 Moral, 3 Contratista

list($grupos, $total, $listos, $siguiente) = exp_resumen(exp_grupos($tipo), $datos);
$pendientes = $total - $listos;
$expedienteCompleto = ($datos['porcentaje'] == 100);

list($st_etiqueta, $st_color, $st_mensaje) = exp_estado($datos);
list($fecha, $dias) = exp_fecha_limite(isset($datos['fechaVencimiento']) ? $datos['fechaVencimiento'] : '');

$mostrarFactura = ($expedienteCompleto && $datos['status'] == 3);
?>

<!-- =========================================================
     3. ESTILOS
     ========================================================= -->
<style>
.exp-hero{border-top:4px solid #1f3a5f}
.exp-stat{height:100%;padding:1.75rem 1rem;border-radius:.85rem}
.exp-stat i{display:block;font-size:2.4rem;line-height:1;margin-bottom:.75rem;color:inherit}
.exp-num{font-size:2.5rem;font-weight:700;line-height:1;margin-bottom:.25rem; text-align: center;}
.exp-stat--ok{background:#C9F7F5;color:#1BC5BD}
.exp-stat--pend{background:#FFF4DE;color:#FFA800}

/* Tarjeta base */
.exp-item{position:relative;display:flex;align-items:center;height:100%;padding:1.25rem;border-radius:.85rem;border:1px solid #e4e8f1;border-left-width:5px;transition:border-color .15s,box-shadow .15s}
.exp-item:hover,.exp-item:focus{text-decoration:none;box-shadow:0 8px 24px rgba(31,58,95,.12)}

/* Pendiente: llama la atención */
.exp-item--pending{background:#fffaf0;border-color:#f3d9a4;border-left-color:#f6a800}
.exp-item--pending:hover,.exp-item--pending:focus{border-color:#f6a800}
.exp-item--pending .exp-icon{background:#ffe9bd}
.exp-item--pending .exp-icon > i:first-child{color:#b87500}

/* Completado: más tranquilo */
.exp-item--done{background:#f6fcfb;border-color:#cdeee9;border-left-color:#0f9d92}
.exp-item--done:hover,.exp-item--done:focus{border-color:#0f9d92}
.exp-item--done .exp-icon{background:#d5f3ef}
.exp-item--done .exp-icon > i:first-child{color:#0f9d92}
.exp-item--done .font-weight-bolder.text-dark{color:#3f5b57 !important}

/* Icono */
.exp-icon{position:relative;flex:0 0 48px;height:48px;border-radius:.75rem;display:flex;align-items:center;justify-content:center}
.exp-icon > i:first-child{font-size:1.8rem}
.exp-icon-check{position:absolute;right:-8px;bottom:-8px;font-size:1.25rem;color:#fff;background:#0f9d92;border-radius:50%;border:2px solid #fff;line-height:1}

/* Estado a la derecha */
.exp-estado{display:flex;flex-direction:column;align-items:flex-end;flex:0 0 auto}
.exp-accion{margin-top:.35rem;font-size:.85rem}

/* Encabezado de grupo */
.exp-grupo{border-top:4px solid #f6a800}
.exp-grupo--done{border-top-color:#0f9d92}
.exp-progress{width:120px;height:6px}

/* Filtros */
#exp-filtro .btn.active{color:#fff}
#exp-filtro .btn.active .label{background:#fff}
#exp-filtro .btn.active[data-ver="todos"]{background:#3699FF;border-color:#3699FF}
#exp-filtro .btn.active[data-ver="todos"] .label{color:#3699FF}
#exp-filtro .btn.active[data-ver="0"]{background:#FFA800;border-color:#FFA800}
#exp-filtro .btn.active[data-ver="0"] .label{color:#FFA800}
#exp-filtro .btn.active[data-ver="1"]{background:#1BC5BD;border-color:#1BC5BD}
#exp-filtro .btn.active[data-ver="1"] .label{color:#1BC5BD}

/* Sin resultados */
#exp-vacio{display:none}
</style>

<!-- =========================================================
     4. RESUMEN DEL EXPEDIENTE
     ========================================================= -->
<div class="card card-custom gutter-b exp-hero">
	<div class="card-body">
		<div class="row align-items-center">

			<div class="col-xxl-3 col-sm-4 col-6">
				<div id="porcentaje-cumplimiento" style="height: 200px"></div>
			</div>

			<div class="col-xxl-6 col-sm-8 col-6">
				<span class="label label-inline label-lg label-light-<?php echo e($st_color); ?> font-weight-bolder mb-3"><?php echo e($st_etiqueta); ?></span>
				<h2 class="font-weight-bolder text-dark mb-2">Tu expediente</h2>
				<p class="text-muted font-size-lg mb-5"><?php echo e($st_mensaje); ?></p>

				<?php if ($expedienteCompleto) { ?>
					<a href="<?php echo STASIS; ?>/perfil/pdf/<?php echo e($_SESSION['login_uniqueid']); ?>" class="btn btn-primary font-weight-bolder">
						<i class="la la-download"></i> Descargar expediente PDF
					</a>
				<?php } elseif ($siguiente) { ?>
					<a href="<?php echo STASIS; ?>/perfil/datos/<?php echo e($siguiente); ?>" class="btn btn-primary font-weight-bolder">
						<i class="la la-arrow-circle-right"></i> Continuar con el siguiente requisito
					</a>
				<?php } ?>
			</div>

			<div class="col-xxl-3 mt-6 mt-lg-0">
				<div class="row mb-5">
					<div class="col-6 pr-2">
						<div class="exp-stat exp-stat--ok text-center">
							<!-- <i class="la la-check-circle" aria-hidden="true"></i> -->
							<div class="exp-num"><?php echo $listos; ?></div>
							<span class="font-weight-bold" style="white-space: nowrap;">Completados</span>
						</div>
					</div>
					<div class="col-6 pl-2">
						<div class="exp-stat exp-stat--pend text-center">
							<!-- <i class="la la-clock" aria-hidden="true"></i> -->
							<div class="exp-num"><?php echo $pendientes; ?></div>
							<span class="font-weight-bold" style="white-space: nowrap;">Pendientes</span>
						</div>
					</div>
				</div>

				<?php if (!$expedienteCompleto && $fecha != '') { ?>
				<div class="bg-light-<?php echo ($dias !== null && $dias < 0) ? 'danger' : 'warning'; ?> rounded p-4 text-center">
					<?php if ($dias !== null) { ?>
						<div class="font-weight-bolder font-size-h5 text-dark"><?php echo exp_texto_dias($dias); ?></div>
					<?php } ?>
					<span class="text-dark-50">Fecha límite: <?php echo e($fecha); ?></span>
				</div>
				<?php } ?>
			</div>

		</div>
	</div>
</div>

<?php if ($tipo == 3) { ?>
<!-- <div class="alert alert-custom alert-light-primary gutter-b" role="alert">
	<div class="alert-icon"><i class="la la-info-circle"></i></div>
	<div class="alert-text">
		Por darte de alta como <b>Contratista de Proyectos y Obras</b>, descarga y lee la
		<a class="font-weight-bolder" href="<?php echo STASIS; ?>/data/privada/Solicitud_de_Requisitos_a_Contratistas.docx" target="_blank">Solicitud de Requisitos a Contratistas</a>.
	</div>
</div> -->
<?php } ?>

<!-- =========================================================
     5. REQUISITOS POR GRUPO
     ========================================================= -->
<div class="d-flex justify-content-start mb-4">
	<div class="btn-group" id="exp-filtro" role="group" aria-label="Filtrar requisitos">
		<button type="button" class="btn btn-white active" data-ver="todos">Todos <span class="label label-rounded label-primary ml-1"><?php echo $total; ?></span></button>
		<button type="button" class="btn btn-white" data-ver="0">Pendientes <span class="label label-rounded label-warning ml-1"><?php echo $pendientes; ?></span></button>
		<button type="button" class="btn btn-white" data-ver="1">Completados <span class="label label-rounded label-success ml-1"><?php echo $listos; ?></span></button>
	</div>
</div>

<?php foreach ($grupos as $nombre => $items) {
	$gTotal = count($items);
	$gListos = 0;
	foreach ($items as $it) { if ($it['ok']) $gListos++; }
	$gCompleto = ($gListos == $gTotal);
	$gPorc = $gTotal ? round($gListos * 100 / $gTotal) : 0;
?>
<div class="card card-custom gutter-b exp-grupo exp-grupo--<?php echo $gCompleto ? 'done' : 'pending'; ?>">
	<div class="card-header border-0">
		<h3 class="card-title py-5 py-md-0">
			<span class="card-label font-weight-bolder text-dark"><?php echo e($nombre); ?></span>
		</h3>
		<div class="card-toolbar">
			<span class="label label-inline font-weight-bold label-light-<?php echo $gCompleto ? 'success' : 'primary'; ?> mr-3">
				<?php echo $gCompleto ? 'Completo' : $gListos . ' de ' . $gTotal; ?>
			</span>
			<div class="progress exp-progress">
				<div class="progress-bar bg-<?php echo $gCompleto ? 'success' : 'primary'; ?>" role="progressbar" style="width: <?php echo $gPorc; ?>%"></div>
			</div>
		</div>
	</div>

	<div class="card-body py-0">
		<div class="row">
			<?php foreach ($items as $item) {
				exp_render_item($item, $item['clave'] === $siguiente);
			} ?>
		</div>
	</div>
</div>
<?php } ?>

<div id="exp-vacio" class="text-center text-muted py-10">
	<i class="la la-check-circle text-success" style="font-size: 3rem;"></i>
	<div class="font-size-lg mt-2" id="exp-vacio-msg"></div>
</div>

<script>
(function () {
	var filtro = document.getElementById('exp-filtro');
	var vacio = document.getElementById('exp-vacio');
	var mensajes = {
		'0': 'No tienes requisitos pendientes. ¡Tu expediente está completo!',
		'1': 'Aún no has completado ningún requisito.'
	};

	filtro.addEventListener('click', function (e) {
		var btn = e.target.closest('button[data-ver]');
		if (!btn) return;

		var ver = btn.getAttribute('data-ver');
		filtro.querySelectorAll('button').forEach(function (b) {
			b.classList.toggle('active', b === btn);
		});

		var hayVisibles = false;
		document.querySelectorAll('.exp-grupo').forEach(function (g) {
			var visibles = 0;
			g.querySelectorAll('.exp-col').forEach(function (c) {
				var mostrar = ver === 'todos' || c.getAttribute('data-ok') === ver;
				c.style.display = mostrar ? '' : 'none';
				if (mostrar) visibles++;
			});
			g.style.display = visibles ? '' : 'none';
			if (visibles) hayVisibles = true;
		});

		vacio.style.display = hayVisibles ? 'none' : 'block';
		document.getElementById('exp-vacio-msg').textContent = mensajes[ver] || '';
	});
})();
</script>

<?php
/* =========================================================
 * 6. FACTURAS (solo proveedor autorizado con expediente al 100%)
 * ========================================================= */
if ($mostrarFactura) {
?>
<div class="row">
	<div class="col-xl-12">
		<div class="card card-custom gutter-b">

			<div class="card-header border-0">
				<h3 class="card-title">
					<span class="card-label font-weight-bolder text-dark">Listado de Requisiciones Asignadas</span>
				</h3>

				<div class="card-toolbar">
					<form method="get" action="<?php echo STASIS; ?>/perfil/carga/">
						<input type="hidden" name="ids" id="ids" />
						<button type="submit" id="btn-cargar" class="btn btn-primary btn-md py-2 mr-5 font-weight-bolder" style="display: none;">
							<i class="fa fa-upload"></i> Cargar PDF y XML
						</button>
					</form>

					<div class="text-right">
						<div class="input-icon">
							<input type="text" class="form-control" placeholder="Buscar..." id="kt_datatable_search">
							<span><i class="las la-search text-muted"></i></span>
						</div>
					</div>
				</div>
			</div>

			<div class="card-body pt-2">

				<ul class="nav nav-tabs nav-bold mb-7">
					<li class="nav-item">
						<a class="nav-link active" data-toggle="tab" href="#pendientes">
							<span class="nav-icon"><i class="fa fa-clock"></i></span>
							<span class="nav-text">Pendientes <span class="label label-rounded label-warning" style="width: 40px;"><?php echo (int) $listado['nPendientes']; ?></span></span>
						</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" data-toggle="tab" href="#cargados">
							<span class="nav-icon"><i class="fa fa-check"></i></span>
							<span class="nav-text">PDF/XML Cargado <span class="label label-rounded label-success" style="width: 40px;"><?php echo (int) $listado['nCargados']; ?></span></span>
						</a>
					</li>
				</ul>

				<div class="tab-content">

					<!-- Pendientes -->
					<div class="tab-pane active" id="pendientes" role="tabpanel">
						<table class="table table-bordered table-striped text-center kt_datatable-1">
							<thead>
								<tr>
									<th>Cargar XML/PDF</th>
									<th>Folio Requisición</th>
									<th>Orden de Compra</th>
									<th>Solicitado Por</th>
									<th>Departamento</th>
									<th>Producto</th>
									<th>Cantidad</th>
								</tr>
							</thead>
							<tbody>
								<?php foreach ($listado['pendientes'] as $dato) { ?>
								<tr>
									<td><input type="checkbox" class="form-control checkbox-carga" style="width: 20px; height: 20px; margin: 0 auto;" name="checkboxIds" value="<?php echo e($dato['id']); ?>"></td>
									<td><?php echo e($dato['id_requisicion']); ?></td>
									<td><?php echo e($dato['oc']); ?></td>
									<td><?php echo e($dato['solicita']); ?></td>
									<td><?php echo e($dato['departamento']); ?></td>
									<td><?php echo e($dato['producto']); ?></td>
									<td><?php echo e($dato['cantidad']); ?></td>
								</tr>
								<?php } ?>
							</tbody>
						</table>
					</div>

					<!-- Cargados -->
					<div class="tab-pane" id="cargados" role="tabpanel">
						<table class="table table-bordered table-striped text-center kt_datatable-0">
							<thead>
								<tr>
									<th>Folio Requisición</th>
									<th>Orden de Compra</th>
									<th>Archivo PDF</th>
									<th>Archivo XML</th>
									<th>Subtotal</th>
									<th>IVA</th>
									<th>Total</th>
									<th>T.C.</th>
									<th>Fecha Cargada</th>
									<th>Status</th>
								</tr>
							</thead>
							<tbody>
								<?php foreach ($listado['cargados'] as $dato) {
									$rutaFacturas = STASIS . '/data/privada/facturas/';
								?>
								<tr>
									<td><?php echo e($dato['id_requisicion']); ?></td>
									<td><?php echo e($dato['oc']); ?></td>
									<td><a target="_blank" href="<?php echo e($rutaFacturas . $dato['archivo_pdf']); ?>"><?php echo e($dato['archivo_pdf']); ?></a></td>
									<td><a target="_blank" href="<?php echo e($rutaFacturas . $dato['archivo_xml']); ?>"><?php echo e($dato['archivo_xml']); ?></a></td>
									<td><?php echo e($dato['subtotal']); ?></td>
									<td><?php echo e($dato['iva']); ?></td>
									<td><?php echo e($dato['total']); ?></td>
									<td><?php echo e($dato['tipo_cambio']); ?></td>
									<td><?php echo e($dato['fecha_carga']); ?></td>
									<td><span class="label label-inline label-light-warning font-weight-bold">PENDIENTE DE PAGO</span></td>
								</tr>
								<?php } ?>
							</tbody>
						</table>
					</div>

				</div>
			</div>
		</div>
	</div>
</div>
<?php } ?>

<?php
require_once(APP . '/vistas/inc/pie_pagina.php');
?>