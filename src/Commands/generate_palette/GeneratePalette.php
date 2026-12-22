<?php

/*
 *
 * GeneratePalette.php
 * -----------------------------------
 * Copyright (c) 2026 Andrea Peverelli
 * License: GPL-3.0
 * -----------------------------------
 *
 * PHX-CLI Generate Palette command handler.
 *
 */

namespace AndreaPeverelli\PhxCli\Commands;

use AndreaPeverelli\PhxCli\Utils;
use AndreaPeverelli\PhxCli\Help;

trait GeneratePalette
{
	use Utils;
	use Help;

	private const GENERATE_PALETTE_COMMAND = "generate:palette";
	private const GENERATE_PALETTE_DESCRIPTION =
		"Generates OkLch/sRGB/Display P3/Rec. 2020 tonal palettes using HCT Material You core palette based on an Hex source color.";

	private static function getGeneratePaletteArguments(bool $help = false): array|int
	{
		if($help) $project_root = "";
			else if(is_int($project_root = static::getProjectRoot())) return $project_root;

		return [
			"--source-color" => [
				"help" => "HEX_SOURCE_COLOR",
				"format" => "#hhhhhh",
			],
/*			"--output-theme" => [
				"$project_root/palette-theme.css",
				"help" => "OUTPUT_THEME_FILE",
				"optional" => true,
				"sanitizer" => "file-path",
      ],*/
			"--output-utilities" => [
				"$project_root/palette-utilities.css",
				"help" => "OUTPUT_UTILITIES_FILE",
				"optional" => true,
				"sanitizer" => "file-path",
			],
			"--verbose" => [false, "optional" => true],
		];
	}

	private const GENERATE_PALETTE_CLI_CONFIGS = [
//		["argument" => "output-theme", "config" => "theme-path"],
		["argument" => "output-utilities", "config" => "utilities-path"],
	];

	private static function generatePalette(array &$argv): int
	{
		if($exit = static::loadCliConfigs(argv: $argv, configs: self::GENERATE_PALETTE_CLI_CONFIGS)) return $exit;
		$arguments = static::getCommandArguments(argv: $argv, arguments: static::getGeneratePaletteArguments());

		GeneratePaletteService::checkDependencies(verbose: $arguments["verbose"]);

		$core_palette = GeneratePaletteService::generateCorePalette(arguments: $arguments);
		$tonal_palettes = GeneratePaletteService::generateTonalPalettes(core_palette: $core_palette, verbose: $arguments["verbose"]);
		$states_palette = GeneratePaletteService::bakeColorStates(tonal_palettes: $tonal_palettes, verbose: $arguments["verbose"]);
		GeneratePaletteService::writeTheme(arguments: $arguments, palette: array_merge($tonal_palettes, ["states" => $states_palette]));

		static::writeCliConfigs(arguments: $arguments, configs: self::GENERATE_PALETTE_CLI_CONFIGS);

		static::successMessage(message: "Theme generated in", output: $arguments["output-theme"]);
		static::successMessage(message: "Utilities generated in", output: $arguments["output-utilities"]);

		return 0;
	}
}
