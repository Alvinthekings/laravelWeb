<p>Here are the Zoom details for the event:</p>
<p><strong>Topic:</strong> {{ $event->title }}</p>
<p><strong>Time:</strong> {{ \Carbon\Carbon::parse($event->start_at)->format('M d, Y h:i A') }}</p>
<p><strong>Join Zoom Meeting:</strong> <a href="{{ $event->meeting_link }}">{{ $event->meeting_link }}</a></p>
<p><strong>Meeting ID:</strong> {{ $event->meeting_id ?? 'N/A' }}</p>
<p><strong>Passcode:</strong> {{ $event->passcode ?? 'N/A' }}</p>
<p>Please note that the Zoom meeting has a participant limit. If it's full and you can't get in, catch the live broadcast on our Facebook page.</p>
<p>See you there!</p>
<p>Best,<br>DTI Batangas</p>
