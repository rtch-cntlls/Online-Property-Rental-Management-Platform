@include('errors.layout', [
    'statusCode' => 503,
    'errorTitle' => 'Scheduled maintenance in progress',
    'errorMessage' => 'We are briefly updating the platform to keep bookings and listings running smoothly.',
    'errorHint' => 'Please check back shortly.',
])