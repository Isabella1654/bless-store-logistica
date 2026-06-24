<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bless Store - Panel de Logística</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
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
            display: flex;
            flex-direction: column;
            gap: 30px;
        }

        /* Secciones */
        .section {
            background-color: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        .alert-section { border-top: 5px solid #ef4444; }
        .logistic-section { border-top: 5px solid #3b82f6; }

        h2 {
            font-size: 1.4rem;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .alert-section h2 { color: #ef4444; }
        .logistic-section h2 { color: #3b82f6; }

        /* Tablas */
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

        tr:hover { background-color: #f8fafc; }

        /* Badges / Etiquetas */
        .badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.85rem;
            display: inline-block;
        }
        .badge-danger { background-color: #fee2e2; color: #ef4444; }
        .badge-warning { background-color: #fef3c7; color: #d97706; }
        
        /* Métodos de envío */
        .envio-propio { background-color: #e0f2fe; color: #0369a1; }
        .envio-inter { background-color: #f3e8ff; color: #6b21a8; }

        /* Estados de pedido */
        .estado-pendiente { background-color: #f1f5f9; color: #475569; }
        .estado-empacado { background-color: #e0e7ff; color: #4338ca; }
        .estado-despachado { background-color: #fef3c7; color: #b45309; }
        .estado-entregado { background-color: #d1fae5; color: #065f46; }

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
        <p>Panel de Control Logístico & Inventarios | Sede Bogotá</p>
    </header>

    <div class="container">
        <!-- SECCIÓN 1: ALERTAS DE STOCK -->
        <div class="section alert-section">
            <h2>🚨 Alertas de Inventario Crítico</h2>
            <div id="tabla-alertas">
                <p class="loading">Cargando inventario...</p>
            </div>
        </div>

        <!-- SECCIÓN 2: CONTROL DE ENVIOS (NUEVO) -->
        <div class="section logistic-section">
            <h2>📦 Control de Despachos y Entregas</h2>
            <div id="tabla-despachos">
                <p class="loading">Cargando módulo de envíos...</p>
            </div>
        </div>
    </div>

    <script>
        // Cargar Alertas de Stock
        async function cargarAlertasStock() {
            try {
                const respuesta = await fetch('obtener_alertas.php');
                const datos = await respuesta.json();
                const contenedor = document.getElementById('tabla-alertas');
                
                if (datos.length === 0) {
                    contenedor.innerHTML = '<p style="color: #10b981; font-weight:600;">✅ Todo el stock está al día.</p>';
                    return;
                }
                
                let html = '<table><thead><tr><th>Producto</th><th>Talla</th><th>Color</th><th>Stock</th><th>Mínimo</th><th>Faltantes</th></tr></thead><tbody>';
                datos.forEach(alerta => {
                    html += `<tr>
                        <td><strong>${alerta.producto}</strong></td>
                        <td>${alerta.talla}</td>
                        <td>${alerta.color}</td>
                        <td><span class="badge badge-danger">${alerta.stock_actual} ud</span></td>
                        <td>${alerta.stock_minimo}</td>
                        <td><span class="badge badge-warning">+ ${alerta.unidades_faltantes}</span></td>
                    </tr>`;
                });
                html += '</tbody></table>';
                contenedor.innerHTML = html;
            } catch (e) { contenedor.innerHTML = '<p style="color:red;">Error de conexión.</p>'; }
        }

        // Cargar Módulo de Despachos (Nuevo)
        async function cargarDespachos() {
            try {
                const respuesta = await fetch('obtener_despachos.php');
                const datos = await respuesta.json();
                const contenedor = document.getElementById('tabla-despachos');
                
                if (datos.length === 0) {
                    contenedor.innerHTML = '<p>No hay pedidos registrados en el sistema.</p>';
                    return;
                }
                
                let html = '<table><thead><tr><th>ID</th><th>Cliente</th><th>Destino</th><th>Método Envío</th><th>Estado</th><th>Total</th></tr></thead><tbody>';
                datos.forEach(pedido => {
                    // Validar clases CSS dinámicas según el tipo de envío y estado
                    const claseEnvio = pedido.tipo_envio === 'Repartidor Propio' ? 'envio-propio' : 'envio-inter';
                    const claseEstado = 'estado-' + pedido.estado_pedido.toLowerCase();
                    
                    // Formatear precio a pesos colombianos
                    const totalFormateado = new Intl.NumberFormat('es-CO', { style: 'currency', currency: 'COP', maximumFractionDigits: 0 }).format(pedido.total_pagar);

                    html += `<tr>
                        <td>#${pedido.id_pedido}</td>
                        <td><strong>${pedido.cliente}</strong></td>
                        <td>${pedido.ciudad} <br><small style="color:#64748b;">${pedido.direccion}</small></td>
                        <td><span class="badge ${claseEnvio}">${pedido.tipo_envio}</span></td>
                        <td><span class="badge ${claseEstado}">${pedido.estado_pedido}</span></td>
                        <td><strong>${totalFormateado}</strong></td>
                    </tr>`;
                });
                html += '</tbody></table>';
                contenedor.innerHTML = html;
            } catch (e) { contenedor.innerHTML = '<p style="color:red;">Error al conectar con el servidor.</p>'; }
        }

        // Ejecutar cargas al abrir la página
        cargarAlertasStock();
        cargarDespachos();
    </script>
</body>
</html>