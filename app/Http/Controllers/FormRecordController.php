<?php

namespace App\Http\Controllers;

use App\Models\FormRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class FormRecordController extends Controller
{
    public function index()
    {
        $records = FormRecord::latest()->get();
        return view('home', compact('records'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => ['required', 'string', 'min:2', 'max:50', 'regex:/^[A-Za-z\s]+$/'],
            'email'       => ['required', 'regex:/^[A-Za-z0-9._%+\-]+@gmail\.com$/i', 'unique:form_records,email'],
            'password'    => ['required', 'string', 'min:8', 'regex:/^(?=.*[A-Z])(?=.*[0-9])(?=.*[^A-Za-z0-9]).{8,}$/'],
            'phonenumber' => ['required', 'regex:/^[6-9][0-9]{9}$/', 'unique:form_records,phonenumber'],
            'gender'      => ['required', 'in:Male,Female,Other'],
            'hobby'       => ['required', 'array', 'min:1'],
            'hobby.*'     => ['string'],
        ], [
            'email.unique'       => 'This email is already registered.',
            'phonenumber.unique' => 'This phone number is already registered.',
            'password.regex'     => 'Password must be at least 8 chars with 1 capital letter, 1 number, and 1 special character.',
        ]);

        $record = new FormRecord();
        $record->name        = trim($validated['name']);
        $record->email       = trim($validated['email']);
        $record->password    = Hash::make($validated['password']);
        $record->phonenumber = $validated['phonenumber'];
        $record->gender      = $validated['gender'];
        $record->hobby       = implode(', ', $validated['hobby']);
        $record->save();

        return redirect()->route('form.index')->with('status', 'Record inserted successfully!');
    }

    public function edit(string $id)
    {
        $record = FormRecord::findOrFail($id);
        $selectedHobbies = array_map('trim', explode(',', $record->hobby));

        return view('editform', compact('record', 'selectedHobbies'));
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'name'        => ['required', 'string', 'min:2', 'max:50', 'regex:/^[A-Za-z\s]+$/'],
            'email'       => [
                'required',
                'regex:/^[A-Za-z0-9._%+\-]+@gmail\.com$/i',
                Rule::unique('form_records', 'email')->ignore($id),
            ],
            'password'    => ['required', 'string', 'min:8', 'regex:/^(?=.*[A-Z])(?=.*[0-9])(?=.*[^A-Za-z0-9]).{8,}$/'],
            'phonenumber' => [
                'required',
                'regex:/^[6-9][0-9]{9}$/',
                Rule::unique('form_records', 'phonenumber')->ignore($id),
            ],
            'gender'      => ['required', 'in:Male,Female,Other'],
            'hobby'       => ['required', 'array', 'min:1'],
            'hobby.*'     => ['string'],
        ], [
            'email.unique'       => 'This email is already registered.',
            'phonenumber.unique' => 'This phone number is already registered.',
            'password.regex'     => 'Password must be at least 8 chars with 1 capital letter, 1 number, and 1 special character.',
        ]);

        $record = FormRecord::findOrFail($id);
        $record->name        = trim($validated['name']);
        $record->email       = trim($validated['email']);
        $record->password    = Hash::make($validated['password']);
        $record->phonenumber = $validated['phonenumber'];
        $record->gender      = $validated['gender'];
        $record->hobby       = implode(', ', $validated['hobby']);
        $record->save();

        return redirect()->route('form.index')->with('status', 'Record updated successfully!');
    }

    public function destroy(string $id)
    {
        $record = FormRecord::findOrFail($id);
        $record->delete();

        return redirect()->route('form.index')->with('status', 'Record deleted successfully!');
    }
}