<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bless Store - Panel de Logística</title>
    <!-- Agregamos fuentes de Google para que se vea moderno -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        /* CSS: Estilos modernos para Bless Store */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: #f4f6f9;
            color: #333;
        }

        header {
            background-color: #1e293b;
            color: white;
            padding: 20px;
            text-align: center;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        header h1 {
            font-weight: 700;
            letter-spacing: 1px;
        }

        header p {
            font-size: 0.9rem;
            color: #cbd5e1;
            margin-top: 5px;
        }

        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }

        /* Contenedor de Alertas */
        .alert-section {
            background-color: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            border-top: 5px solid #ef4444; /* Rojo para alertas */
        }

        .alert-section h2 {
            font-size: 1.4rem;
            color: #ef4444;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Tabla de Alertas */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            text-align: left;
        }

        th {
            background-color: #f8fafc;
            color: #64748b;
            font-weight: 600;
            padding: 12px 15px;
            border-bottom: 2px solid #e2e8f0;
            text-transform: uppercase;
            font-size: 0.85rem;
        }

        td {
            padding: 14px 15px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 0.95rem;
        }

        tr:hover {
            background-color: #f8fafc;
        }

        .badge-danger {
            background-color: #fee2e2;
            color: #ef4444;
            padding: 5px 10px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.85rem;
        }
        
        .badge-warning {
            background-color: #fef3c7;
            color: #d97706;
            padding: 5px 10px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.85rem;
        }

        /* Animación de carga */
        .loading {
            text-align: center;
            color: #64748b;
            padding: 20px;
            font-style: italic;
        }
    </style>
</head>
<body>

    <header>
        <h1>⚡ BLESS STORE ⚡</h1>
        <p>Panel de Control Logístico | Sede Bogotá</p>
    </header>

    <div class="container">
        <!-- Sección de Stock Crítico -->
        <div class="alert-section">
            <h2>🚨 Alertas de Inventario Crítico</h2>
            
            <div id="tabla-contenedor">
                <p class="loading">Cargando inventario en tiempo real...</p>
            </div>
        </div>
    </div>

    <!-- JAVASCRIPT: El motor que conecta la vista con el Back-End -->
    <script>
        // Función que consume nuestra API de manera asíncrona (AJAX / Fetch)
        async function cargarAlertasStock() {
            try {
                // Hacemos la petición a la API que creamos en el paso anterior
                const respuesta = await fetch('obtener_alertas.php');
                const datos = await respuesta.json();
                
                const contenedor = document.getElementById('tabla-contenedor');
                
                if (datos.length === 0) {
                    contenedor.innerHTML = '<p style="color: #10b981; font-weight:600;">✅ Todo el stock está al día. No hay alertas.</p>';
                    return;
                }
                
                // Construimos la estructura de la tabla dinámicamente
                let tablaHTML = `
                    <table>
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th>Talla</th>
                                <th>Color</th>
                                <th>Stock Actual</th>
                                <th>Stock Mínimo</th>
                                <th>Unidades Faltantes</th>
                            </tr>
                        </thead>
                        <tbody>
                `;
                
                // Recorremos los datos que vienen del JSON
                datos.forEach(alerta => {
                    tablaHTML += `
                        <tr>
                            <td><strong>${alerta.producto}</strong></td>
                            <td>${alerta.talla}</td>
                            <td>${alerta.color}</td>
                            <td><span class="badge-danger">${alerta.stock_actual} unidades</span></td>
                            <td>${alerta.stock_minimo}</td>
                            <td><span class="badge-warning">+ ${alerta.unidades_faltantes} para reponer</span></td>
                        </tr>
                    `;
                });
                
                tablaHTML += `
                        </tbody>
                    </table>
                `;
                
                // Inyectamos la tabla en el HTML de la página
                contenedor.innerHTML = tablaHTML;

            } catch (error) {
                console.error("Error al conectar con la API:", error);
                document.getElementById('tabla-contenedor').innerHTML = '<p style="color: red;">Error al cargar los datos del servidor.</p>';
            }
        }

        // Ejecutamos la función apenas se abra la página
        cargarAlertasStock();
    </script>
</body>
</html>