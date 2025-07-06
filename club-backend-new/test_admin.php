<?php

require __DIR__ . '/vendor/autoload.php';

use Illuminate\Database\Capsule\Manager as Capsule;

// Create a new database connection instance
$capsule = new Capsule;

$capsule->addConnection([
    'driver' => 'sqlite',
    'database' => __DIR__ . '/database/database.sqlite',
    'prefix' => '',
]);

$capsule->setAsGlobal();
$capsule->bootEloquent();

try {
    // Check if users table exists and get admin users
    $users = $capsule->table('users')->where('is_admin', 1)->get();
    
    echo "Admin users found: " . count($users) . "\n";
    
    foreach ($users as $user) {
        echo "- {$user->name} ({$user->email}) - Admin: " . ($user->is_admin ? 'Yes' : 'No') . "\n";
    }
    
    // Check total users
    $totalUsers = $capsule->table('users')->count();
    echo "\nTotal users: {$totalUsers}\n";
    
    // Check if we have any users at all
    if ($totalUsers === 0) {
        echo "No users found. Creating admin user...\n";
        
        $capsule->table('users')->insert([
            'name' => 'Admin User',
            'email' => 'admin@club.com',
            'password' => password_hash('admin123', PASSWORD_DEFAULT),
            'is_admin' => 1,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        
        echo "Admin user created: admin@club.com / admin123\n";
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
