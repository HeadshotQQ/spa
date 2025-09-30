<div class="card" style="max-width: 600px; margin: 0 auto;">
    <h3><i class="fas fa-edit"></i> Editar Servicio</h3>
    
    <?php if(isset($data->error)): ?>
        <div class="error"><?= $data->error ?></div>
    <?php endif; ?>
    
    <form method="post" action="<?= BASE_URL ?>/servicio/update">
        <input type="hidden" name="id" value="<?= $data->SER_ID ?>">
        
        <div class="form-group">
            <input type="text" name="descripcion" placeholder="Descripción del servicio" value="<?= $data->SER_DESCRIPCION ?>" required>
        </div>
        
        <div class="form-group">
            <select name="tipo" required>
                <option value="">Seleccionar tipo de servicio</option>
                <option value="Facial" <?= $data->SER_TIPO_SERVICIO == 'Facial' ? 'selected' : '' ?>>Facial</option>
                <option value="Corporal" <?= $data->SER_TIPO_SERVICIO == 'Corporal' ? 'selected' : '' ?>>Corporal</option>
                <option value="Masaje" <?= $data->SER_TIPO_SERVICIO == 'Masaje' ? 'selected' : '' ?>>Masaje</option>
                <option value="Manicure" <?= $data->SER_TIPO_SERVICIO == 'Manicure' ? 'selected' : '' ?>>Manicure</option>
                <option value="Pedicure" <?= $data->SER_TIPO_SERVICIO == 'Pedicure' ? 'selected' : '' ?>>Pedicure</option>
                <option value="Depilación" <?= $data->SER_TIPO_SERVICIO == 'Depilación' ? 'selected' : '' ?>>Depilación</option>
                <option value="Tratamiento" <?= $data->SER_TIPO_SERVICIO == 'Tratamiento' ? 'selected' : '' ?>>Tratamiento</option>
            </select>
        </div>
        
        <div class="form-group">
            <input type="number" name="precio" placeholder="Precio (COP)" value="<?= $data->SER_PRECIO ?>" min="0" step="100" required>
        </div>
        
        <div class="form-group">
            <?php
                // Parsea el formato HH:MM:SS para obtener los minutos totales
                $durationParts = explode(':', $data->SER_DURACION);
                $hours = (int)($durationParts[0] ?? 0);
                $minutes = (int)($durationParts[1] ?? 0);
                $totalMinutes = ($hours * 60) + $minutes;
            ?>
            <input type="number" name="duracion" placeholder="Duración en minutos" value="<?= $totalMinutes ?>" min="15" max="300" step="15" required>
        </div>
        
        <button type="submit" class="btn" style="width: 100%;">
            <i class="fas fa-save"></i> Actualizar Servicio
        </button>
    </form>
    
    <div style="text-align: center; margin-top: 20px;">
        <a href="<?= BASE_URL ?>/servicio/index" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Volver a Servicios
        </a>
    </div>
</div>