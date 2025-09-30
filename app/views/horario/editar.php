<div class="card" style="max-width: 600px; margin: 0 auto;">
    <h3><i class="fas fa-edit"></i> Editar Horario</h3>
    
    <?php if(isset($data->error)): ?>
        <div class="error"><?= htmlspecialchars($data->error) ?></div>
    <?php endif; ?>
    
    <form method="post" action="<?= BASE_URL ?>/horario/update">
        <input type="hidden" name="id" value="<?= $data->HOR_ID ?>">
        
        <div class="form-group">
            <label for="dia">Día de la semana</label>
            <input type="text" id="dia" name="dia" value="<?= htmlspecialchars($data->HOR_DIA) ?>" readonly style="background-color: #eee;">
            <small>El día y el empleado no se pueden modificar. Si es necesario, elimine el horario y créelo de nuevo.</small>
        </div>

        <div class="form-group">
            <label for="hora_entrada">Hora de Entrada</label>
            <input type="time" id="hora_entrada" name="hora_entrada" value="<?= htmlspecialchars($data->HOR_ENTRADA) ?>" required>
        </div>

        <div class="form-group">
            <label for="hora_salida">Hora de Salida</label>
            <input type="time" id="hora_salida" name="hora_salida" value="<?= htmlspecialchars($data->HOR_SALIDA) ?>" required>
        </div>
        
        <button type="submit" class="btn" style="width: 100%;">
            <i class="fas fa-save"></i> Actualizar Horario
        </button>
    </form>
    
    <div style="text-align: center; margin-top: 20px;">
        <a href="<?= BASE_URL ?>/horario/index" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Volver a Horarios
        </a>
    </div>
</div>