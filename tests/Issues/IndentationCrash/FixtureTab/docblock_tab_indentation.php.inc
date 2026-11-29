<?php

namespace Rector\Tests\Issues\IndentationCrash\FixtureTab;

final class DocblockTabIndentation
{
	/**
	 * Some information
	 * @param string $name
	 */
	public function run(string $name)
	{
		echo $name;
	}
}

?>
-----
<?php

namespace Rector\Tests\Issues\IndentationCrash\FixtureTab;

final class DocblockTabIndentation
{
	/**
	 * Some information
	 */
	public function run(string $name)
	{
		echo $name;
	}
}

?>
