<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bootstrap Demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color: #eeebeb">
<main class="container py-4">
    <div class="bg-white shadow-sm">
        <header class="row g-0">
            <div class="col-5 col-md-4 text-white p-3" style="background-color: #213769">
                <strong class="fs-5"> Ara Macao </strong>
            </div>
            <div class="col-md-5 d-none d-md-block" style="background-color: #df351c;"></div>
            <div class="col-7 col-md-3 text-end p-2" style="background-color: #ffb321;">
                <form action="{{ route('logout') }}" method="POST" class="m-0 d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-light rounded-pill fw-semibold">
                        Cerrar Sesion
                    </button>
                </form>
            </div>
        </header>
        <section class="p-4">
            <h1 class="fw-bold mb-0" style="font-family: Georgia, serif;">
                Gestion de ONG
            </h1>
            <p style="font-family: Georgia, serif;">
                Voluntarios, capacitaciones, emergencia, inventario y carnet con QR
            </p>
            <div class="d-flex flex-wrap gap-3 mb-4">
                <a href="{{ route('admin.dashboard') }}#registro-persona"
                   class="btn text-white px-4"
                   style="background-color: #213769;">
                    Voluntarios
                </a>
                <a href="{{ route('admin.capacitaciones') }}"
                   class="btn btn-outline-primary px-3">
                    Capacitaciones
                </a>
                <a href="{{ route('emergencias.create') }}"
                   class="btn btn-outline-primary px-3">
                    Emergencias
                </a>
                <a href="{{ route('inventario.index') }}"
                   class="btn btn-outline-primary px-3">
                    Inventario
                </a>
                <a href="{{ route('carnet.index') }}"
                   class="btn btn-outline-primary px-3">
                    Carnet QR
                </a>
                <a href="{{ route('voluntarios.index') }}"
                   class="btn btn-outline-primary">
                    Volver al directorio
                </a>
            </div>
        </section>
        <div class="card shadow-sm rounded-3 mt-3" id="registro-persona">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                    <h3 class="fw-bold mb-0" style="font-family: Georgia, serif;">
                        Registrar persona
                    </h3>
                </div>
                <form action="{{ route('admin.personas.store') }}" method="POST">
                    @csrf
                    @php $areasSeleccionadas = (array) old('areas', []); @endphp
                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            @foreach ($errors->all() as $error)
                                <p class="mb-1">{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Nombre Completo</label>
                            <input type="text" name="nombre" class="form-control" value="{{ old('nombre') }}" minlength="3" maxlength="255" pattern="[A-Za-zÁÉÍÓÚÜÑáéíóúüñ]+([ '-][A-Za-zÁÉÍÓÚÜÑáéíóúüñ]+)*" title="Use letras, tildes, espacios o guiones." required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Numero de identidad</label>
                            <input type="text" name="identidad" class="form-control" value="{{ old('identidad') }}" inputmode="numeric" minlength="13" maxlength="13" pattern="[0-9]{13}" title="Ingrese exactamente 13 números, sin guiones ni espacios." required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Telefono</label>
                            <input type="tel" name="telefono" class="form-control" value="{{ old('telefono') }}" inputmode="numeric" minlength="8" maxlength="8" pattern="[0-9]{8}" title="Ingrese exactamente 8 números, sin letras ni signos." required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Correo</label>
                            <input type="email" name="correo" class="form-control" value="{{ old('correo') }}" maxlength="255" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Direccion</label>
                            <input type="text" name="direccion" class="form-control" value="{{ old('direccion') }}" minlength="4" maxlength="255" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Fecha de ingreso</label>
                            <input type="date" name="fecha_ingreso" class="form-control" value="{{ old('fecha_ingreso') }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Tipo</label>
                            <select name="tipo" class="form-select" required>
                                <option value="voluntario" {{ old('tipo', 'voluntario') == 'voluntario' ? 'selected' : '' }}>Voluntario</option>
                                <option value="admin" {{ old('tipo') == 'admin' ? 'selected' : '' }}>Personal (Admin)</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Tipo sanguíneo</label>
                            <select name="tipo_sanguineo" class="form-select">
                                <option value="">Seleccione...</option>
                                <option value="A+" {{ old('tipo_sanguineo') == 'A+' ? 'selected' : '' }}>A+</option>
                                <option value="A-" {{ old('tipo_sanguineo') == 'A-' ? 'selected' : '' }}>A-</option>
                                <option value="B+" {{ old('tipo_sanguineo') == 'B+' ? 'selected' : '' }}>B+</option>
                                <option value="B-" {{ old('tipo_sanguineo') == 'B-' ? 'selected' : '' }}>B-</option>
                                <option value="AB+" {{ old('tipo_sanguineo') == 'AB+' ? 'selected' : '' }}>AB+</option>
                                <option value="AB-" {{ old('tipo_sanguineo') == 'AB-' ? 'selected' : '' }}>AB-</option>
                                <option value="O+" {{ old('tipo_sanguineo') == 'O+' ? 'selected' : '' }}>O+</option>
                                <option value="O-" {{ old('tipo_sanguineo') == 'O-' ? 'selected' : '' }}>O-</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Usuario de acceso</label>
                            <input type="text" name="usuario" class="form-control" value="{{ old('usuario') }}" placeholder="Obligatorio si es Personal">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Contraseña</label>
                            <input type="password" name="password" class="form-control" placeholder="Obligatoria si es Personal">
                        </div>
                    </div>
                    <div class="mt-4">
                        <h5 class="fw-bold mb-4">Areas en las que esta entrenado</h5>
                        <div class="border rounded-3 p-3">
                            <div class="d-flex flex-wrap gap-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="areas[]" value="primeros_auxilios" {{ in_array('primeros_auxilios', $areasSeleccionadas) ? 'checked' : '' }}>
                                    <label class="form-check-label">Primeros auxilios</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="areas[]" value="rescate" {{ in_array('rescate', $areasSeleccionadas) ? 'checked' : '' }}>
                                    <label class="form-check-label">Rescate</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="areas[]" value="logistica" {{ in_array('logistica', $areasSeleccionadas) ? 'checked' : '' }}>
                                    <label class="form-check-label">Logistica</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="areas[]" value="comunicaciones" {{ in_array('comunicaciones', $areasSeleccionadas) ? 'checked' : '' }}>
                                    <label class="form-check-label">Comunicaciones</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="areas[]" value="alimentacion" {{ in_array('alimentacion', $areasSeleccionadas) ? 'checked' : '' }}>
                                    <label class="form-check-label">Alimentacion</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="areas[]" value="educacion" {{ in_array('educacion', $areasSeleccionadas) ? 'checked' : '' }}>
                                    <label class="form-check-label">Educacion</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="areas[]" value="apoyo_psicologico" {{ in_array('apoyo_psicologico', $areasSeleccionadas) ? 'checked' : '' }}>
                                    <label class="form-check-label">Apoyo psicologico</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="areas[]" value="administracion" {{ in_array('administracion', $areasSeleccionadas) ? 'checked' : '' }}>
                                    <label class="form-check-label">Administracion</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card shadow-sm rounded-3 mt-4">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-4" style="font-family: Georgia, serif;">
                                Contactos de emergencia
                            </h5>
                            <div class="border rounded-3 p-3">
                                <div class="row g-3">
                                    <div class="col-md-3">
                                        <label class="form-label">Nombre</label>
                                        <input type="text" name="contacto_nombre" class="form-control" value="{{ old('contacto_nombre') }}" minlength="3" maxlength="255" pattern="[A-Za-zÁÉÍÓÚÜÑáéíóúüñ]+([ '-][A-Za-zÁÉÍÓÚÜÑáéíóúüñ]+)*">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Telefono</label>
                                        <input type="tel" name="contacto_telefono" class="form-control" value="{{ old('contacto_telefono') }}" inputmode="numeric" minlength="8" maxlength="8" pattern="[0-9]{8}">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Parentesco</label>
                                        <input type="text" name="contacto_parentesco" class="form-control" value="{{ old('contacto_parentesco') }}" maxlength="80" pattern="[A-Za-zÁÉÍÓÚÜÑáéíóúüñ]+([ '-][A-Za-zÁÉÍÓÚÜÑáéíóúüñ]+)*">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Segundo contacto</label>
                                        <input type="text" name="segundo_contacto" class="form-control" value="{{ old('segundo_contacto') }}" maxlength="255" placeholder="Nombre y telefono">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="text-end mt-4">
                        <button type="submit" class="btn text-white px-5" style="background-color: #213769;">
                            Guardar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>
</body>
</html>