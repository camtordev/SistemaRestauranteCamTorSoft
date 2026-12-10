<?php

namespace App\Http\Controllers;

use App\Services\ReporteService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ReporteVentasExport;
use App\Exports\ReporteInventarioExport;
use App\Exports\ReporteProductosExport;

class ReporteController extends Controller
{
    public function __construct(
        private ReporteService $reporteService
    ) {}

    public function index(): \Illuminate\View\View
    {
        return view('reportes.index');
    }

    public function ventas(Request $request): \Illuminate\View\View
    {
        $reporte = $this->reporteService->reporteVentas(
            $request->get('fecha_inicio'),
            $request->get('fecha_fin'),
            $request->get('user_id')
        );

        return view('reportes.ventas', compact('reporte'));
    }

    public function ventasPdf(Request $request)
    {
        $reporte = $this->reporteService->reporteVentas(
            $request->get('fecha_inicio'),
            $request->get('fecha_fin'),
            $request->get('user_id')
        );

        $pdf = Pdf::loadView('reportes.pdf.ventas', compact('reporte'));

        $nombre = 'reporte-ventas-' . ($reporte['fecha_inicio'] ?? 'inicio') . '-' . ($reporte['fecha_fin'] ?? 'fin') . '.pdf';

        return $pdf->download($nombre);
    }

    public function ventasExcel(Request $request)
    {
        $reporte = $this->reporteService->reporteVentas(
            $request->get('fecha_inicio'),
            $request->get('fecha_fin'),
            $request->get('user_id')
        );

        return Excel::download(new ReporteVentasExport($reporte), 'reporte-ventas.xlsx');
    }

    public function inventario(): \Illuminate\View\View
    {
        $reporte = $this->reporteService->reporteInventario();

        return view('reportes.inventario', compact('reporte'));
    }

    public function inventarioPdf()
    {
        $reporte = $this->reporteService->reporteInventario();
        $pdf = Pdf::loadView('reportes.pdf.inventario', compact('reporte'));

        return $pdf->download('reporte-inventario-' . date('Y-m-d') . '.pdf');
    }

    public function inventarioExcel()
    {
        $reporte = $this->reporteService->reporteInventario();

        return Excel::download(new ReporteInventarioExport($reporte), 'reporte-inventario.xlsx');
    }

    public function productos(Request $request): \Illuminate\View\View
    {
        $reporte = $this->reporteService->reporteProductos(
            $request->get('fecha_inicio'),
            $request->get('fecha_fin')
        );

        return view('reportes.productos', compact('reporte'));
    }

    public function productosPdf(Request $request)
    {
        $reporte = $this->reporteService->reporteProductos(
            $request->get('fecha_inicio'),
            $request->get('fecha_fin')
        );
        $pdf = Pdf::loadView('reportes.pdf.productos', compact('reporte'));

        return $pdf->download('reporte-productos-' . date('Y-m-d') . '.pdf');
    }

    public function productosExcel(Request $request)
    {
        $reporte = $this->reporteService->reporteProductos(
            $request->get('fecha_inicio'),
            $request->get('fecha_fin')
        );

        return Excel::download(new ReporteProductosExport($reporte), 'reporte-productos.xlsx');
    }

    public function meseros(Request $request): \Illuminate\View\View
    {
        $reporte = $this->reporteService->reporteMeseros(
            $request->get('fecha_inicio'),
            $request->get('fecha_fin')
        );

        return view('reportes.meseros', compact('reporte'));
    }

    public function resumen(): \Illuminate\View\View
    {
        $resumen = $this->reporteService->resumenDiario();

        return view('reportes.resumen', compact('resumen'));
    }
}