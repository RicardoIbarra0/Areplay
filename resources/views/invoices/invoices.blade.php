<!DOCTYPE html>
<html>
<head>
    <title>Recibo - AREPLAY</title>
    <style>
        body {
            font-family: sans-serif;
            margin: 0; /* Elimina márgenes */
            padding: 0; /* Elimina rellenos */
            font-size: 0.8em; /* Tamaño de fuente reducido */
            width: 4.6cm; /* Ancho fijo para la impresora */
        }
        .header {
            text-align: center;
            margin-bottom: 5px; /* Margen reducido */
        }
        .header h2 {
            margin-bottom: 2px; /* Margen reducido */
            font-size: 1em; /* Tamaño de fuente reducido */
        }
        .header p {
            margin: 2px 0; /* Margen reducido */
            font-size: 0.7em; /* Tamaño de fuente reducido */
        }
        .receipt-info {
            margin-bottom: 5px; /* Margen reducido */
        }
        .receipt-info p {
            margin: 2px 0; /* Margen reducido */
            font-size: 0.7em; /* Tamaño de fuente reducido */
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 5px; /* Margen reducido */
            font-size: 0.7em; /* Tamaño de fuente reducido */
        }
        th, td {
            border-bottom: 1px solid #ddd;
            padding: 2px; /* Relleno reducido */
            text-align: left;
            word-break: break-all; /* Rompe palabras largas */
        }
        th {
            background-color: #f2f2f2;
        }
        .totals {
            text-align: right;
            margin-bottom: 5px; /* Margen reducido */
            font-size: 0.7em; /* Tamaño de fuente reducido */
        }
        .observations {
            margin-bottom: 5px; /* Margen reducido */
            font-size: 0.7em; /* Tamaño de fuente reducido */
        }
        .observations p {
            margin: 2px 0; /* Margen reducido */
        }
        .footer {
            text-align: center;
            font-size: 0.6em; /* Tamaño de fuente reducido */
            color: #777;
        }
        .logo {
            max-width: 80px; /* Logo más pequeño */
            margin: 0 auto 2px; /* Margen reducido */
        }
        .company-details {
            text-align: center;
            margin-bottom: 5px; /* Margen reducido */
        }
    </style>
</head>
<body>
    <div class="header">
        <img src="{{ public_path('images/areplay_logo.png') }}" alt="AREPLAY Logo" class="logo">
        <div class="company-details">
            <p>Areguá - Entre ruta de la candelaria y Gabriel Casaccia</p>
            <p>Email: sebastiangdg@gmail.com</p>
            <p>Tel: 0976 829 548 / 0986 356 703</p>
            <p>Tienda online de aparatos electrónicos, tecnología y videojuegos.</p>
        </div>
    </div>

    <div class="receipt-info">
        <p><strong>Fecha:</strong> {{ $sales[0]->sold_at->format('d/m/Y H:i:s') }}</p>
        @if(isset($sales[0]->customer))
            <p><strong>Cliente:</strong> {{ $sales[0]->customer->name }}</p>
            <p><strong>Tel:</strong> {{ $sales[0]->customer->phone }}</p>
            <p><strong>CI/RUC:</strong> {{ $sales[0]->customer->ci }}</p>
            <p><strong>Email:</strong> {{ $sales[0]->customer->email }}</p>
        @else
            <p><strong>Cliente:</strong> Cliente no registrado</p>
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 40%;">Descripción</th>
                <th style="width: 30%;">Cant x Precio</th>
                <th style="width: 30%;">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sales as $sale)
                <tr>
                    <td>{{ \App\Models\Product::find($sale->product_id)->name }}</td>
                    <td>{{ $sale->quantity }} x @gs($sale->sale_price)</td>
                    <td>@gs($sale->total_price)</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="totals">
        <p><strong>Subtotal:</strong> @gs(array_sum(array_column($sales->toArray(), 'total_price')))</p>
        <p><strong>Total:</strong> @gs(array_sum(array_column($sales->toArray(), 'total_price')))</p>
    </div>

    

    <div class="footer">
        <p>Sin Valor Fiscal</p>
    </div>
</body>
</html>