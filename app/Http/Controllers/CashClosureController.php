<?php

namespace App\Http\Controllers;

use App\Models\CashClosure;
use App\Models\Sale;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CashClosureController extends Controller
{
    // Middleware de autenticación se aplica desde routes/web.php con Route::middleware(['auth'])

    public function index()
    {
        $user = Auth::user();
        
        // Si es admin, puede ver todos los cierres
        if ($user->isAdmin()) {
            $closures = CashClosure::with('user')
                ->orderBy('closure_date', 'desc')
                ->orderBy('created_at', 'desc')
                ->paginate(15);
        } else {
            // Si es empleado, solo ve sus propios cierres
            $closures = CashClosure::where('user_id', $user->id)
                ->orderBy('closure_date', 'desc')
                ->orderBy('created_at', 'desc')
                ->paginate(15);
        }

        return view('cash-closures.index', compact('closures'));
    }

    public function create()
    {
        $user = Auth::user();
        $today = now()->toDateString();
        
        // Verificar si ya existe un cierre abierto para hoy
        $existingClosure = CashClosure::where('user_id', $user->id)
            ->where('closure_date', $today)
            ->where('status', 'open')
            ->first();

        if ($existingClosure) {
            return redirect()->route('cash-closures.show', $existingClosure)
                ->with('info', 'Ya tienes un cierre de caja abierto para hoy.');
        }

        return view('cash-closures.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'notes' => 'nullable|string|max:500',
        ]);

        $user = Auth::user();
        $today = now()->toDateString();

        $closure = CashClosure::create([
            'user_id' => $user->id,
            'closure_date' => $today,
            'opening_amount' => 0,
            'status' => 'open',
            'opened_at' => now(),
            'notes' => $request->notes,
        ]);

        return redirect()->route('cash-closures.show', $closure)
            ->with('success', 'Cierre de caja iniciado correctamente.');
    }

    public function show(CashClosure $cashClosure)
    {
        // Verificar permisos
        $user = Auth::user();
        if (!$user->isAdmin() && $cashClosure->user_id !== $user->id) {
            abort(403, 'No tienes permisos para ver este cierre de caja.');
        }

        $cashClosure->load('user');
        $cashClosure->calculateTotals();

        // Obtener ventas del día
        $sales = Sale::with(['product', 'customer'])
            ->where('user_id', $cashClosure->user_id)
            ->whereDate('sold_at', $cashClosure->closure_date)
            ->orderBy('sold_at', 'desc')
            ->get();

        // Desglose por método de pago
        $byMethod = [
            'efectivo' => (clone $sales)->where('payment_method', 'efectivo')->sum('total_price'),
            'tarjeta' => (clone $sales)->where('payment_method', 'tarjeta')->sum('total_price'),
            'transferencia' => (clone $sales)->where('payment_method', 'transferencia')->sum('total_price'),
        ];

        // Stock vendido por producto
        $soldStock = $sales->groupBy('product_id')->map(function ($items) {
            return [
                'product' => optional($items->first()->product)->name,
                'quantity' => $items->sum('quantity'),
                'total' => $items->sum('total_price'),
            ];
        });

        return view('cash-closures.show', compact('cashClosure', 'sales', 'byMethod', 'soldStock'));
    }

    public function close(Request $request, CashClosure $cashClosure)
    {
        $request->validate([
            'notes' => 'nullable|string|max:500',
        ]);

        // Verificar permisos
        $user = Auth::user();
        if (!$user->isAdmin() && $cashClosure->user_id !== $user->id) {
            abort(403, 'No tienes permisos para cerrar este cierre de caja.');
        }

        if ($cashClosure->status === 'closed') {
            return redirect()->back()->with('error', 'Este cierre de caja ya está cerrado.');
        }

        $cashClosure->calculateTotals();
        $cashClosure->update([
            'closing_amount' => $cashClosure->total_sales,
            'status' => 'closed',
            'closed_at' => now(),
            'notes' => $request->notes,
        ]);

        $cashClosure->calculateTotals();

        return redirect()->route('cash-closures.show', $cashClosure)
            ->with('success', 'Cierre de caja completado correctamente.');
    }

    public function reopen(CashClosure $cashClosure)
    {
        // Solo administradores pueden reabrir cierres
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Solo los administradores pueden reabrir cierres de caja.');
        }

        if ($cashClosure->status === 'open') {
            return redirect()->back()->with('error', 'Este cierre de caja ya está abierto.');
        }

        $cashClosure->update([
            'status' => 'open',
            'closed_at' => null,
        ]);

        return redirect()->route('cash-closures.show', $cashClosure)
            ->with('success', 'Cierre de caja reabierto correctamente.');
    }

    public function pdf(CashClosure $cashClosure)
    {
        $sales = Sale::with(['product', 'customer'])
            ->where('user_id', $cashClosure->user_id)
            ->whereDate('sold_at', $cashClosure->closure_date)
            ->orderBy('sold_at', 'desc')
            ->get();

        $byMethod = [
            'efectivo' => (clone $sales)->where('payment_method', 'efectivo')->sum('total_price'),
            'tarjeta' => (clone $sales)->where('payment_method', 'tarjeta')->sum('total_price'),
            'transferencia' => (clone $sales)->where('payment_method', 'transferencia')->sum('total_price'),
        ];

        $soldStock = $sales->groupBy('product_id')->map(function ($items) {
            return [
                'product' => optional($items->first()->product)->name,
                'quantity' => $items->sum('quantity'),
                'total' => $items->sum('total_price'),
            ];
        });

        $pdf = Pdf::loadView('cash-closures.pdf', compact('cashClosure', 'sales', 'byMethod', 'soldStock'))
            ->setPaper('a4');
        $filename = 'cierre_caja_' . $cashClosure->closure_date->format('Ymd') . '.pdf';
        return $pdf->download($filename);
    }

    public function destroy(CashClosure $cashClosure)
    {
        // Solo administradores pueden eliminar cierres de caja
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Solo los administradores pueden eliminar cierres de caja.');
        }

        try {
            $closureDate = $cashClosure->closure_date->format('d/m/Y');
            $userName = $cashClosure->user->name;
            
            // Eliminar el cierre de caja
            // Nota: Las ventas NO se eliminan porque no tienen foreign key hacia cash_closures
            // Solo se elimina el registro del cierre, las ventas permanecen en el sistema
            $cashClosure->delete();

            return redirect()->route('cash-closures.index')
                ->with('success', "Cierre de caja del {$closureDate} (Usuario: {$userName}) eliminado exitosamente.");
                
        } catch (\Exception $e) {
            \Log::error('Error al eliminar cierre de caja: ' . $e->getMessage());
            return redirect()->route('cash-closures.index')
                ->with('error', 'Error al eliminar el cierre de caja: ' . $e->getMessage());
        }
    }
}