<?php

namespace App\Http\Controllers\POS;

use App\Http\Controllers\Controller;
use App\Http\Requests\ShiftRegisterRequest;
use App\Models\Shift;
use App\Services\ShiftService;
use Illuminate\Http\Request;

class ShiftController extends Controller
{
    public function index(Request $request)
    {
        $shift = Shift::query()->with('transactions')
            ->where('user_id', $request->user()->id)->whereNull('closed_at')->latest('opened_at')->first();
        $history = Shift::query()->where('user_id', $request->user()->id)->whereNotNull('closed_at')
            ->latest('closed_at')->limit(10)->get();

        return view('pos.shift_summary', compact('shift', 'history'));
    }

    public function open(ShiftRegisterRequest $request, ShiftService $shifts)
    {
        $shift = $shifts->open($request->user(), (float) $request->validated('opening_cash'));

        return redirect()->route('pos.shifts.index')->with('status', 'Shift opened.');
    }

    public function cashMovement(ShiftRegisterRequest $request, ShiftService $shifts)
    {
        $data = $request->validated();
        $shift = Shift::query()->where('user_id', $request->user()->id)->whereNull('closed_at')->firstOrFail();
        $shifts->recordCashMovement($shift, $request->user(), $data['type'], (float) $data['amount'], $data['reason']);

        return back()->with('status', 'Cash movement recorded.');
    }

    public function close(ShiftRegisterRequest $request, ShiftService $shifts)
    {
        $shift = Shift::query()->where('user_id', $request->user()->id)->whereNull('closed_at')->firstOrFail();
        $closed = $shifts->close($shift, $request->user(), (float) $request->validated('closing_cash'));

        return redirect()->route('pos.shifts.index')->with('status', 'Shift closed. Discrepancy: '.number_format((float) $closed->discrepancy, 2));
    }
}
