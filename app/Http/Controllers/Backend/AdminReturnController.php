<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\ReturnRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminReturnController extends Controller
{
    /**
     * Display a listing of personal return requests.
     */
    public function index(Request $request)
    {
        $query = ReturnRequest::with(['order', 'customer', 'reason', 'orderItem.variant.product'])
            ->latest();

        // Filters
        if ($request->filled('order_number')) {
            $query->whereHas('order', function ($q) use ($request) {
                $q->where('order_number', 'like', '%' . $request->order_number . '%');
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $returns = $query->paginate(20)->withQueryString();

        return view('backend.admin.returns.index', compact('returns'));
    }

    /**
     * Display the specified return request.
     */
    public function show($id)
    {
        $returnRequest = ReturnRequest::with(['order.shippingAddress', 'customer', 'reason', 'items.variant.product', 'history', 'shipment', 'orderItem.variant.product'])
            ->findOrFail($id);

        return view('backend.admin.returns.show', compact('returnRequest'));
    }

    /**
     * Approve the return request.
     */
    public function approve($id, \App\Services\ReturnService $returnService)
    {
        $returnRequest = ReturnRequest::findOrFail($id);

        if ($returnRequest->status !== 'pending' && $returnRequest->status !== 'shipped' && $returnRequest->status !== 'requested') {
             return redirect()->back()->with('error', 'Only pending requests can be approved.');
        }

        $returnService->approveReturn($id, 'admin');

        return redirect()->back()->with('success', 'Return request approved and logistics initiated.');
    }

    /**
     * Reject the return request.
     */
    public function reject(Request $request, $id, \App\Services\ReturnService $returnService)
    {
        $request->validate([
            'reason' => 'required|string|max:500'
        ]);

        $returnRequest = ReturnRequest::findOrFail($id);

        if ($returnRequest->status !== 'pending' && $returnRequest->status !== 'shipped' && $returnRequest->status !== 'requested') {
            return redirect()->back()->with('error', 'This request cannot be rejected at this stage.');
        }

        $returnService->rejectReturn($id, $request->reason, 'admin');

        return redirect()->back()->with('success', 'Return request rejected.');
    }

    /**
     * Mark return as received.
     */
    public function receive($id, \App\Services\ReturnService $returnService)
    {
        $returnRequest = ReturnRequest::findOrFail($id);

        if ($returnRequest->status !== 'approved') {
            return redirect()->back()->with('error', 'Only approved returns can be marked as received.');
        }

        $returnService->processReturnReceived($id, 'admin');

        return redirect()->back()->with('success', 'Return item marked as received. You can now perform Quality Check.');
    }

    /**
     * Process Quality Check.
     */
    public function processQC(Request $request, $id, \App\Services\ReturnService $returnService)
    {
        $request->validate([
            'status' => 'required|in:pass,fail',
            'remarks' => 'required|string|max:500'
        ]);

        $returnRequest = ReturnRequest::findOrFail($id);

        if ($returnRequest->status !== 'received') {
            return redirect()->back()->with('error', 'Quality Check can only be performed on received items.');
        }

        $isPassed = $request->status === 'pass';
        $returnService->processQC($id, $isPassed, $request->remarks, 'admin');

        $msg = $isPassed ? 'QC Passed. Final settlement initiated.' : 'QC Failed. Request rejected.';
        return redirect()->back()->with('success', $msg);
    }
}
