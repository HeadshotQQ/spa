<div class="card" style="max-width: 600px; margin: 0 auto;">
    <h3><i class="fas fa-star-half-alt"></i> Registrar Nueva Calificación</h3>
    
    <?php if(isset($data['error'])): ?>
        <div class="error"><?= $data['error'] ?></div>
    <?php endif; ?>
    
    <form method="post" action="<?= BASE_URL ?>/calificacion/register">
        <div class="form-group">
            <label for="calificacion">Calificación del Cliente</label>
            <input type="text" id="calificacion" name="calificacion" placeholder="Ej: Excelente, Bueno, Regular" required>
        </div>
        
        <button type="submit" class="btn" style="width: 100%;">
            <i class="fas fa-plus-circle"></i> Registrar Calificación
        </button>
    </form>
    
    <div style="text-align: center; margin-top: 20px;">
        <a href="<?= BASE_URL ?>/calificacion/index" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Volver a Calificaciones
        </a>
    </div>
</div>