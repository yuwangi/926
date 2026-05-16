<?php
namespace app\exception;

use think\exception\Handle;
use think\Response;
use Throwable;

class ExceptionHandle extends Handle
{
    public function render($request, Throwable $e): Response
    {
        if ($e instanceof BusinessException) {
            return json([
                'code' => $e->getCode() ?: 500,
                'msg'  => $e->getMessage(),
                'data' => []
            ]);
        }

        // Other exceptions
        return parent::render($request, $e);
    }
}
