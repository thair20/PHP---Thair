<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de Usuarios</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* 🎨 Fondo con degradado moderno */
        body {
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: "Poppins", sans-serif;
            color: #333;
        }

        /* 💎 Tarjeta del listado */
        .table-container {
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            padding: 30px;
            width: 90%;
            max-width: 850px;
            animation: fadeIn 0.8s ease;
        }

        /* ✨ Animación sutil */
        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(30px);}
            to {opacity: 1; transform: translateY(0);}
        }

        /* 🔵 Encabezado atractivo */
        h1 {
            text-align: center;
            color: #2575fc;
            font-weight: 700;
            margin-bottom: 25px;
            text-shadow: 0 2px 10px rgba(37,117,252,0.3);
        }

        /* 🧊 Estilo de tabla */
        .table {
            border-radius: 12px;
            overflow: hidden;
        }

        thead {
            background-color: #2575fc;
            color: white;
        }

        tbody tr:hover {
            background-color: rgba(37,117,252,0.1);
            transition: 0.3s;
        }
    </style>
</head>
<body>
    <div class="table-container">
        <h1>📋 Listado de Usuarios</h1>
        <table class="table table-bordered table-hover align-middle text-center">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Apellido</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user) { ?>
                    <tr>
                        <td><?= htmlspecialchars($user['id']); ?></td>
                        <td><?= htmlspecialchars($user['name']); ?></td>
                        <td><?= htmlspecialchars($user['lastname']); ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
