@include('errors.layout', [
    'statusCode' => 404,
    'errorTitle' => 'Page or residence not found',
    'errorMessage' => 'The link you followed may be broken, outdated, or the property listing may no longer be available.',
    'errorHint' => 'Check the URL or explore current listings on the marketplace.',
])