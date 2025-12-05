<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Gestión de Asignaturas</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
        
        h1 {
            color: #333;
            margin-bottom: 30px;
            text-align: center;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        
        th {
            background-color: #667eea;
            color: white;
        }
        
        tr:hover {
            background-color: #f5f5f5;
        }
        
        .loading {
            text-align: center;
            padding: 20px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📚 Listado Completo de Asignaturas</h1>
        
        <div id="loading" class="loading">
            Cargando asignaturas...
        </div>
        
        <table id="tablaAsignaturas" style="display: none;">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Nivel</th>
                    <th>Fecha Creación</th>
                </tr>
            </thead>
            <tbody id="tbody">
            </tbody>
        </table>
    </div>

    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
        
        window.addEventListener('DOMContentLoaded', () => {
            cargarAsignaturas();
        });
        
        async function cargarAsignaturas() {
            try {
                const response = await fetch('/asignaturas/listar');
                const asignaturas = await response.json();
                
                const tbody = document.getElementById('tbody');
                tbody.innerHTML = '';
                
                asignaturas.forEach(asignatura => {
                    const row = tbody.insertRow();
                    row.innerHTML = `
                        <td>${asignatura.id}</td>
                        <td>${asignatura.nombre}</td>
                        <td>${asignatura.nivel}</td>
                        <td>${new Date(asignatura.created_at).toLocaleDateString('es-ES')}</td>
                    `;
                });
                
                document.getElementById('loading').style.display = 'none';
                document.getElementById('tablaAsignaturas').style.display = 'table';
                
            } catch (error) {
                console.error('Error al cargar asignaturas:', error);
                document.getElementById('loading').textContent = 'Error al cargar las asignaturas';
            }
        }
    </script>
</body>
</html>