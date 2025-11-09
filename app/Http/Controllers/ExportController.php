<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Product;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class ExportController extends Controller
{
    public function exportSales(Request $request)
    {
        $startDate = $request->input('start_date') 
            ? Carbon::parse($request->input('start_date'))->startOfDay()
            : Carbon::today()->startOfMonth();
        $endDate = $request->input('end_date')
            ? Carbon::parse($request->input('end_date'))->endOfDay()
            : Carbon::today()->endOfDay();

        $sales = Sale::with(['product', 'customer', 'user'])
            ->whereBetween('sold_at', [$startDate, $endDate])
            ->orderBy('sold_at', 'desc')
            ->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Ventas');

        // Encabezados
        $headers = ['Fecha', 'Producto', 'Cliente', 'Cantidad', 'Precio Unit.', 'Total', 'Ganancia', 'Método Pago', 'Vendedor'];
        $sheet->fromArray([$headers], null, 'A1');

        // Estilo de encabezados
        $sheet->getStyle('A1:I1')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '0d6efd']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);

        // Datos
        $row = 2;
        foreach ($sales as $sale) {
            $sheet->setCellValue('A' . $row, $sale->sold_at->format('d/m/Y H:i'));
            $sheet->setCellValue('B' . $row, $sale->product->name ?? 'N/A');
            $sheet->setCellValue('C' . $row, $sale->customer->name ?? 'Sin cliente');
            $sheet->setCellValue('D' . $row, $sale->quantity);
            $sheet->setCellValue('E' . $row, $sale->sale_price);
            $sheet->setCellValue('F' . $row, $sale->total_price);
            $sheet->setCellValue('G' . $row, $sale->profit);
            $sheet->setCellValue('H' . $row, ucfirst($sale->payment_method));
            $sheet->setCellValue('I' . $row, $sale->user->name ?? 'N/A');
            $row++;
        }

        // Totales
        $totalRow = $row + 1;
        $sheet->setCellValue('E' . $totalRow, 'TOTALES:');
        $sheet->setCellValue('F' . $totalRow, '=SUM(F2:F' . ($row - 1) . ')');
        $sheet->setCellValue('G' . $totalRow, '=SUM(G2:G' . ($row - 1) . ')');
        $sheet->getStyle('E' . $totalRow . ':I' . $totalRow)->applyFromArray([
            'font' => ['bold' => true],
        ]);

        // Ajustar ancho de columnas
        foreach (range('A', 'I') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $filename = 'ventas_' . $startDate->format('Y-m-d') . '_' . $endDate->format('Y-m-d') . '.xlsx';
        
        $writer = new Xlsx($spreadsheet);
        $path = storage_path('app/exports/' . $filename);
        
        if (!file_exists(storage_path('app/exports'))) {
            mkdir(storage_path('app/exports'), 0755, true);
        }

        $writer->save($path);

        return response()->download($path)->deleteFileAfterSend(true);
    }

    public function exportProducts()
    {
        $products = Product::with('category')->orderBy('name')->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Productos');

        $headers = ['Nombre', 'Categoría', 'Código Barras', 'Stock', 'Stock Mínimo', 'Precio Compra', 'Precio Venta', 'Margen %', 'Descripción'];
        $sheet->fromArray([$headers], null, 'A1');

        $sheet->getStyle('A1:I1')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '0d6efd']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);

        $row = 2;
        foreach ($products as $product) {
            $sheet->setCellValue('A' . $row, $product->name);
            $sheet->setCellValue('B' . $row, $product->category->name ?? 'Sin categoría');
            $sheet->setCellValue('C' . $row, $product->barcode ?? '');
            $sheet->setCellValue('D' . $row, $product->stock);
            $sheet->setCellValue('E' . $row, $product->minimum_stock ?? 0);
            $sheet->setCellValue('F' . $row, $product->purchase_price);
            $sheet->setCellValue('G' . $row, $product->sale_price);
            $sheet->setCellValue('H' . $row, round($product->profit_margin, 2) . '%');
            $sheet->setCellValue('I' . $row, $product->description ?? '');
            $row++;
        }

        foreach (range('A', 'I') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $filename = 'productos_' . date('Y-m-d') . '.xlsx';
        $writer = new Xlsx($spreadsheet);
        $path = storage_path('app/exports/' . $filename);
        
        if (!file_exists(storage_path('app/exports'))) {
            mkdir(storage_path('app/exports'), 0755, true);
        }

        $writer->save($path);

        return response()->download($path)->deleteFileAfterSend(true);
    }
}

