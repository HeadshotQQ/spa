<div class="card" style="max-width: 600px; margin: 0 auto;">
    <h3><i class="fas fa-edit"></i> Editar Reporte</h3>
    
    <?php if(isset($data['reporte']->error)): ?>
        <div class="error"><?= htmlspecialchars($data['reporte']->error) ?></div>
    <?php endif; ?>
    
    <form method="post" action="<?= BASE_URL ?>/reporte/update">
        <input type="hidden" name="id" value="<?= $data['reporte']->REP_ID ?>">
        
        <div class="form-group">
            <label for="tipo_de_servicio">Tipo de Servicio</label>
            <select id="tipo_de_servicio" name="tipo_de_servicio" required>
                <option value="">-- Seleccione un servicio --</option>
                <?php if (isset($data['servicios']) && !empty($data['servicios'])): ?>
                    <?php foreach ($data['servicios'] as $servicio): ?>
                        <option value="<?= htmlspecialchars($servicio->SER_TIPO_SERVICIO) ?>" <?= ($data['reporte']->REP_TIPO_SERVICIO == $servicio->SER_TIPO_SERVICIO) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($servicio->SER_DESCRIPCION) ?>
                        </option>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="satisfaccion">Nivel de Satisfacción</label>
            <select id="satisfaccion" name="satisfaccion" required>
                <option value="">-- Seleccione un nivel --</option>
                <option value="Excelente" <?= ($data['reporte']->REP_SATISFACCION == 'Excelente') ? 'selected' : '' ?>>Excelente</option>
                <option value="Bueno" <?= ($data['reporte']->REP_SATISFACCION == 'Bueno') ? 'selected' : '' ?>>Bueno</option>
                <option value="Regular" <?= ($data['reporte']->REP_SATISFACCION == 'Regular') ? 'selected' : '' ?>>Regular</option>
                <option value="Malo" <?= ($data['reporte']->REP_SATISFACCION == 'Malo') ? 'selected' : '' ?>>Malo</option>
            </select>
        </div>

        <div class="form-group">
            <label for="cantidad_de_servicios">Cantidad de Servicios Realizados</label>
            <input type="number" id="cantidad_de_servicios" name="cantidad_de_servicios" min="1" value="<?= htmlspecialchars($data['reporte']->REP_CANTIDAD_SERVICIOS) ?>" required>
        </div>

        <div class="form-group">
            <label for="empleado_ofrecio_servicio">Empleado que ofreció el servicio</label>
            <select id="empleado_ofrecio_servicio" name="empleado_ofrecio_servicio" required>
                <option value="">-- Seleccione un empleado --</option>
                <?php if (isset($data['empleados']) && !empty($data['empleados'])): ?>
                    <?php foreach ($data['empleados'] as $empleado): ?>
                        <option value="<?= htmlspecialchars($empleado->USU_NOMBRE . ' ' . $empleado->USU_APELLIDO) ?>" <?= ($data['reporte']->REP_EMPLEADO_OFRECIO == ($empleado->USU_NOMBRE . ' ' . $empleado->USU_APELLIDO)) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($empleado->USU_NOMBRE . ' ' . $empleado->USU_APELLIDO) ?>
                        </option>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>
        </div>
        
        <button type="submit" class="btn" style="width: 100%;">
            <i class="fas fa-save"></i> Actualizar Reporte
        </button>
    </form>
    
    <div style="text-align: center; margin-top: 20px;">
        <a href="<?= BASE_URL ?>/reporte/index" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Volver a Reportes
        </a>
    </div>
</div>