<?php

use App\Http\Controllers\ProfileController;
use App\Models\Vendor;
use Illuminate\Support\Facades\Route;
use App\Livewire\{
    SettingsForm,
    SizeManager,
    BuyerManager,
    VendorManager,
    CreatePurchaseOrder,
    PurchaseOrderList,
    ShowPurchaseOrder
};
use App\Models\PurchaseOrder;
use Barryvdh\DomPDF\Facade\Pdf;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard', [
        'total_pos' => PurchaseOrder::count(),
        'pos_this_month' => PurchaseOrder::whereMonth('created_at', now()->month)->count(),
        'total_value' => PurchaseOrder::sum('total_amount'),
        'pending_shipments' => PurchaseOrder::where('shipment_date', '>=', now())
            ->where('shipment_date', '<=', now()->addDays(30))->count(),
        'total_vendors' => Vendor::count(),
        'recent_pos' => PurchaseOrder::with('buyer')->latest()->take(8)->get(),
        'upcoming_shipments' => PurchaseOrder::where('shipment_date', '>=', now())
            ->where('shipment_date', '<=', now()->addDays(15))
            ->orderBy('shipment_date')
            ->get(),
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


    // Settings
    Route::get('/settings', SettingsForm::class)->name('settings');

    // Size Management
    Route::get('/sizes', SizeManager::class)->name('sizes.manage');

    // Buyer & Vendor
    Route::get('/buyers', BuyerManager::class)->name('buyers');
    Route::get('/vendors', VendorManager::class)->name('vendors');

    // PO Routes
    Route::get('/po/create', CreatePurchaseOrder::class)->name('po.create');
    Route::get('/po', PurchaseOrderList::class)->name('po.list');
    Route::get('/po/{id}', ShowPurchaseOrder::class)->name('po.show');

    // PDF Routes
    Route::get('/po/{id}/pdf', function ($id) {
        $po = PurchaseOrder::with(['breakdowns', 'buyer', 'vendor'])->findOrFail($id);
        $setting = \App\Models\Setting::first();
        $sizes = \App\Models\SizeRatio::where('is_active', true)->orderBy('display_order')->get();
        $pdf = Pdf::loadView('pdf.po', compact('po', 'setting', 'sizes'));
        return $pdf->stream('PO-' . $po->po_number . '.pdf');
    })->name('po.pdf');

    Route::get('/invoice/{invoice_id}/pdf', function ($invoice_id) {
        $invoice = \App\Models\Invoice::with('purchaseOrder.breakdowns')->findOrFail($invoice_id);
        $po = $invoice->purchaseOrder;
        $setting = \App\Models\Setting::first();
        $pdf = Pdf::loadView('pdf.invoice', compact('invoice', 'po', 'setting'));
        return $pdf->stream('Invoice-' . $invoice->invoice_number . '.pdf');
    })->name('invoice.pdf');
});

require __DIR__.'/auth.php';
