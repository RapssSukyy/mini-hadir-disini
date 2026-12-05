@if (session('success'))
    <div class="flash flash-success" role="status">
        <x-icon name="check" />
        <span>{{ session('success') }}</span>
    </div>
@endif
@if ($errors->any())
    <div class="flash flash-error" role="alert">
        <x-icon name="alert" />
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
