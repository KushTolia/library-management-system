@csrf
<div class="row g-3">
    {{-- Name --}}
    <div class="col-md-6">
        <label for="name" class="form-label">Full Name</label>
        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $member->name ?? '') }}" required pattern="^[^0-9]+$" title="Name cannot contain numbers.">
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @else
            <div class="invalid-feedback">Please enter a valid name. Numbers are not allowed.</div>
        @enderror
    </div>

    {{-- Email --}}
    <div class="col-md-6">
        <label for="email" class="form-label">Email Address</label>
        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $member->email ?? '') }}" required>
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @else
            <div class="invalid-feedback">Please enter a valid email address.</div>
        @enderror
    </div>

    {{-- Phone Number --}}
    <div class="col-md-6">
        <label for="phone_number" class="form-label">Phone Number</label>
        <input type="tel" class="form-control @error('phone_number') is-invalid @enderror" id="phone_number" name="phone_number" value="{{ old('phone_number', $member->phone_number ?? '') }}" required pattern="^[0-9]{10,15}$" title="Phone number must be 10 to 15 digits.">
        @error('phone_number')
            <div class="invalid-feedback">{{ $message }}</div>
        @else
            <div class="invalid-feedback">Please enter a valid phone number (10-15 digits only).</div>
        @enderror
    </div>

    {{-- Address --}}
    <div class="col-md-6">
        <label for="address" class="form-label">Address</label>
        <input type="text" class="form-control @error('address') is-invalid @enderror" id="address" name="address" value="{{ old('address', $member->address ?? '') }}" required pattern=".*\D.*" title="Address cannot contain only numbers.">
        @error('address')
            <div class="invalid-feedback">{{ $message }}</div>
        @else
             <div class="invalid-feedback">Please enter a valid address. It must contain letters.</div>
        @enderror
    </div>

    {{-- City --}}
     <div class="col-md-6">
        <label for="city" class="form-label">City</label>
        <input type="text" class="form-control @error('city') is-invalid @enderror" id="city" name="city" value="{{ old('city', $member->city ?? '') }}" required pattern="^[^0-9]+$" title="City name cannot contain numbers.">
        @error('city')
            <div class="invalid-feedback">{{ $message }}</div>
        @else
            <div class="invalid-feedback">Please enter a valid city name. Numbers are not allowed.</div>
        @enderror
    </div>

    {{-- State --}}
    <div class="col-md-6">
        <label for="state" class="form-label">State</label>
        <input type="text" class="form-control @error('state') is-invalid @enderror" id="state" name="state" value="{{ old('state', $member->state ?? '') }}" required pattern="^[^0-9]+$" title="State name cannot contain numbers.">
        @error('state')
            <div class="invalid-feedback">{{ $message }}</div>
        @else
             <div class="invalid-feedback">Please enter a valid state name. Numbers are not allowed.</div>
        @enderror
    </div>

    {{-- Password --}}
    <div class="col-md-6">
        <label for="password" class="form-label">Password</label>
        <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" @if(!isset($member)) required @endif minlength="8">
        @if(isset($member))<small class="form-text text-muted">Leave blank to keep current password.</small>@endif
        @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
        @else
             <div class="invalid-feedback">Password must be at least 8 characters.</div>
        @enderror
    </div>

    {{-- Password Confirmation --}}
    <div class="col-md-6">
        <label for="password_confirmation" class="form-label">Confirm Password</label>
        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" @if(!isset($member)) required @endif>
        <div class="invalid-feedback">Passwords do not match.</div>
    </div>

    {{-- Borrowing Status Checkbox --}}
    <div class="col-12">
        <div class="form-check mt-2">
            <input type="hidden" name="can_borrow" value="0">
            <input class="form-check-input @error('can_borrow') is-invalid @enderror" type="checkbox" id="can_borrow" name="can_borrow" value="1"
                {{ old('can_borrow', $member->can_borrow ?? 1) == 1 ? 'checked' : '' }}>
            <label class="form-check-label" for="can_borrow">
                Allow this member to borrow books
            </label>
            @error('can_borrow')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>