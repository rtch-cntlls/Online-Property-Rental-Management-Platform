@include('errors.layout', [
    'statusCode' => 500,
    'errorTitle' => 'We hit a snag on our end',
    'errorMessage' => 'An internal server error prevented us from completing your request.',
    'errorHint' => 'Our team logs these events automatically—please try again in a few moments.',
])