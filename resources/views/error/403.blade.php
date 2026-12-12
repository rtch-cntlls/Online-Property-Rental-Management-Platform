@include('errors.layout', [
    'statusCode' => 403,
    'errorTitle' => 'Access restricted',
    'errorMessage' => 'You do not have permission to view or perform this action on your current account.',
    'errorHint' => 'Switch accounts or return to your available pages.',
])