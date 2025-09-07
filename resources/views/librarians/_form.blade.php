@csrf
<div class="row g-3">
    {{-- Name --}}
    <div class="col-md-6">
        <label for="name" class="form-label">Full Name</label>
        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $librarian->name ?? '') }}" required pattern="^[^0-9]+$" title="Name cannot contain numbers.">
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @else
            <div class="invalid-feedback">Please enter a valid name. Numbers are not allowed.</div>
        @enderror
    </div>

    {{-- Email --}}
    <div class="col-md-6">
        <label for="email" class="form-label">Email Address</label>
        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $librarian->email ?? '') }}" required>
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @else
            <div class="invalid-feedback">Please enter a valid email address.</div>
        @enderror
    </div>

    {{-- Phone Number --}}
    <div class="col-md-6">
        <label for="phone_number" class="form-label">Phone Number</label>
        <input type="tel" class="form-control @error('phone_number') is-invalid @enderror" id="phone_number" name="phone_number" value="{{ old('phone_number', $librarian->phone_number ?? '') }}" required pattern="^[0-9]{10,15}$" title="Phone number must be 10 to 15 digits.">
        @error('phone_number')
            <div class="invalid-feedback">{{ $message }}</div>
        @else
            <div class="invalid-feedback">Please enter a valid phone number (10-15 digits only).</div>
        @enderror
    </div>

    {{-- Address --}}
    <div class="col-md-6">
        <label for="address" class="form-label">Address</label>
        <input type="text" class="form-control @error('address') is-invalid @enderror" id="address" name="address" value="{{ old('address', $librarian->address ?? '') }}" required pattern=".*\D.*" title="Address cannot contain only numbers.">
        @error('address')
            <div class="invalid-feedback">{{ $message }}</div>
        @else
             <div class="invalid-feedback">Please enter a valid address. It must contain letters.</div>
        @enderror
    </div>

    {{-- City --}}
     <div class="col-md-6">
        <label for="city" class="form-label">City</label>
        <input type="text" class="form-control @error('city') is-invalid @enderror" id="city" name="city" value="{{ old('city', $librarian->city ?? '') }}" required pattern="^[^0-9]+$" title="City name cannot contain numbers.">
        @error('city')
            <div class="invalid-feedback">{{ $message }}</div>
        @else
            <div class="invalid-feedback">Please enter a valid city name. Numbers are not allowed.</div>
        @enderror
    </div>

    {{-- State --}}
    <div class="col-md-6">
        <label for="state" class="form-label">State</label>
        <input type="text" class="form-control @error('state') is-invalid @enderror" id="state" name="state" value="{{ old('state', $librarian->state ?? '') }}" required pattern="^[^0-9]+$" title="State name cannot contain numbers.">
        @error('state')
            <div class="invalid-feedback">{{ $message }}</div>
        @else
             <div class="invalid-feedback">Please enter a valid state name. Numbers are not allowed.</div>
        @enderror
    </div>

    {{-- Password --}}
    <div class="col-md-6">
        <label for="password" class="form-label">Password</label>
        <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" @if(!isset($librarian)) required @endif minlength="8">
        @if(isset($librarian))<small class="form-text text-muted">Leave blank to keep current password.</small>@endif
        @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
        @else
             <div class="invalid-feedback">Password must be at least 8 characters.</div>
        @enderror
    </div>

    {{-- Password Confirmation --}}
    <div class="col-md-6">
        <label for="password_confirmation" class="form-label">Confirm Password</label>
        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" @if(!isset($librarian)) required @endif>
        <div class="invalid-feedback">Passwords do not match.</div>
    </div>
</div>