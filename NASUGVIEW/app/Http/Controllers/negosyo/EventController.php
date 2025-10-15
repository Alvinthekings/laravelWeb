<?php

namespace App\Http\Controllers\Negosyo;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Carbon\Carbon;

class EventController extends Controller
{
    private function currentSignupId(): ?int
    {
        return session('signup_id') ?? (auth()->user()->signup_id ?? null);
    }

    public function index(Request $request)
    {
        $signupId = $this->currentSignupId();
        if (!$signupId) {
            $events = Event::whereRaw('1=0')->paginate(10);
            return view('negosyo.events', compact('events'))
                ->with('error', 'Please attach/select a Negosyo Center first (missing signup_id).');
        }

        $events = Event::where('signup_id', $signupId)->latest('start_at')->paginate(10);
        return view('negosyo.events', compact('events'));
    }

    public function create()
    {
        $signupId = $this->currentSignupId();
        if (!$signupId) {
            return redirect()->route('negosyo.events.index')
                ->with('error', 'Please attach/select a Negosyo Center first (missing signup_id) before creating an event.');
        }

        $certs = \App\Models\Certificate::where('signup_id', $signupId)->get();
        return view('negosyo.events_create', compact('certs'));
    }

    public function store(Request $request)
    {
        $signupId = $this->currentSignupId();
        if (!$signupId) {
            return back()->withInput()->withErrors(['signup_id' => 'Missing Negosyo Center (signup_id).']);
        }

        $data = $request->validate([
            'title'            => ['required', 'string', 'max:255'],
            'category'         => ['nullable', 'string', 'max:150'],
            'mode'             => ['required', 'in:On-site,Online,Hybrid'],
            'venue'            => ['required_if:mode,On-site', 'nullable', 'string', 'max:255'],
            'meeting_link'     => ['required_if:mode,Online', 'nullable', 'url', 'max:255'],
            'start_at'         => ['required', 'date'],
            'end_at'           => ['required', 'date', 'after_or_equal:start_at'],
            'resource_speaker' => ['nullable', 'string', 'max:255'],
            'target_audience'  => ['nullable', 'string', 'max:255'],
            'budget'           => ['nullable', 'numeric'],
            'funding_source'   => ['nullable', 'string', 'max:150'],
            'description'      => ['nullable', 'string'],
        ]);

        // If meeting_link column is NOT NULL in DB and mode != Online, supply empty string
        if (($data['mode'] ?? 'On-site') !== 'Online') {
            $data['meeting_link'] = $data['meeting_link'] ?? '';
        }

        // Set the status dynamically based on start and end date
        $status = $this->getEventStatus($data['start_at'], $data['end_at']);

        $event = new Event();
    $event->signup_id        = $signupId;
    $event->title            = $data['title'];
    $event->category         = $data['category'] ?? null;
    $event->mode             = $data['mode'];
    $event->venue            = $data['venue'] ?? null;
    $event->meeting_link     = $data['meeting_link'] ?? null;
    $event->start_at         = Carbon::parse($data['start_at']);
    $event->end_at           = Carbon::parse($data['end_at']);
    $event->resource_speaker = $data['resource_speaker'] ?? null;
    $event->target_audience  = $data['target_audience'] ?? null;
    $event->budget           = $data['budget'] ?? null;
    $event->funding_source   = $data['funding_source'] ?? null;
    $event->description      = $data['description'] ?? null;
    $event->event_code       = strtoupper(Str::random(8));
    $event->status           = $status;  // Set status
    $event->certificate_id   = $request->input('certificate_id');

    $event->save();

        return redirect()->route('negosyo.events.index')
            ->with('success', 'Event successfully created!');
    }

    public function edit($id)
    {
        // Find the event by its ID
        $event = Event::findOrFail($id);

        // Return the edit view with the event data
        return view('negosyo.events_edit', compact('event'));
    }

    public function update(Request $request, $id)
    {
        $event = Event::findOrFail($id);

        // Validate the request data
        $data = $request->validate([
            'title'            => ['required', 'string', 'max:255'],
            'category'         => ['nullable', 'string', 'max:150'],
            'mode'             => ['required', 'in:On-site,Online'],
            'venue'            => ['required_if:mode,On-site', 'nullable', 'string', 'max:255'],
            'meeting_link'     => ['required_if:mode,Online', 'nullable', 'url', 'max:255'],
            'start_at'         => ['required', 'date'],
            'end_at'           => ['required', 'date', 'after_or_equal:start_at'],
            'resource_speaker' => ['nullable', 'string', 'max:255'],
            'target_audience'  => ['nullable', 'string', 'max:255'],
            'budget'           => ['nullable', 'numeric'],
            'funding_source'   => ['nullable', 'string', 'max:150'],
            'description'      => ['nullable', 'string'],
        ]);

        // Update event data
        $event->update($data);

        // Update status dynamically
        $event->status = $this->getEventStatus($data['start_at'], $data['end_at']);
        $event->save();

        return redirect()->route('negosyo.events.index')
            ->with('success', 'Event successfully updated!');
    }

    public function destroy($id)
    {
        $event = Event::findOrFail($id);
        $event->delete();

        return redirect()->route('negosyo.events.index')
            ->with('success', 'Event successfully deleted!');
    }

    // Helper function to get the status of an event based on its schedule
    private function getEventStatus($startAt, $endAt)
    {
        $now = Carbon::now();

        if ($now->lt(Carbon::parse($startAt))) {
            return 'Implementation';  // Event is scheduled for the future
        }

        if ($now->between(Carbon::parse($startAt), Carbon::parse($endAt))) {
            return 'Ongoing';  // Event is currently happening
        }

        return 'Implemented';  // Event has passed
    }
        /**
     * API endpoint to fetch all events for mobile event calendar
     */
    public function apiEvents(Request $request)
    {
        // Optionally filter by date or other params if needed
        $events = Event::select('event_id', 'title', 'venue', 'start_at', 'end_at', 'category', 'mode', 'description')
            ->orderBy('start_at', 'asc')
            ->get();

        // Format for calendar: group by date
        $calendarEvents = [];
        foreach ($events as $event) {
            $date = date('Y-m-d', strtotime($event->start_at));
            $calendarEvents[$date][] = [
                'id' => $event->event_id,
                'name' => $event->title,
                'location' => $event->venue,
                'time' => date('g:i A', strtotime($event->start_at)) . ' – ' . date('g:i A', strtotime($event->end_at)),
                'category' => $event->category,
                'mode' => $event->mode,
                'description' => $event->description,
            ];
        }

        return response()->json(['events' => $calendarEvents]);
    }
}
