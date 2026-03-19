<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tickets = Ticket::with(['creator', 'assignee'])->latest()->paginate(10);

        return view('tickets.index', compact('tickets'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::orderBy('name')->get(['id', 'name']);

        return view('tickets.create', compact('users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => ['required', 'string', 'max255'],
            'description' => ['nullable', 'string'],
            'status'      => ['required', 'in:todo, doing, done'],
            'priority'    => ['required', 'in:low, medium, high'],
            'due_date'    => ['nullable', 'date', 'after_or_equal:today'],
            'assignee_id' => ['nullable', 'exists:users, id'],
        ]);

        $ticket = Ticket::create($validated);

        return redirect()
             ->route('tickets.show', $ticket)
             ->with('status', 'チケットを作成しました');
    }

    /**
     * Display the specified resource.
     */
    public function show(Ticket $ticket)
    {
        $ticket->load(['creator', 'assignee']);

        return view('tickets.show', compact('ticket'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Ticket $ticket)
    {
        $users = User::orderBy('name')->get(['id', 'name']);

        return view('tickets.edit', compact('ticket', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Ticket $ticket)
    {
        $validated = $request->validate([
            'title'       => ['required', 'string', 'max255'],
            'description' => ['nullable', 'string'],
            'status'      => ['required', 'in:todo, doing, done'],
            'priority'    => ['required', 'in:low, medium, high'],
            'due_date'    => ['nullable', 'date', 'after_or_equal:today'],
            'assignee_id' => ['nullable', 'exists:users, id'],
        ]);

        $ticket->update($validated);

        return redirect()
             ->route('tickets.show', $ticket)
             ->with('status', 'チケットを更新しました');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Ticket $ticket)
    {
        $ticket->delete();

        return redirect()
             ->route('tickets.index')
             ->with('status', 'チケットを削除しました');
    }
}
