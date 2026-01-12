<?php

namespace App\Models;

use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Client extends Model
{
    use SoftDeletes;
    //

    // ✅ Add all fields here to allow mass assignment
     use HasFactory;

    protected $fillable = [
        'client_name',
        'email',
        'password',
        'mobile',
        'address',
        'account_name',
        'account_number',
        'sort_code',
        'company_name',
        'official_website',
        'office_address',
        'company_contact_number',
    ];

    protected $hidden = [
        'password',
    ];

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

     /**
     * Automatically create user account when client is created
     */
    protected static function boot()
    {
        parent::boot();

        static::created(function ($client) {
           Log::info('Client created event fired for: ' . $client->email);

            // Create user account for this client
            $user = User::create([
                'name' => $client->client_name,
                'email' => $client->email,
                'password' => $client->password,
                'client_id' => $client->id,
            ]);

           Log::info('User created: ' . $user->email);

            // Assign 'client' role - WITH DEBUGGING
            $clientRole = Role::where('name', 'client')->first();

           Log::info('Client role found: ' . ($clientRole ? 'YES' : 'NO'));

            if ($clientRole) {
                $user->assignRole($clientRole);
                Log::info('Role assigned to user: ' . $user->getRoleNames()->implode(', '));
            } else {
                Log::error('Client role not found in database!');
            }

            Log::info('Client creation process completed');
        });

        static::updated(function ($client) {
            $user = User::where('client_id', $client->id)->first();
            if ($user) {
                if ($client->isDirty('email')) {
                    $user->email = $client->email;
                }
                if ($client->isDirty('client_name')) {
                    $user->name = $client->client_name;
                }
                $user->save();
            }
        });
    }
}
