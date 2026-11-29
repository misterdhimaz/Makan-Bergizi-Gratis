<?php

namespace App\Http\Controllers\Distribusi;

use App\Enums\MenuStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Distribusi\UpdateDeliveryStatusRequest;
use App\Models\DailyMenu;
use App\Models\DeliveryDocument;
use App\Models\DeliveryRoute;
use App\Policies\TimDistribusiPolicy;
use App\Services\TimDistribusiService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PengirimanController extends Controller
{
    public function index(): View
    {
        $todayStr = now('Asia/Jakarta')->toDateString();
        $routes = DeliveryRoute::query()
            ->with(['location', 'documents', 'statusLogs.user'])
            ->whereDate('operational_date', $todayStr)
            ->orderBy('waybill_number')
            ->get();

        return view('distribusi.pengiriman', [
            'routes' => $routes,
        ]);
    }

    public function update(
        UpdateDeliveryStatusRequest $request,
        DeliveryRoute $route,
        TimDistribusiService $service,
    ): RedirectResponse {
        $eventTime = $request->filled('event_time')
            ? Carbon::parse((string) $request->input('event_time'), 'Asia/Jakarta')
            : now('Asia/Jakarta');

        $service->updateDelivery(
            route: $route,
            actor: $request->user(),
            targetStatus: $request->string('status')->toString(),
            portions: (int) $request->input('portions'),
            recipientName: $request->input('nama_penerima_serah'),
            eventTime: $eventTime,
            fieldNotes: $request->input('catatan_lapangan'),
            documents: [
                DeliveryDocument::TYPE_SURAT_JALAN => $request->file('surat_jalan_document'),
                DeliveryDocument::TYPE_BAST => $request->file('bast_document'),
                DeliveryDocument::TYPE_BERITA_ACARA_KEJADIAN => $request->file('incident_document'),
            ],
        );

        return redirect()
            ->route('distribusi.pengiriman.index')
            ->with('success', 'Status pengiriman & serah terima berhasil diperbarui.');
    }

    public function printWaybill(DeliveryRoute $route, TimDistribusiPolicy $policy): Response
    {
        if (! $policy->printWaybill(auth()->user())) {
            abort(403, 'Anda tidak memiliki izin mencetak Surat Jalan.');
        }

        $route->loadMissing('location');
        $menu = DailyMenu::query()
            ->whereDate('operational_date', $route->operational_date)
            ->where('status', MenuStatus::DISETUJUI->value)
            ->first();

        $pdf = Pdf::loadView('pdf.surat-jalan-bast', [
            'route' => $route,
            'menu' => $menu,
        ])->setPaper('a4', 'portrait');

        return $pdf->download('surat-jalan-'.$route->waybill_number.'.pdf');
    }

    public function downloadDocument(DeliveryDocument $document, TimDistribusiPolicy $policy): StreamedResponse
    {
        $document->loadMissing('deliveryRoute');

        if (! $policy->downloadDocument(auth()->user(), $document)) {
            abort(403, 'Anda tidak memiliki izin mengunduh berkas ini.');
        }

        if (! Storage::disk('local')->exists($document->path)) {
            abort(404, 'Berkas bukti tidak ditemukan.');
        }

        return Storage::disk('local')->download($document->path, $document->original_name ?? basename($document->path));
    }
}
