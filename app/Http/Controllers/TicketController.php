<?php

namespace App\Http\Controllers;

use App\Models\Flight;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('viewAny', Ticket::class);

        $user = $request->user();

        $tickets = Ticket::with(['flight', 'tariff', 'user'])
            ->when(!$user->can('tickets.view-all'), fn ($q) => $q->where('user_id', $user->id))
            ->latest()
            ->paginate(10);

        return view('ticket.index', compact('tickets'));
    }

    public function create(Flight $flight)
    {
        Gate::authorize('create', [Ticket::class, $flight]);

        $flight->load('tariffs');
        $taken = $flight->tickets()->pluck('seat_number')->all();

        return view('ticket.create', compact('flight', 'taken'));
    }

    public function store(Request $request, Flight $flight)
    {
        Gate::authorize('create', [Ticket::class, $flight]);

        $request->merge(['seat_number' => strtoupper(trim((string) $request->input('seat_number')))]);

        $data = $request->validate([
            'tariff_id'   => ['required', Rule::exists('flight_tariff', 'tariff_id')->where('flight_id', $flight->id)],
            'seat_number' => ['required', 'regex:/^([1-9]|[1-3][0-9]|40)[A-F]$/',
                Rule::unique('tickets')->where('flight_id', $flight->id)],
        ], [
            'seat_number.regex'  => 'Місце вказується як ряд 1–40 і літера A–F, напр. 12A.',
            'seat_number.unique' => 'Це місце вже зайняте.',
        ]);

        $tariff = $flight->tariffs()->whereKey($data['tariff_id'])->firstOrFail();

        $ticket = $request->user()->tickets()->create([
            'flight_id'   => $flight->id,
            'tariff_id'   => $tariff->id,
            'seat_number' => $data['seat_number'],
            'price'       => $tariff->pivot->price,
        ]);

        return redirect()->route('tickets.show', $ticket)->with('success', 'Квиток куплено.');
    }

    public function show(Ticket $ticket)
    {
        Gate::authorize('view', $ticket);

        $ticket->load(['flight', 'tariff', 'user']);

        return view('ticket.show', compact('ticket'));
    }
}
