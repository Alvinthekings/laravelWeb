<?php

namespace App\Http\Controllers\Negosyo;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Carbon\Carbon;

use Maatwebsite\Excel\Facades\Excel;
use App\Exports\EventTabulationExport;

class EventController extends Controller
{
    private function currentSignupId(): ?int
    {
        return session('signup_id') ?? (auth()->user()->signup_id ?? null);
    }

    public function index(Request $request)
    {
        $signupId = $this->currentSignupId();
        $rows = (int) $request->input('rows', 6);
        $q    = trim((string) $request->input('q', ''));

        if (!$signupId) {
            $events = Event::whereRaw('1=0')->paginate($rows)->withQueryString();
            return view('negosyo.events', compact('events', 'q', 'rows'))
                   ->with('error', 'Please attach/select a Negosyo Center first (missing signup_id).');
        }

        $events = Event::where('signup_id', $signupId)
            ->when($q, function ($query) use ($q) {
                $query->where(function ($s) use ($q) {
                    $s->where('title', 'like', "%{$q}%")
                      ->orWhere('description', 'like', "%{$q}%")
                      ->orWhere('event_code', 'like', "%{$q}%")
                      ->orWhere('status', 'like', "%{$q}%");
                });
            })
            ->latest('start_at')
            ->paginate($rows)
            ->withQueryString();

        return view('negosyo.events', compact('events', 'q', 'rows'));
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
            'certificate_id'   => ['nullable', 'integer'],
        ]);

        if (($data['mode'] ?? 'On-site') !== 'Online') {
            $data['meeting_link'] = $data['meeting_link'] ?? '';
        }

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
        $event->status           = $status;
        $event->certificate_id   = $data['certificate_id'] ?? null;
        $event->save();

        return redirect()->route('negosyo.events.index')
                         ->with('success', 'Event successfully created!');
    }

    public function show($id)
    {
        $event = Event::findOrFail($id);
        return view('negosyo.events_show', compact('event'));
    }

    public function edit($id)
    {
        $event = Event::findOrFail($id);
        return view('negosyo.events_edit', compact('event'));
    }

    public function update(Request $request, $id)
    {
        $event = Event::findOrFail($id);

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
            'certificate_id'   => ['nullable', 'integer'],
        ]);

        $event->fill($data);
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

    private function getEventStatus($startAt, $endAt)
    {
        $now = Carbon::now();

        if ($now->lt(Carbon::parse($startAt))) {
            return 'Implementation';
        }
        if ($now->between(Carbon::parse($startAt), Carbon::parse($endAt))) {
            return 'Ongoing';
        }
        return 'Implemented';
    }

    // ======= VIEW TABULATION (HTML) =======
    public function viewTabulation(int $eventId)
    {
        $event    = Event::findOrFail($eventId);
        $export   = new EventTabulationExport($eventId);
        $headings = $export->headings();
        $rows     = $export->collection();

        return view('negosyo.events_tabulation', compact('event', 'headings', 'rows'));
    }

    // ======= DOWNLOAD TABULATION (Excel) =======
    public function exportTabulation(int $eventId)
    {
        Event::findOrFail($eventId);
        $file = "event_{$eventId}_tabulation.xlsx";
        return Excel::download(new EventTabulationExport($eventId), $file);
    }
    // API endpoint for mobile event calendar (grouped by date)
    public function apiEvents(Request $request)
    {
        $events = \App\Models\Event::all();
        $grouped = [];
        foreach ($events as $event) {
            $date = \Carbon\Carbon::parse($event->start_at)->toDateString();
            if (!isset($grouped[$date])) {
                $grouped[$date] = [];
            }
            $grouped[$date][] = $event;
        }
        return response()->json([
            'success' => true,
            'events' => $grouped,
        ]);
    }
}
