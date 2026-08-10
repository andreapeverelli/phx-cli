<?php

/*
 *
 * CoreColorsService.php
 * -----------------------------------
 * Copyright (c) 2026 Andrea Peverelli
 * License: GPL-3.0
 * -----------------------------------
 *
 * PHX-CLI Generate Palette core colors functionalities.
 *
 */

namespace AndreaPeverelli\PhxCli\Commands;

use AndreaPeverelli\PhxCli\Utils;

trait CoreColorsService
{
	use Utils;

	final public static function generateCorePalette(array &$arguments): array
	{
		return json_decode(static::runCommand(
			description: ["Generating core palette:", "bold" => true, "new_line" => true],
			get_output: true,
			command: <<<BASH
			phx-core-palette "{$arguments["source-color"]}"
			BASH,
			verbose: $arguments["verbose"],
		), true);
	}
}
