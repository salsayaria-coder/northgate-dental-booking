<?php

namespace App\Http\Requests;

use App\Models\Appointment;
use Carbon\Carbon;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreAppointmentRequest extends FormRequest
{
    /**
     * The booking form is public — anyone may submit it.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            // Digits, spaces and common phone punctuation, 7–20 digits total.
            'phone' => ['required', 'string', 'max:30', 'regex:/^\+?[0-9][0-9\s\-\().]{6,25}$/'],
            'service' => ['required', Rule::in(Appointment::SERVICES)],
            'preferred_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'preferred_time' => ['required', 'date_format:H:i'],
            'message' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * Cross-field check: the requested time must fall inside the clinic's
     * opening hours for the chosen date's weekday (closed on Sundays).
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($validator->errors()->hasAny(['preferred_date', 'preferred_time'])) {
                return; // Base rules failed — no point checking hours.
            }

            $weekday = Carbon::parse($this->input('preferred_date'))->isoWeekday();
            $hours = Appointment::OPENING_HOURS[$weekday] ?? null;

            if ($hours === null) {
                $validator->errors()->add('preferred_date', 'We are closed on Sundays — please pick another day.');

                return;
            }

            $time = $this->input('preferred_time');

            if ($time < $hours[0] || $time >= $hours[1]) {
                $validator->errors()->add(
                    'preferred_time',
                    "On that day we're open {$hours[0]}–{$hours[1]}. Please choose a time within those hours.",
                );
            }
        });
    }

    public function messages(): array
    {
        return [
            'phone.regex' => 'Please enter a valid phone number (digits, spaces and dashes are fine).',
            'preferred_date.after_or_equal' => 'Please choose today or a future date.',
            'service.in' => 'Please choose one of our listed services.',
        ];
    }
}
