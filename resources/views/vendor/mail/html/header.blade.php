@props(['url'])
<tr>
<td class="header">
<a href="{{ $url }}" style="display: inline-block;">
@if (isset($message) && is_file(public_path('images/mentionhub-logo-email.png')))
<img src="{{ $message->embed(public_path('images/mentionhub-logo-email.png')) }}" class="logo" alt="{{ trim($slot) }}" width="75" height="75">
@else
{!! $slot !!}
@endif
</a>
</td>
</tr>
