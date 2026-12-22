
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Productos</title>

    <style>
        @page {
            margin: 25px 25px;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
            color: #333;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #263b59;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }

        .header h1 {
            margin: 0;
            font-size: 20px;
            color: #263b59;
            text-transform: uppercase;
        }

        .header p {
            margin: 5px 0;
            color: #777;
            font-size: 11px;
        }

        .fecha {
            text-align: right;
            font-size: 9px;
            margin-bottom: 15px;
        }

        .resumen {
            width: 100%;
            margin-bottom: 18px;
            border-collapse: collapse;
        }

        .resumen td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
            background-color: #f4f6f9;
        }

        .resumen strong {
            display: block;
            font-size: 15px;
            color: #263b59;
            margin-top: 5px;
        }

        table.productos {
            width: 100%;
            border-collapse: collapse;
        }

        .productos thead {
            background-color: #263b59;
            color: white;
        }

        .productos th {
            padding: 8px 5px;
            font-size: 9px;
            text-align: center;
        }

        .productos td {
            border: 1px solid #ddd;
            padding: 7px 5px;
            font-size: 8px;
            vertical-align: middle;
        }

        .productos tbody tr:nth-child(even) {
            background-color: #f4f6f9;
        }

        .centro {
            text-align: center;
        }

        .precio {
            text-align: right;
            white-space: nowrap;
        }

        .activo {
            color: #16803c;
            font-weight: bold;
        }

        .inactivo {
            color: #d62828;
            font-weight: bold;
        }

        .imagen {
            width: 45px;
            height: 40px;
        }

        .sin-imagen {
            color: #999;
            font-size: 8px;
        }

        .total {
            margin-top: 15px;
            text-align: right;
            font-size: 11px;
            padding: 10px;
            background-color: #f4f6f9;
            border: 1px solid #ddd;
        }

        .footer {
            position: fixed;
            bottom: -10px;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 8px;
            color: #888;
            border-top: 1px solid #ddd;
            padding-top: 5px;
        }
    </style>
</head>

<body>

    {{-- ENCABEZADO --}}
    <div class="header">
        <h1>Reporte General de Productos</h1>
        <p>Listado completo de productos registrados en el sistema</p>
    </div>

    <div class="fecha">
        Fecha de generación: {{ now()->format('d/m/Y H:i:s') }}
    </div>

    {{-- RESUMEN --}}
    <table class="resumen">
        <tr>
            <td>
                Total de productos
                <strong>{{ $data->count() }}</strong>
            </td>

            <td>
                Productos activos
                <strong>{{ $data->where('estado', true)->count() }}</strong>
            </td>

            <td>
                Productos inactivos
                <strong>{{ $data->where('estado', false)->count() }}</strong>
            </td>
        </tr>
    </table>

    {{-- TABLA DE PRODUCTOS --}}
    <table class="productos">

        <thead>
            <tr>
                <th>ID</th>
                <th>Imagen</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Marca</th>
                <th>Categoría ID</th>
                <th>Precio Venta</th>
                <th>Estado</th>
                <th>Fecha Registro</th>
            </tr>
        </thead>

        <tbody>

            @forelse($data as $producto)

                <tr>
                    <td class="centro">
                        {{ $producto->id }}
                    </td>

                    <td class="centro">
                        @if($producto->imagen)
                            <img
                                src="{{ public_path($producto->imagen) }}"
                                class="imagen"
                            >
                        @else
                            <span class="sin-imagen">
                                Sin imagen
                            </span>
                        @endif
                    </td>

                    <td>
                        {{ $producto->nombre }}
                    </td>

                    <td>
                        {{ $producto->descripcion }}
                    </td>

                    <td class="centro">
                        {{ $producto->marca }}
                    </td>

                    <td class="centro">
                        {{ $producto->categoria_id }}
                    </td>

                    <td class="precio">
                        Bs. {{ number_format((float)$producto->precio_venta_actual, 2, ',', '.') }}
                    </td>

                    <td class="centro">
                        @if($producto->estado)
                            <span class="activo">Activo</span>
                        @else
                            <span class="inactivo">Inactivo</span>
                        @endif
                    </td>

                    <td class="centro">
                        {{ $producto->created_at
                            ? \Carbon\Carbon::parse($producto->created_at)->format('d/m/Y')
                            : '-' }}
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="9" class="centro">
                        No existen productos registrados.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

    {{-- TOTALES --}}
    <div class="total">
        <strong>
            Total valor de productos:
            Bs. {{ number_format($data->sum('precio_venta_actual'), 2, ',', '.') }}
        </strong>
    </div>

    {{-- PIE DE PÁGINA --}}
    <div class="footer">
        Sistema de Gestión de Productos - Reporte generado automáticamente
    </div>

</body>
</html>
