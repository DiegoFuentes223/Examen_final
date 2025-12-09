<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Productos con Stock Alto</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f4f4f9; }
        h1 { color: #333; border-bottom: 2px solid #ffc107; padding-bottom: 10px; }
        .btn-action { text-decoration: none; color: #fff; padding: 10px 15px; border-radius: 5px; display: inline-block; margin-right: 10px; margin-bottom: 20px; transition: background-color 0.3s ease; border: none; cursor: pointer; }
        .btn-create { background-color: #28a745; }
        .btn-create:hover { background-color: #1e7e34; }
        .btn-undo { background-color: #dc3545; }
        .btn-undo:hover { background-color: #c82333; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); background-color: #fff; }
        th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #007bff; color: white; text-transform: uppercase; }
        tr:hover { background-color: #f1f1f1; }
    </style>
</head>
<body>
    <h1>Productos con Stock Mayor a 5</h1>
    
    <div class="actions">
        <a href="{{ route('products.index') }}" class="btn-action btn-undo">
            Deshacer Filtro (Ver Todos)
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