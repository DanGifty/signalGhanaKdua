<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateVoucherOrderRequest;
use App\Models\VoucherOrder;

class AdminVoucherOrderController extends Controller
{
    public function edit(VoucherOrder $voucherOrder)
    {
        return view('admin.voucher-orders-edit', [
            'theme' => [
                'background' => 'linear-gradient(160deg, #3b0764 0%, #be123c 50%, #fb7185 100%)',
                'surface' => '#4c1d95',
                'card' => 'rgba(76, 29, 149, 0.72)',
                'text' => '#fff1f2',
                'muted' => '#ffe4e6',
                'accent' => '#fcd34d',
            ],
            'voucherOrder' => $voucherOrder->load('internetPlan'),
        ]);
    }

    public function update(UpdateVoucherOrderRequest $request, VoucherOrder $voucherOrder)
    {
        $voucherOrder->update($request->validated());

        return redirect()
            ->route('admin.voucher-orders')
            ->with('success', 'Voucher order updated successfully.');
    }
}