@include('errors.layout', [
    'statusCode' => 419,
    'errorTitle' => 'Session expired',
    'errorMessage' => 'Your form session timed out for security reasons.',
    'errorHint' => 'Go back, refresh the page, and submit your request again.',
])