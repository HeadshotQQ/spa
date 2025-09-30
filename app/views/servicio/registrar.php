<div class="card" style="max-width: 600px; margin: 0 auto;">
    <h3><i class="fas fa-spa"></i> Registrar Nuevo Servicio</h3>
    
    <?php if(isset($data["error"])): ?>
        <div class="error"><?= $data["error"] ?></div>
    <?php endif; ?>
    
    <?php if(isset($data["estado"]) && $data["estado"] == 1): ?>
        <div class="success">Servicio registrado exitosamente</div>
    <?php endif; ?>

    <form method="post" action="<?= BASE_URL ?>/servicio/register">
        <div class="form-group">
            <input type="text" name="descripcion" placeholder="Descripción del servicio" required>
        </div>
        
        <div class="form-group">
            <select name="tipo" required>
                <option value="">Seleccionar tipo de servicio</option>
                <option value="Facial">Facial</option>
                <option value="Corporal">Corporal</option>
                <option value="Masaje">Masaje</option>
                <option value="Manicure">Manicure</option>
                <option value="Pedicure">Pedicure</option>
                <option value="Depilación">Depilación</option>
                <option value="Tratamiento">Tratamiento</option>
            </select>
        </div>
        
        <div class="form-group">
            <input type="number" name="precio" placeholder="Precio (COP)" min="0" step="100" required>
        </div>
        
        <div class="form-group">
            <input type="number" name="duracion" placeholder="Duración en minutos" min="15" max="300" step="15" required>
        </div>
        
        <button type="submit" class="btn" style="width: 100%;">
            <i class="fas fa-save"></i> Registrar Servicio
        </button>
    </form>
    
    <div style="text-align: center; margin-top: 20px;">
        <a href="<?= BASE_URL ?>/servicio/index" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Volver a Servicios
        </a>
    </div>
</div>
