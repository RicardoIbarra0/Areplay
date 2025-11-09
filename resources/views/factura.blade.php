<!DOCTYPE html>
<html>
<head>
    <title>Factura - AREPLAY</title>
    <style>
        body { font-family: sans-serif; margin: 20px; }
        .header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 20px; }
        .logo { text-align: left; }
        .logo img { max-width: 150px; } /* Ajusta el tamaño del logo */
        .company-info { text-align: right; }
        .customer-info { margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border-bottom: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .totals { text-align: right; margin-bottom: 20px; }
        .footer { text-align: center; font-size: 0.8em; color: #777; }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">
            <h2>AREPLAY</h2>
            <p>Tienda online de aparatos electrónicos, tecnología y videojuegos.</p>
        </div>
        <div class="company-info">
            <p>Areguá - Entre ruta de la candelaria y Gabriel Casaccia</p>
            <p>Email: sebastiangdg@gmail.com</p>
            <p>Teléfono: 0976 829 548 / 0986 356 703</p>
        </div>
    </div>

    <div class="customer-info">
        <h3>Datos del Cliente</h3>
        <p><strong>Nombre:</strong> {{ $customer->name }}</p>
        <p><strong>Fecha de Venta:</strong> {{ $sale->created_at }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Producto</th>
                <th>Cantidad</th>
                <th>Precio Unitario</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($cart as $id => $details)
                <tr>
                    <td>{{ $details['name'] }}</td>
                    <td>{{ $details['quantity'] }}</td>
                    <td>{{ number_format($details['price'], 0, ',', '.') }} Gs</td>
                    <td>{{ number_format($details['quantity'] * $details['price'], 0, ',', '.') }} Gs</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="totals">
        <p><strong>Total:</strong> {{ number_format($sale->total, 0, ',', '.') }} Gs</p>
    </div>

    <div class="footer">
        <p>Esta factura no tiene valor fiscal. Es un comprobante de compra para el cliente.</p>
    </div>
</body>
</html>