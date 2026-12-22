<?php

/*
 *
 * GeneratePaletteService.php
 * -----------------------------------
 * Copyright (c) 2026 Andrea Peverelli
 * License: GPL-3.0
 * -----------------------------------
 *
 * PHX-CLI Generate Palette command functionalities.
 *
 */

namespace AndreaPeverelli\PhxCli\Commands;

use AndreaPeverelli\PhxCli\Utils;

final class GeneratePaletteService
{
	use Utils;
	use PaletteConstants;
	use CoreColorsService;
	use TonalPalettesService;
	use ColorStatesService;

	private function __construct() {}

	final public static function checkDependencies(bool &$verbose): void
	{
		static::runCommand(
			command: "phx-core-palette --version",
			verbose: $verbose,
			error_message: <<<OUTPUT
			PHX-CLI Generate Palette requires 'phx-core-palette' for HCT color space manipulation.

			For install instructions follow https://github.com/andreapeverelli/phx-core-palette/blob/main/README.md
			OUTPUT,
		);

		static::runCommand(
			command: "phx-tonal-palettes --version",
			verbose: $verbose,
			error_message: <<<OUTPUT
			PHX-CLI Generate Palette requires 'phx-tonal-palette' for HCT color space manipulation.

			For install instructions follow https://github.com/andreapeverelli/phx-tonal-palette/blob/main/README.md
			OUTPUT,
		);
	}

	private static function indexColor(
		array &$oklch,
		string &$srgb,
		array &$display_p3,
		array &$rec2020,
		array &$hct,
	): array
	{
		return [
			"oklch" => [
				"r" => $oklch[0],
				"g" => $oklch[1],
				"b" => $oklch[2],
			],
			"srgb" => $srgb,
			"display-p3" => [
				"r" => $display_p3[0],
				"g" => $display_p3[1],
				"b" => $display_p3[2],
			],
			"rec2020" => [
				"r" => $rec2020[0],
				"g" => $rec2020[1],
				"b" => $rec2020[2],
			],
			"hct" => [
				"h" => $hct[0],
				"c" => $hct[1],
				"t" => $hct[2],
			],
		];
	}

	final public static function writePalette(array &$arguments, array $palette): void
	{
		static::deleteFile(file_name: $arguments["output"]);
		file_put_contents($arguments["output"], json_encode($palette, JSON_PRETTY_PRINT));
	}
}
