@extends('negosyo.negosyolayout')

@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<style>
  body { background-color:#d0e7cc; overflow-x:hidden; }
  .card-custom{
    max-width:100%; margin:3rem auto; padding:3rem 2rem;
    border-radius:32px; background:#fff; border:2px solid #14532d;
    box-shadow:0 8px 30px rgba(0,0,0,.12);
  }
  .card-custom h2{
    font-family:'Georgia',serif; font-weight:700; color:#204020; font-size:28px;
  }
  .btn-main{
    background:#14532d; color:#fff; border:none; padding:10px 16px;
    border-radius:12px; text-decoration:none; display:inline-flex; gap:8px; align-items:center;
    box-shadow:0 2px 0 rgba(0,0,0,.08);
  }
  .btn-main i{ font-size:18px }
  .search-box{
    width:320px; max-width:100%;
    font-family:'Georgia',serif; font-size:15px;
    padding:8px 12px; border:2px solid #14532d; border-radius:8px;
  }
  .table{ margin-top:12px; }
  .table th{
    background:#14532d !important; color:#fff; font-weight:600;
    font-family:'Georgia',serif; text-align:center; padding:14px; font-size:15px;
    vertical-align:middle;
  }
  .table td{
    font-family:'Georgia',serif; font-size:14px; padding:12px; vertical-align:middle;
  }
  .table-hover tbody tr:hover{ background:#f1f5f1; }
  .muted{ font-size:12px; color:#6b7280; }
  .actions{ display:flex; gap:8px; flex-wrap:wrap; justify-content:center; }
  .btn-xs{
    padding:6px 10px; border:1px solid #b7cfc0; border-radius:10px;
    color:#fff; text-decoration:none; background:#14532d; /* Green background for all buttons */
  }
  .btn-xs:hover{ background:#0f3f24; /* Darker shade on hover */ }
  .btn-danger{ background:#14532d; color:#fff; border:1px solid #14532d; } /* Green for Delete too */
  .btn-danger:hover{ background:#0f3f24; } /* Darker green on hover for Delete */
  .empty-row{ text-align:center; color:#4b5563; padding:22px !important; font-style:italic; }
</style>

<div class="container-fluid px-3">
  <div class="card card-custom">

    {{-- Header: title left, search + button right --}}
    <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between mb-3 gap-2">
      <h2 class="mb-2 mb-md-0">Events</h2>

      <div class="d-flex gap-2 ms-md-auto">
        <input type="text" id="searchInput" class="search-box" placeholder="Search events...">
        <a href="{{ route('negosyo.events.create') }}" class="btn-main">
          <i class="bi bi-plus-circle"></i> Create Event
        </a>
      </div>
    </div>

    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
      <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="table-responsive">
      <table class="table table-bordered table-hover" id="eventsTable">
        <thead>
          <tr>
            <th>Event Title</th>
            <th>Description</th>
            <th>Schedule (Start & End Date)</th>
            <th>Event Code</th>
            <th>Status</th>  <!-- New Column for Status -->
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($events as $ev)
            <tr>
              <td>{{ $ev->title }}</td>
              <td>{{ $ev->description }}</td>
              <td>
                {{ \Carbon\Carbon::parse($ev->start_at)->format('m/d/Y') }} - {{ \Carbon\Carbon::parse($ev->end_at)->format('m/d/Y') }}
                <div class="muted">
                  {{ \Carbon\Carbon::parse($ev->start_at)->format('g:i A') }} – {{ \Carbon\Carbon::parse($ev->end_at)->format('g:i A') }}
                </div>
              </td>
              <td>{{ $ev->event_code }}</td>
              <td class="text-center">{{ $ev->status }}</td> <!-- Status Column -->

              <td>
                <div class="actions">
                  @if(Route::has('negosyo.events.edit'))
                    <a class="btn-xs" href="{{ route('negosyo.events.edit', $ev->event_id) }}"><i class="bi bi-pencil-square"></i> Edit</a>
                  @endif
                  @if(Route::has('negosyo.events.destroy'))
                    <form action="{{ route('negosyo.events.destroy', $ev->event_id) }}" method="POST" onsubmit="return confirm('Delete this event?');">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn-xs btn-danger">
                        <i class="bi bi-trash3"></i> Delete
                      </button>
                    </form>
                  @endif
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="empty-row">No events yet. Click <strong>Create Event</strong> to add one.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="mt-3">
      {{ $events->links() }}
    </div>
  </div>
</div>

<script>
  $(function () {
    $('#searchInput').on('input', function () {
      const value = $(this).val().toLowerCase().trim();
      let any = false;
      $('#eventsTable tbody tr').each(function () {
        const isEmptyRow = $(this).find('.empty-row').length > 0;
        if (isEmptyRow) { $(this).toggle(false); return; }
        const rowText = $(this).text().toLowerCase();
        const show = rowText.includes(value);
        $(this).toggle(show);
        if (show) any = true;
      });
      // Show empty message row if no matching results
      if (!any) {
        if (!$('#eventsTable tbody tr.empty-placeholder').length) {
          $('#eventsTable tbody').append('<tr class="empty-placeholder"><td colspan="6" class="empty-row">No matching results.</td></tr>');
        }
      } else {
        $('#eventsTable tbody tr.empty-placeholder').remove();
      }
    });
  });
</script>
@endsection
