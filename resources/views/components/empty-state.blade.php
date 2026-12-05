@props(['icon', 'heading'])
<div class="empty-state">
    <span class="icon-tile"><x-icon :name="$icon" /></span>
    <strong>{{ $heading }}</strong>
    <p>{{ $slot }}</p>
</div>
