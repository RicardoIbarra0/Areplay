<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Cierre de Caja</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        h1, h2, h3, h4, h5 { margin: 0 0 8px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 6px; text-align: left; }
        th { background: #f2f2f2; }
        .right { text-align: right; }
    </style>
</head>
<body>
    <h2>Cierre de Caja - {{ $cashClosure->closure_date->format('d/m/Y') }}</h2>
    <p>Usuario: {{ $cashClosure->user->name }}</p>

    <h3>Resumen</h3>
    <table>
        <tr><th>Total Ventas</th><td class="right">{{ number_format($cashClosure->total_sales, 0, ',', '.') }} Gs</td></tr>
        <tr><th>Transacciones</th><td class="right">{{ $sales->count() }}</td></tr>
    </table>

    <h3>Desglose por Método de Pago</h3>
    <table>
        <thead><tr><th>Método</th><th class="right">Total</th></tr></thead>
        <tbody>
            <tr><td>Efectivo</td><td class="right">{{ number_format($byMethod['efectivo'] ?? 0, 0, ',', '.') }} Gs</td></tr>
            <tr><td>Tarjeta</td><td class="right">{{ number_format($byMethod['tarjeta'] ?? 0, 0, ',', '.') }} Gs</td></tr>
            <tr><td>Transferencia</td><td class="right">{{ number_format($byMethod['transferencia'] ?? 0, 0, ',', '.') }} Gs</td></tr>
        </tbody>
    </table>

    <h3>Stock Vendido</h3>
    <table>
        <thead>
            <tr><th>Producto</th><th class="right">Cantidad</th><th class="right">Total</th></tr>
        </thead>
        <tbody>
            @foreach($soldStock as $row)
                <tr>
                    <td>{{ $row['product'] }}</td>
                    <td class="right">{{ $row['quantity'] }}</td>
                    <td class="right">{{ number_format($row['total'], 0, ',', '.') }} Gs</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>


