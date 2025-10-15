@php
  $fontFamily = "'DejaVu Serif', serif";
  $theme  = $color ?? '#000000';
  $gold   = $gold  ?? '#d4af37';
  $border = $border ?? 'double';
  $sigs   = $signatories ?? [];
@endphp
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Certificate</title>
<style>
  /* DomPDF works natively in points (pt). A4 landscape is 842×595pt. */
  @page { size: A4 landscape; margin: 0; }

  html, body { margin:0; padding:0; }
  * { box-sizing: border-box; page-break-inside: avoid; }

  /* Exact page size in pt to avoid rounding drift */
  .page {
    width: 842pt;  /* 297mm */
    height: 595pt; /* 210mm */
    position: relative;
    overflow: hidden; /* never allow spill to force a 2nd page */
    font-family: {{ $fontFamily }};
  }

  /* Keep a generous "safe area" well below the page height */
  .outer {
  position: absolute;
  left: 0;
  top: 0;
  width: calc(100% - 8pt);
  height: calc(100% - 8pt);
  box-sizing: border-box;
  padding: 0;
  border: 4pt solid {{ $gold }};
  background: #fff;
  overflow: hidden;
  }

  .inner{
    height: 100%;
    border: 4pt {{ $border }} #333;
    padding: 26pt;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
  }

  .logos{ display:flex; justify-content:space-between; align-items:center; gap: 10pt; }
  .logo{ height: 62pt; max-width: 210pt; object-fit: contain; display:block; }
  .logo.center{ height: 68pt; max-width: 260pt; margin:0 auto; }

  .title-main{
    text-align:center; font-size:28pt; font-weight:800; letter-spacing:2pt;
    color:{{ $theme }}; margin: 8pt 0 0;
  }
  .title-sub {
    text-align:center; font-size:14pt; font-weight:700; color:{{ $theme }};
    margin: 2pt 0 10pt;
  }
  .presented { text-align:center; font-size:12pt; margin: 10pt 0 4pt; color:#333; }
  .name-line{ width:60%; border-top:1.6pt solid #000; margin:10pt auto 0; }
  .date{ text-align:center; margin-top:12pt; font-size:11pt; }

  .sigs{
    display:flex; justify-content:space-between; align-items:flex-end;
    gap:18pt; margin-top:10pt; flex-wrap:nowrap;
  }
  .sig{ flex:1 1 0; text-align:center; min-width: 0; }
  .sig .sig-img{ height:54pt; object-fit:contain; display:block; margin:0 auto; }
  .sig .line{ width:80%; border-top:1.3pt solid #000; margin:6pt auto 4pt; }
  .sig .name{ font-weight:700; font-size:10.5pt; margin:0; }
  .sig .title{ font-size:10pt; margin:0; color:#333; }

  /* absolute safety net */
  img { max-width: 100%; height: auto; }
</style>
</head>
<body>
  <div class="page">
    <div class="outer">
      <div class="inner">

        {{-- Logos: 1=center; 2=left+right --}}
        <div class="logos">
          @if(!empty($logo_center))
            <img class="logo center" src="{{ $logo_center }}" alt="Logo">
          @else
            @if(!empty($logo_left))  <img class="logo" src="{{ $logo_left }}"  alt="Left Logo">@endif
            @if(!empty($logo_right)) <img class="logo" src="{{ $logo_right }}" alt="Right Logo">@endif
          @endif
        </div>

        <div>
          <div class="title-main">CERTIFICATE</div>
          <div class="title-sub">OF PARTICIPATION</div>

          <div class="presented">{{ $presented }}</div>
          <div class="name-line"></div>

          <div class="date">Issued on</div>
        </div>

        <div class="sigs">
          @php
            // For layout safety, cap to 5 signatories per row; more will still fit because of nowrap,
            // but best to keep 3–5 for balance.
            $safeSigs = collect($sigs)->take(5);
          @endphp
          @forelse($safeSigs as $s)
            <div class="sig">
              @if(!empty($s['img'])) <img class="sig-img" src="{{ $s['img'] }}" alt="Signature">@else <div style="height:54pt"></div> @endif
              <div class="line"></div>
              <p class="name">{{ $s['name'] ?? '' }}</p>
              <p class="title">{{ $s['title'] ?? '' }}</p>
            </div>
          @empty
            <div class="sig"><div style="height:54pt"></div><div class="line"></div><p class="name"></p><p class="title"></p></div>
            <div class="sig"><div style="height:54pt"></div><div class="line"></div><p class="name"></p><p class="title"></p></div>
          @endforelse
        </div>

      </div>
    </div>
  </div>
</body>
</html>
