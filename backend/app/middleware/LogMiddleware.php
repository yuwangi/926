<?php
namespace app\middleware;

use app\service\OperationLogService;

class LogMiddleware
{
    protected $logService;
    
    public function __construct(OperationLogService $logService)
    {
        $this->logService = $logService;
    }
    
    public function handle($request, \Closure $next)
    {
        $response = $next($request);
        
        // Log sensitive operations (POST/PUT/DELETE)
        if ($request->isPost() || $request->isPut() || $request->isDelete()) {
            $url = $request->url();
            // Filter login/logout?
            
            $this->logService->log(
                $request->method(),
                $url,
                $response->getCode() == 200, // Assuming 200 is success
                $request->param(),
                null // Response data? Might be too large.
            );
        }
        
        return $response;
    }
}
