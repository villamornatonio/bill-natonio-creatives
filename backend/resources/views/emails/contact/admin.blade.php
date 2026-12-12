<h1>New website enquiry</h1>

<p><strong>Name:</strong> {{ $contactMessage->name }}</p>
<p><strong>Email:</strong> {{ $contactMessage->email }}</p>
@if ($contactMessage->phone)
    <p><strong>Phone:</strong> {{ $contactMessage->phone }}</p>
@endif
@if ($contactMessage->subject)
    <p><strong>Subject:</strong> {{ $contactMessage->subject }}</p>
@endif

<p><strong>Message:</strong></p>
<p style="white-space: pre-wrap;">{{ $contactMessage->message }}</p>

<p>This message is also available in the Filament admin inbox.</p>
