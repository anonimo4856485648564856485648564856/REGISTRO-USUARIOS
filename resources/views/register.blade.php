<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Estudiantes</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>

        body{
            background: linear-gradient(135deg, #0f172a, #1e293b);
            font-family: 'Poppins', sans-serif;
            height: 100vh;
        }

        .card{
            border: none;
            border-radius: 20px;
            overflow: hidden;
        }

        .card-header{
            background: #2563eb;
            padding: 25px;
        }

        .card-header h2{
            margin: 0;
            font-weight: 600;
        }

        .form-control,
        .form-select{
            border-radius: 12px;
            padding: 12px;
        }

        .btn-custom{
            background: #2563eb;
            border: none;
            padding: 12px;
            border-radius: 12px;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-custom:hover{
            background: #1d4ed8;
            transform: scale(1.02);
        }

        .success-box{
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 15px;
            text-align: center;
            font-weight: 500;
        }

    </style>

</head>
<body>

<div class="container h-100">

    <div class="row h-100 justify-content-center align-items-center">

        <div class="col-md-5">

            <div class="card shadow-lg">

                <div class="card-header text-center text-white">

                    <h2>Registro de Estudiantes</h2>

                </div>

                <div class="card-body p-4">

                    @if(session('success'))

                        <div class="success-box">
                            {{ session('success') }}
                        </div>

                    @endif

                    <form action="{{ url('/register') }}" method="POST">

                        @csrf

                        <div class="mb-3">

                            <label class="form-label">
                                Nombre Completo
                            </label>

                            <input
                                type="text"
                                name="name"
                                class="form-control"
                                placeholder="Ingrese su nombre"
                                required
                            >

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Correo Electrónico
                            </label>

                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                placeholder="Ingrese su correo"
                                required
                            >

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Contraseña
                            </label>

                            <input
                                type="password"
                                name="password"
                                class="form-control"
                                placeholder="Ingrese su contraseña"
                                required
                            >

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Confirmar Contraseña
                            </label>

                            <input
                                type="password"
                                name="password_confirmation"
                                class="form-control"
                                placeholder="Confirme su contraseña"
                                required
                            >
                            @error('password')
                                <div class="text-danger mt-2">
                                      La contraseña debe tener:
                                        mínimo 8 caracteres,
                                        una mayúscula,
                                        una minúscula,
                                        un número y un símbolo.
                                </div>
                            @enderror

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Carrera
                            </label>

                            <select
                                name="career_id"
                                class="form-select"
                                required
                            >

                                @foreach($careers as $career)

                                    <option value="{{ $career->id }}">
                                        {{ $career->name }}
                                    </option>

                                @endforeach

                            </select>

                        </div>

                        <div class="form-check mb-4">

                            <input
                                type="checkbox"
                                name="terms_accepted"
                                class="form-check-input"
                                required
                            >

                            <label class="form-check-label">

                                Acepto términos y condiciones

                            </label>

                        </div>

                        <button
                            type="submit"
                            class="btn btn-primary btn-custom w-100"
                        >

                            Registrar Usuario

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>