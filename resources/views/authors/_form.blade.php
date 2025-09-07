@csrf
<div class="row g-3">
    <div class="col-12">
        <label for="name" class="form-label">Author Name</label>
        <input
            type="text"
            class="form-control @error('name') is-invalid @enderror"
            id="name"
            name="name"
            value="{{ old('name', $author->name ?? '') }}"
            required
            {{-- FIX: This pattern now disallows any digits (0-9). --}}
            pattern="^[^0-9]+$"
            title="The author name cannot contain any numbers."
        >
        
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @else
            {{-- FIX: Updated the feedback message to match the new rule. --}}
            <div class="invalid-feedback">Please enter a valid author name. Numbers are not allowed.</div>
        @enderror
    </div>
</div>