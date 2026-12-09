<?php

namespace Tests\Feature;

use App\Models\ImportBatch;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class SalesDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_import_valid_csv_and_see_calculated_kpi(): void
    {
        $user = User::factory()->create();

        $csvContent = implode("\n", [
            'product_name,category,sku,region,quantity,revenue,cost,sale_date',
            'Laptop Test,Elektronika,SKU-1,Pomorskie,2,1000.00,600.00,2026-12-01',
        ]);

        $file = UploadedFile::fake()->createWithContent('test_sales.csv', $csvContent);

        $response = $this->actingAs($user)->post(route('dashboard.import'), [
            'csv_file' => $file,
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertDatabaseHas('import_batches', [
            'user_id' => $user->id,
            'filename' => 'test_sales.csv',
            'rows_count' => 1,
        ]);
        $this->assertDatabaseHas('sales', [
            'user_id' => $user->id,
            'region' => 'Pomorskie',
            'revenue' => 1000.00,
        ]);
    }

     public function test_invalid_file_type_is_rejected_during_import(): void
 {
     $user = User::factory()->create();
     $fakePdf = UploadedFile::fake()->create('dokument.pdf', 100, 'application/pdf');

     $response = $this->actingAs($user)->post(route('dashboard.import'), [
         'csv_file' => $fakePdf,
     ]);

     $response->assertSessionHasErrors('csv_file');
 }


     public function test_user_cannot_delete_another_users_import_batch(): void
 {
     $owner = User::factory()->create();
     $intruder = User::factory()->create();

     $batch = ImportBatch::create([
         'user_id' => $owner->id,
         'filename' => 'poufne_dane.csv',
         'rows_count' => 5,
     ]);

     $response = $this->actingAs($intruder)->delete(route('dashboard.batches.destroy', $batch));

     $response->assertStatus(403);
     $this->assertDatabaseHas('import_batches', ['id' => $batch->id]);
 }
     public function test_csv_with_invalid_column_count_is_rejected(): void
    {
        $user = User::factory()->create();

        $badCsv = UploadedFile::fake()->createWithContent(
            'bad_columns.csv',
            "product_name,category,sku\nLaptop Dell,Elektronika,SKU-1"
        );

        $response = $this->actingAs($user)->post(route('dashboard.import'), [
            'csv_file' => $badCsv,
        ]);

        $response->assertSessionHasErrors('csv_file');
        $this->assertDatabaseCount('import_batches', 0);
    }


}
