<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Ticket;
use App\Models\PortalNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SupportPortalController extends Controller
{
    public function home(): View
    {
        return view('welcome', [
            'categories' => Category::query()->where('is_active', true)->get(),
        ]);
    }

    public function create(): View
    {
        return view('tickets.create', [
            'categories' => Category::query()->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'category_id' => ['required', Rule::exists('categories', 'id')->where('is_active', true)],
            'subject' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'priority' => ['required', 'in:low,medium,high'],
        ]);

        if ($request->user()->is_admin) {
            abort(403, 'Akun staf tidak dapat digunakan untuk membuat tiket.');
        }

        $ticket = Ticket::query()->create([
            'user_id' => $request->user()->id,
            'category_id' => $data['category_id'],
            'subject' => $data['subject'],
            'description' => $data['description'],
            'priority' => $data['priority'],
            'status' => 'open',
        ]);

        PortalNotification::query()->create([
            'user_id' => $request->user()->id,
            'ticket_id' => $ticket->id,
            'title' => 'Tiket berhasil dibuat',
            'message' => "Tiket {$ticket->ticket_number} telah masuk ke antrean tim support.",
            'type' => 'success',
        ]);

        return redirect()->route('tickets.create')->with('ticket-number', $ticket->ticket_number);
    }

    public function check(): View
    {
        return view('tickets.check');
    }

    public function showStatus(Request $request): View
    {
        $data = $request->validate([
            'ticket_number' => ['required', 'string', 'max:20'],
            'email' => ['required', 'email'],
        ]);

        $ticket = Ticket::query()
            ->with('category')
            ->where('ticket_number', strtoupper($data['ticket_number']))
            ->whereHas('user', fn ($query) => $query->where('email', $data['email']))
            ->first();

        if (! $ticket) {
            return view('tickets.check')->withErrors([
                'ticket_number' => 'Nomor tiket atau alamat email tidak ditemukan.',
            ]);
        }

        return view('tickets.check', compact('ticket'));
    }
}
