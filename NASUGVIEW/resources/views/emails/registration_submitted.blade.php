<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>New Registration Submitted</title>
</head>
<body>
    <h2>New Event Registration Submitted</h2>
    <p><strong>Event ID:</strong> {{ $registration->event_id }}</p>
    <p><strong>Email:</strong> {{ $registration->email }}</p>
    <p><strong>Complete Name:</strong> {{ $registration->complete_name }}</p>
    <p><strong>Invited By:</strong> {{ $registration->invited_by }}</p>
    <p><strong>Sex:</strong> {{ $registration->sex }}</p>
    <p><strong>Age:</strong> {{ $registration->age }}</p>
    <p><strong>Social Classification:</strong> {{ $registration->social_classification }}</p>
    <p><strong>OFW:</strong> {{ $registration->is_ofw ? 'Yes' : 'No' }}</p>
    <p><strong>Residence:</strong> {{ $registration->residence }}</p>
    <p><strong>Business Name:</strong> {{ $registration->business_name }}</p>
    <p><strong>Business Address:</strong> {{ $registration->business_address }}</p>
    <p><strong>Position:</strong> {{ $registration->position }}</p>
    <p><strong>Position Other:</strong> {{ $registration->position_other }}</p>
    <p><strong>Contact Number:</strong> {{ $registration->contact_number }}</p>
    <p><strong>Ecommerce:</strong> {{ is_array($registration->ecommerce) ? implode(', ', $registration->ecommerce) : $registration->ecommerce }}</p>
    <p><strong>Ecommerce Other:</strong> {{ $registration->ecommerce_other }}</p>
    <p><strong>Question:</strong> {{ $registration->question }}</p>
</body>
</html>
