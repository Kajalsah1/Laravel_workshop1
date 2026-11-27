@csrf

<div class="mb-3">
    <label class="form-label">Full name</label>
    <input type="text" name="name" class="form-control"
           value="{{ old('name', $student->name ?? '') }}">
    @error('name') <div class="text-danger">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Email</label>
    <input type="email" name="email" class="form-control"
           value="{{ old('email', $student->email ?? '') }}">
    @error('email') <div class="text-danger">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Phone</label>
    <input type="text" name="phone" class="form-control"
           value="{{ old('phone', $student->phone ?? '') }}">
    @error('phone') <div class="text-danger">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Address</label>
    <textarea name="address" class="form-control">{{ old('address', $student->address ?? '') }}</textarea>
    @error('address') <div class="text-danger">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Date of birth</label>
    <input type="date" name="date_of_birth" class="form-control"
           value="{{ old('date_of_birth', isset($student) ? $student->date_of_birth->format('Y-m-d') : '') }}">
    @error('date_of_birth') <div class="text-danger">{{ $message }}</div> @enderror
</div>

<button type="submit" class="btn btn-primary">Save</button>
<a href="{{ route('students.index') }}" class="btn btn-secondary">Cancel</a>
