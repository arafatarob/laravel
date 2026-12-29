<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMedicineRequest;
use App\Models\Category;
use App\Models\Manufacturer;
use App\Repositories\MedicineRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class MedicineController extends Controller
{
    public function __construct(private readonly MedicineRepository $medicines) {}

    public function index(Request $request)
    {
        $isSuperAdmin = $request->user()->hasRole('Super Admin');
        $medicines = $this->medicines->search((string) $request->query('q'), 25, $request->user()->branch_id, $isSuperAdmin);
        $categories = Category::query()->where('is_active', true)->orderBy('name')->get();
        $manufacturers = Manufacturer::query()->where('is_active', true)->orderBy('name')->get();

        return view('admin.medicines.index', compact('medicines', 'categories', 'manufacturers'));
    }

    public function store(StoreMedicineRequest $request): RedirectResponse
    {
        $this->medicines->create($request->validated());

        return back()->with('status', 'Medicine created successfully.');
    }
}
