<?php
require __DIR__ . '/vendor/autoload.php';
use App\Models\User;
$email = 'khusnulkamila5@gmail.com';
$exists = User::where('email', $email)->exists();
echo $exists ? 'yes' : 'no';
