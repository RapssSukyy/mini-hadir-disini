@props(['member'])
<div class="member-identity">
    <span class="member-initial" aria-hidden="true">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($member->name, 0, 1)) }}</span>
    <div><strong>{{ $member->name }}</strong><small>{{ $member->code }}</small></div>
</div>
