<?php
namespace app\controller;

use app\service\CommonService;

class Common extends Base
{
    protected $commonService;

    public function __construct(CommonService $commonService)
    {
        $this->commonService = $commonService;
    }

    public function types()
    {
        return $this->success($this->commonService->getAssetTypes());
    }

    public function brands()
    {
        return $this->success($this->commonService->getAssetBrands());
    }

    public function locations()
    {
        return $this->success($this->commonService->getAssetLocations());
    }

    public function statuses()
    {
        return $this->success($this->commonService->getAssetStatuses());
    }
    
    public function departments()
    {
        return $this->success($this->commonService->getDepartments());
    }
}
