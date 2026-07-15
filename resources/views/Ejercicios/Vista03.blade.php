<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Nuevo Cliente</title>
    <link rel="stylesheet" href="{{ asset('CSS/Vista03.css') }}">
</head>
<body>

    <div class="main-card">
        <div class="card-header">
            <h2>Gestión de Clientes</h2>
            <p>Formulario de alta para el registro de nuevos usuarios en el sistema.</p>
        </div>

        <form action="#" method="POST">
            @csrf
            
            <fieldset class="form-section">
                <legend>Información Básica</legend>
                
                <div class="form-row">
                    <div class="field-group id-field">
                        <label for="codigo">Código Asignado</label>
                        <input type="text" id="codigo" name="codigo" value="CL0001" readonly>
                    </div>
                    
                    <div class="field-group full-name">
                        <label for="nombre">Nombre Completo del Cliente</label>
                        <input type="text" id="nombre" name="nombre" placeholder="Ej. Ana María García" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="field-group">
                        <label for="telefono">Teléfono de Contacto</label>
                        <input type="tel" id="telefono" name="telefono" placeholder="+503 7123-4567" required>
                    </div>
                </div>
            </fieldset>

            <fieldset class="form-section">
                <legend>Datos de Ubicación</legend>
                
                <div class="field-group full-width">
                    <label for="direccion">Dirección Residencial Completa</label>
                    <textarea id="direccion" name="direccion" placeholder="Calle, pasaje, número de casa..." rows="3" required></textarea>
                </div>

                <div class="form-row triple-row">
                    <div class="field-group">
                        <label for="departamento">Departamento</label>
                        <select id="departamento" name="departamento" required>
                            <option value="" disabled selected>Seleccione...</option>
                            <option value="San Salvador">San Salvador</option>
                            <option value="La Libertad">La Libertad</option>
                            <option value="Santa Ana">Santa Ana</option>
                        </select>
                    </div>

                    <div class="field-group">
                        <label for="municipio">Municipio</label>
                        <select id="municipio" name="municipio" required>
                            <option value="" disabled selected>Seleccione...</option>
                            <option value="Municipio 1">Municipio 1</option>
                            <option value="Municipio 2">Municipio 2</option>
                        </select>
                    </div>

                    <div class="field-group">
                        <label for="distrito">Distrito</label>
                        <select id="distrito" name="distrito" required>
                            <option value="" disabled selected>Seleccione...</option>
                            <option value="Distrito 1">Distrito 1</option>
                            <option value="Distrito 2">Distrito 2</option>
                        </select>
                    </div>
                </div>
            </fieldset>

            <div class="actions-panel">
                <button type="button" class="btn-secondary">Descartar</button>
                <button type="submit" class="btn-primary">Guardar Cliente</button>
            </div>
        </form>
    </div>

</body>
</html>