@extends('negosyo.negosyolayout')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<style>
  body { background-color: #d0e7cc; overflow-x: hidden; }
  .container { padding: 1.5rem; }

  /* ---------- TOP SUMMARY CARDS (5-up) ---------- */
  .stats-summary-row{
    display:flex; flex-wrap:wrap; gap:15px; margin-top:2rem; justify-content:space-between;
  }
  .stat-card{
    /* 5 cards per row on wide screens */
    flex:1 1 calc(20% - 15px);
    max-width:calc(20% - 15px);
    background:#14532d; color:#fff; border-radius:16px; padding:20px;
    box-shadow:0 6px 20px rgba(0,0,0,.1); text-align:center;
  }
  .stat-card h5{
    font-size:.75rem; line-height:1.2; text-transform:uppercase; color:#fff !important; margin:0;
  }
  .stat-value{ display:flex; justify-content:center; align-items:center; gap:6px; margin-top:10px; }
  .stat-value h2{ font-size:1.5rem; font-weight:700; font-family:monospace; color:#fff; margin:0; }
  .stat-value i{ font-size:1.4rem; color:#e3f6df; }

  /* ---------- BELOW: YOUR EXISTING SECTIONS ---------- */
  .overview-wrapper { display:flex; flex-wrap:wrap; gap:20px; margin-top:2rem; }
  .overview-card { flex:1 1 100%; background:#fff; border:2px solid #14532d; border-radius:16px; padding:20px; box-shadow:0 6px 20px rgba(0,0,0,.1); }

  .chart-card { background:#fff; border:2px solid #14532d; border-radius:16px; padding:20px; box-shadow:0 6px 20px rgba(0,0,0,.1); }
  .filter-button { background:#14532d; border:none; color:#fff; padding:5px 14px; border-radius:8px; font-size:.9rem; }
  .filter-button:hover { background:#104220; }
  .dropdown-item.active, .dropdown-item:active { background:#14532d; color:#fff; }

  /* Responsive: 3 per row on md, 1 per row on mobile */
  @media (max-width: 1200px){
    .stat-card{ flex:1 1 calc(33.33% - 15px); max-width:calc(33.33% - 15px); }
  }
  @media (max-width: 768px){
    .stat-card{ flex:1 1 100%; max-width:100%; }
  }
</style>

<div class="container"
     data-selected-year="{{ $selectedYear }}"
     data-selected-month="{{ isset($selectedMonth) ? str_pad($selectedMonth, 2, '0', STR_PAD_LEFT) : 'all' }}"
     data-selected-month-label="{{ $activeMonthLabel ?? 'All months' }}">

  {{-- ================= TOP SUMMARY (5 CARDS) ================= --}}
  <div class="stats-summary-row">
    {{-- Dynamic --}}
    <div class="stat-card">
      <h5>NO. OF CONSUMER</h5>
      <div class="stat-value">
        <h2>{{ number_format($consumerCount) }}</h2>
        <i class="bi bi-people-fill"></i>
      </div>
    </div>

    <div class="stat-card">
      <h5>NO. OF BUSINESS OWNER</h5>
      <div class="stat-value">
        <h2>{{ number_format($businessOwnerCount) }}</h2>
        <i class="bi bi-shop-window"></i>
      </div>
    </div>

    {{-- Static (as requested) --}}
    <div class="stat-card">
      <h5>NUMBER OF ACTIVE USERS (BUSINESSES)</h5>
      <div class="stat-value">
        <h2>3</h2>
        <i class="bi bi-person-check-fill"></i>
      </div>
    </div>

    <div class="stat-card">
      <h5>NUMBER OF INACTIVE USERS (BUSINESSES)</h5>
      <div class="stat-value">
        <h2>1</h2>
        <i class="bi bi-person-x-fill"></i>
      </div>
    </div>

    <div class="stat-card">
      <h5>NUMBER OF REGISTERED USERS (BUSINESSES)</h5>
      <div class="stat-value">
        <h2>4</h2>
        <i class="bi bi-person-badge-fill"></i>
      </div>
    </div>
  </div>

  {{-- ================= EVENT STATISTICS (UNCHANGED) ================= --}}
  <div class="overview-wrapper">
    <div class="overview-card w-100">
      <h5 class="mb-3">Event Statistics</h5>

      <div class="d-flex flex-wrap gap-3">
        {{-- NO. OF EVENTS --}}
        <div class="stat-card position-relative flex-grow-1" style="flex:1 1 360px; max-width:100%;">
          <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">NO. OF EVENTS</h5>
            <div class="dropdown">
              <button class="filter-button dropdown-toggle" data-bs-toggle="dropdown" id="eventMonthBtn">
                <i class="bi bi-funnel-fill me-1"></i>
                <span id="eventMonthLabel">{{ $activeMonthLabel ?? 'All months' }}</span>
              </button>
              <ul class="dropdown-menu" id="eventMonthMenu">
                <li><a class="dropdown-item event-month-option" href="#" data-value="all">All months</a></li>
                @foreach(['01'=>'January','02'=>'February','03'=>'March','04'=>'April','05'=>'May','06'=>'June','07'=>'July','08'=>'August','09'=>'September','10'=>'October','11'=>'November','12'=>'December'] as $num => $name)
                  <li><a class="dropdown-item event-month-option" href="#" data-value="{{ $num }}">{{ $name }}</a></li>
                @endforeach
              </ul>
            </div>
          </div>
          <div class="stat-value mt-3" id="event-count">
            <h2>{{ number_format($eventCount ?? 0) }}</h2>
            <i class="bi bi-calendar-event"></i>
          </div>
        </div>

        {{-- NO. OF ATTENDEES --}}
        <div class="stat-card position-relative flex-grow-1" style="flex:1 1 360px; max-width:100%;">
          <div class="d-flex justify-content-between">
            <h5>NO. OF ATTENDEES</h5>
            <div class="dropdown">
              <button class="filter-button dropdown-toggle" data-bs-toggle="dropdown">
                <i class="bi bi-funnel-fill me-1"></i> Filter
              </button>
              <ul class="dropdown-menu" id="attendee-event-list">
                @foreach(App\Models\Form::pluck('title') as $title)
                  <li><a class="dropdown-item attendee-title-option" href="#" data-title="{{ $title }}">{{ $title }}</a></li>
                @endforeach
              </ul>
            </div>
          </div>
          <div class="stat-value mt-3" id="attendee-count">
            <h2>{{ number_format($attendeeCount ?? 0) }}</h2>
            <i class="bi bi-people"></i>
          </div>
        </div>
      </div>

      <div class="chart-card mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h5 class="fw-semibold mb-0" style="color: #14532d;">Monthly Event Trend</h5>
          <div class="dropdown">
            <button class="dropdown-toggle border-0 text-white px-3 py-1 rounded-3"
                    style="background-color:#14532d;" type="button" data-bs-toggle="dropdown">
              <i class="bi bi-funnel-fill me-1"></i> Filter
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
              <li class="dropdown-header">By Year</li>
              @foreach($availableYears as $year)
                <li><a class="dropdown-item year-filter-option" href="#" data-year="{{ $year }}">{{ $year }}</a></li>
              @endforeach
            </ul>
          </div>
        </div>
        <canvas id="eventLineChart" height="100"></canvas>
      </div>
    </div>
  </div>

  {{-- Persist year/month selections on reload --}}
  <form id="lineChartFilterForm" method="GET" action="{{ route('negosyo.dashboard') }}">
    <input type="hidden" name="year"  id="filterYearInput"  value="{{ $selectedYear }}">
    <input type="hidden" name="month" id="filterMonthInput" value="{{ isset($selectedMonth) ? str_pad($selectedMonth, 2, '0', STR_PAD_LEFT) : 'all' }}">
  </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  // LINE (Monthly Event Trend)
  (function(){
    const el = document.getElementById('eventLineChart');
    if (!el) return;
    new Chart(el.getContext('2d'), {
      type: 'line',
      data: {
        labels: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
        datasets: [{
          label: 'Events in {{ $selectedYear }}',
          data: {!! json_encode(array_values($eventMonthlyData->toArray())) !!},
          borderColor: '#14532d', backgroundColor: '#14532d', pointBackgroundColor: '#14532d',
          fill: false, tension: 0.4
        }]
      },
      options: {
        responsive: true,
        scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
      }
    });
  })();

  // --- Helpers ---
  function setMonthActive(monthValue) {
    document.querySelectorAll('#eventMonthMenu .event-month-option').forEach(el => el.classList.remove('active'));
    const target = document.querySelector(`#eventMonthMenu .event-month-option[data-value="${monthValue}"]`);
    if (target) target.classList.add('active');
  }
  function updateQueryString(year, month) {
    const params = new URLSearchParams(window.location.search);
    params.set('year', year);
    params.set('month', month);
    history.replaceState(null, '', `${window.location.pathname}?${params.toString()}`);
  }

  // INIT
  (function() {
    const container = document.querySelector('.container');
    const label = container.dataset.selectedMonthLabel || 'All months';
    const month = container.dataset.selectedMonth || 'all';
    document.getElementById('eventMonthLabel').textContent = label;
    setMonthActive(month);
  })();

  // Month filter
  document.querySelectorAll('.event-month-option').forEach(item => {
    item.addEventListener('click', e => {
      e.preventDefault();
      const raw   = item.dataset.value;
      const month = (raw === 'all') ? 'all' : String(raw).padStart(2, '0');
      const year  = document.querySelector('.container').dataset.selectedYear;

      document.getElementById('eventMonthLabel').textContent = item.textContent.trim();
      setMonthActive(month);
      document.getElementById('filterMonthInput').value = month;
      updateQueryString(year, month);

      fetch(`/negosyo/events/filter?month=${month}&year=${year}`)
        .then(res => res.json())
        .then(data => {
          const count = Number(data.count) || 0;
          document.getElementById('event-count').innerHTML =
            `<h2>${count.toLocaleString()}</h2><i class="bi bi-calendar-event"></i>`;
        })
        .catch(() => {
          document.getElementById('event-count').innerHTML = `<h2>0</h2><i class="bi bi-calendar-event"></i>`;
        });
    });
  });

  // Year filter
  document.querySelectorAll('.year-filter-option').forEach(item => {
    item.addEventListener('click', e => {
      e.preventDefault();
      document.getElementById('filterYearInput').value = item.dataset.year;
      document.getElementById('lineChartFilterForm').submit();
    });
  });

  // Attendees filter
  document.querySelectorAll('.attendee-title-option').forEach(item => {
    item.addEventListener('click', e => {
      e.preventDefault();
      const title = item.dataset.title;
      fetch(`/negosyo/attendees/filter?title=${encodeURIComponent(title)}`)
        .then(res => res.json())
        .then(data => {
          const count = Number(data.count) || 0;
          document.getElementById('attendee-count').innerHTML =
            `<h2>${count.toLocaleString()}</h2><i class="bi bi-people"></i>`;
        })
        .catch(() => {
          document.getElementById('attendee-count').innerHTML = `<h2>0</h2><i class="bi bi-people"></i>`;
        });
    });
  });
</script>
@endsection
