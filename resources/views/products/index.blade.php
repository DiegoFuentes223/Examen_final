<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Productos</title>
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
        .btn-action {
            text-decoration: none;
            color: #fff;
            padding: 10px 15px;
            border-radius: 5px;
            display: inline-block;
            margin-right: 10px; 
            margin-bottom: 20px;
            transition: background-color 0.3s ease;
            border: none;
            cursor: pointer;
        }
        .btn-create {
            background-color: #28a745;
        }
        .btn-create:hover {
            background-color: #1e7e34;
        }
        .btn-filter {
            background-color: #007bff; 
            color: white;
        }
        .btn-filter:hover {
            background-color: #0056b3;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            background-color: #fff;
        }
        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #007bff;
            color: white;
            text-transform: uppercase;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
    </style>
</head>
<body>
    <h1>Productos</h1>
    
    <div class="actions">
        <a href="{{ route('products.create') }}" class="btn-action btn-create">Crear Nuevo Producto</a>

        <a href="{{ route('products.stock-alto') }}" class="btn-action btn-filter">
            Filtrar Stock Alto (> 5)
        </a>
    </div>
    
    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Categoría</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
            <tr>
                <td>{{ $product->id }}</td>
                <td>{{ $product->nombre }}</td>
                <td>{{ $product->precio }}</td>
                <td>{{ $product->stock }}</td>
                <td>{{ $product->categoria }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>