<div class="card" style="max-width: 600px; margin: 0 auto;">
    <h3><i class="fas fa-file-medical-alt"></i> Registrar Nuevo Reporte</h3>
    
    <?php if(isset($data['error'])): ?>
        <div class="error"><?= htmlspecialchars($data['error']) ?></div>
    <?php endif; ?>
    
    <form method="post" action="<?= BASE_URL ?>/reporte/register">
        <div class="form-group">
            <label for="tipo_de_servicio">Tipo de Servicio</label>
            <select id="tipo_de_servicio" name="tipo_de_servicio" required>
                <option value="">-- Seleccione un servicio --</option>
                <?php if (isset($data['servicios']) && !empty($data['servicios'])): ?>
                    <?php foreach ($data['servicios'] as $servicio): ?>
                        <option value="<?= htmlspecialchars($servicio->SER_TIPO_SERVICIO) ?>"><?= htmlspecialchars($servicio->SER_DESCRIPCION) ?></option>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="satisfaccion">Nivel de Satisfacción</label>
            <select id="satisfaccion" name="satisfaccion" required>
                <option value="">-- Seleccione un nivel --</option>
                <option value="Excelente">Excelente</option>
                <option value="Bueno">Bueno</option>
                <option value="Regular">Regular</option>
                <option value="Malo">Malo</option>
            </select>
        </div>

        <div class="form-group">
            <label for="cantidad_de_servicios">Cantidad de Servicios Realizados</label>
            <input type="number" id="cantidad_de_servicios" name="cantidad_de_servicios" min="1" value="1" required>
        </div>

        <div class="form-group">
            <label for="empleado_ofrecio_servicio">Empleado que ofreció el servicio</label>
            <select id="empleado_ofrecio_servicio" name="empleado_ofrecio_servicio" required>
                <option value="">-- Seleccione un empleado --</option>
                <?php if (isset($data['empleados']) && !empty($data['empleados'])): ?>
                    <?php foreach ($data['empleados'] as $empleado): ?>
                        <option value="<?= htmlspecialchars($empleado->USU_NOMBRE . ' ' . $empleado->USU_APELLIDO) ?>"><?= htmlspecialchars($empleado->USU_NOMBRE . ' ' . $empleado->USU_APELLIDO) ?></option>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>
        </div>
        
        <button type="submit" class="btn" style="width: 100%;">
            <i class="fas fa-plus-circle"></i> Registrar Reporte
        </button>
    </form>
    
    <div style="text-align: center; margin-top: 20px;">
        <a href="<?= BASE_URL ?>/reporte/index" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Volver a Reportes
        </a>
    </div>
</div>