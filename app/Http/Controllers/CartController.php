<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Notification;
use App\Models\Product;
use App\Models\Sale;
use App\Services\SaleService;
use App\Http\Requests\StoreSaleRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CartController extends Controller
{
    public function __construct(
        private SaleService $saleService
    ) {}
    public function addToCart(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1|max:999',
        ]);

        $product = Product::findOrFail($request->product_id);
        
        // Verificar stock disponible
        $cart = session()->get('cart', []);
        $cantidadActual = $cart[$product->id]['quantity'] ?? 0;
        $cantidadTotal = $cantidadActual + $request->quantity;

        if ($product->stock < $cantidadTotal) {
            return redirect()->route('products.index')
                ->with('error', "Stock insuficiente. Disponible: {$product->stock} unidades.");
        }

        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] += $request->quantity;
        } else {
            $cart[$product->id] = [
                'name' => $product->name,
                'price' => $product->sale_price,
                'quantity' => $request->quantity,
                'customer_id' => session('customer_id'),
            ];
        }

        session()->put('cart', $cart);
        return redirect()->route('products.index')->with('success', 'Producto agregado al carrito');
    }

    public function showCart()
    {
        $customers = Customer::all();
        $selectedCustomer = session()->has('customer_id') ? Customer::find(session('customer_id')) : null;

        return view('cart.index', compact('customers', 'selectedCustomer'));
    }

    public function removeFromCart($productId)
    {
        $cart = session()->get('cart', []);
        if (isset($cart[$productId])) {
            unset($cart[$productId]);
        }
        session()->put('cart', $cart);
        return redirect()->route('cart.index')->with('success', 'Producto eliminado del carrito');
    }

    public function clear(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('cart.index');
    }

    public function checkout()
    {
        if (!session('customer_id')) {
            return redirect()->route('cart.index')->with('error', 'Por favor, selecciona un cliente antes de continuar con la compra.');
        }

        return view('checkout');
    }

    public function setCustomer(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id'
        ]);

        $customer = Customer::findOrFail($request->customer_id);
        
        $request->session()->put('customer_id', $customer->id);
        $request->session()->put('customer_name', $customer->name);

        // Si es una petición AJAX, retornar JSON
        if ($request->expectsJson() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Cliente seleccionado correctamente',
                'customer' => [
                    'id' => $customer->id,
                    'name' => $customer->name
                ]
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Cliente seleccionado correctamente');
    }

    public function confirmCheckout(StoreSaleRequest $request)
    {
        $customer_id = session('customer_id');

        if (!$customer_id || !Customer::find($customer_id)) {
            return redirect()->route('cart.index')->with('error', 'Por favor, selecciona un cliente válido antes de continuar con la compra.');
        }

        $cart = session()->get('cart');
        if (!$cart || empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'No se puede confirmar la compra sin productos en el carrito.');
        }

        // Actualizar precios del carrito con los valores del formulario (si vienen)
        if ($request->has('cart')) {
            foreach ($request->input('cart') as $id => $item) {
                if (isset($cart[$id])) {
                    // Actualizar cantidad
                    if (isset($item['quantity'])) {
                        $cart[$id]['quantity'] = max(1, intval($item['quantity']));
                    }
                    // Actualizar precio (tiene prioridad el precio modificado)
                    if (isset($item['new_price']) && is_numeric($item['new_price']) && $item['new_price'] >= 0) {
                        $cart[$id]['price'] = floatval($item['new_price']);
                    }
                }
            }
        }

        // Aplicar descuento global si existe (después de actualizar precios individuales)
        $discountPercentage = $request->input('discount_percentage', 0);
        if ($discountPercentage > 0 && $discountPercentage <= 100) {
            foreach ($cart as $id => $details) {
                $currentPrice = $details['price'];
                $discountAmount = ($currentPrice * $discountPercentage) / 100;
                $cart[$id]['price'] = max(0, $currentPrice - $discountAmount); // Precio con descuento aplicado
            }
        }
        
        // Guardar carrito actualizado en la sesión
        session()->put('cart', $cart);

        try {
            $sales = $this->saleService->processSale($cart, $customer_id, $request->payment_method);
            
            if (empty($sales)) {
                return redirect()->route('cart.index')->with('error', 'No se pudo generar la venta.');
            }
        } catch (\Exception $e) {
            Log::error('Error en confirmCheckout: ' . $e->getMessage());
            return redirect()->route('cart.index')->with('error', $e->getMessage());
        }

        // Limpiar carrito de sesión
        session()->forget('cart');

        // Generar la factura automáticamente
        $customer = Customer::find($customer_id);

        $data = [
            'cart' => $cart,
            'customer' => $customer,
            'sales' => $sales,
            'payment_method' => $request->payment_method,
        ];

        try {
            $pdf = Pdf::loadView('invoice_ticket', $data)
                ->setPaper([0, 0, 226.77, 841.89]);
            $pdfContent = $pdf->output();

            // Guardar la factura en la base de datos
            $firstSaleId = $sales[0]->id ?? null;
            $invoice = Invoice::create([
                'sale_id' => $firstSaleId,
                'customer_id' => $customer_id,
                'invoice_number' => 'INV-' . ($firstSaleId ?? 'NA'),
                'invoice_date' => now(),
                'invoice_pdf' => $pdfContent,
            ]);

            // Limpiar caché del dashboard
            if (class_exists(\App\Services\DashboardService::class)) {
                app(\App\Services\DashboardService::class)->clearCache();
            }

            $invoiceUrl = route('invoices.show', $invoice->id);

            return redirect()->route('products.index')
                ->with('success', 'Compra realizada con éxito. Factura generada automáticamente.')
                ->with('invoiceUrl', $invoiceUrl);
        } catch (\Exception $e) {
            Log::error('Error al generar factura: ' . $e->getMessage());
            return redirect()->route('products.index')
                ->with('success', 'Compra realizada con éxito, pero hubo un error al generar la factura.')
                ->with('warning', 'La factura se puede generar más tarde desde el listado de facturas.');
        }
    }

    public function index()
    {
        $cart = session()->get('cart', []);
        return view('cart.index', compact('cart'));
    }

    public function storeSale(Request $request)
    {
        $cart = session()->get('cart');
        $customer_id = session('customer_id');
        $saleId = Str::uuid(); // Genera un UUID único

        try {
            DB::beginTransaction();

            $sales = [];

            foreach ($cart as $id => $details) {
                $product = Product::find($id);
                if ($product && $product->stock >= $details['quantity']) {
                    $totalPrice = $details['price'] * $details['quantity'];
                    $profit = $totalPrice - ($product->purchase_price * $details['quantity']);

                    $sale = Sale::create([
                        'product_id' => $id,
                        'quantity' => $details['quantity'],
                        'sale_price' => $details['price'],
                        'payment_method' => $request->input('payment_method'),
                        'purchase_price' => $product->purchase_price,
                        'profit' => $profit,
                        'total_price' => $totalPrice,
                        'customer_id' => $customer_id,
                        'user_id' => Auth::id(),
                        'sold_at' => now(),
                        'sale_id' => $saleId,
                    ]);

                    $product->stock -= $details['quantity'];
                    $product->save();

                    $sales[] = $sale;
                } else {
                    DB::rollBack();
                    return redirect()->route('cart.index')->with('error', 'No hay suficiente stock de ' . $product->name);
                }
            }

            DB::commit();
            session()->forget('cart');

            // Notificación de venta completada
            Notification::create([
                'user_id' => Auth::id(),
                'title' => 'Venta completada',
                'type' => 'sale',
                'body' => (auth()->user()->name ?? 'Usuario') . ' registró una venta (' . count($sales) . ' items)',
                'data' => ['sale_id' => $saleId],
            ]);

            return $sales;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error al procesar la venta: ' . $e->getMessage());
            Log::error('Detalles del error: ' . $e->getTraceAsString());
            return redirect()->route('cart.index')->with('error', 'Ocurrió un error al procesar la compra. Por favor, inténtalo de nuevo.');
        }
    }

    public function updateCart(Request $request)
    {
        if ($request->has('cart')) {
            $cart = session('cart');
            foreach ($request->get('cart') as $id => $item) {
                if (isset($cart[$id])) {
                    $cart[$id]['quantity'] = max(1, intval($item['quantity'])); // Asegurar cantidad mínima de 1
                    if (isset($item['new_price']) && is_numeric($item['new_price']) && $item['new_price'] >= 0) {
                        $cart[$id]['price'] = floatval($item['new_price']); // Actualizar el precio en la sesión
                    }
                }
            }
            session(['cart' => $cart]);
            return redirect()->route('cart.index')->with('success', 'Carrito actualizado!');
        }
        return redirect()->route('cart.index');
    }
}