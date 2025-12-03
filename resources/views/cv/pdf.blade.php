<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  {{-- Base CSS (fallback) --}}
  <style>
    html,body{ font-family: DejaVu Sans, Arial, sans-serif; color:#111; }
    .resume-page{ width:100%; }
    h1,h2{ margin:0 0 6px; }
    .section{ margin:12px 0 10px; }
    .muted{ color:#555; }
    .item{ margin:6px 0; }
    ul{ margin:4px 0 0 16px; }
  </style>

  {{-- Template CSS --}}
  @php
    $cssText = '';
    if (!empty($templateCssPath)) {
        try {
            $absolutePath = public_path(ltrim($templateCssPath, '/'));
            if (file_exists($absolutePath)) {
                $cssText = file_get_contents($absolutePath) ?: '';
            } elseif (Str::startsWith($templateCssPath, ['http://','https://'])) {
                $cssText = @file_get_contents($templateCssPath) ?: '';
            }
        } catch (\Throwable $e) {
            \Log::error("CSS load error: " . $e->getMessage());
        }
    }
  @endphp

  @if($cssText)
    <style>{!! $cssText !!}</style>
  @else
    <style>body::before { content:"NO CSS LOADED"; color:red; }</style>
  @endif
</head>
<body>
  @php($b = $cv->blocks ?? [])

  <div class="resume-page">

    {{-- Personal Details --}}
    @if(!empty($b['personal_details']))
      @php($pd = $b['personal_details'])
      <div class="section personal-details">
        <h1 class="cv-title sec-title-main">{{ $pd['full_name'] ?? ($pd[0] ?? '') }}</h1>
        <div class="muted ditaile-info-wrap">
          <div class="left">
            {{ $pd['email'] ?? ($pd[1] ?? '') }} <br>
            @if(!empty($pd['phone'] ?? ($pd[2] ?? '')))  {{ $pd['phone'] ?? $pd[2] }} @endif
          </div>
          <div class="right">
            {{ $pd['email'] ?? ($pd[3] ?? '') }} <br>
            @if(!empty($pd['location'] ?? ($pd[4] ?? ''))) {{ $pd['location'] ?? $pd[4] }} @endif
          </div>
        </div>
      </div>
    @endif

    {{-- Summary --}}
    @if(!empty($b['summary']))
      <div class="section">
        <h2 class="sec-title">Professional Summary</h2>
        <p>{!! nl2br(e($b['summary'][0] ?? $b['summary'])) !!}</p>
      </div>
    @endif

    {{-- Experience --}}
    @if(!empty($b['experience']))
     @php($exp = $b['experience'])
     <div class="sec-title-wrap">
          <div class="sec-title">
            EXPERIENCE
          </div>
          <div class="edu-det-wrap">
            <div class="left">
              <strong class="had-top">{{ $exp[0] ?? '' }}
              </strong>
            </div>
            <div class="right">{{ $exp[1] ?? '' }}

            </div>
          </div>
          <div class="edu-det-wrap">
            <div class="left">
              <span class="edu-det-2">{{ $exp[2] ?? '' }}</span>
            </div>
          </div>
          <ul class="skill-list">
            <li class="skill-item">{{ $exp[3] ?? '' }}</li>
          </ul>
        </div>
      {{-- <div class="section">
        <h2 class="sec-title">Experience</h2>
        <div class="item">
          <strong>{{ $exp[0] ?? '' }}</strong>— {{ $exp[1] ?? '' }}
          <span class="muted">
            ({{ ($exp[2] ?? '') . ' - ' . ($exp[3] ?? 'Present') }})
          </span>
        </div>
      </div> --}}
    @endif

    {{-- Employment --}}
    @if(!empty($b['employement']))
    @php($emp = $b['employement'])
     <div class="wrap-sec">
                <div class="sec-title-wrap">
                    <div class="sec-title">
                        EMPLOYMENT
                    </div>
                    <div class="edu-det-wrap">
                        <div class="left">
                            <strong class="had-top">{{ $emp[0] ?? '' }}
                            </strong>
                        </div>
                        <div class="right">{{ $emp[1] ?? '' }}

                        </div>
                    </div>
                    <div class="edu-det-wrap">
                        <div class="left">
                            <span class="edu-det-2" style="font-size: 14px; color: #000000; display: block;"
                                >{{ $emp[2] ?? '' }}</span>
                        </div>
                    </div>
                    <ul class="skill-list">
                        <li class="skill-item">{{ $emp[3] ?? '' }}</li>
                    </ul>
                            <strong class="had-top">{{ $emp[4] ?? '' }}
                                
                            </strong>
                        <div class="short-courses">
                            <div class="sh-cou-li-wrap">
                                <div class="sh-cou-li-item heading first-item">{{ $emp[5] ?? '' }}</div>
                                <div class="sh-cou-li-item secu-item">{{ $emp[6] ?? '' }}</div>
                                <div class="sh-cou-li-item three-item">{{ $emp[7] ?? '' }}</div>
                            </div>
                            <div class="sh-cou-li-wrap">
                                <div class="sh-cou-li-item heading first-item">{{ $emp[8] ?? '' }}</div>
                                <div class="sh-cou-li-item secu-item">{{ $emp[9] ?? '' }}</div>
                                <div class="sh-cou-li-item three-item">{{ $emp[10] ?? '' }}</div>
                            </div>
                            <div class="sh-cou-li-wrap">
                                <div class="sh-cou-li-item heading first-item">{{ $emp[11] ?? '' }}</div>
                                <div class="sh-cou-li-item secu-item">{{ $emp[12] ?? '' }}</div>
                                <div class="sh-cou-li-item three-item">{{ $emp[13] ?? '' }}</div>
                            </div>
                        </div>
                </div>
            </div>
      {{-- <div class="section">
        <h2 class="sec-title">Employment</h2>
        @foreach($b['employement'] as $job)
          <div class="item">
            <strong>{{ $job['title'] ?? ($job[0] ?? '') }}</strong>
            — {{ $job['company'] ?? ($job[1] ?? '') }}
            <span class="muted">
              ({{ ($job['from'] ?? ($job[2] ?? '')) . ' - ' . ($job['to'] ?? ($job[3] ?? 'Present')) }})
            </span>
          </div>
        @endforeach
      </div> --}}
    @endif

    {{-- Education --}}
    @if(!empty($b['education']))
     @php($ed = $b['education'])
     <div class="sec-title-wrap">
                    <h3 class="cv-section-title sec-title">Education</h3>
                    <div class="edu-row">
                        <div class="edu-det-wrap  experience-list-wrap cv-2 d-none-for-this">
                            <div class="left">
                                <span class="edu-degree had-top experience-title">{{ $ed[0] ?? '' }}</span>
                            </div>
                            <div class="right">
                                <span>{{ $ed[1] ?? '' }}</span>
                            </div>
                        </div>
                        <div class="edu-det-wrap">
                            <div class="left">
                                <span class="edu-det-2 cv-2 d-none-for-this">{{ $ed[2] ?? '' }}</span>
                                <span class="edu-det-2 cv-2 d-none-for-this">{{ $ed[3] ?? '' }}</span>
                                <ul class="experience-list d-none-for-this d-none-for-this-cv1">
                                    <li>{{ $ed[4] ?? '' }}
                                    </li>
                                    <li>{{ $ed[5] ?? '' }}</li>
                                    <li>{{ $ed[6] ?? '' }}</li>
                                </ul>
                                <ul class="experience-list style-2 d-none-for-this-cv1">
                                    <li>
                                        <h2 class="content-title black-color">{{ $ed[7] ?? '' }}</h2>
                                        <p class="content-desc">{{ $ed[8] ?? '' }}
                                        </p>
                                    </li>
                                    <li>
                                        <h2 class="content-title black-color">{{ $ed[9] ?? '' }}</h2>
                                        <p class="content-desc">{{ $ed[10] ?? '' }}
                                        </p>
                                    </li>
                                    <li>
                                        <h2 class="content-title black-color">{{ $ed[11] ?? '' }}</h2>
                                        <p class="content-desc">{{ $ed[12] ?? '' }}
                                        </p>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
      {{-- <div class="section">
        <h2 class="sec-title">Education</h2>
          <div class="item edu-det-wrap">
             <div class="left">
               <div class="had-top">
                <strong>{{ $ed[0] ?? '' }}</strong> — {{ $ed[1] ?? '' }}
              </div> 
            </div> 
            <div class="right">
               @if(!empty($ed[2]))
                <span class="muted">{{ $ed[2] }}</span> 
                @endif 
            </div> 
          </div> 
      </div>  --}}
    @endif

    {{-- Skills --}}
    @if(!empty($b['skills']))
    @php($skill = $b['skills'])
    <div class="sec-title-wrap" id="block-skills">
            <div class="sec-title">
              KEY SKILLS
            </div>
            <div class="edu-det-wrap">
              <div class="left">
                <strong class="had-top">{{ $skill[0] ?? '' }}

                </strong>
              </div>
            </div>
            <ul class="skill-list">
              <li class="skill-item">{{ $skill[1] ?? '' }}</li>
              <li class="skill-item">{{ $skill[2] ?? '' }}</li>
            </ul>
          </div>
     {{-- <div class="section">
       <h2 class="sec-title">Skills</h2>
        <ul class="skill-list">
           @foreach($b['skills'] as $s)
            @if(is_string($s) && trim($s) !== '')
             <li class="skill-item">{{ $s }}</li>
            @endif
          @endforeach
        </ul>
      </div> --}}
    @endif  

    {{-- Certificates --}}
    @if(!empty($b['certificates']))
    @php($cer = $b['certificates'])
    <div class="wrap-sec">
        <div class="sec-title-wrap">
          <div class="sec-title">
            CERTIFICATES AND SHORT COURSES
          </div>
        </div>
        <div class="short-courses">
          <div class="sh-cou-li-wrap">
            <div class="sh-cou-li-item first-item">{{ $cer[0] ?? '' }}</div>
            <div class="sh-cou-li-item secu-item">{{ $cer[1] ?? '' }}</div>
            <div class="sh-cou-li-item three-item">{{ $cer[2] ?? '' }}</div>
          </div>
          <div class="sh-cou-li-wrap">
            <div class="sh-cou-li-item first-item">{{ $cer[3] ?? '' }}</div>
            <div class="sh-cou-li-item secu-item">{{ $cer[4] ?? '' }}</div>
            <div class="sh-cou-li-item three-item">{{ $cer[5] ?? '' }}</div>
          </div>
          <div class="sh-cou-li-wrap">
            <div class="sh-cou-li-item first-item">{{ $cer[6] ?? '' }}</div>
            <div class="sh-cou-li-item secu-item">{{ $cer[7] ?? '' }}</div>
            <div class="sh-cou-li-item three-item">{{ $cer[8] ?? '' }}</div>
          </div>
        </div>
      </div>
      {{-- <div class="section">
        <h2 class="sec-title">Certificates</h2>
        <ul>
          @foreach($b['certificates'] as $c)
            @if(is_string($c)) <li>{{ $c }}</li>
            @elseif(is_array($c)) <li>{{ $c['name'] ?? '' }} ({{ $c['year'] ?? '' }})</li>
            @endif
          @endforeach
        </ul>
      </div> --}}
    @endif

    {{-- Co-Experience --}}
    @if(!empty($b['coexperience']))
    @php($coexp = $b['coexperience'])
    <div class="sec-title-wrap">
                    <h3 class="sec-title">
                        CO-CURRICULAR AND VOLUNTARY EXPERIENCE
                    </h3>

                    <div class="short-courses">
                        <div class="sh-cou-li-wrap">
                            <div class="sh-cou-li-item heading first-item">{{ $coexp[0] ?? '' }}</div>
                            <div class="sh-cou-li-item secu-item">{{ $coexp[1] ?? '' }}</div>
                            <div class="sh-cou-li-item three-item">{{ $coexp[2] ?? '' }}</div>
                        </div>
                        <div class="sh-cou-li-wrap">
                            <div class="sh-cou-li-item heading first-item">{{ $coexp[3] ?? '' }}</div>
                            <div class="sh-cou-li-item secu-item">{{ $coexp[4] ?? '' }}</div>
                            <div class="sh-cou-li-item three-item">{{ $coexp[5] ?? '' }}</div>
                        </div>
                        <div class="sh-cou-li-wrap">
                            <div class="sh-cou-li-item heading first-item">{{ $coexp[6] ?? '' }}</div>
                            <div class="sh-cou-li-item secu-item">{{ $coexp[7] ?? '' }}</div>
                            <div class="sh-cou-li-item three-item">{{ $coexp[8] ?? '' }}</div>
                        </div>
                    </div>
                </div>
      {{-- <div class="section">
        <h2 class="sec-title">Co-Experience</h2>
        @foreach($b['coexperience'] as $co)
          <div class="item">{{ is_string($co) ? $co : ($co['detail'] ?? '') }}</div>
        @endforeach
      </div> --}}
    @endif

    {{-- Professional Development --}}
    @if(!empty($b['profdevelopment']))
    @php($profdev = $b['profdevelopment'])
    <div class="wrap-sec">
                <div class="sec-title-wrap">
                    <h3 class="sec-title">
                        PROFESSIONAL DEVELOPMENT
                    </h3>
                </div>
                <div class="sh-cou-li-wrap">
                    <div class="sh-cou-li-item first-ite">{{ $profdev[0] ?? '' }}</div>
                    <div class="sh-cou-li-item secu-item">{{ $profdev[1] ?? '' }}</div>
                    <div class="sh-cou-li-item three-item">{{ $profdev[2] ?? '' }}</div>
                </div>
            </div>
      {{-- <div class="section">
        <h2 class="sec-title">Professional Development</h2>
        <ul>
          @foreach($b['profdevelopment'] as $dev)
            <li>{{ is_string($dev) ? $dev : ($dev['course'] ?? '') }}</li>  
          @endforeach
        </ul>
      </div> --}}
    @endif

    {{-- Memberships --}}
    @if(!empty($b['memberships']))
    @php($mem = $b['memberships'])
    <div class="sec-title-wrap">
                    <h3 class="sec-title">
                        PROFESSIONAL MEMBERSHIPS
                    </h3>
                    <div class="short-courses">
                        <div class="sh-cou-li-wrap">
                            <div class="sh-cou-li-item  first-item">{{ $mem[0] ?? '' }}</div>
                            <div class="sh-cou-li-item secu-item">{{ $mem[1] ?? '' }}</div>
                            <div class="sh-cou-li-item three-item">{{ $mem[2] ?? '' }}</div>
                        </div>

                    </div>
                </div>
      {{-- <div class="section">
        <h2 class="sec-title">Memberships</h2>
        <ul>
          @foreach($b['memberships'] as $m)
            <li>{{ is_string($m) ? $m : ($m['name'] ?? '') }}</li>
          @endforeach
        </ul>
      </div> --}}
    @endif

    {{-- Referees --}}
    @if(!empty($b['referees']))
    @php($referee = $b['referees'])
    <div class="sec-title-wrap">
                    <h3 class="sec-title">
                        REFEREES
                    </h3>
                    <div class="short-courses">
                        <div class="sh-cou-li-wrap">
                            <div class="sh-cou-li-item  first-item">{{ $referee[0] ?? '' }}</div>
                            <div class="sh-cou-li-item secu-item">{{ $referee[1] ?? '' }}</div>
                        </div>
                        <div class="sh-cou-li-wrap">
                            <div class="sh-cou-li-item  first-item">{{ $referee[2] ?? '' }}</div>
                            <div class="sh-cou-li-item secu-item">{{ $referee[3] ?? '' }}</div>
                        </div>
                        <div class="sh-cou-li-wrap">
                            <div class="sh-cou-li-item  first-item">{{ $referee[4] ?? '' }}</div>
                            <div class="sh-cou-li-item secu-item">{{ $referee[5] ?? ''}}</div>
                        </div>
                        <div class="sh-cou-li-wrap">
                            <div class="sh-cou-li-item  first-item">{{ $referee[6] ?? '' }}</div>
                            <div class="sh-cou-li-item secu-item">{{ $referee[7] ?? '' }}</div>
                        </div>
                        <div class="sh-cou-li-wrap">
                            <div class="sh-cou-li-item  first-item">{{ $referee[8] ?? '' }}</div>
                            <div class="sh-cou-li-item secu-item">{{ $referee[9] ?? '' }}</div>
                        </div>
                    </div>
                </div>
      {{-- <div class="section">
        <h2 class="sec-title">Referees</h2>
        <ul>
          @foreach($b['referees'] as $r)
            <li>{{ $r['name'] ?? ($r[0] ?? '') }} — {{ $r['contact'] ?? ($r[1] ?? '') }}</li>
          @endforeach
        </ul>
      </div> --}}
    @endif

    {{-- Additional Information --}}
    @if(!empty($b['additional_information']))
    @php($addinfo = $b['additional_information'])
    <h3 class="cv-section-title">Additional Information</h3>
            <div class="edu-row">
                <span class="edu-degree">{{ $addinfo[0] ?? '' }}</span> –
                <span class="edu-institute">{{ $addinfo[1] ?? '' }}</span>
                <span class="edu-duration">{{ $addinfo[2] ?? '' }}</span>
            </div>
      {{-- <div class="section">
        <h2 class="sec-title">Additional Information</h2>
        <ul>
          @foreach($b['additional_information'] as $a)
            <li>{{ is_string($a) ? $a : ($a['info'] ?? '') }}</li>
          @endforeach
        </ul>
      </div> --}}
    @endif

  </div> {{-- end resume-page --}}
</body>
</html>
