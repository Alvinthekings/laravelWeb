@extends('negosyo.negosyolayout')

@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<style>
  body {
    background: #d0e7cc;
  }

  .btn-green, .btn-primary, .btn-outline-success, .btn-success {
    background: #14532d!important;
    border-color: #14532d!important;
    color: #fff!important;
    border-radius: 14px;
    font-weight: 700;
  }

  .btn-green:hover, .btn-primary:hover, .btn-outline-success:hover, .btn-success:hover {
    background: #0f3f24!important;
    border-color: #0f3f24!important;
    color: #fff!important;
  }

  .page-card {
    margin: 22px auto;
    padding: 18px;
    border: 2px solid #14532d;
    border-radius: 20px;
    background: #fff;
    box-shadow: 0 8px 30px rgba(0, 0, 0, .08);
  }

  .page-title {
    font: 700 26px Georgia, serif;
    color: #204020;
    margin: 0;
  }

  .cert-grid {
    display: grid;
    gap: 18px;
    margin-top: 14px;
    grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
  }

  @media (max-width: 768px) {
    .cert-grid {
      grid-template-columns: 1fr;
    }
  }

  .cert-card {
    background: #fff;
    border: 1px solid #dbe7d6;
    border-radius: 14px;
    overflow: visible;
    box-shadow: 0 6px 22px rgba(0, 0, 0, .06);
    display: flex;
    flex-direction: column;
    align-items: center;
    min-height: 0;
    padding: 0;
  }

  .pill {
    align-self: flex-start;
    margin: 12px;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 6px 10px;
    font-size: 12px;
    font-weight: 800;
    color: #2f855a;
    background: #f6fff7;
    border: 1px solid #bfe8c7;
    border-radius: 7px;
  }

  .pill:before {
    content: "";
    width: 6px;
    height: 16px;
    background: #2f855a;
    border-radius: 3px;
  }

  .thumb {
    width: 100%;
    max-width: 600px;
    aspect-ratio: 297/210; /* A4 landscape */
    background: #fff;
    border: none;
    border-radius: 0;
    overflow: hidden;
    margin: 0 auto;
    box-shadow: none;
    padding: 0;
    box-sizing: border-box;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .thumb iframe {
    width: 100%;
    height: 100%;
    border: 0;
    background: #fff;
    display: block;
    margin: 0;
    box-sizing: border-box;
  }

  .meta {
    padding: 12px 14px;
    text-align: center;
  }

  .meta .main {
    font-weight: 800;
    letter-spacing: .5px;
  }

  .meta .sub {
    font-weight: 700;
    margin-top: -2px;
  }

  .actions {
    padding: 12px 14px;
  }
</style>

<div class="container-fluid px-3">
  <div class="page-card">
    <div class="d-flex justify-content-between align-items-center">
      <h2 class="page-title">Certificates</h2>
      <a class="btn btn-green" href="{{ route('negosyo.certificate.designer') }}">
        <i class="bi bi-magic me-1"></i> Open Designer
      </a>
    </div>

    @if(($certs ?? collect())->count())
      <div class="cert-grid">
        @foreach($certs as $c)
          <div class="cert-card">
            <span class="pill">Certificate</span>

            <div class="thumb">
              @if($c->pdf_path)
    <iframe class="pdf-thumb" title="Preview" loading="lazy"
      src="{{ asset('storage/'.$c->pdf_path) }}#toolbar=0&navpanes=0&scrollbar=0&view=FitH">
    </iframe>
              @endif
            </div>

            <div class="meta">
              <div class="main">{{ strtoupper($c->title_main ?? 'CERTIFICATE') }}</div>
              <div class="sub">{{ strtoupper($c->title_sub ?? 'OF PARTICIPATION') }}</div>
            </div>

            <div class="actions">
              @if($c->pdf_path)
                <a class="btn btn-green w-100" target="_blank" href="{{ asset('storage/'.$c->pdf_path) }}">
                  <i class="bi bi-box-arrow-up-right me-1"></i> View PDF
                </a>
              @endif
            </div>
          </div>
        @endforeach
      </div>
    @else
      <div class="alert alert-light border mt-3">No saved certificates yet.</div>
    @endif
  </div>
</div>

<script>
(() => {
  // Lazy-load PDF previews
  const frames = document.querySelectorAll('.pdf-thumb');
  if ('IntersectionObserver' in window) {
    const io = new IntersectionObserver(entries => {
      entries.forEach(e => {
        if (e.isIntersecting) {
          const f = e.target;
          if (f.dataset.src && !f.src) f.src = f.dataset.src;
          io.unobserve(f);
        }
      });
    }, { rootMargin: '200px' });
    frames.forEach(f => io.observe(f));
  } else {
    frames.forEach(f => f.src = f.dataset.src);
  }
})();
</script>
@endsection
