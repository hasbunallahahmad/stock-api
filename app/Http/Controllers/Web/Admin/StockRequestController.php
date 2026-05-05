<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\StockRequest;
use App\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StockRequestController extends Controller
{
    public function __construct(private StockService $stockService) {}

    public function index(Request $request)
    {
        $requests = StockRequest::with(['item:id,name,unit', 'user:id,name,division_id', 'user.division:id,name'])
            ->when($request->status, fn($q, $s) => $q->where('status', $s))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.requests.index', compact('requests'));
    }

    public function approve(Request $request, StockRequest $stockRequest)
    {
        abort_if($stockRequest->status !== 'pending', 422);
        $this->stockService->approveRequest($stockRequest, Auth::id());
        return redirect()->back()->with('success', "Permintaan #{$stockRequest->request_number} disetujui.");
    }

    public function reject(Request $request, StockRequest $stockRequest)
    {
        abort_if($stockRequest->status !== 'pending', 422);
        $stockRequest->update(['status' => 'rejected', 'notes' => $request->notes]);
        return redirect()->back()->with('success', "Permintaan #{$stockRequest->request_number} ditolak.");
    }
}
