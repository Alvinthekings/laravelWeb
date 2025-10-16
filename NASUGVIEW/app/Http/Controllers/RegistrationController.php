<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Registration;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use App\Mail\RegistrationSubmitted;
use App\Mail\EventInviteMail;
use App\Models\Event;

class RegistrationController extends Controller
{
	public function store(Request $request)
	{
		$validator = Validator::make($request->all(), [
			'event_id' => 'required|integer',
			'email' => 'required|email',
			'complete_name' => 'required|string',
			'invited_by' => 'required|string',
			'sex' => 'required|string',
			'age' => 'required|integer',
			'social_classification' => 'required|string',
			'is_ofw' => 'required|boolean',
			'residence' => 'required|string',
			'business_name' => 'nullable|string',
			'business_address' => 'nullable|string',
			'position' => 'required|string',
			'position_other' => 'nullable|string',
			'contact_number' => 'required|string',
			'ecommerce' => 'required',
			'ecommerce_other' => 'nullable|string',
			'question' => 'nullable|string',
		]);

		if ($validator->fails()) {
			return response()->json([
				'success' => false,
				'message' => 'Validation failed',
				'errors' => $validator->errors(),
			], 422);
		}

		$registration = Registration::create($validator->validated());


		// Send email to the configured MAIL_FROM_ADDRESS (admin)
		$adminEmail = config('mail.from.address');
		if ($adminEmail) {
			Mail::to($adminEmail)->send(new RegistrationSubmitted($registration));
		}

		// Send event invite email to the registering user
		$event = Event::find($registration->event_id);
		if ($event && $registration->email) {
			Mail::to($registration->email)->send(new EventInviteMail($event, $registration));
		}

		return response()->json([
			'success' => true,
			'message' => 'Registration submitted successfully',
			'registration' => $registration,
		]);
	}
}
