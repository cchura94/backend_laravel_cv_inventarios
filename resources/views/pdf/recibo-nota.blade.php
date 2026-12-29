blade
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Comprobante de {{$data->tipo_nota}}</title>

    <style>
        @page {
            margin: 25px 30px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #333;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 100%;
        }

        .header {
            width: 100%;
            border-bottom: 2px solid #222;
            padding-bottom: 12px;
            margin-bottom: 15px;
        }

        .header-table {
            width: 100%;
        }

        .company-name {
            font-size: 20px;
            font-weight: bold;
            color: #222;
        }

        .company-info {
            font-size: 10px;
            color: #666;
            margin-top: 4px;
        }

        .document-title {
            text-align: right;
            font-size: 18px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .document-number {
            text-align: right;
            font-size: 12px;
            margin-top: 5px;
            color: #555;
        }

        .section-title {
            background: #eeeeee;
            padding: 7px;
            font-weight: bold;
            font-size: 11px;
            border: 1px solid #ddd;
            margin-top: 12px;
            margin-bottom: 0;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
        }

        .info-table td {
            border: 1px solid #ddd;
            padding: 7px;
        }

        .label {
            font-weight: bold;
            color: #555;
        }

        .products-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 0;
        }

        .products-table th {
            background: #333;
            color: #fff;
            padding: 9px 6px;
            text-align: center;
            font-size: 10px;
        }

        .products-table td {
            border: 1px solid #ddd;
            padding: 8px 6px;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .total-container {
            width: 100%;
            margin-top: 12px;
        }

        .total-table {
            width: 45%;
            margin-left: auto;
            border-collapse: collapse;
        }

        .total-table td {
            padding: 9px;
            border: 1px solid #ddd;
        }

        .total-label {
            background: #eee;
            font-weight: bold;
        }

        .total-value {
            font-weight: bold;
            font-size: 14px;
            text-align: right;
        }

        .observations {
            border: 1px solid #ddd;
            padding: 10px;
            min-height: 45px;
            margin-top: 12px;
        }

        .signatures {
            width: 100%;
            margin-top: 65px;
        }

        .signature-table {
            width: 100%;
            text-align: center;
        }

        .signature-line {
            border-top: 1px solid #333;
            width: 75%;
            margin: 0 auto;
            padding-top: 7px;
        }

        .footer {
            margin-top: 35px;
            text-align: center;
            font-size: 9px;
            color: #777;
            border-top: 1px solid #ddd;
            padding-top: 8px;
        }

        .badge {
            background: #e8f5e9;
            color: #2e7d32;
            padding: 4px 8px;
            font-weight: bold;
        }
    </style>
</head>

<body>

@php
    $total = 0;

    foreach ($data->movimientos as $movimiento) {
        $total += $movimiento->pivot->cantidad * $movimiento->pivot->precio_unitario;
    }
@endphp

<div class="container">

    {{-- ENCABEZADO --}}
    <table class="header-table header">
        <tr>
            <td width="55%">
                <div class="company-name">MI EMPRESA</div>
                <div class="company-info">
                    Sistema de gestión de inventario<br>
                    Dirección: Mi dirección<br>
                    Teléfono: Mi teléfono
                </div>
            </td>

            <td width="45%">
                <div class="document-title">
                    COMPROBANTE DE {{$data->tipo_nota}}
                </div>

                <div class="document-number">
                    N° {{ str_pad($data->id, 6, '0', STR_PAD_LEFT) }}
                </div>

                <div class="document-number">
                    <strong>Fecha:</strong>
                    {{ \Carbon\Carbon::parse($data->fecha)->format('d/m/Y H:i') }}
                </div>
            </td>
        </tr>
    </table>

    {{-- INFORMACIÓN DEL PROVEEDOR --}}
    <div class="section-title">
        INFORMACIÓN DEL PROVEEDOR
    </div>

    <table class="info-table">
        <tr>
            <td width="50%">
                <span class="label">Razón social:</span>
                {{ $data->clienteproveedor->razon_social }}
            </td>

            <td width="50%">
                <span class="label">Nombre:</span>
                {{ $data->clienteproveedor->nombre_completo }}
            </td>
        </tr>

        <tr>
            <td>
                <span class="label">NIT / CI:</span>
                {{ $data->clienteproveedor->nro_identificacion }}
            </td>

            <td>
                <span class="label">Teléfono:</span>
                {{ $data->clienteproveedor->telefono }}
            </td>
        </tr>

        <tr>
            <td colspan="2">
                <span class="label">Correo electrónico:</span>
                {{ $data->clienteproveedor->correo }}
            </td>
        </tr>
    </table>

    {{-- DETALLE DE PRODUCTOS --}}
    <div class="section-title">
        DETALLE DE PRODUCTOS
    </div>

    <table class="products-table">
        <thead>
            <tr>
                <th width="6%">N°</th>
                <th width="14%">Código</th>
                <th width="30%">Producto</th>
                <th width="15%">Almacén</th>
                <th width="10%">Cantidad</th>
                <th width="12%">P. Unitario</th>
                <th width="13%">Subtotal</th>
            </tr>
        </thead>

        <tbody>
            @foreach($data->movimientos as $index => $movimiento)

                @php
                    $cantidad = $movimiento->pivot->cantidad;
                    $precio = $movimiento->pivot->precio_unitario;
                    $subtotal = $cantidad * $precio;
                @endphp

                <tr>
                    <td class="text-center">
                        {{ $index + 1 }}
                    </td>

                    <td class="text-center">
                        {{ $movimiento->codigo }}
                    </td>

                    <td>
                        {{ $movimiento->nombre }}
                    </td>

                    <td class="text-center">
                        {{ $movimiento->descripcion }}
                    </td>

                    <td class="text-center">
                        {{ $cantidad }}
                    </td>

                    <td class="text-right">
                        {{ number_format($precio, 2, ',', '.') }}
                    </td>

                    <td class="text-right">
                        {{ number_format($subtotal, 2, ',', '.') }}
                    </td>
                </tr>

            @endforeach
        </tbody>
    </table>

    {{-- TOTALES --}}
    <div class="total-container">
        <table class="total-table">
            <tr>
                <td class="total-label">
                    TOTAL {{$data->tipo_nota}}
                </td>

                <td class="total-value">
                    Bs. {{ number_format($total, 2, ',', '.') }}
                </td>
            </tr>
        </table>
    </div>

    {{-- OBSERVACIONES --}}
    <div class="section-title">
        OBSERVACIONES
    </div>

    <div class="observations">
        {{ $data->observaciones ?? 'Sin observaciones.' }}
    </div>

    {{-- RESPONSABLE --}}
    <div class="section-title">
        RESPONSABLE DEL REGISTRO
    </div>

    <table class="info-table">
        <tr>
            <td width="50%">
                <span class="label">Registrado por:</span>
                {{ $data->user->name }}
            </td>

            <td width="50%">
                <span class="label">Tipo de movimiento:</span>
                <span class="badge">{{$data->tipo_nota}}</span>
            </td>
        </tr>
    </table>

    {{-- FIRMAS --}}
    <div class="signatures">
        <table class="signature-table">
            <tr>
                <td width="50%">
                    <div class="signature-line">
                        ENTREGADO POR<br>
                        <strong>{{ $data->clienteproveedor->nombre_completo }}</strong>
                    </div>
                </td>

                <td width="50%">
                    <div class="signature-line">
                        RECIBIDO POR<br>
                        <strong>{{ $data->user->name }}</strong>
                    </div>
                </td>
            </tr>
        </table>
    </div>

    {{-- PIE DE PÁGINA --}}
    <div class="footer">
        Documento generado electrónicamente por el sistema de gestión de inventario.
        <br>
        Gracias por su preferencia.
    </div>

</div>

</body>
</html>