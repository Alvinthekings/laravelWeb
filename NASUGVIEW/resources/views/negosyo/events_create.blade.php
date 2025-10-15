@extends('negosyo.negosyolayout')

@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<style>
  body { background: #d0e7cc; overflow-x: hidden; min-height:100vh; margin:0; padding:0 }
  .card-custom {
    max-width: 100%;
    margin: 3rem auto; padding: 2rem;
    border-radius: 32px; background: #fff;
    border: 2px solid #14532d; box-shadow: 0 8px 30px rgba(0,0,0,.12);
  }
  .title { font-family: Georgia, serif; font-weight: 700; color: #204020; font-size: 28px; margin: 0 0 12px }
  .sub { color: #466; margin-bottom: 20px }
  .grid { display: grid; gap: 14px }
  @media (min-width: 900px) { .grid-2 { grid-template-columns: 1fr 1fr } }
  .form-label { font-weight: 600; color: #14532d; margin-bottom: 6px }
  .form-control, .form-select {
    border: 1px solid #b7cfc0; border-radius: 12px; padding: 10px 12px; background: #fff
  }
  .btn-green {
    background:#14532d; color:#fff; border:1px solid #14532d;
    padding:12px 16px; border-radius:12px; text-decoration:none;
    display:inline-flex; gap:8px; align-items:center;
  }
  .btn-green:hover { filter: brightness(.95) }
  .btns-row { display:flex; gap:10px; justify-content:flex-end; margin-top:14px }
  .error { color:#b91c1c; font-size:13px }
  .hidden { display:none }

  /* Success modal (same look & feel as your admin modal) */
  .modal-wide .modal-dialog{ max-width:980px; }
  .modal-wide .modal-content{ border-radius:14px; overflow:hidden }
  .modal-wide .modal-header{ padding:.9rem 1.25rem; border-bottom:1px solid #eef2f1 }
  .modal-wide .modal-title{ font-weight:800; color:#0f3f24 }
  .modal-wide .modal-body{ padding:.9rem 1.25rem }
  .modal-wide .modal-footer{ padding:.8rem 1.25rem; border-top:1px solid #eef2f1 }
</style>

<div class="card-custom">
  <h2 class="title">Create Event</h2>
  <div class="sub">Fill the details below. Choose On-site or Online. Status is automatic based on the schedule.</div>

  @if ($errors->any())
    <div class="alert alert-danger">
      <ul style="margin:0; padding-left:18px">
        @foreach ($errors->all() as $error)
          <li class="error">{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form action="{{ route('negosyo.events.store') }}" method="POST" id="eventForm">
    @csrf

    <div class="grid grid-2">
      <!-- Title -->
      <div>
        <label class="form-label">Title</label>
        <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
      </div>

      <!-- Category -->
      <div>
        <label class="form-label">Category</label>
        <input type="text" name="category" class="form-control" value="{{ old('category') }}" placeholder="Seminar, Training, Workshop">
      </div>

      <!-- Mode -->
      <div>
        <label class="form-label">Mode</label>
        <select name="mode" id="mode" class="form-select" required>
          <option value="On-site" {{ old('mode')=='On-site' ? 'selected' : '' }}>On-site</option>
          <option value="Online"  {{ old('mode')=='Online'  ? 'selected' : '' }}>Online</option>
        </select>
      </div>

      <!-- Venue / Link -->
      <div id="venueWrap">
        <label class="form-label">Address / Venue</label>
        <input type="text" name="venue" id="venue" class="form-control" value="{{ old('venue') }}" placeholder="Building / Street / City">
      </div>

      <div id="linkWrap" class="hidden">
        <label class="form-label">Meeting Link</label>
        <input type="url" name="meeting_link" id="meeting_link" class="form-control" value="{{ old('meeting_link') }}" placeholder="https://zoom.us/...">
      </div>

      <!-- Start / End -->
      <div>
        <label class="form-label">Start Date & Time</label>
        <input type="datetime-local" name="start_at" class="form-control" value="{{ old('start_at') }}" required>
      </div>
      <div>
        <label class="form-label">End Date & Time</label>
        <input type="datetime-local" name="end_at" class="form-control" value="{{ old('end_at') }}" required>
      </div>

      <!-- Speaker -->
      <div>
        <label class="form-label">Resource Speaker</label>
        <input type="text" name="resource_speaker" class="form-control" value="{{ old('resource_speaker') }}" placeholder="Name of speaker">
      </div>

      <!-- Audience -->
      <div>
        <label class="form-label">Target Audience</label>
        <input type="text" name="target_audience" class="form-control" value="{{ old('target_audience') }}" placeholder="Target audience for the event">
      </div>

      <!-- Budget -->
      <div>
        <label class="form-label">Budget</label>
        <input type="text" name="budget" class="form-control" value="{{ old('budget') }}" placeholder="Enter event budget">
      </div>

      <!-- Funding Source -->
      <div>
        <label class="form-label">Funding Source</label>
        <input type="text" name="funding_source" class="form-control" value="{{ old('funding_source') }}" placeholder="Funding source">
      </div>

      <!-- Description -->
      <div class="grid" style="grid-column: 1/-1">
        <label class="form-label">Description</label>
        <textarea name="description" rows="5" class="form-control">{{ old('description') }}</textarea>
      </div>
    </div>

    <div class="btns-row">
      <a href="{{ route('negosyo.events.index') }}" class="btn-green">
        <i class="bi bi-arrow-left"></i> Back to Events
      </a>
      <button type="button" id="btnShowCertModal" class="btn-green">
        <i class="bi bi-check2-circle"></i> Save Event
      </button>
    </div>
    <input type="hidden" name="certificate_id" id="certificate_id">
<!-- Certificate Selection Modal -->
<div class="modal fade" id="certificateModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Select a Certificate</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="row g-3">
          @foreach($certs as $cert)
          <div class="col-md-6">
            <div class="card text-center p-3">
              <div style="height:180px;display:flex;align-items:center;justify-content:center;background:#f8f8f8;border-radius:8px;">
                <iframe src="{{ asset('storage/'.$cert->pdf_path) }}#toolbar=0&navpanes=0&scrollbar=0&zoom=120" style="width:100%;height:170px;border:0;object-fit:contain;"></iframe>
              </div>
              <div class="mt-2 mb-2 fw-bold">{{ $cert->title_sub ?? 'Certificate' }}</div>
              <button type="button" class="btn btn-green select-cert-btn" data-cert="{{ $cert->certificate_id }}">Select</button>
            </div>
          </div>
          @endforeach
        </div>
      </div>
    </div>
  </div>
</div>
  </form>
</div>

{{-- ✅ SUCCESS MODAL (same interface style) --}}
<div class="modal fade modal-wide" id="successModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">
          <i class="bi bi-check-circle-fill" style="font-size:1.25rem;color:#16a34a"></i>
          <span class="ms-2">Event successfully created!</span>
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Your event has been saved. You can add more events or go back to the Events list.
      </div>
      <div class="modal-footer justify-content-between">
        <a href="{{ route('negosyo.events.index') }}" class="btn btn-outline-secondary">
          <i class="bi bi-list"></i> Back to Events
        </a>
        <button type="button" class="btn btn-green" data-bs-dismiss="modal">
          <i class="bi bi-check2"></i> OK
        </button>
      </div>
    </div>
  </div>
</div>

<script>
  (function(){
    // Toggle venue/link required based on mode
    const modeSel = document.getElementById('mode');
    const venueWrap = document.getElementById('venueWrap');
    const linkWrap  = document.getElementById('linkWrap');
    const venueInput = document.getElementById('venue');
    const linkInput  = document.getElementById('meeting_link');

    function syncFields(){
      if(modeSel.value === 'Online'){
        venueWrap.classList.add('hidden');
        linkWrap.classList.remove('hidden');
        venueInput.removeAttribute('required');
        linkInput.setAttribute('required','required');
      } else {
        linkWrap.classList.add('hidden');
        venueWrap.classList.remove('hidden');
        linkInput.removeAttribute('required');
        venueInput.setAttribute('required','required');
      }
    }
    modeSel.addEventListener('change', syncFields);
    syncFields();

    // Show success modal if flash message exists
    @if(session('success'))
      document.addEventListener('DOMContentLoaded', function () {
        const m = new bootstrap.Modal(document.getElementById('successModal'));
        m.show();
      });
    @endif

    // Certificate selection modal logic
    var certModal = null;
    document.getElementById('btnShowCertModal').addEventListener('click', function(e){
      e.preventDefault();
      certModal = new bootstrap.Modal(document.getElementById('certificateModal'));
      certModal.show();
    });
    document.querySelectorAll('.select-cert-btn').forEach(function(btn){
      btn.addEventListener('click', function(){
        document.getElementById('certificate_id').value = btn.getAttribute('data-cert');
        certModal.hide();
        document.getElementById('eventForm').submit();
      });
    });
  })();
</script>
@endsection
