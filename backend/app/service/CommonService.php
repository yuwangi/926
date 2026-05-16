<?php
namespace app\service;

use app\model\AssetType;
use app\model\AssetBrand;
use app\model\AssetLocation;
use app\model\AssetStatus;
use app\model\Department;

class CommonService
{
    public function getAssetTypes()
    {
        return AssetType::order('sort', 'asc')->select();
    }

    public function getAssetBrands()
    {
        return AssetBrand::order('sort', 'asc')->select();
    }

    public function getAssetLocations()
    {
        return AssetLocation::order('sort', 'asc')->select();
    }

    public function getAssetStatuses()
    {
        return AssetStatus::order('sort', 'asc')->select();
    }
    
    public function getDepartments()
    {
        return Department::order('sort', 'asc')->select();
    }
}
