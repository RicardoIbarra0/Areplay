<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Invoice;
use App\Models\Sale;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;

class InvoicesController extends Controller
{
    public function index()
    {
        $invoices = Invoice::with(['customer', 'sale'])
            ->orderBy('invoice_date', 'desc')
            ->paginate(15);
        
        return view('invoices.index', compact('invoices'));
    }
    
    public function create($saleId)
    {
        // Buscar todas las ventas con el mismo sale_id
        $sales = Sale::with(['customer', 'product'])
            ->where('sale_id', $saleId)
            ->get();
        
        if ($sales->isEmpty()) {
            // Si no hay ventas con sale_id, buscar por ID individual
            $sale = Sale::with(['customer', 'product'])->findOrFail($saleId);
            $sales = collect([$sale]);
        }
        
        $customer = $sales->first()->customer;
        
        // Generar PDF para ticket 80mm
        $pdf = Pdf::loadView('invoice_ticket', compact('sales', 'customer'))
            ->setPaper([0, 0, 226.77, 841.89]); // ~80mm de ancho, altura variable
        
        // Generar nombre del archivo
        $invoiceNumber = 'INV-' . $saleId . '-' . date('YmdHis');
        $filename = 'factura_' . $invoiceNumber . '.pdf';
        
        // Retornar el PDF para descarga
        return $pdf->download($filename);
    }
    
    public function store(Request $request)
    {
        // Lógica para crear factura
        // Esto ya está implementado en CartController
    }
    
    public function show(Invoice $invoice)
    {
        return response($invoice->invoice_pdf, 200)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="factura.pdf"');
    }

    public function download(Invoice $invoice)
    {
        return response($invoice->invoice_pdf, 200)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'attachment; filename="factura_ticket_80mm.pdf"');
    }

    public function destroy(Invoice $invoice)
    {
        try {
            DB::beginTransaction();
            
            // Guardar información de la venta antes de eliminar la factura
            $sale = $invoice->sale;
            $saleIdForGroup = null;
            
            if ($sale) {
                $saleIdForGroup = $sale->sale_id;
            }
            
            // PRIMERO: Eliminar la factura (para liberar la foreign key)
            $invoice->delete();
            
            // SEGUNDO: Ahora podemos eliminar las ventas sin problemas
            if ($sale) {
                if ($saleIdForGroup) {
                    // Obtener todas las ventas del grupo usando sale_id
                    $allSales = Sale::where('sale_id', $saleIdForGroup)->get();
                    
                    // Revertir el stock de todos los productos de todas las ventas del grupo
                    foreach ($allSales as $saleItem) {
                        $product = $saleItem->product;
                        if ($product) {
                            $product->increment('stock', $saleItem->quantity);
                        }
                    }
                    
                    // Eliminar todas las ventas relacionadas del grupo
                    Sale::where('sale_id', $saleIdForGroup)->delete();
                } else {
                    // Si solo hay una venta sin sale_id, revertir y eliminar solo esa
                    $product = $sale->product;
                    if ($product) {
                        $product->increment('stock', $sale->quantity);
                    }
                    $sale->delete();
                }
            }
            
            DB::commit();
            
            return redirect()->route('invoices.index')
                ->with('success', 'Factura y venta eliminadas exitosamente. El stock de todos los productos ha sido revertido.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Error al eliminar factura: ' . $e->getMessage());
            return redirect()->route('invoices.index')
                ->with('error', 'Error al eliminar la factura: ' . $e->getMessage());
        }
    }
}