<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FormORM CRUD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="row g-4">
        <div class="col-md-5">
            <div class="card shadow-sm p-4">
                <h4 class="mb-3">Add Record</h4>

                @if (session('status'))
                    <div class="alert alert-success">{{ session('status') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form id="crudForm" action="{{ route('form.store') }}" method="POST" novalidate>
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" placeholder="Enter name (letters only)">
                        <small class="text-danger d-block" id="nameError"></small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email (@gmail.com)</label>
                        <input type="text" name="email" id="email" class="form-control" value="{{ old('email') }}" placeholder="user123@gmail.com">
                        <small class="text-danger d-block" id="emailError"></small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" id="password" class="form-control" placeholder="Min 8 chars, A-Z, 0-9, special char">
                        <small class="text-danger d-block" id="passwordError"></small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Phone Number (10-digit Indian)</label>
                        <input type="text" name="phonenumber" id="phonenumber" maxlength="10" class="form-control" value="{{ old('phonenumber') }}" placeholder="9876543210">
                        <small class="text-danger d-block" id="phoneError"></small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label d-block">Gender</label>
                        @foreach (['Male', 'Female', 'Other'] as $g)
                            <div class="form-check form-check-inline">
                                <input class="form-check-input gender-radio" type="radio" name="gender" id="gender_{{ $g }}" value="{{ $g }}" {{ old('gender') === $g ? 'checked' : '' }}>
                                <label class="form-check-label" for="gender_{{ $g }}">{{ $g }}</label>
                            </div>
                        @endforeach
                        <div><small class="text-danger d-block" id="genderError"></small></div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label d-block">Hobby (Select at least one)</label>
                        @foreach (['Reading', 'Coding', 'Music', 'Sports'] as $h)
                            <div class="form-check form-check-inline">
                                <input class="form-check-input hobby-checkbox" type="checkbox" name="hobby[]" id="hobby_{{ $h }}" value="{{ $h }}" {{ is_array(old('hobby')) && in_array($h, old('hobby')) ? 'checked' : '' }}>
                                <label class="form-check-label" for="hobby_{{ $h }}">{{ $h }}</label>
                            </div>
                        @endforeach
                        <div><small class="text-danger d-block" id="hobbyError"></small></div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Submit</button>
                </form>
            </div>
        </div>

        <div class="col-md-7">
            <div class="card shadow-sm p-4">
                <h4 class="mb-3">Saved Records</h4>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle">
                        <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Gender</th>
                            <th>Hobby</th>
                            <th>Action</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse ($records as $item)
                            <tr>
                                <td>{{ $item->id }}</td>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->email }}</td>
                                <td>{{ $item->phonenumber }}</td>
                                <td>{{ $item->gender }}</td>
                                <td>{{ $item->hobby }}</td>
                                <td class="text-nowrap">
                                    <a href="{{ route('form.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                    <a href="{{ route('form.delete', $item->id) }}" class="btn btn-danger btn-sm" onclick="return confirm('Delete this record?')">Delete</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">No records found.</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('crudForm');
    const nameInput = document.getElementById('name');
    const emailInput = document.getElementById('email');
    const passwordInput = document.getElementById('password');
    const phoneInput = document.getElementById('phonenumber');

    nameInput.addEventListener('input', function () {
        this.value = this.value.replace(/[0-9]/g, '');
        document.getElementById('nameError').textContent = '';
    });

    emailInput.addEventListener('input', function () {
        document.getElementById('emailError').textContent = '';
    });

    passwordInput.addEventListener('input', function () {
        document.getElementById('passwordError').textContent = '';
    });

    phoneInput.addEventListener('input', function () {
        this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);
        document.getElementById('phoneError').textContent = '';
    });

    form.addEventListener('submit', function (e) {
        let isValid = true;

        const nameVal = nameInput.value.trim();
        const emailVal = emailInput.value.trim();
        const passwordVal = passwordInput.value;
        const phoneVal = phoneInput.value.trim();
        const genderChecked = document.querySelector('.gender-radio:checked');
        const hobbyCheckedCount = document.querySelectorAll('.hobby-checkbox:checked').length;

        document.getElementById('nameError').textContent = '';
        document.getElementById('emailError').textContent = '';
        document.getElementById('passwordError').textContent = '';
        document.getElementById('phoneError').textContent = '';
        document.getElementById('genderError').textContent = '';
        document.getElementById('hobbyError').textContent = '';

        const nameRegex = /^[A-Za-z\s]+$/;
        if (nameVal.length < 2 || nameVal.length > 50 || !nameRegex.test(nameVal)) {
            document.getElementById('nameError').textContent = 'Name must be 2-50 letters only (no numbers).';
            isValid = false;
        }

        const gmailRegex = /^[A-Za-z0-9._%+\-]+@gmail\.com$/i;
        if (!gmailRegex.test(emailVal)) {
            document.getElementById('emailError').textContent = 'Enter a valid @gmail.com email address.';
            isValid = false;
        }

        const passwordRegex = /^(?=.*[A-Z])(?=.*[0-9])(?=.*[^A-Za-z0-9]).{8,}$/;
        if (!passwordRegex.test(passwordVal)) {
            document.getElementById('passwordError').textContent = 'Password must be at least 8 chars with 1 capital letter, 1 number, and 1 special character.';
            isValid = false;
        }

        const indianPhoneRegex = /^[6-9]\d{9}$/;
        if (!indianPhoneRegex.test(phoneVal)) {
            document.getElementById('phoneError').textContent = 'Enter a valid 10-digit Indian mobile number (starts with 6-9, digits only).';
            isValid = false;
        }

        if (!genderChecked) {
            document.getElementById('genderError').textContent = 'Please select a gender.';
            isValid = false;
        }

        if (hobbyCheckedCount < 1) {
            document.getElementById('hobbyError').textContent = 'Please select at least one hobby.';
            isValid = false;
        }

        if (!isValid) {
            e.preventDefault();
        }
    });
});
</script>
</body>
</html>