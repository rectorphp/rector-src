<?php

namespace Rector\Tests\CodeQuality\Rector\FunctionLike\SimplifyUselessVariableRector\Fixture;

final class NotUsedInFinally
{
    public function handle($request, $next)
    {
        try {
            $response = $next($request);
            return $response;
        } finally {
            $this->logger->info('Request handled');
        }
    }
}

?>
-----
<?php

namespace Rector\Tests\CodeQuality\Rector\FunctionLike\SimplifyUselessVariableRector\Fixture;

final class NotUsedInFinally
{
    public function handle($request, $next)
    {
        try {
            return $next($request);
        } finally {
            $this->logger->info('Request handled');
        }
    }
}

?>
