<div class="card" style="max-width: 600px; margin: 0 auto;">
    <h3><i class="fas fa-calendar-plus"></i> Registrar Nuevo Horario</h3>
    
    <?php if(isset($data['error'])): ?>
        <div class="error"><?= htmlspecialchars($data['error']) ?></div>
    <?php endif; ?>

    <?php if(isset($data['estado']) && $data['estado'] == 1): ?>
        <div class="success">¡Horario registrado con éxito!</div>
    <?php endif; ?>
    
    <form method="post" action="<?= BASE_URL ?>/horario/register">
        <div class="form-group">
            <label for="dia">Día de la semana</label>
            <select id="dia" name="dia" required>
                <option value="">-- Seleccione un día --</option>
                <option value="Lunes">Lunes</option>
                <option value="Martes">Martes</option>
                <option value="Miércoles">Miércoles</option>
                <option value="Jueves">Jueves</option>
                <option value="Viernes">Viernes</option>
                <option value="Sábado">Sábado</option>
                <option value="Domingo">Domingo</option>
            </select>
        </div>

        <div class="form-group">
            <label for="empleado">Empleado</label>
            <select id="empleado" name="empleado" required>
                <option value="">-- Seleccione un empleado --</option>
                <?php if (isset($data['empleados']) && !empty($data['empleados'])): ?>
                    <?php foreach ($data['empleados'] as $empleado): ?>
                        <option value="<?= $empleado->USU_ID ?>"><?= htmlspecialchars($empleado->USU_NOMBRE . ' ' . $empleado->USU_APELLIDO) ?></option>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="hora_entrada">Hora de Entrada</label>
            <input type="time" id="hora_entrada" name="hora_entrada" required>
        </div>

        <div class="form-group">
            <label for="hora_salida">Hora de Salida</label>
            <input type="time" id="hora_salida" name="hora_salida" required>
        </div>
        
        <button type="submit" class="btn" style="width: 100%;">
            <i class="fas fa-plus-circle"></i> Registrar Horario
        </button>
    </form>
    
    <div style="text-align: center; margin-top: 20px;">
        <a href="<?= BASE_URL ?>/horario/index" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Volver a Horarios
        </a>
    </div>
</div>