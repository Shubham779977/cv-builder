<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title>Cover Letter</title>
	<style>
		/* 👇 Tumhara diya hua CSS yaha paste kar do */
		body { font-family: arial; }
		.cover-letter-wrap { padding: 20px; }
		/* ... baki sab CSS ... */
	</style>
</head>
<body>
	<div class="cover-letter-wrap">
		<div class="cover-letter-header">
			<div class="heading-letter">
				<h3 class="letter-title">{{ $coverLetter->name ?? 'Your Name' }}</h3>
				<p class="letter-desc">{{ $coverLetter->title ?? 'Job Title' }}</p>
				<ul class="shocial-link">
					<li class="shocial-item">
						<a href="tel:{{ $coverLetter->phone }}" style="background-image: url({{ public_path('imgs/phone.png') }});">Phone</a>
					</li>
					<li class="shocial-item">
						<a href="mailto:{{ $coverLetter->email }}" style="background-image: url({{ public_path('imgs/mail.png') }});">Email</a>
					</li>
					<li class="shocial-item">
						<a href="{{ $coverLetter->linkedin }}" style="background-image: url({{ public_path('imgs/link.png') }});">LinkedIn</a>
					</li>
					<li class="shocial-item">
						<a href="#" style="background-image: url({{ public_path('imgs/location.png') }});">{{ $coverLetter->location }}</a>
					</li>
				</ul>
			</div>
			<div class="letar-wrap-top">
				<div class="top-let-title">
				  <h4 class="let-tit">Cover Letter</h4>
				</div>
				<div class="let-tbody">
					<div class="body-top">
						<span class="body-top-title">{{ $coverLetter->hiring_manager }}</span>
						<span class="body-top-title">{{ $coverLetter->company }}</span>
						<span class="body-top-title">{{ $coverLetter->address }}</span>
						<span class="body-top-title">{{ $coverLetter->city_state_zip }}</span>
					</div>
					<div class="body-mid">
					  {!! $coverLetter->content !!}
					</div>
					<div class="body-bottom">
						<span>Sincerely,</span>						
						<span>{{ $coverLetter->name }}</span>
					</div>
				</div>
			</div>
		</div>
	</div>
</body>
</html>
