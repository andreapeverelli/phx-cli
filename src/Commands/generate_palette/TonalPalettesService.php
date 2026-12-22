<?php

/*
 *
 * TonalPalettesService.php
 * -----------------------------------
 * Copyright (c) 2026 Andrea Peverelli
 * License: GPL-3.0
 * -----------------------------------
 *
 * PHX-CLI Generate Palette tonal palettes functionalities.
 *
 */

namespace AndreaPeverelli\PhxCli\Commands;

use AndreaPeverelli\PhxCli\Utils;

trait TonalPalettesService
{
	use Utils;

	final public static function generateTonalPalettes(array $core_palette, bool &$verbose): array
	{
		echo self::BOLD . "Generating OkLch/sRGB/Display P3/Rec. 2020 tonal palettes: " . self::RESET;

		$base_colors = array_merge(
			self::BASE_COLORS_PROPERTIES,
			[
				"primary" => [
					"hue" => $core_palette["a1"]["hue"],
					"chroma" => $core_palette["a1"]["chroma"],
				],
				"secondary" => [
					"hue" => $core_palette["a2"]["hue"],
					"chroma" => $core_palette["a2"]["chroma"],
				],
				"tertiary" => [
					"hue" => $core_palette["a3"]["hue"],
					"chroma" => $core_palette["a3"]["chroma"],
				],
				"neutral" => [
					"hue" => $core_palette["n1"]["hue"],
					"chroma" => $core_palette["n1"]["chroma"],
				],
				"variant" => [
					"hue" => $core_palette["n2"]["hue"],
					"chroma" => $core_palette["n2"]["chroma"],
				],
				"error" => [
					"hue" => $core_palette["error"]["hue"],
					"chroma" => $core_palette["error"]["chroma"],
				],
			],
		);

		$computed_palettes = json_decode(static::runCommand(
			command: "phx-tonal-palettes",
			stdin: json_encode($base_colors),
			get_output: true,
			verbose: $verbose,
		), true);

		$tonal_palettes = static::indexTonalPalettes(tonal_palettes: $computed_palettes);

		echo self::BOLD . self::GREEN . "SUCCESS\n\n" . self::RESET;

		return $tonal_palettes;
	}

	private static function indexTonalPalettes(array $tonal_palettes): array
	{
		$palette = [];

		foreach($tonal_palettes as $color => $tonal_palette) {
			$palette[$color] = [];

			foreach($tonal_palette as $i => $tone) {
				$palette[$color][self::TONES[$i]] = static::indexColor(
					oklch: $tone["oklch"],
					srgb: $tone["srgb"],
					display_p3: $tone["display-p3"],
					rec2020: $tone["rec2020"],
					hct: $tone["hct"],
				);
			}
		}

		return $palette;
	}
}
