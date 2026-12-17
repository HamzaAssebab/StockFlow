@props(['type' => 'primary', "dismissible" => "true"])

<div class="alert alert-{{ $type }} alert-dismissible fade show my-4">
    @if ($dismissible === "true")
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    @endif
    {{ $slot }}
</div>