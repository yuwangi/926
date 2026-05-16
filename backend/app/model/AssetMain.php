<?php
namespace app\model;

class AssetMain extends Base
{
    protected $table = 'asset_main';

    public function type()
    {
        return $this->belongsTo(AssetType::class, 'type_id');
    }

    public function brand()
    {
        return $this->belongsTo(AssetBrand::class, 'brand_id');
    }

    public function location()
    {
        return $this->belongsTo(AssetLocation::class, 'location_id');
    }

    public function status()
    {
        return $this->belongsTo(AssetStatus::class, 'status_id');
    }

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Scope for department filtering
    public function scopeDepartmentFilter($query)
    {
        $user = User::find(session('user_id'));
        if (!$user) return $query;

        // Normal user: only own assets
        if ($user->role_code == 'normal_user') {
            $query->where('user_id', $user->id);
        }
        
        // Department admin: only department assets
        if ($user->role_code == 'dept_admin') {
            $query->where('department_id', $user->department_id);
        }
        
        return $query;
    }
}
