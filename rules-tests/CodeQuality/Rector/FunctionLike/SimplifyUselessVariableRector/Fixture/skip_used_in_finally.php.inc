<?php

namespace Rector\Tests\CodeQuality\Rector\FunctionLike\SimplifyUselessVariableRector\Fixture;

final class SkipUsedInFinally
{
    public function handle($request, $next)
    {
        $response = null;

        try {
            $response = $next($request);
            return $response;
        } finally {
            $this->logger->info('Request handled', ['status' => $response?->getStatusCode()]);
        }
    }
}
