@csrf
<div class="row g-3">
    {{-- Title --}}
    <div class="col-12">
        <label for="title" class="form-label">Title</label>
        <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title"
            value="{{ old('title', $book->title ?? '') }}" required {{-- FIX: This pattern requires at least one non-numeric character --}} pattern=".*\D.*"
            title="The book title cannot contain only numbers.">
        @error('title')
            <div class="invalid-feedback">{{ $message }}</div>
        @else
            <div class="invalid-feedback">Please enter a valid title. It cannot contain only numbers.</div>
        @enderror
    </div>

    {{-- Author --}}
    <div class="col-md-6">
        <label for="author_id" class="form-label">Author</label>
        <select id="author_id" name="author_id" class="form-select @error('author_id') is-invalid @enderror" required>
            <option value="" disabled {{ old('author_id', $book->author_id ?? '') ? '' : 'selected' }}>Choose...
            </option>
            @foreach ($authors as $author)
                <option value="{{ $author->id }}"
                    {{ old('author_id', $book->author_id ?? '') == $author->id ? 'selected' : '' }}>
                    {{ $author->name }}
                </option>
            @endforeach
        </select>
        @error('author_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @else
            <div class="invalid-feedback">Please select an author.</div>
        @enderror
    </div>

    {{-- Genre --}}
    <div class="col-md-6">
        <label for="genre_id" class="form-label">Genre</label>
        <select id="genre_id" name="genre_id" class="form-select @error('genre_id') is-invalid @enderror" required>
            <option value="" disabled {{ old('genre_id', $book->genre_id ?? '') ? '' : 'selected' }}>Choose...
            </option>
            @foreach ($genres as $genre)
                <option value="{{ $genre->id }}"
                    {{ old('genre_id', $book->genre_id ?? '') == $genre->id ? 'selected' : '' }}>
                    {{ $genre->name }}
                </option>
            @endforeach
        </select>
        @error('genre_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @else
            <div class="invalid-feedback">Please select a genre.</div>
        @enderror
    </div>

    {{-- Publication Year --}}
    <div class="col-md-6">
        <label for="publication_year" class="form-label">Publication Year</label>
        <input type="number" class="form-control @error('publication_year') is-invalid @enderror" id="publication_year"
            name="publication_year" value="{{ old('publication_year', $book->publication_year ?? '') }}" required>
        @error('publication_year')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Total Copies --}}
    <div class="col-md-6">
        <label for="total_copies" class="form-label">Total Copies</label>
        <input type="number" class="form-control @error('total_copies') is-invalid @enderror" id="total_copies"
            name="total_copies" value="{{ old('total_copies', $book->total_copies ?? '') }}" required>
        @error('total_copies')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Cover Image --}}
    <div class="col-12">
        <label for="cover_image" class="form-label">Cover Image</label>
        <input 
            class="form-control @error('cover_image') is-invalid @enderror" 
            type="file" 
            id="cover_image" 
            name="cover_image" 
            accept="image/jpeg, image/png, image/gif"
            @if(!isset($book)) required @endif
        >
        @if(isset($book))
            <small class="form-text text-muted">Leave blank to keep the current image.</small>
        @endif
        {{-- FIX: Added an ID to the feedback div for easy targeting with JS --}}
        <div class="invalid-feedback" id="coverImageError">
            @error('cover_image')
                {{ $message }}
            @else
                Please select a valid cover image.
            @enderror
        </div>
    </div>
    
    {{-- Image Preview --}}
    <div class="col-12" id="image-preview-container">
        @if(isset($book) && $book->cover_image_path)
            <img id="image-preview" src="{{ asset('storage/' . $book->cover_image_path) }}" alt="Cover Preview" class="img-thumbnail mt-2" style="max-height: 200px;">
        @else
             <img id="image-preview" src="#" alt="Cover Preview" class="img-thumbnail mt-2 d-none" style="max-height: 200px;">
        @endif
    </div>
</div>
