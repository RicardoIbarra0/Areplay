@extends('layouts.app')

@section('content')
    <div class="container">
        <h1 class="mb-4 text-center">Confirmación de Compra</h1>

        <!-- Selección del Cliente -->
        <div class="mb-3">
            <label for="customer" class="form-label">Seleccionar Cliente</label>
            <select id="customer" name="customer_id" class="form-control" required>
                <option value="">Selecciona un cliente</option>
                @foreach($customers as $customer)
                    <option value="{{ $customer->id }}" 
                        {{ session('customer_id') == $customer->id ? 'selected' : '' }}>
                        {{ $customer->name }}
                    </option>
                @endforeach
            </select>
            <!-- El botón de confirmación ahora siempre estará visible -->
            <button id="confirmClient" class="btn btn-primary mt-3">Confirmar Cliente</button>
        </div>

        <!-- Mostrar el cliente seleccionado -->
        @if(session('customer_id'))
            <div class="mb-3">
                <label for="customer" class="form-label">Cliente Seleccionado:</label>
                <p>{{ session('customer_name') }}</p>
            </div>
        @endif

        <!-- Mostrar el carrito y el formulario después de confirmar el cliente -->
        <div id="cartDetails" style="display:none;">
            @if(session('cart'))
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Cantidad</th>
                            <th>Precio</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach(session('cart') as $id => $details)
                            <tr>
                                <td>{{ $details['name'] }}</td>
                                <td>{{ $details['quantity'] }}</td>
                                <td>@gs($details['price'])</td>
                                <td>@gs($details['quantity'] * $details['price'])</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <form id="confirmForm" action="{{ route('cart.confirm') }}" method="POST">
                    @csrf
                    <input type="hidden" name="customer_id" id="hiddenCustomerId" value="{{ old('customer_id', session('customer_id')) }}">
                    <button type="submit" class="btn btn-success">Confirmar Compra</button>
                </form>
            @else
                <p>No hay productos en el carrito para confirmar.</p>
            @endif
        </div>
    </div>

    <script>
    document.getElementById('confirmClient').addEventListener('click', function() {
        const selectedCustomerId = document.getElementById('customer').value;
        const selectedCustomerName = document.getElementById('customer').options[document.getElementById('customer').selectedIndex].text;

        // Guardar el cliente seleccionado en la sesión de Laravel
        fetch('/cart/set-customer', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}' // Asegúrate de incluir el token CSRF
            },
            body: JSON.stringify({
                customer_id: selectedCustomerId,
                customer_name: selectedCustomerName
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Actualizamos el campo oculto en el formulario
                document.getElementById('hiddenCustomerId').value = selectedCustomerId;

                // Mostrar el carrito y el nombre del cliente
                document.getElementById('cartDetails').style.display = 'block';
                document.querySelector('.form-label').innerHTML = 'Cliente Seleccionado: ' + selectedCustomerName;
            } else {
                alert('Error al guardar el cliente seleccionado.');
            }
        });
    });
</script>

@endsection
