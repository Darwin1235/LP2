
<?php
// Vista del modulo contratos.
$esc = static function ($texto): string {
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
};
?>

<h3 class="mb-4">Contratos de alquiler</h3>

<?php if ($alerta): ?>
    <div class="alert alert-<?= $alerta['ok'] ? 'success' : 'danger' ?>" role="alert">
        <?= $esc($alerta['mensaje']) ?>
    </div>
<?php endif; ?>

<div class="row g-4">

    <!-- FORMULARIO DE NUEVO CONTRATO -->
    <div class="col-lg-4">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">
                Nuevo contrato
            </div>

            <div class="card-body">

                <form id="form-contrato" method="post"
                      action="index.php?action=contratos">

                    <input type="hidden" name="csrf_token"
                           value="<?= $esc($_SESSION['csrf_contratos']) ?>">

                    <!-- SELECCION DEL CLIENTE -->
                    <div class="mb-3">
                        <label for="id_cliente" class="form-label">
                            Cliente
                        </label>

                        <select id="id_cliente" name="id_cliente"
                                class="form-select" required>

                            <option value="">Seleccione un cliente</option>

                            <?php foreach ($clientes as $cliente): ?>
                                <option value="<?= $esc($cliente['id_cliente']) ?>">
                                    <?= $esc($cliente['documento'] . ' - ' .
                                        $cliente['nombre'] . ' ' .
                                        $cliente['apellido']) ?>
                                </option>
                            <?php endforeach; ?>

                        </select>
                    </div>

                    <!-- SELECCION DE MAQUINAS -->
                    <div class="mb-3">

                        <label class="form-label">
                            Máquinas disponibles
                        </label>

                        <p class="text-muted small mb-2">
                            Marca una o varias máquinas.
                        </p>

                        <div class="border rounded p-2"
                             style="max-height:240px;overflow-y:auto">

                            <?php if (empty($equiposDisponibles)): ?>

                                <p class="text-muted small mb-0">
                                    No hay máquinas disponibles.
                                </p>

                            <?php else: ?>

                                <?php foreach ($equiposDisponibles as $equipo): ?>

                                    <div class="form-check mb-2">

                                        <input class="form-check-input"
                                               type="checkbox"
                                               name="id_equipos[]"
                                               value="<?= $esc($equipo['id_equipo']) ?>"
                                               data-precio="<?= (int) round((float) $equipo['precio_alquiler'] * 100) ?>"
                                               id="equipo_<?= $esc($equipo['id_equipo']) ?>">

                                        <label class="form-check-label"
                                               for="equipo_<?= $esc($equipo['id_equipo']) ?>">

                                            <?= $esc($equipo['codigo'] . ' - ' .
                                                $equipo['nombre']) ?>

                                            <br>

                                            <small class="text-muted">
                                                S/ <?= number_format((float) $equipo['precio_alquiler'], 2) ?> por día
                                            </small>

                                        </label>

                                    </div>

                                <?php endforeach; ?>

                            <?php endif; ?>

                        </div>
                    </div>

                    <!-- FECHA DE INICIO -->
                    <div class="mb-3">

                        <label for="fecha_inicio" class="form-label">
                            Fecha de inicio
                        </label>

                        <input type="date"
                               id="fecha_inicio"
                               name="fecha_inicio"
                               class="form-control"
                               value="<?= date('Y-m-d') ?>"
                               required>

                    </div>

                    <!-- FECHA DE DEVOLUCION -->
                    <div class="mb-3">

                        <label for="fecha_fin_prevista" class="form-label">
                            Fecha prevista de devolución
                        </label>

                        <input type="date"
                               id="fecha_fin_prevista"
                               name="fecha_fin_prevista"
                               class="form-control"
                               value="<?= date('Y-m-d', strtotime('+3 days')) ?>"
                               required>

                    </div>

                    <!-- NUEVO: RESUMEN AUTOMATICO DEL ALQUILER -->
                    <div class="border rounded bg-light p-3 mb-3"
                         aria-live="polite">

                        <h6 class="fw-bold mb-3">
                            Resumen del alquiler
                        </h6>

                        <div class="d-flex justify-content-between mb-2">
                            <span>Máquinas seleccionadas:</span>
                            <strong id="resumen-equipos">0</strong>
                        </div>

                        <div class="d-flex justify-content-between mb-2">
                            <span>Tarifa diaria:</span>
                            <strong id="resumen-tarifa">S/ 0.00</strong>
                        </div>

                        <div class="d-flex justify-content-between mb-2">
                            <span>Duración:</span>
                            <strong id="resumen-dias">0 días</strong>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between align-items-center">
                            <strong>Total estimado:</strong>

                            <strong id="resumen-total"
                                    class="text-success fs-5">
                                S/ 0.00
                            </strong>
                        </div>

                        <div id="resumen-mensaje"
                             class="small text-muted mt-2">
                            Seleccione las máquinas para calcular el importe.
                        </div>

                    </div>

                    <!-- BOTON DE REGISTRO -->
                    <button type="submit"
                            class="btn btn-primary w-100"
                            <?= empty($equiposDisponibles) ? 'disabled' : '' ?>>

                        Registrar contrato

                    </button>

                </form>

            </div>
        </div>
    </div>

    <!-- LISTADO DE CONTRATOS REGISTRADOS -->
    <div class="col-lg-8">

        <div class="card shadow-sm">

            <div class="card-header bg-dark text-white">
                Contratos registrados
            </div>

            <div class="card-body table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">

                        <tr>
                            <th>Número</th>
                            <th>Cliente</th>
                            <th>Máquinas</th>
                            <th>Periodo</th>
                            <th>Total</th>
                            <th>Estado</th><th>Retraso / adicional</th><th>Acciones</th>
                        </tr>

                    </thead>

                    <tbody>

                    <?php if (empty($contratos)): ?>

                        <tr>
                            <td colspan="8"
                                class="text-center text-muted">
                                Sin contratos registrados
                            </td>
                        </tr>

                    <?php else: ?>

                        <?php foreach ($contratos as $contrato): ?>

                            <tr>

                                <td>
                                    <strong>
                                        <?= $esc($contrato['numero_contrato']) ?>
                                    </strong>
                                </td>

                                <td>
                                    <?= $esc($contrato['cli_nombre'] . ' ' .
                                        $contrato['cli_apellido']) ?>
                                </td>

                                <td>
                                    <?= $esc($contrato['equipos'] ?? '-') ?>
                                </td>

                                <td>
                                    <?= $esc($contrato['fecha_inicio']) ?> al
                                    <?= $esc($contrato['fecha_fin_prevista']) ?>
                                </td>

                                <td>
                                    S/ <?= number_format((float) $contrato['importe_total'], 2) ?>
                                </td>

                                <td>

                                    <span class="badge bg-<?= $contrato['estado'] === 'Devuelto' ? 'success' : ($contrato['estado'] === 'Vencido' ? 'danger' : 'primary') ?>">

                                        <?= $esc($contrato['estado']) ?>

                                    </span>

                                </td>
                                <td>
                                    <?php $diasAtraso = (int) ($contrato['dias_atraso'] ?? 0); ?>

                                    <?php if ($diasAtraso > 0): ?>

                                        <span class="badge bg-danger">
                                            <?= $diasAtraso ?>
                                            <?= $diasAtraso === 1 ? 'día' : 'días' ?>
                                        </span>

                                        <div class="small mt-1">
                                            <strong>
                                                S/ <?= number_format((float) ($contrato['adicional_referencial'] ?? 0), 2) ?>
                                            </strong>
                                            <br>
                                            <span class="text-muted">
                                                <?= (int) ($contrato['equipos_pendientes'] ?? 0) > 0 ? 'En curso' : 'Histórico' ?>
                                            </span>
                                        </div>

                                    <?php else: ?>

                                        <span class="text-muted">Sin retraso</span>

                                    <?php endif; ?>
                                </td>
                                <td>
                                    <button type="button"
                                            class="btn btn-outline-primary btn-sm btn-imprimir-contrato">
                                        Imprimir
                                    </button>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php endif; ?>

                    </tbody>

                </table>

                <p class="small text-muted mb-0">
                    El retraso indica el máximo de días de atraso entre las máquinas del contrato.
                    El importe adicional se calcula con las tarifas diarias registradas y es
                    únicamente referencial. No se suma al total del contrato ni constituye
                    una penalidad oficial.
                </p>

            </div>
        </div>
    </div>
</div>

<!-- CALCULO AUTOMATICO DEL IMPORTE CON JAVASCRIPT -->
<script>
(function () {

    const formulario = document.getElementById('form-contrato');

    const fechaInicio = document.getElementById('fecha_inicio');
    const fechaFin = document.getElementById('fecha_fin_prevista');

    const resumenEquipos = document.getElementById('resumen-equipos');
    const resumenTarifa = document.getElementById('resumen-tarifa');
    const resumenDias = document.getElementById('resumen-dias');
    const resumenTotal = document.getElementById('resumen-total');
    const resumenMensaje = document.getElementById('resumen-mensaje');

    // Mostrar los importes en soles.
    function formatoMoneda(centimos) {
        return 'S/ ' + (centimos / 100).toLocaleString('en-US', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    // Calcular el resumen del alquiler.
    function actualizarResumen() {

        const seleccionados = formulario.querySelectorAll(
            'input[name="id_equipos[]"]:checked'
        );

        let tarifaDiaria = 0;

        // Sumar las tarifas de las maquinas seleccionadas.
        seleccionados.forEach(function (equipo) {
            tarifaDiaria += Number(equipo.dataset.precio);
        });

        resumenEquipos.textContent = seleccionados.length;
        resumenTarifa.textContent = formatoMoneda(tarifaDiaria);

        const inicio = fechaInicio.valueAsNumber;
        const fin = fechaFin.valueAsNumber;

        // Validar que las fechas esten completas.
        if (!Number.isFinite(inicio) || !Number.isFinite(fin)) {

            resumenDias.textContent = '—';
            resumenTotal.textContent = '—';

            resumenMensaje.textContent =
                'Ingrese las fechas del alquiler.';

            resumenMensaje.className = 'small text-danger mt-2';

            return;
        }

        // Validar el orden de las fechas.
        if (fin < inicio) {

            resumenDias.textContent = '—';
            resumenTotal.textContent = '—';

            resumenMensaje.textContent =
                'La fecha de devolución no puede ser anterior al inicio.';

            resumenMensaje.className = 'small text-danger mt-2';

            return;
        }

        // Calcular los dias del alquiler.
        // Se considera como minimo un dia.
        const milisegundosPorDia = 86400000;

        const dias = Math.max(
            1,
            Math.round((fin - inicio) / milisegundosPorDia)
        );

        const total = tarifaDiaria * dias;

        // Actualizar los valores mostrados.
        resumenDias.textContent = dias + (dias === 1 ? ' día' : ' días');

        resumenTotal.textContent = formatoMoneda(total);

        if (seleccionados.length === 0) {

            resumenMensaje.textContent =
                'Seleccione las máquinas para calcular el importe.';

            resumenMensaje.className = 'small text-muted mt-2';

        } else {

            resumenMensaje.textContent =
                'Importe estimado. El total se verificará al registrar el contrato.';

            resumenMensaje.className = 'small text-muted mt-2';

        }
    }

    // Actualizar cuando cambien las maquinas o las fechas.
    formulario.addEventListener('input', actualizarResumen);
    formulario.addEventListener('change', actualizarResumen);

    // Mostrar el resumen al cargar la pagina.
    actualizarResumen();

})();
</script>


<!-- FORMATO INDIVIDUAL DE IMPRESION -->
<style>
    #impresion-contrato {
        display: none;
    }

    @media print {
        body.imprimiendo-contrato > :not(#impresion-contrato) {
            display: none !important;
        }

        body.imprimiendo-contrato {
            background: white !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        body.imprimiendo-contrato #impresion-contrato {
            display: block !important;
            background: white;
            color: black;
            padding: 20px;
            font-family: Arial, sans-serif;
            font-size: 12pt;
        }

        #impresion-contrato h2,
        #impresion-contrato h3 {
            text-align: center;
        }

        #impresion-contrato table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }

        #impresion-contrato th,
        #impresion-contrato td {
            border: 1px solid #777;
            padding: 12px;
            text-align: left;
        }

        #impresion-contrato th {
            width: 32%;
        }
    }
</style>

<section id="impresion-contrato">

    <h2>EMPRESA M</h2>

    <h3>CONTRATO DE ALQUILER DE MAQUINARIA</h3>

    <p style="text-align:center">
        Resumen del contrato registrado
    </p>

    <table>
        <tbody id="datos-impresion"></tbody>
    </table>

    <p style="margin-top:25px;font-size:10pt">
        El importe adicional por retraso es referencial
        y no constituye una penalidad oficial.
    </p>

    <p style="text-align:center;margin-top:40px">
        Sistema de Gestion de Alquiler de Maquinaria
    </p>

</section>

<script>
(function () {

    const impresion = document.getElementById(
        'impresion-contrato'
    );

    const datos = document.getElementById(
        'datos-impresion'
    );

    // Ubicar la impresion fuera del contenido principal.
    document.body.appendChild(impresion);

    const campos = [
        'Numero de contrato',
        'Cliente',
        'Maquinas alquiladas',
        'Periodo de alquiler',
        'Importe original',
        'Estado',
        'Retraso / adicional referencial'
    ];

    document.querySelectorAll(
        '.btn-imprimir-contrato'
    ).forEach(function (boton) {

        boton.addEventListener('click', function () {

            const fila = boton.closest('tr');

            datos.replaceChildren();

            // Obtener los datos del contrato seleccionado.
            campos.forEach(function (campo, indice) {

                const nuevaFila = document.createElement('tr');
                const titulo = document.createElement('th');
                const valor = document.createElement('td');

                titulo.textContent = campo;

                valor.textContent = fila.cells[indice]
                    .textContent.replace(/\s+/g, ' ').trim();

                nuevaFila.appendChild(titulo);
                nuevaFila.appendChild(valor);

                datos.appendChild(nuevaFila);

            });

            document.body.classList.add(
                'imprimiendo-contrato'
            );

            window.print();

        });

    });

    // Restaurar la pagina al cerrar la impresion.
    window.addEventListener('afterprint', function () {

        document.body.classList.remove(
            'imprimiendo-contrato'
        );

    });

})();
</script>
