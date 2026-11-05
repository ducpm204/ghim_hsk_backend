<?php

return [
    'name' => ['required' => 'Please enter a username.', 'min' => 'Username must contain at least 3 characters.', 'max' => 'Username must not exceed 255 characters.'],
    'email' => ['required' => 'Please enter an email address.', 'max' => 'Email address must not exceed 50 characters.', 'email' => 'Please enter a valid email address.', 'unique' => 'This email address has already been registered.'],
    'password' => ['required' => 'Please enter a password.', 'min' => 'Password must contain at least 8 characters.', 'max' => 'Password must not exceed 255 characters.'],
];
