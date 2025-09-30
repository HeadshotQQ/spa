<div class="card" style="max-width: 600px; margin: 0 auto;">
    <h3><i class="fas fa-calendar-plus"></i> Registrar Nueva Cita</h3>
    
    <?php if(isset($data["error"])): ?>
        <div class="error"><?= $data["error"] ?></div>
    <?php endif; ?>
    
    <?php if(isset($data["estado"]) && $data["estado"] == 1): ?>
        <div class="success">Cita registrada exitosamente</div>
    <?php endif; ?>

    <form method="post" action="<?= BASE_URL ?>/citas/register">
        <div class="form-group">
            <input type="text" name="nombre" placeholder="Nombre del cliente" required>
        </div>
        
        <div class="form-group">
            <input type="text" name="apellido" placeholder="Apellido del cliente" required>
        </div>
        
        <div class="form-group">
            <select name="servicio" required>
                <option value="">Seleccionar servicio</option>
                <option value="1">Facial</option>
                <option value="2">Masaje</option>
                <option value="3">Manicure</option>
                <option value="4">Pedicure</option>
                <option value="5">Depilación</option>
            </select>
        </div>
        
        <div class="form-group">
            <input type="date" name="fecha" required>
        </div>
        
        <div class="form-group">
            <select name="horario" required>
                <option value="">Seleccionar horario</option>
                <option value="08:00">08:00 AM</option>
                <option value="09:00">09:00 AM</option>
                <option value="10:00">10:00 AM</option>
                <option value="11:00">11:00 AM</option>
                <option value="14:00">02:00 PM</option>
                <option value="15:00">03:00 PM</option>
                <option value="16:00">04:00 PM</option>
                <option value="17:00">05:00 PM</option>
            </select>
        </div>
        
        <div class="form-group">
            <textarea name="comentarios" placeholder="Comentarios adicionales (opcional)" rows="3"></textarea>
        </div>
        
        <button type="submit" class="btn" style="width: 100%;">
            <i class="fas fa-calendar-check"></i> Registrar Cita
        </button>
    </form>
    
    <div style="text-align: center; margin-top: 20px;">
        <a href="<?= BASE_URL ?>/citas/index" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Volver a Citas
        </a>
    </div>
</div>