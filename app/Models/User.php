<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasPermissions;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles, HasPermissions, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'username',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'two_factor_secret',
        'two_factor_recovery_codes',
        'two_factor_last_step',
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'two_factor_secret' => 'encrypted',
        'two_factor_recovery_codes' => 'encrypted:array',
        'two_factor_confirmed_at' => 'datetime',
        'two_factor_last_step' => 'integer',
        'email_verified_at' => 'datetime',
        'active_at' => 'datetime',
        'avatar' => 'array',
        'notif_setting' => 'array'
    ];

    public function hasTwoFactorAuthentication(): bool
    {
        return $this->two_factor_confirmed_at !== null && $this->two_factor_secret !== null;
    }

    public function hasBackendRole(): bool
    {
        return $this->hasRole(config('cmsConfig.module.user.auth.role_backend'));
    }

    public function canSignInToBackend(): bool
    {
        return $this->hasBackendRole() || $this->can('elections');
    }

    protected $appends = [
        'avatar_src',
        'is_online'
    ];

    public function userable()
    {
        return $this->morphTo();
    }

    public function session()
    {
        return $this->hasOne(UserSession::class, 'user_id');
    }

    public function profile()
    {
        return $this->hasOne(UserProfile::class, 'user_id');
    }

    public function logs()
    {
        return $this->hasMany(UserLog::class, 'user_id');
    }

    public function createBy()
    {
        return $this->find($this->created_by);
    }

    public function updateBy()
    {
        return $this->find($this->updated_by);
    }

    public function deleteBy()
    {
        return $this->find($this->deleted_by);
    }

    public function getAvatarSrcAttribute()
    {
        $photo = $this->avatar;

        $path = asset(config('cmsConfig.system.file.avatar.file'));
        if ($photo && isset($photo['filename']))
            $path = Storage::url(config('cmsConfig.system.file.avatar.path').$photo['filename']);

        return $path;
    }

    public function getIsOnlineAttribute()
    {
        return Cache::has('user-online-'.$this->id);
    }
}
