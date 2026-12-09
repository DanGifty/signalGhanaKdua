<?php

namespace App\Http\Controllers;

use App\Http\Requests\ImportVouchersRequest;
use App\Http\Requests\StoreVoucherRequest;
use App\Models\InternetPlan;
use App\Models\Voucher;
use App\Imports\VouchersImport;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Excel as ExcelReader;
use Throwable;

class AdminVoucherController extends Controller
{
    public function create()
    {
        return view('admin.vouchers-create', [
            'theme' => [
                'background' => 'linear-gradient(160deg, #0f172a 0%, #1d4ed8 45%, #0ea5e9 100%)',
                'surface' => '#0f172a',
                'card' => 'rgba(15, 23, 42, 0.72)',
                'text' => '#eff6ff',
                'muted' => '#bfdbfe',
                'accent' => '#fbbf24',
            ],
            'plans' => InternetPlan::query()->orderBy('sort_order', 'asc')->get(),
        ]);
    }

    public function store(StoreVoucherRequest $request)
    {
        try {
            Voucher::create([
                ...$request->validated(),
                'uploaded_by' => $request->user()->id,
            ]);
        } catch (Throwable $exception) {
            report($exception);

            return redirect()
                ->route('admin.vouchers.create')
                ->withInput()
                ->with('error', 'Unable to create voucher right now. Please check your details and try again.');
        }

        return redirect()
            ->route('admin.vouchers.create')
            ->with('success', 'Voucher created successfully.');
    }

    public function import(ImportVouchersRequest $request)
    {
        
        $validated = $request->validated();       
        $file = $request->file('file');
        $extension = strtolower($file->getClientOriginalExtension());
        $readerType = $extension === 'csv' ? ExcelReader::CSV : ExcelReader::XLSX;

        Excel::import(
            new VouchersImport($request->user()->id, (int) $validated['package_id']),
            $file->getRealPath(),
            null,
            $readerType
        );

        return redirect()
            ->route('admin.vouchers.create')
            ->with('success', 'Voucher file imported successfully.');
    }
}