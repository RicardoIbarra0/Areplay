<!DOCTYPE html>
<html>
<head>
    <title>Factura - AREPLAY</title>
    <style>
        body { font-family: sans-serif; margin: 20px; }
        .header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 20px; }
        .logo { text-align: left; }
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
        @if(isset($sales[0]->customer))
            <p><strong>Nombre:</strong> {{ $sales[0]->customer->name }}</p>
            <p><strong>CI/RUC:</strong> {{ $sales[0]->customer->ci ?: 'No especificado' }}</p>
            <p><strong>Teléfono:</strong> {{ $sales[0]->customer->phone ?: 'No especificado' }}</p>
            <p><strong>Email:</strong> {{ $sales[0]->customer->email ?: 'No especificado' }}</p>
        @else
            <p><strong>Nombre:</strong> Cliente no registrado</p>
        @endif
        <p><strong>Fecha de Venta:</strong> {{ \Carbon\Carbon::parse($sales[0]->sold_at)->format('d/m/Y H:i') }}</p>
        <p><strong>Número de Factura:</strong> INV-{{ $sales[0]->id }}-{{ date('YmdHis') }}</p>
        @php $pm = $sales[0]->payment_method ?? null; @endphp
        @if($pm)
            <p><strong>Método de Pago:</strong> {{ ucfirst($pm) }}</p>
        @endif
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
            @foreach($sales as $sale)
                <tr>
                    <td>{{ $sale->product->name ?? 'Producto no encontrado' }}</td>
                    <td>{{ $sale->quantity }}</td>
                    <td>@gs($sale->sale_price)</td>
                    <td>@gs($sale->total_price)</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="totals">
        @php
            $subtotal = $sales->sum('total_price');
            $total = $subtotal;
        @endphp
        <p><strong>Subtotal:</strong> @gs($subtotal)</p>
        <p><strong>Total:</strong> @gs($total)</p>
    </div>

    <div class="footer">
        <p>Esta factura no tiene valor fiscal. Es un comprobante de compra para el cliente.</p>
    </div>
</body>
</html>