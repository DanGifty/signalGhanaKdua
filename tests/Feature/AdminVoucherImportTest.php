<?php

namespace Tests\Feature;

use App\Models\InternetPlan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class AdminVoucherImportTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    protected User $adminUser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->adminUser = User::query()->where('email', 'admin@signalghana.com')->firstOrFail();
        $this->actingAs($this->adminUser);
    }

    public function test_admin_can_import_vouchers_from_csv(): void
    {
        $plan = InternetPlan::query()->firstOrFail();

        $csv = implode("\n", [
            'voucher_code,package_id,price,status,recipient_phone,expiry_date,purchased_date,customer_phone,reference_number,payment_method,payment_reference,resent_count,batch_id',
            sprintf('VC-CSV-001,%d,15.00,active,0240000000,2026-06-26,2026-05-26,0241111111,REF-CSV-1,mobile money,PAY-CSV-1,0,BATCH-CSV-1', $plan->id),
        ]);

        $file = UploadedFile::fake()->createWithContent('vouchers.csv', $csv);

        $this->post(route('admin.vouchers.import'), ['package_id' => $plan->id, 'file' => $file])
            ->assertRedirect(route('admin.vouchers.create'));

        $this->assertDatabaseHas('vouchers', [
            'voucher_code' => 'VC-CSV-001',
            'package_id' => $plan->id,
            'price' => '15.00',
            'uploaded_by' => $this->adminUser->id,
        ]);

        $this->assertDatabaseCount('vouchers', 1);
    }

    public function test_admin_can_import_vouchers_from_excel(): void
    {
        $plan = InternetPlan::query()->firstOrFail();

        $rows = [[
            'voucher_code' => 'VC-XLSX-001',
            'package_id' => $plan->id,
            'price' => '18.00',
            'status' => 'active',
            'recipient_phone' => '0242222222',
            'expiry_date' => '2026-06-26',
            'purchased_date' => '2026-05-26',
            'customer_phone' => '0243333333',
            'reference_number' => 'REF-XLSX-1',
            'payment_method' => 'card',
            'payment_reference' => 'PAY-XLSX-1',
            'resent_count' => 1,
            'batch_id' => 'BATCH-XLSX-1',
        ]];

        $spreadsheet = new Spreadsheet();
        $worksheet = $spreadsheet->getActiveSheet();
        $headers = ['voucher_code', 'package_id', 'price', 'status', 'recipient_phone', 'expiry_date', 'purchased_date', 'customer_phone', 'reference_number', 'payment_method', 'payment_reference', 'resent_count', 'batch_id'];

        foreach ($headers as $index => $header) {
            $worksheet->setCellValueByColumnAndRow($index + 1, 1, $header);
        }

        foreach ($rows as $rowIndex => $row) {
            foreach ($headers as $columnIndex => $header) {
                $worksheet->setCellValueByColumnAndRow($columnIndex + 1, $rowIndex + 2, $row[$header]);
            }
        }

        $path = storage_path('app/testing-vouchers.xlsx');
        (new Xlsx($spreadsheet))->save($path);

        $file = new UploadedFile($path, 'vouchers.xlsx', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', null, true);

        $this->post(route('admin.vouchers.import'), ['package_id' => $plan->id, 'file' => $file])
            ->assertRedirect(route('admin.vouchers.create'));

        $this->assertDatabaseHas('vouchers', [
            'voucher_code' => 'VC-XLSX-001',
            'package_id' => $plan->id,
            'price' => '18.00',
            'uploaded_by' => $this->adminUser->id,
        ]);
    }
}