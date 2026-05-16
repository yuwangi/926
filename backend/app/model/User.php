<?php
namespace app\model;

class User extends Base
{
    protected $table = 'asset_user';
    protected $hidden = ['password'];

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }
}
