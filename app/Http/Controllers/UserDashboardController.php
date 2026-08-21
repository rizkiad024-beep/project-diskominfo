<?php

namespace App\Http\Controllers;

use App\Models\PortalNotification;
use App\Models\Ticket;
use App\Models\TicketMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $tickets = $this->tickets($request);

        return view('dashboard.index', [
            'tickets' => $tickets,
            'notifications' => $request->user()->portalNotifications()->latest()->take(6)->get(),
            'selectedTicket' => $tickets->first(),
        ]);
    }

    public function live(Request $request): JsonResponse
    {
        $tickets = $this->tickets($request);
        $notifications = $request->user()->portalNotifications()->latest()->take(6)->get();

        return response()->json([
            'updated_at' => now()->format('H:i'),
            'tickets' => $tickets->map(fn (Ticket $ticket) => [
                'number' => $ticket->ticket_number,
                'subject' => $ticket->subject,
                'status' => $ticket->status,
                'priority' => $ticket->priority,
                'updated' => $ticket->updated_at->diffForHumans(),
            ]),
            'notifications' => $notifications->map(fn (PortalNotification $item) => [
                'title' => $item->title,
                'message' => $item->message,
                'time' => $item->created_at->diffForHumans(),
                'type' => $item->type,
            ]),
        ]);
    }

    public function storeMessage(Request $request, Ticket $ticket): RedirectResponse
    {
        abort_unless($ticket->user_id === $request->user()->id, 403);
        $data = $request->validate(['body' => ['required', 'string', 'max:2000']]);

        TicketMessage::query()->create([
            'ticket_id' => $ticket->id,
            'user_id' => $request->user()->id,
            'body' => $data['body'],
        ]);

        $ticket->touch();
        PortalNotification::query()->create([
            'user_id' => $request->user()->id,
            'ticket_id' => $ticket->id,
            'title' => 'Pesan terkirim ke support',
            'message' => "Pesan baru ditambahkan pada {$ticket->ticket_number}.",
            'type' => 'info',
        ]);

        return back()->with('message-sent', 'Pesan Anda sudah dikirim ke tim support.');
    }

    private function tickets(Request $request)
    {
        return $request->user()->tickets()
            ->with(['category', 'messages' => fn ($query) => $query->latest()->take(5)->with('user')])
            ->latest('updated_at')->get();
    }
}
