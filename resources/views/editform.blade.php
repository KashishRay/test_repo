<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Record - FormORM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm p-4">
                <h4 class="mb-3">Edit Record #{{ $record->id }}</h4>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form id="editCrudForm" action="{{ route('form.update', $record->id) }}" method="POST" novalidate>
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" id="edit_name" class="form-control" value="{{ old('name', $record->name) }}" placeholder="Enter name (letters only)">
                        <small class="text-danger d-block" id="editNameError"></small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email (@gmail.com)</label>
                        <input type="text" name="email" id="edit_email" class="form-control" value="{{ old('email', $record->email) }}" placeholder="user123@gmail.com">
                        <small class="text-danger d-block" id="editEmailError"></small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" id="edit_password" class="form-control" placeholder="Min 8 chars, A-Z, 0-9, special char">
                        <small class="text-danger d-block" id="editPasswordError"></small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Phone Number (10-digit Indian)</label>
                        <input type="text" name="phonenumber" id="edit_phonenumber" maxlength="10" class="form-control" value="{{ old('phonenumber', $record->phonenumber) }}" placeholder="9876543210">
                        <small class="text-danger d-block" id="editPhoneError"></small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label d-block">Gender</label>
                        @php $currentGender = old('gender', $record->gender); @endphp
                        @foreach (['Male', 'Female', 'Other'] as $g)
                            <div class="form-check form-check-inline">
                                <input class="form-check-input edit-gender-radio" type="radio" name="gender" id="edit_gender_{{ $g }}" value="{{ $g }}" {{ $currentGender === $g ? 'checked' : '' }}>
                                <label class="form-check-label" for="edit_gender_{{ $g }}">{{ $g }}</label>
                            </div>
                        @endforeach
                        <div><small class="text-danger d-block" id="editGenderError"></small></div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label d-block">Hobby (Select at least one)</label>
                        @php $currentHobbies = old('hobby', $selectedHobbies); @endphp
                        @foreach (['Reading', 'Coding', 'Music', 'Sports'] as $h)
                            <div class="form-check form-check-inline">
                                <input class="form-check-input edit-hobby-checkbox" type="checkbox" name="hobby[]" id="edit_hobby_{{ $h }}" value="{{ $h }}" {{ in_array($h, $currentHobbies) ? 'checked' : '' }}>
                                <label class="form-check-label" for="edit_hobby_{{ $h }}">{{ $h }}</label>
                            </div>
                        @endforeach
                        <div><small class="text-danger d-block" id="editHobbyError"></small></div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success w-100">Update</button>
                        <a href="{{ route('form.index') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('editCrudForm');
    const nameInput = document.getElementById('edit_name');
    const emailInput = document.getElementById('edit_email');
    const passwordInput = document.getElementById('edit_password');
    const phoneInput = document.getElementById('edit_phonenumber');

    if (!form || !nameInput || !emailInput || !passwordInput || !phoneInput) {
        return;
    }

    nameInput.addEventListener('input', function () {
        this.value = this.value.replace(/[0-9]/g, '');
        document.getElementById('editNameError').textContent = '';
    });

    emailInput.addEventListener('input', function () {
        document.getElementById('editEmailError').textContent = '';
    });

    passwordInput.addEventListener('input', function () {
        document.getElementById('editPasswordError').textContent = '';
    });

    phoneInput.addEventListener('input', function () {
        this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);
        document.getElementById('editPhoneError').textContent = '';
    });

    form.addEventListener('submit', function (e) {
        let isValid = true;

        const nameVal = nameInput.value.trim();
        const emailVal = emailInput.value.trim();
        const passwordVal = passwordInput.value;
        const phoneVal = phoneInput.value.trim();
        const genderChecked = document.querySelector('.edit-gender-radio:checked');
        const hobbyCheckedCount = document.querySelectorAll('.edit-hobby-checkbox:checked').length;

        const nameError = document.getElementById('editNameError');
        const emailError = document.getElementById('editEmailError');
        const passwordError = document.getElementById('editPasswordError');
        const phoneError = document.getElementById('editPhoneError');
        const genderError = document.getElementById('editGenderError');
        const hobbyError = document.getElementById('editHobbyError');

        nameError.textContent = '';
        emailError.textContent = '';
        passwordError.textContent = '';
        phoneError.textContent = '';
        genderError.textContent = '';
        hobbyError.textContent = '';

        const nameRegex = /^[A-Za-z\s]+$/;
        if (nameVal.length < 2 || nameVal.length > 50 || !nameRegex.test(nameVal)) {
            nameError.textContent = 'Name must be 2-50 letters only (no numbers).';
            isValid = false;
        }

        const gmailRegex = /^[A-Za-z0-9._%+\-]+@gmail\.com$/i;
        if (!gmailRegex.test(emailVal)) {
            emailError.textContent = 'Enter a valid @gmail.com email address.';
            isValid = false;
        }

        const passwordRegex = /^(?=.*[A-Z])(?=.*[0-9])(?=.*[^A-Za-z0-9]).{8,}$/;
        if (!passwordRegex.test(passwordVal)) {
            passwordError.textContent = 'Password must be at least 8 chars with 1 capital letter, 1 number, and 1 special character.';
            isValid = false;
        }

        const indianPhoneRegex = /^[6-9]\d{9}$/;
        if (!indianPhoneRegex.test(phoneVal)) {
            phoneError.textContent = 'Enter a valid 10-digit Indian mobile number (starts with 6-9, digits only).';
            isValid = false;
        }

        if (!genderChecked) {
            genderError.textContent = 'Please select a gender.';
            isValid = false;
        }

        if (hobbyCheckedCount < 1) {
            hobbyError.textContent = 'Please select at least one hobby.';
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