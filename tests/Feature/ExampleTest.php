<?php
use Core\Authenticator;

test('if the email addresse is valid ', function () {
    $email = 'zaki@zaki.com';
    $result = new Authenticator();
    expect($result->login($email))->toBe('zaki@zaki.com');
});
