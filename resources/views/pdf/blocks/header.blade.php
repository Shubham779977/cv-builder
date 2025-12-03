<div class="section header">
  <h1 class="name">{{ $d['name'] ?? $d['full_name'] ?? '' }}</h1>
  @if(!empty($d['title'])) <div class="headline">{{ $d['title'] }}</div> @endif
  @php
    $contacts = array_filter([
      $d['email'] ?? null, $d['phone'] ?? null, $d['location'] ?? null,
      isset($d['links']) && is_array($d['links']) ? implode(' · ', $d['links']) : ($d['website'] ?? null),
    ]);
  @endphp
  @if($contacts)<div class="contact">{{ implode('  |  ', $contacts) }}</div>@endif
</div>

<!-- resources/views/pdf/blocks/summary.blade.php -->
<div class="section">
  <div class="section-title">SUMMARY</div>
  <div class="para">{{ $d['text'] ?? $d['summary'] ?? '' }}</div>
</div>

<!-- resources/views/pdf/blocks/experience.blade.php -->
<div class="section">
  <div class="section-title">EXPERIENCE</div>
  @foreach(($d['items'] ?? []) as $job)
    @php
      $line1 = $job['role'] ?? $job['title'] ?? '';
      $line2 = trim(($job['company'] ?? '').(isset($job['organization'])?' • '.$job['organization']:''));
      $loc   = $job['location'] ?? '';
      $dates = trim(($job['start_date'] ?? '').' – '.($job['end_date'] ?? 'Present'));
    @endphp
    <div class="row">
      <div class="col-8">
        <div class="job-title"><strong>{{ $line1 }}</strong>{!! $line1 && $line2 ? ' at ' : '' !!}<span class="company">{{ $line2 }}</span>@if($loc) • {{ $loc }}@endif</div>
      </div>
      <div class="col-4 right dates">{{ $dates }}</div>
    </div>
    @if(!empty($job['bullets']))
      <ul class="bullet">
        @foreach($job['bullets'] as $bl) @if($bl)<li>{{ $bl }}</li>@endif @endforeach
      </ul>
    @elseif(!empty($job['description']))
      <div class="para">{{ $job['description'] }}</div>
    @endif
  @endforeach
</div>

<!-- resources/views/pdf/blocks/fallback.blade.php -->
@if(!empty($d))
  <div class="section">
    <div class="section-title">{{ strtoupper($type ?? 'SECTION') }}</div>
    <div class="para">
      {{ is_string($d) ? $d : strip_tags(json_encode($d)) }}
    </div>
  </div>
@endif