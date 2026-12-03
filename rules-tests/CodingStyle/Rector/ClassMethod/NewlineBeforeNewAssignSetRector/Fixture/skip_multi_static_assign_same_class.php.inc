<?php

namespace Rector\Tests\CodingStyle\Rector\ClassMethod\NewlineBeforeNewAssignSetRector\Fixture;

function skipMultiStaticAssignSameClass()
{
    $autoloadChangedComposerFiles                          = PhpParserFixerProcessor::$autoloadChangedComposerFiles;
    PhpParserFixerProcessor::$autoloadChangedComposerFiles = [];
    PhpParserFixerProcessor::$projectBasePath              = null;
}
