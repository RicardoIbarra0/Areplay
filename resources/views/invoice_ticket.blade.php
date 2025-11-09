<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Ticket</title>
    <style>
        /* 80mm = ~302.36px at 96dpi; DomPDF uses 72dpi, but we'll control width via mm */
        @page { margin: 5mm; }
        body { font-family: sans-serif; font-size: 11px; }
        .ticket { width: 72mm; }
        .center { text-align: center; }
        .right { text-align: right; }
        .bold { font-weight: bold; }
        .mt { margin-top: 6px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 4px 0; border-bottom: 1px dashed #ccc; }
        th { text-align: left; }
        .totals td { border-bottom: none; }
    </style>
    </head>
<body>
    <div class="ticket">
        <div class="center bold">AREPLAY</div>
        <div class="center">Areguá - Entre ruta de la candelaria y Gabriel Casaccia</div>
        <div class="center">Tel: 0976 829 548 / 0986 356 703</div>
        <div class="center">Email: sebastiangdg@gmail.com</div>

        <div class="mt">
            @if(isset($sales[0]->customer))
                <div><span class="bold">Cliente:</span> {{ $sales[0]->customer->name }}</div>
                <div><span class="bold">CI/RUC:</span> {{ $sales[0]->customer->ci ?: '---' }}</div>
            @else
                <div><span class="bold">Cliente:</span> Consumidor Final</div>
            @endif
            <div><span class="bold">Fecha:</span> {{ \Carbon\Carbon::parse($sales[0]->sold_at)->format('d/m/Y H:i') }}</div>
            <div><span class="bold">Factura:</span> INV-{{ $sales[0]->id }}-{{ date('YmdHis') }}</div>
            @php
                $pm = isset($payment_method) ? $payment_method : ($sales[0]->payment_method ?? null);
            @endphp
            @if($pm)
                <div><span class="bold">Pago:</span> {{ ucfirst($pm) }}</div>
            @endif
        </div>

        <table class="mt">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th class="right">Cant</th>
                    <th class="right">Precio</th>
                    <th class="right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sales as $sale)
                <tr>
                    <td>{{ $sale->product->name ?? 'Producto' }}</td>
                    <td class="right">{{ $sale->quantity }}</td>
                    <td class="right">{{ number_format($sale->sale_price, 0, ',', '.') }} Gs</td>
                    <td class="right">{{ number_format($sale->total_price, 0, ',', '.') }} Gs</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        @php
            $subtotal = collect($sales)->sum('total_price');
            $total = $subtotal;
        @endphp
        <table class="totals mt">
            <tr>
                <td class="right bold" style="width: 70%">Subtotal:</td>
                <td class="right">{{ number_format($subtotal, 0, ',', '.') }} Gs</td>
            </tr>
            <tr>
                <td class="right bold">Total:</td>
                <td class="right">{{ number_format($total, 0, ',', '.') }} Gs</td>
            </tr>
        </table>

        <div class="center mt">¡Gracias por su compra!</div>
    </div>
</body>
</html>


