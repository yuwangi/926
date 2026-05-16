<?php
namespace app\model;

class Role extends Base
{
    protected $table = 'asset_role';

    public function permissions()
    {
        return $this->belongsToMany(Permission::class, RolePermission::class, 'permission_id', 'role_id');
    }
}
