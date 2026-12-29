<?php

namespace App\Http\Controllers\POS;

use App\Http\Controllers\Controller;
use App\Models\Shift;
use App\Repositories\MedicineRepository;

class TerminalController extends Controller
{
    public function __invoke(MedicineRepository $medicines)
    {
        $shift = Shift::query()->where('user_id', auth()->id())->whereNull('closed_at')->latest('opened_at')->first();

        return view('pos.terminal', [
            'shift' => $shift,
            'medicines' => $medicines->search('', 8, auth()->user()->branch_id),
        ]);
    }
}
