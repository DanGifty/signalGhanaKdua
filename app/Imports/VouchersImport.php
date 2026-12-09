<?php

namespace App\Imports;

use App\Models\Voucher;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class VouchersImport implements ToModel, WithChunkReading, WithHeadingRow, WithValidation
{
    public function __construct(
        private readonly int $uploadedById,
        private readonly int $packageId,
    )
    {
    }

    public function model(array $row): ?Voucher
    {
        return new Voucher([
            'voucher_code' => $row['voucher_code'] ?? null,
            'package_id' => $this->packageId,
            'price' => $row['price'] ?? 0,
            'status' => $row['status'] ?? 'draft',        
            'batch_id' => $row['batch_id'] ?? null,
            'uploaded_by' => $this->uploadedById,
   
        ]);
    }

    public function rules(): array
    {
        return [
            '*.voucher_code' => ['required', 'max:255', 'unique:vouchers,voucher_code'],
            '*.price' => ['required', 'numeric', 'min:0'],
            '*.status' => ['required', 'string', 'max:50'],
            //'*.recipient_phone' => ['nullable', 'string', 'max:30'],
            //'*.expiry_date' => ['nullable', 'date'],
            //'*.purchased_date' => ['nullable', 'date'],
            //'*.customer_phone' => ['nullable', 'string', 'max:30'],
            //'*.reference_number' => ['nullable', 'string', 'max:100'],
            //'*.payment_method' => ['nullable', 'string', 'max:50'],
            //'*.payment_reference' => ['nullable', 'string', 'max:100'],
            //'*.resent_count' => ['nullable', 'integer', 'min:0'],
            '*.batch_id' => ['nullable', 'string', 'max:100'],
        ];
    }

    public function chunkSize(): int
    {
        return 500;
    }

    private function normalizeDate(mixed $value): ?string
    {
        if (! $value) {
            return null;
        }

        return Carbon::parse($value)->toDateString();
    }
}