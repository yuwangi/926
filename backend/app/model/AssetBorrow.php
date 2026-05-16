<?php
namespace app\model;

class AssetBorrow extends Base
{
    protected $table = 'asset_borrow';

    public function asset()
    {
        return $this->belongsTo(AssetMain::class, 'asset_id');
    }

    public function borrower()
    {
        return $this->belongsTo(User::class, 'borrower_id');
    }
}
