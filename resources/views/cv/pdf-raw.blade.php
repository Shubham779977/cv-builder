<div class="cv-page">
  @php
    $blocks = collect($cv->blocks ?? []);
    $find = fn($types) => $blocks->first(fn($b) => in_array($b->block_type, (array)$types));
    $parse = fn($b) => (is_string($b->block_data) ? (json_decode($b->block_data, true)[0] ?? []) : []);
  @endphp

  {{-- Personal Details --}}
  @if($b = $find(['personal_details','header']))
    @php $d = $parse($b); @endphp
    <section class="section">
      <h1 class="name">{{ $d['name'] ?? $d['full_name'] ?? '' }}</h1>
      @if(!empty($d['title'])) <div class="headline">{{ $d['title'] }}</div> @endif
      @php $contacts = array_filter([$d['phone'] ?? null, $d['email'] ?? null, $d['location'] ?? null]); @endphp
      @if($contacts) <div class="contact">{{ implode('  |  ', $contacts) }}</div> @endif
    </section>
  @endif

  {{-- Education --}}
  @if($b = $find(['education','academics']))
    @php $d = $parse($b); $items = $d['items'] ?? []; @endphp
    <section class="section">
      <div class="section-title">Education</div>
      @foreach($items as $ed)
        @php
          $degree = $ed['degree'] ?? $ed['program'] ?? '';
          $inst   = $ed['institution'] ?? $ed['institute'] ?? $ed['university'] ?? '';
          $dates  = trim(($ed['start_date'] ?? '').' – '.($ed['end_date'] ?? ''));
        @endphp
        <div class="edu-row">
          <span class="edu-degree">{{ $degree }}</span>@if($degree && $inst) – @endif
          <span class="edu-institute">{{ $inst }}</span>
          @if($dates) <span class="edu-duration">{{ $dates }}</span> @endif
        </div>
      @endforeach
    </section>
  @endif
</div>
