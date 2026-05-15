<x-mail::message>
# New Inquiry Received

You have received a new inquiry from the website.

**Inquiry Details:**
- **Name:** {{ $inquiry->name }}
- **Email:** {{ $inquiry->email }}
- **Phone:** {{ $inquiry->phone }}
- **Subject:** {{ $inquiry->subject }}
- **Type:** {{ $inquiry->type }}

**Message:**
{{ $inquiry->message }}

@if($inquiry->budget)
- **Budget:** {{ $inquiry->budget }}
@endif

@if($inquiry->jewelry_type)
- **Jewelry Type:** {{ is_array($inquiry->jewelry_type) ? implode(', ', $inquiry->jewelry_type) : $inquiry->jewelry_type }}
@endif

<x-mail::button :url="route('admin.inquiries.show', $inquiry->id)">
View Inquiry
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
