<?php
// Quick script to check DB data
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$user = App\Models\User::where('email', 'test@example.com')->first();
if ($user) {
    echo "User: " . $user->name . PHP_EOL;
    echo "Habits count: " . $user->habits()->count() . PHP_EOL;
    echo "Completions count: " . $user->completions()->count() . PHP_EOL;
    
    foreach ($user->habits as $h) {
        echo "  - " . $h->title . " (completions: " . $h->completions()->count() . ")" . PHP_EOL;
    }
} else {
    echo "No user found" . PHP_EOL;
}
