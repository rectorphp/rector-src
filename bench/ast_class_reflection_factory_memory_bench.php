<?php

declare(strict_types=1);

/**
 * Memory benchmark for AstClassReflectionFactory::create() over many files.
 *
 * A worker process handles many files one after another. Every class a rule changes gets a class
 * reflection rebuilt from its node, and the factory remembers the last one per class to reuse it
 * between passes over the same file. This bench rebuilds the reflection of the first class of
 * every file under rules/, once per file and in file order, as a run that changes one class in
 * each file does, and reports the memory still held once all files are done.
 *
 * "held by factory" is what the garbage collector frees once the factory itself is dropped, so it
 * is the part only the factory keeps alive.
 *
 * Run on both branches to compare:
 *   php bench/ast_class_reflection_factory_memory_bench.php
 */

use PhpParser\Node\Stmt\Class_;
use PhpParser\Node\Stmt\Namespace_;
use PhpParser\NodeFinder;
use PhpParser\NodeTraverser;
use PhpParser\NodeVisitor\NameResolver;
use PhpParser\ParserFactory;
use PhpParser\PrettyPrinter\Standard;
use PHPStan\BetterReflection\Reflector\Reflector;
use PHPStan\Reflection\ClassReflectionFactory;
use Rector\Application\Provider\CurrentFileProvider;
use Rector\DependencyInjection\LazyContainerFactory;
use Rector\NodeTypeResolver\PHPStan\Scope\AstClassReflectionFactory;
use Rector\NodeTypeResolver\PHPStan\Scope\ScopeFactory;

require __DIR__ . '/../tests/bootstrap.php';

$rectorConfig = (new LazyContainerFactory())->create();
$rectorConfig->boot();

$scopeFactory = $rectorConfig->make(ScopeFactory::class);

// built by hand, so the bench holds the only reference and can drop it
$astClassReflectionFactory = new AstClassReflectionFactory(
    $rectorConfig->make(Reflector::class),
    $rectorConfig->make(ClassReflectionFactory::class),
    $rectorConfig->make(Standard::class),
    $rectorConfig->make(CurrentFileProvider::class),
);

$parser = (new ParserFactory())->createForNewestSupportedVersion();
$nodeFinder = new NodeFinder();

$filePaths = [];
$directoryIterator = new RecursiveDirectoryIterator(__DIR__ . '/../rules', FilesystemIterator::SKIP_DOTS);
foreach (new RecursiveIteratorIterator($directoryIterator) as $fileInfo) {
    if ($fileInfo->getExtension() === 'php') {
        $filePaths[] = $fileInfo->getPathname();
    }
}

sort($filePaths);

gc_collect_cycles();
$startMemory = memory_get_usage();

$classCount = 0;
foreach ($filePaths as $filePath) {
    $nodes = $parser->parse((string) file_get_contents($filePath)) ?? [];
    $nodes = (new NodeTraverser(new NameResolver()))->traverse($nodes);

    $namespace = $nodeFinder->findFirstInstanceOf($nodes, Namespace_::class);
    $class = $nodeFinder->findFirstInstanceOf($nodes, Class_::class);
    if (! $namespace instanceof Namespace_ || ! $class instanceof Class_ || $class->isAnonymous()) {
        continue;
    }

    $scope = $scopeFactory->createFromFile($filePath)
        ->enterNamespace((string) $namespace->name);

    // two passes over the same file: the second one is served from the factory
    $astClassReflectionFactory->create($class, $scope);
    $astClassReflectionFactory->create($class, $scope);

    ++$classCount;
}

unset($nodes, $namespace, $class, $scope);

gc_collect_cycles();
$endMemory = memory_get_usage();

unset($astClassReflectionFactory);
gc_collect_cycles();
$droppedMemory = memory_get_usage();

printf("Classes:           %d (one per file)\n", $classCount);
printf("Memory growth:     %.2f MB\n", ($endMemory - $startMemory) / 1024 / 1024);
printf("Held by factory:   %.2f MB\n", ($endMemory - $droppedMemory) / 1024 / 1024);
printf("Per class:         %.1f KB\n", ($endMemory - $droppedMemory) / 1024 / max(1, $classCount));
