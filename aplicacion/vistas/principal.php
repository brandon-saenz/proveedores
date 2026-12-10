<?php
require_once(APP . '/vistas/inc/encabezado.php');

$tipo = $_SESSION['login_tipo']; // 1 Física, 2 Moral, 3 Contratista

// [clave, título, descripción, icono]
$grupos = array();
$grupos['Datos de la empresa'] = array(
	array('principales', 'Perfil de proveedor', 'Datos generales y de contacto', 'la-id-card'),
	array('logo', 'Logo de la empresa', 'Imagen que te identifica', 'la-image'),
	array('referencias', $tipo == 3 ? 'Recomendaciones comerciales' : 'Referencias comerciales', 'Clientes que respaldan tu trabajo', 'la-handshake'),
	array('certificaciones', 'Certificaciones', 'Acreditaciones vigentes', 'la-certificate'),
);

$docs = array(
	$tipo == 1
		? array('ine', 'Identificación Oficial', 'Del proveedor', 'la-address-card')
		: array('iorl', 'Identificación del Representante Legal', 'Identificación oficial', 'la-address-card'),
	array('csf', 'Constancia de Situación Fiscal', $tipo == 1 ? 'Persona Física o Actividad Empresarial' : 'Persona Moral', 'la-file-invoice'),
	array('cdd', 'Comprobante de Domicilio', 'Recibo de servicios', 'la-home'),
	array('edocta', 'Estado de Cuenta Bancario', 'Carátula para comprobar cuenta y CLABE', 'la-university'),
	array('opcs', 'Opinión de Cumplimiento', 'Opinión positiva emitida por el SAT', 'la-check-circle'),
);
if ($tipo == 2 || $tipo == 3) {
	$docs[] = array('ac', 'Acta Constitutiva', 'Documento de la sociedad', 'la-landmark');
	$docs[] = array('pnrl', 'Poder Notarial', 'Del Representante Legal', 'la-gavel');
}
$grupos['Documentos legales y fiscales'] = $docs;

if ($tipo == 3) {
	$grupos['Requisitos de contratista'] = array(
		array('upp', 'Pagos provisionales', 'Último pago de ISR, IVA y retención de sueldos y salarios', 'la-receipt'),
		array('eoss', 'Seguro Social (IMSS)', 'Comprobante de pago (outsourcing) y lista de personal registrado', 'la-users'),
		array('repse', 'REPSE', 'Registro de servicios especializados', 'la-clipboard-check'),
		array('recom_sec_cons', 'Recomendaciones de construcción', 'Dentro del sector', 'la-hard-hat'),
		array('cat_trab_prev', 'Catálogo de trabajos', 'Proyectos realizados', 'la-folder-open'),
	);
}

$firmas = array();
if ($tipo == 3) {
	$firmas[] = array('firma_conform', 'Firma de conformidad', 'Aceptación de requisitos', 'la-signature');
	$firmas[] = array('firma_reg_disen', 'Reglas de Diseño', 'Firma del Reglamento de Construcción', 'la-drafting-compass');
}
$firmas[] = array('ce', 'Código de ética', 'Aceptar de conformidad', 'la-balance-scale');
$grupos['Conformidad'] = $firmas;

$total = 0;
$listos = 0;
$siguiente = null;
foreach ($grupos as $items) {
	foreach ($items as $i) {
		$total++;
		if (isset($datos[$i[0]]) && $datos[$i[0]] == 1) $listos++;
		elseif ($siguiente === null) $siguiente = $i;
	}
}

// Status del proveedor: [etiqueta, color, mensaje]
if ($datos['status'] == 3) {
	$st = array('Autorizado', 'success', 'Ya puedes cargar los archivos PDF y XML de tus facturas.');
} elseif ($datos['status'] == 2) {
	$st = array('Revisado', 'primary', 'Falta la firma de autorización para que puedas cargar facturas.');
} elseif ($datos['status'] == 1 && $datos['porcentaje'] == 100) {
	$st = array('En revisión', 'info', 'Estamos revisando tu información. Al terminar podrás subir tus facturas.');
} else {
	$st = array('Pendiente', 'warning', 'Completa tu expediente para activarte como proveedor.');
}

// Fecha en español y días restantes
$fecha = isset($datos['fechaVencimiento']) ? $datos['fechaVencimiento'] : '';
$ts = strtotime(preg_replace('/\b(del|de)\b/', '', $fecha));
$dias = $ts ? (int) floor(($ts - strtotime('today')) / 86400) : null;
$fecha = strtr($fecha, array(
	'Monday'=>'lunes','Tuesday'=>'martes','Wednesday'=>'miércoles','Thursday'=>'jueves','Friday'=>'viernes','Saturday'=>'sábado','Sunday'=>'domingo',
	'January'=>'enero','February'=>'febrero','March'=>'marzo','April'=>'abril','May'=>'mayo','June'=>'junio','July'=>'julio','August'=>'agosto','September'=>'septiembre','October'=>'octubre','November'=>'noviembre','December'=>'diciembre'
));
?>

<style>
.exp-hero{border-top:4px solid #1f3a5f}
.exp-num{font-size:1.9rem;font-weight:700;color:#1f3a5f;line-height:1}
.exp-item{display:flex;align-items:center;height:100%;padding:1.25rem;background:#fff;border:1px solid #e4e8f1;border-radius:.85rem;transition:border-color .15s,box-shadow .15s}
.exp-item:hover,.exp-item:focus{border-color:#3f73b5;box-shadow:0 8px 24px rgba(31,58,95,.12)}
.exp-icon{flex:0 0 48px;height:48px;border-radius:.75rem;display:flex;align-items:center;justify-content:center;background:#fff4de}
.exp-icon i{font-size:1.8rem;color:#c98500}
.exp-ok .exp-icon{background:#e3f8f5}
.exp-ok .exp-icon i{color:#0f9d92}
</style>

<div class="card card-custom gutter-b exp-hero">
	<div class="card-body">
		<div class="row align-items-center">
			<div class="col-lg-3">
				<div id="porcentaje-cumplimiento" style="height: 200px"></div>
			</div>
			<div class="col-lg-6">
				<span class="label label-inline label-lg label-light-<?php echo $st[1]; ?> font-weight-bolder mb-3"><?php echo $st[0]; ?></span>
				<h2 class="font-weight-bolder text-dark mb-2">Tu expediente de proveedor</h2>
				<p class="text-muted font-size-lg mb-5"><?php echo $st[2]; ?></p>
				<?php if ($datos['porcentaje'] == 100) { ?>
					<a href="<?php echo STASIS; ?>/perfil/pdf/<?php echo $_SESSION['login_uniqueid']; ?>" class="btn btn-primary font-weight-bolder"><i class="la la-download"></i> Descargar expediente PDF</a>
				<?php } elseif ($siguiente) { ?>
					<a href="<?php echo STASIS; ?>/perfil/datos/<?php echo $siguiente[0]; ?>" class="btn btn-primary font-weight-bolder"><i class="la la-arrow-circle-right"></i> Continuar con: <?php echo $siguiente[1]; ?></a>
				<?php } ?>
			</div>
			<div class="col-lg-3 mt-6 mt-lg-0">
				<div class="d-flex justify-content-around text-center mb-5">
					<div><div class="exp-num"><?php echo $listos; ?></div><span class="text-muted">Completados</span></div>
					<div><div class="exp-num"><?php echo $total - $listos; ?></div><span class="text-muted">Pendientes</span></div>
				</div>
				<?php if ($datos['porcentaje'] != 100 && $fecha != '') { ?>
				<div class="bg-light-warning rounded p-4 text-center">
					<?php if ($dias !== null) { ?>
					<div class="font-weight-bolder font-size-h5 text-dark">
						<?php echo $dias < 0 ? 'Plazo vencido' : ($dias == 0 ? 'Vence hoy' : ($dias == 1 ? 'Queda 1 día' : "Quedan $dias días")); ?>
					</div>
					<?php } ?>
					<span class="text-dark-50">Fecha límite: <?php echo $fecha; ?></span>
				</div>
				<?php } ?>
			</div>
		</div>
	</div>
</div>

<?php if ($tipo == 3) { ?>
<div class="alert alert-custom alert-light-primary gutter-b" role="alert">
	<div class="alert-icon"><i class="la la-info-circle"></i></div>
	<div class="alert-text">Por darte de alta como <b>Contratista de Proyectos y Obras</b>, descarga y lee la <a class="font-weight-bolder" href="<?php echo STASIS; ?>/data/privada/Solicitud_de_Requisitos_a_Contratistas.docx" target="_blank">Solicitud de Requisitos a Contratistas</a>.</div>
</div>
<?php } ?>

<div class="d-flex justify-content-end mb-2">
	<div class="btn-group" id="exp-filtro" role="group" aria-label="Filtrar requisitos">
		<button type="button" class="btn btn-white active" data-ver="todos">Todos</button>
		<button type="button" class="btn btn-white" data-ver="0">Pendientes</button>
		<button type="button" class="btn btn-white" data-ver="1">Completados</button>
	</div>
</div>

<?php foreach ($grupos as $nombre => $items) { ?>
<div class="exp-grupo mb-4">
	<h4 class="font-weight-bolder text-dark mb-4"><?php echo $nombre; ?></h4>
	<div class="row">
		<?php foreach ($items as $i) {
			$ok = (isset($datos[$i[0]]) && $datos[$i[0]] == 1) ? 1 : 0;
		?>
		<div class="col-md-6 col-xl-4 mb-5 exp-col" data-ok="<?php echo $ok; ?>">
			<a href="<?php echo STASIS; ?>/perfil/datos/<?php echo $i[0]; ?>" class="exp-item <?php if ($ok) echo 'exp-ok'; ?>">
				<span class="exp-icon mr-4"><i class="la <?php echo $i[3]; ?>"></i></span>
				<span class="flex-grow-1 mr-3">
					<span class="d-block font-weight-bolder text-dark font-size-lg"><?php echo $i[1]; ?></span>
					<span class="d-block text-muted"><?php echo $i[2]; ?></span>
				</span>
				<span class="label label-inline font-weight-bold label-light-<?php echo $ok ? 'success' : 'warning'; ?>"><?php echo $ok ? 'Listo' : 'Pendiente'; ?></span>
			</a>
		</div>
		<?php } ?>
	</div>
</div>
<?php } ?>

<script>
document.getElementById('exp-filtro').addEventListener('click', function (e) {
	var ver = e.target.getAttribute('data-ver');
	if (ver === null) return;
	this.querySelectorAll('button').forEach(function (b) { b.classList.toggle('active', b === e.target); });
	document.querySelectorAll('.exp-grupo').forEach(function (g) {
		var visibles = 0;
		g.querySelectorAll('.exp-col').forEach(function (c) {
			var mostrar = ver === 'todos' || c.getAttribute('data-ok') === ver;
			c.style.display = mostrar ? '' : 'none';
			if (mostrar) visibles++;
		});
		g.style.display = visibles ? '' : 'none';
	});
});
</script>

<?php if ($datos['porcentaje'] == 100 && $datos['status'] == 3) { ?>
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
					    <button type="submit" id="btn-cargar" class="btn btn-primary btn-md py-2 mr-5 font-weight-bolder" style="display: none;"><i class="fa fa-upload"></i> Cargar PDF y XML</button>
					</form>

					<div class="text-right">
						<div class="input-icon">
							<input type="text" class="form-control" placeholder="Buscar..." id="kt_datatable_search">
							<span>
								<i class="las la-search text-muted"></i>
							</span>
						</div>
					</div>

				</div>

			</div>

			<div class="card-body pt-2">
				<div class="mb-7">
					<div class="row">

						<div class="col-md-12">
							<ul class="nav nav-tabs nav-bold">
								<li class="nav-item">
									<a class="nav-link active" data-toggle="tab" href="#pendientes">
										<span class="nav-icon">
											<i class="fa fa-clock"></i>
										</span>
										<span class="nav-text">Pendientes <span class="label label-rounded label-success" style="width: 40px;"><?php echo $listado['nPendientes']; ?></span></span>
									</a>
								</li>
								<li class="nav-item">
									<a class="nav-link" data-toggle="tab" href="#cargados">
										<span class="nav-icon">
											<i class="fa fa-check"></i>
										</span>
										<span class="nav-text">PDF/XML Cargado <span class="label label-rounded label-primary" style="width: 40px;"><?php echo $listado['nCargados']; ?></span></span>
									</a>
								</li>
							</ul>
						</div>
						
					</div>
				</div>

				<div class="row">
					<div class="col-md-12">

						<div class="tab-content">
							<!-- Pendientes -->
							<div class="tab-pane active" id="pendientes" role="tabpanel">
								<table class="table table-bordered table-striped kt_datatable-1">
						  			<thead>
						  				<tr>
									    	<th style="text-align: center;">Cargar XML/PDF</th>
									    	<th style="text-align: center;">Folio Requisición</th>
									    	<th style="text-align: center;">Orden de Compra</th>
									    	<th style="text-align: center;">Solicitado Por</th>
									    	<th style="text-align: center;">Departamento</th>
									    	<th style="text-align: center;">Producto</th>
									    	<th style="text-align: center;">Cantidad</th>
								    	</tr>
								    </thead>
									<tbody>
										<?php
										foreach ($listado['pendientes'] as $dato) {
										?>
										<tr>
											<td style="text-align: center;">
												<input type="checkbox" class="form-control checkbox-carga" style="width: 20px; height: 20px;" name="checkboxIds" value="<?php echo $dato['id']; ?>">
											</td>
											<td style="text-align: center;"><?php echo $dato['id_requisicion']; ?></td>
											<td style="text-align: center;"><?php echo $dato['oc']; ?></td>
											<td style="text-align: center;"><?php echo $dato['solicita']; ?></td>
											<td style="text-align: center;"><?php echo $dato['departamento']; ?></td>
											<td style="text-align: center;"><?php echo $dato['producto']; ?></td>
											<td style="text-align: center;"><?php echo $dato['cantidad']; ?></td>
										</tr>
										<?php
										}
										?>
									</tbody>
								</table>
							</div>

							<!-- Cargados -->
							<div class="tab-pane" id="cargados" role="tabpanel">
								<table class="table table-bordered table-striped kt_datatable-0">
						  			<thead>
						  				<tr>
									    	<th style="text-align: center;">Folio Requisición</th>
									    	<th style="text-align: center;">Orden de Compra</th>
									    	<th style="text-align: center;">Archivo PDF</th>
									    	<th style="text-align: center;">Archivo XML</th>
									    	<th style="text-align: center;">Subtotal</th>
									    	<th style="text-align: center;">IVA</th>
									    	<th style="text-align: center;">Total</th>
									    	<th style="text-align: center;">T.C.</th>
									    	<th style="text-align: center;">Fecha Cargada</th>
									    	<th style="text-align: center;">Status</th>
								    	</tr>
								    </thead>
									<tbody>
										<?php
										foreach ($listado['cargados'] as $dato) {
										?>
										<tr>
											<td style="text-align: center;"><?php echo $dato['id_requisicion']; ?></td>
											<td style="text-align: center;"><?php echo $dato['oc']; ?></td>
											<td style="text-align: center;"><a target="_blank" href="<?php echo STASIS; ?>/data/privada/facturas/<?php echo $dato['archivo_pdf']; ?>"><?php echo $dato['archivo_pdf']; ?></a></td>
											<td style="text-align: center;"><a target="_blank" href="<?php echo STASIS; ?>/data/privada/facturas/<?php echo $dato['archivo_xml']; ?>"><?php echo $dato['archivo_xml']; ?></a></td>
											<td style="text-align: center;"><?php echo $dato['subtotal']; ?></td>
											<td style="text-align: center;"><?php echo $dato['iva']; ?></td>
											<td style="text-align: center;"><?php echo $dato['total']; ?></td>
											<td style="text-align: center;"><?php echo $dato['tipo_cambio']; ?></td>
											<td style="text-align: center;"><?php echo $dato['fecha_carga']; ?></td>
											<td style="text-align: center;">PENDIENTE DE PAGO</td>
										</tr>
										<?php
										}
										?>
									</tbody>
								</table>
							</div>
						</div>
						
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