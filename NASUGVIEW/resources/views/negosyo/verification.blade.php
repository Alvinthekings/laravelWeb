{{-- resources/views/negosyo/verification.blade.php --}}
@extends('negosyo.negosyolayout')

@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<style>
  body { background-color: #d0e7cc; overflow-x: hidden; }

  .card-custom{
    max-width: 100%;
    margin: 3rem auto;
    padding: 3rem 2rem;
    border-radius: 32px;
    background-color: #ffffff;
    border: 2px solid #14532d;
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
    position: relative;
  }
  .card-custom h2{
    font-family: 'Georgia', serif;
    font-weight: 700;
    color: #204020;
    font-size: 28px;
  }
  .search-box{
    max-width: 300px;
    font-family: 'Georgia', serif;
    font-size: 15px;
    padding: 8px 12px;
    border: 2px solid #14532d;
    border-radius: 8px;
    width: 100%;
  }

  .table th{
    background-color: #14532d !important;
    color: #ffffff;
    font-weight: 600;
    font-family: 'Georgia', serif;
    text-align: center;
    padding: 14px;
    font-size: 15px;
  }
  .table td{
    font-family: 'Georgia', serif;
    font-size: 14px;
    padding: 12px;
    vertical-align: middle;
  }
  .table-hover tbody tr:hover{ background-color: #f1f5f1; }

  .btn-view{ border: 2px solid #14532d; color: #14532d; }
  .btn-view:hover{ background:#14532d; color:#fff; }

  /* Preview box */
  .doc-preview{
    width: 100%;
    max-height: 420px;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    background:#fafafa;
    overflow: hidden;
  }
  .doc-preview img{
    max-width: 100%;
    max-height: 420px;
    object-fit: contain;
    display:block;
  }
</style>

<div class="container-fluid px-3">
  <div class="card card-custom">

    {{-- Header + Search --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-3">
      <h2 class="mb-2 mb-md-0">Account Verification</h2>
      <input type="text" id="searchInput" class="search-box" placeholder="Search business...">
    </div>

    {{-- Table --}}
    <div class="table-responsive">
      <table class="table table-bordered table-hover" id="verificationTable">
        <thead>
          <tr>
            <th style="width:120px;">#</th>
            <th>Business Name</th>
            <th style="width:160px;">Action</th>
          </tr>
        </thead>
        <tbody>
          {{-- Sample static rows; replace with @foreach($businesses as $i => $biz) when dynamic --}}
          <tr>
            <td class="text-center">1</td>
            <td>Francia Travel & Tours</td>
            <td class="text-center">
              <button class="btn btn-sm btn-view"
                      data-bs-toggle="modal"
                      data-bs-target="#viewBusinessModal"
                      data-bname="Francia Travel & Tours"
                      data-owner="John Phillip De Guzman Francia"
                      data-status="Pending"
                      data-doc="Business Permit"
                      data-docurl="{{ asset('img/buinesspermit.webp') }}">
                <i class="bi bi-eye"></i> View
              </button>
            </td>
          </tr>
          <tr>
            <td class="text-center">2</td>
            <td>Juan’s Sari-Sari Store</td>
            <td class="text-center">
              <button class="btn btn-sm btn-view"
                      data-bs-toggle="modal"
                      data-bs-target="#viewBusinessModal"
                      data-bname="Juan’s Sari-Sari Store"
                      data-owner="Juan Dela Cruz"
                      data-status="Pending"
                      data-doc="Business Permit"
                      data-docurl="{{ asset('img/buinesspermit.webp') }}">
                <i class="bi bi-eye"></i> View
              </button>
            </td>
          </tr>
          {{-- /static rows --}}
        </tbody>
      </table>
    </div>
  </div>
</div>

{{-- View Modal --}}
<div class="modal fade" id="viewBusinessModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content" style="border-radius:18px;">
      <div class="modal-header">
        <h5 class="modal-title">
          <i class="bi bi-building me-2"></i><span id="mBizName">Business</span>
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <div class="row g-3">
          <div class="col-md-6">
            <div class="p-3 border rounded">
              <div class="text-muted small mb-1">Business Name</div>
              <div class="fw-semibold" id="mBizNameBody">—</div>
            </div>
          </div>
          <div class="col-md-3">
            <div class="p-3 border rounded">
              <div class="text-muted small mb-1">Owner</div>
              <div class="fw-semibold" id="mOwner">—</div>
            </div>
          </div>
          <div class="col-md-3">
            <div class="p-3 border rounded">
              <div class="text-muted small mb-1">Status</div>
              <span id="mStatus" class="badge bg-warning text-dark">Pending</span>
            </div>
          </div>
        </div>

        {{-- ✅ Submitted Document with image preview --}}
        <div class="mt-3 p-3 border rounded">
          <div class="text-muted small mb-1">Submitted Document</div>
          <div class="fw-semibold">Business Permit</div>

          <div class="mt-2">
            <span class="text-muted small">Owner:</span>
            <span id="mOwnerDoc" class="fw-semibold">—</span>
          </div>

          <div class="doc-preview mt-3" id="docPreviewWrap" style="display:none;">
            <img id="mDocImg" alt="Business Permit Preview">
          </div>

          <div class="d-flex gap-2 mt-3">
            <a id="mDocDownload" href="#" download class="btn btn-sm btn-outline-secondary" style="display:none;">
              <i class="bi bi-download"></i> Download
            </a>
          </div>
        </div>
      </div>

      <div class="modal-footer">
        <button class="btn btn-outline-danger">
          <i class="bi bi-x-circle"></i> Reject
        </button>
        <button class="btn btn-success">
          <i class="bi bi-check2-circle"></i> Approve
        </button>
      </div>
    </div>
  </div>
</div>

{{-- Search + Modal script --}}
<script>
  // simple search
  $('#searchInput').on('input', function () {
    const value = $(this).val().toLowerCase().trim();
    $('#verificationTable tbody tr').each(function () {
      $(this).toggle($(this).text().toLowerCase().includes(value));
    });
  });

  // populate modal
  const viewModal = document.getElementById('viewBusinessModal');
  viewModal.addEventListener('show.bs.modal', event => {
    const btn    = event.relatedTarget;
    const name   = btn.getAttribute('data-bname')  || '—';
    const owner  = btn.getAttribute('data-owner')  || '—';
    const status = btn.getAttribute('data-status') || 'Pending';
    const docurl = btn.getAttribute('data-docurl') || '';

    // top details
    document.getElementById('mBizName').textContent     = name;
    document.getElementById('mBizNameBody').textContent = name;
    document.getElementById('mOwner').textContent       = owner;
    document.getElementById('mOwnerDoc').textContent    = owner;

    const mStatus = document.getElementById('mStatus');
    mStatus.textContent = status;
    mStatus.className = 'badge ' + (status.toLowerCase() === 'verified'
      ? 'bg-success' : 'bg-warning text-dark');

    // document preview (image)
    const wrap   = document.getElementById('docPreviewWrap');
    const img    = document.getElementById('mDocImg');
    const dl     = document.getElementById('mDocDownload');
    const link   = document.getElementById('mDocPreviewLink');

    if (docurl) {
      img.src = docurl;
      wrap.style.display = 'flex';
      dl.href = docurl;
      link.href = docurl;
      dl.style.display = '';
      link.style.display = '';
    } else {
      wrap.style.display = 'none';
      img.removeAttribute('src');
      dl.style.display = 'none';
      link.style.display = 'none';
      dl.removeAttribute('href');
      link.removeAttribute('href');
    }
  });
</script>
@endsection
