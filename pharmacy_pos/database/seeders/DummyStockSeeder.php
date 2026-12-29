<?php

namespace Database\Seeders;

use App\Models\Batch;
use App\Models\Branch;
use App\Models\Category;
use App\Models\Manufacturer;
use App\Models\Medicine;
use App\Models\Supplier;
use Illuminate\Database\Seeder;

class DummyStockSeeder extends Seeder
{
    public function run(): void
    {
        $branch = Branch::firstOrCreate(['code' => 'MAIN'], ['name' => 'Main Pharmacy', 'is_active' => true]);
        $supplier = Supplier::firstOrCreate(
            ['code' => 'DEMO-SUP'],
            ['name' => 'Demo Medical Supplies', 'phone' => '+8801700000000', 'is_active' => true]
        );

        $manufacturers = [
            'DEMO-PH' => 'Demo Pharmaceuticals',
            'DEMO-LAB' => 'Demo Laboratories',
            'DEMO-CARE' => 'Demo Healthcare',
        ];
        foreach ($manufacturers as $code => $name) {
            Manufacturer::firstOrCreate(['code' => $code], ['name' => $name, 'is_active' => true]);
        }

        $products = [
            ['brand' => 'Paracetamol', 'generic' => 'Paracetamol', 'form' => 'tablet', 'strength' => '500 mg', 'category' => 'ANALGESIC', 'category_name' => 'Analgesics', 'maker' => 'DEMO-PH', 'rack' => 'A-01', 'reorder' => 20, 'barcode' => 'PHARMACY-DEMO-001', 'rx' => false, 'purchase' => 1.25, 'mrp' => 2.00, 'stock' => 500, 'expiry' => 18],
            ['brand' => 'Ibuprofen', 'generic' => 'Ibuprofen', 'form' => 'tablet', 'strength' => '400 mg', 'category' => 'ANALGESIC', 'category_name' => 'Analgesics', 'maker' => 'DEMO-LAB', 'rack' => 'A-02', 'reorder' => 15, 'barcode' => 'PHARMACY-DEMO-002', 'rx' => false, 'purchase' => 3.50, 'mrp' => 5.00, 'stock' => 6, 'expiry' => 45],
            ['brand' => 'Cetirizine', 'generic' => 'Cetirizine', 'form' => 'tablet', 'strength' => '10 mg', 'category' => 'ANTIHISTAMINE', 'category_name' => 'Antihistamines', 'maker' => 'DEMO-PH', 'rack' => 'B-01', 'reorder' => 20, 'barcode' => 'PHARMACY-DEMO-003', 'rx' => false, 'purchase' => 1.80, 'mrp' => 3.00, 'stock' => 160, 'expiry' => 24],
            ['brand' => 'Omeprazole', 'generic' => 'Omeprazole', 'form' => 'capsule', 'strength' => '20 mg', 'category' => 'GASTRO', 'category_name' => 'Gastrointestinal', 'maker' => 'DEMO-LAB', 'rack' => 'B-02', 'reorder' => 20, 'barcode' => 'PHARMACY-DEMO-004', 'rx' => false, 'purchase' => 2.20, 'mrp' => 4.00, 'stock' => 140, 'expiry' => 20],
            ['brand' => 'Oral Rehydration Salts', 'generic' => 'Glucose + electrolytes', 'form' => 'other', 'strength' => '20.5 g sachet', 'category' => 'GASTRO', 'category_name' => 'Gastrointestinal', 'maker' => 'DEMO-CARE', 'rack' => 'C-01', 'reorder' => 25, 'barcode' => 'PHARMACY-DEMO-005', 'rx' => false, 'purchase' => 5.00, 'mrp' => 8.00, 'stock' => 230, 'expiry' => 30],
            ['brand' => 'Amoxicillin', 'generic' => 'Amoxicillin', 'form' => 'capsule', 'strength' => '500 mg', 'category' => 'ANTIBIOTIC', 'category_name' => 'Antibiotics', 'maker' => 'DEMO-PH', 'rack' => 'C-02', 'reorder' => 15, 'barcode' => 'PHARMACY-DEMO-006', 'rx' => true, 'purchase' => 4.50, 'mrp' => 7.00, 'stock' => 80, 'expiry' => 16],
            ['brand' => 'Metformin', 'generic' => 'Metformin hydrochloride', 'form' => 'tablet', 'strength' => '500 mg', 'category' => 'CARDIO', 'category_name' => 'Cardiovascular & metabolic', 'maker' => 'DEMO-LAB', 'rack' => 'D-01', 'reorder' => 30, 'barcode' => 'PHARMACY-DEMO-007', 'rx' => true, 'purchase' => 1.50, 'mrp' => 2.50, 'stock' => 180, 'expiry' => 22],
            ['brand' => 'Vitamin C', 'generic' => 'Ascorbic acid', 'form' => 'tablet', 'strength' => '500 mg', 'category' => 'VITAMIN', 'category_name' => 'Vitamins & Supplements', 'maker' => 'DEMO-CARE', 'rack' => 'D-02', 'reorder' => 20, 'barcode' => 'PHARMACY-DEMO-008', 'rx' => false, 'purchase' => 2.00, 'mrp' => 3.50, 'stock' => 125, 'expiry' => 27],
            ['brand' => 'Saline Nasal Drops', 'generic' => 'Sodium chloride', 'form' => 'drops', 'strength' => '0.65%', 'category' => 'ANTIHISTAMINE', 'category_name' => 'Antihistamines', 'maker' => 'DEMO-CARE', 'rack' => 'E-01', 'reorder' => 10, 'barcode' => 'PHARMACY-DEMO-009', 'rx' => false, 'purchase' => 18.00, 'mrp' => 28.00, 'stock' => 48, 'expiry' => 75],
            ['brand' => 'Cough Relief Syrup', 'generic' => 'Dextromethorphan', 'form' => 'syrup', 'strength' => '100 ml', 'category' => 'ANTIHISTAMINE', 'category_name' => 'Antihistamines', 'maker' => 'DEMO-PH', 'rack' => 'E-02', 'reorder' => 12, 'barcode' => 'PHARMACY-DEMO-010', 'rx' => false, 'purchase' => 42.00, 'mrp' => 65.00, 'stock' => 35, 'expiry' => 21],
        ];

        foreach ($products as $index => $product) {
            $category = Category::firstOrCreate(
                ['code' => $product['category']],
                ['name' => $product['category_name'], 'is_active' => true]
            );
            $manufacturer = Manufacturer::where('code', $product['maker'])->firstOrFail();
            $medicine = Medicine::firstOrCreate(
                ['barcode' => $product['barcode']],
                [
                    'category_id' => $category->id,
                    'manufacturer_id' => $manufacturer->id,
                    'brand_name' => $product['brand'],
                    'generic_name' => $product['generic'],
                    'dosage_form' => $product['form'],
                    'strength' => $product['strength'],
                    'rack_no' => $product['rack'],
                    'reorder_level' => $product['reorder'],
                    'is_prescription_required' => $product['rx'],
                    'is_active' => true,
                ]
            );

            $baseBatch = $index === 0 ? 'DEMO-2026-01' : 'DEMO-'.str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT).'-A';
            $this->createBatch($medicine, $branch, $supplier, $product, $baseBatch, (int) $product['expiry']);

            if ($index !== 0) {
                $secondBatch = 'DEMO-'.str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT).'-B';
                $this->createBatch(
                    $medicine,
                    $branch,
                    $supplier,
                    $product,
                    $secondBatch,
                    (int) $product['expiry'] + 12,
                    max(10, (int) ceil($product['stock'] / 2))
                );
            }
        }
    }

    private function createBatch(
        Medicine $medicine,
        Branch $branch,
        Supplier $supplier,
        array $product,
        string $batchNumber,
        int $expiryMonths,
        ?int $quantity = null
    ): void {
        Batch::firstOrCreate(
            [
                'branch_id' => $branch->id,
                'medicine_id' => $medicine->id,
                'batch_no' => $batchNumber,
            ],
            [
                'supplier_id' => $supplier->id,
                'purchase_rate' => $product['purchase'],
                'mrp' => $product['mrp'],
                'expiry_date' => today()->addMonths($expiryMonths),
                'stock_qty' => $quantity ?? $product['stock'],
                'alert_days' => 90,
            ]
        );
    }
}
