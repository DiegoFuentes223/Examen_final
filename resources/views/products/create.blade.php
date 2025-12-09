<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Producto</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f4f4f9;
        }
        h1 {
            color: #333;
            border-bottom: 2px solid #007bff;
            padding-bottom: 10px;
        }
        form {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            max-width: 400px;
        }
        label {
            display: block;
            margin-bottom: 15px;
            font-weight: bold;
            color: #555;
        }
        input[type="text"], input[type="number"] {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box; /* Asegura que padding no afecte el ancho total */
        }
        button {
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-right: 10px;
            transition: background-color 0.3s ease;
        }
        .btn-guardar {
            background-color: #007bff;
            color: white;
        }
        .btn-guardar:hover {
            background-color: #0056b3;
        }
        .btn-volver {
            background-color: #6c757d;
            color: white;
            text-decoration: none; /* Para el enlace */
            padding: 10px 15px;
            border-radius: 5px;
            display: inline-block;
        }
        .btn-volver:hover {
            background-color: #5a6268;
        }
        .actions {
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <h1>Crear Producto</h1>
    <form action="{{ route('products.store') }}" method="POST">
        @csrf
        <label>
            Nombre: 
            <input type="text" name="nombre" required>
        </label>
        <label>
            Precio: 
            <input type="number" step="0.01" name="precio" required>
        </label>
        <label>
            Stock: 
            <input type="number" name="stock" required>
        </label>
        <label>
            Categoría: 
            <input type="text" name="categoria" required>
        </label>
        
        <div class="actions">
            <button type="submit" class="btn-guardar">Guardar</button>
            {{-- Nuevo botón de Volver usando la ruta products.index --}}
            <a href="{{ route('products.index') }}" class="btn-volver">Volver</a>
        </div>
    </form>
</body>
</html>