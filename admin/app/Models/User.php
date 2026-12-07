<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    public const PREFIXES = ['Mr.', 'Mrs.', 'Ms.'];
    protected $fillable = [
       'name',
      'prefix',
        'email',
        'phone',
        'password',
        'role',
        'is_active',
        'account_type',
        'desk_number',
        'desk_count',
        'gstin',
        'billing_address',
        'notes',
        'joining_date',
        'last_date',
        'rent_amount',
        'auto_rent_gst',
        'documents',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'joining_date' => 'date:Y-m-d',
            'last_date' => 'date:Y-m-d',
            'rent_amount' => 'decimal:2',
            'auto_rent_gst' => 'boolean',
            'documents' => 'array',
        ];
    }

    /**
     * Get normalized documents attribute.
     */
    public function getDocumentsAttribute($value): array
    {
        if (is_null($value)) {
            return [];
        }
        $decoded = is_string($value) ? json_decode($value, true) : $value;
        return static::normalizeDocumentsArray($decoded ?? []);
    }

    /**
     * Static helper to normalize document structures recursively into flat arrays.
     */
    public static function normalizeDocumentsArray($docs): array
    {
        if (empty($docs)) {
            return [];
        }
        if (is_string($docs)) {
            $dec = json_decode($docs, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($dec)) {
                $docs = $dec;
            } else {
                $path = str_starts_with($docs, '/storage/') ? $docs : '/storage/' . ltrim($docs, '/');
                return [[
                    'id' => (string) \Illuminate\Support\Str::uuid(),
                    'type' => 'document',
                    'name' => basename($docs),
                    'path' => $path,
                ]];
            }
        }
        $flat = [];
        if (is_array($docs)) {
            foreach ($docs as $key => $val) {
                if (empty($val)) continue;
                if (is_string($val)) {
                    $path = str_starts_with($val, '/storage/') ? $val : '/storage/' . ltrim($val, '/');
                    $flat[] = [
                        'id' => (string) \Illuminate\Support\Str::uuid(),
                        'type' => is_string($key) ? $key : 'document',
                        'name' => basename($val),
                        'path' => $path,
                    ];
                } elseif (is_array($val)) {
                    if (isset($val['path']) && is_string($val['path'])) {
                        $path = str_starts_with($val['path'], '/storage/') ? $val['path'] : '/storage/' . ltrim($val['path'], '/');
                        $name = $val['name'] ?? basename($path);
                        if (!empty($path)) {
                            $flat[] = [
                                'id' => !empty($val['id']) ? (string) $val['id'] : (string) \Illuminate\Support\Str::uuid(),
                                'type' => $val['type'] ?? (is_string($key) ? $key : 'document'),
                                'name' => $name,
                                'path' => $path,
                            ];
                        }
                    } else {
                        foreach (static::normalizeDocumentsArray($val) as $sub) {
                            if (is_string($key) && ($sub['type'] === 'document' || empty($sub['type']))) {
                                $sub['type'] = $key;
                            }
                            $flat[] = $sub;
                        }
                    }
                }
            }
        }
        return array_values($flat);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function teamMembers(): HasMany
    {
        return $this->hasMany(TeamMember::class, 'company_user_id');
    }

    /**
     * Seat capacity for business accounts (1–20). Null for individuals (not used for capacity).
     * Company user does not consume a seat.
     */
    public function deskCapacity(): ?int
    {
        if (($this->account_type ?? 'individual') !== 'business') {
            return null;
        }

        return \App\Support\DeskCapacity::normalize($this->desk_count, true);
    }

    /**
     * Active (non-soft-deleted) team members under this company.
     */
    public function activeTeamMemberCount(): int
    {
        return $this->teamMembers()->count();
    }

    /**
     * @throws \Illuminate\Validation\ValidationException
     */
    public function assertCanAddTeamMembers(int $adding): void
    {
        \App\Support\DeskCapacity::assertCanAdd($this, $adding);
    }

    /**
     * Desk quantity for GST invoice line (business desk_count, else 1).
     */
    public function invoiceDeskQuantity(): int
    {
        if (($this->account_type ?? 'individual') === 'business') {
            return max(1, (int) ($this->deskCapacity() ?? 1));
        }

        return 1;
    }

    /**
     * Check if user has admin privileges (admin or superadmin).
     */
    public function isAdmin(): bool
    {
        return in_array($this->role, ['admin', 'superadmin'], true);
    }

    /**
     * Check if user is superadmin.
     */
    public function isSuperAdmin(): bool
    {
        return $this->role === 'superadmin';
    }
}
