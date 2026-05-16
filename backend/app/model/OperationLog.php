<?php
namespace app\model;

class OperationLog extends Base
{
    protected $table = 'asset_operation_log';

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
