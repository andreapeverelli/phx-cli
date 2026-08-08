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

namespace AndreaPeverelli\PhxCli;

final class GeneratePaletteService
{
	use Utils;

	private function __construct() {}

	private const THEMES = ["light", "dark"];
	private const CONTRASTS = ["default", "high"];
	private const OPACITIES = [0.08, 0.1, 0.16, 0.38];
	private const TONES = [0, 4, 6, 10, 12, 17, 20, 22, 24, 30, 40, 50, 60, 70, 80, 87, 90, 92, 94, 95, 96, 98, 99, 100];

	private const BASE_COLORS = [
		"primary",
		"secondary",
		"tertiary",
		"error",

		"red",
		"orange",
		"yellow",
		"green",
		"cyan",
		"blue",
		"indigo",
		"violet",

		"grey",
		"brown",
		"pink",
		"magenta",
		"fuchsia",
		"purple",
		"lightblue",
	];

	private const ROLES_PROPERTIES = [
		"standard" => [
			"role" => [
				"palette" => [
					"light" => [
						"default-contrast" => 40,
						"high-contrast" => 20,
					],
					"dark" => [
						"default-contrast" => 80,
						"high-contrast" => 95,
					],
				],
				"background-of" => ["on-role"],
			],
			"on-role" => [
				"palette" => [
					"light" => [
						"default-contrast" => 100,
						"high-contrast" => 100,
					],
					"dark" => [
						"default-contrast" => 20,
						"high-contrast" => 0,
					],
				],
				"background-of" => [],
			],
			"role-container" => [
				"palette" => [
					"light" => [
						"default-contrast" => 90,
						"high-contrast" => 30,
					],
					"dark" => [
						"default-contrast" => 30,
						"high-contrast" => 80,
					],
				],
				"background-of" => ["on-role-container"],
			],
			"on-role-container" => [
				"palette" => [
					"light" => [
						"default-contrast" => 30,
						"high-contrast" => 100,
					],
					"dark" => [
						"default-contrast" => 90,
						"high-contrast" => 0,
					],
				],
				"background-of" => [],
			],
			"role-fixed" => [
				"palette" => [
					"light" => [
						"default-contrast" => 90,
						"high-contrast" => 30,
					],
					"dark" => [
						"default-contrast" => 90,
						"high-contrast" => 90,
					],
				],
				"background-of" => ["on-role-fixed", "on-role-fixed-variant"],
			],
			"on-role-fixed" => [
				"palette" => [
					"light" => [
						"default-contrast" => 10,
						"high-contrast" => 100,
					],
					"dark" => [
						"default-contrast" => 10,
						"high-contrast" => 0,
					],
				],
				"background-of" => [],
			],
			"role-fixed-dim" => [
				"palette" => [
					"light" => [
						"default-contrast" => 80,
						"high-contrast" => 20,
					],
					"dark" => [
						"default-contrast" => 80,
						"high-contrast" => 80,
					],
				],
				"background-of" => ["on-role-fixed", "on-role-fixed-variant"],
			],
			"on-role-fixed-variant" => [
				"palette" => [
					"light" => [
						"default-contrast" => 30,
						"high-contrast" => 100,
					],
					"dark" => [
						"default-contrast" => 30,
						"high-contrast" => 0,
					],
				],
				"background-of" => [],
			],
		],
		"special" => [
			"inverse-primary" => [
				"base-color" => "primary",
				"palette" => [
					"light" => [
						"default-contrast" => 80,
						"high-contrast" => 80,
					],
					"dark" => [
						"default-contrast" => 40,
						"high-contrast" => 20,
					],
				],
				"background-of" => [],
			],
			"surface" => [
				"base-color" => "neutral",
				"palette" => [
					"light" => [
						"default-contrast" => 98,
						"high-contrast" => 98,
					],
					"dark" => [
						"default-contrast" => 6,
						"high-contrast" => 6,
					],
				],
				"background-of" => ["on-surface", "surface-tint", "role"],
			],
			"on-surface" => [
				"base-color" => "neutral",
				"palette" => [
					"light" => [
						"default-contrast" => 10,
						"high-contrast" => 0,
					],
					"dark" => [
						"default-contrast" => 90,
						"high-contrast" => 100,
					],
				],
				"background-of" => [],
			],
			"surface-variant" => [
				"base-color" => "variant",
				"palette" => [
					"light" => [
						"default-contrast" => 90,
						"high-contrast" => 90,
					],
					"dark" => [
						"default-contrast" => 30,
						"high-contrast" => 30,
					],
				],
				"background-of" => ["on-surface-variant", "surface-tint", "role"],
			],
			"on-surface-variant" => [
				"base-color" => "variant",
				"palette" => [
					"light" => [
						"default-contrast" => 30,
						"high-contrast" => 0,
					],
					"dark" => [
						"default-contrast" => 80,
						"high-contrast" => 100,
					],
				],
				"background-of" => [],
			],
			"surface-container-highest" => [
				"base-color" => "neutral",
				"palette" => [
					"light" => [
						"default-contrast" => 90,
						"high-contrast" => 90,
					],
					"dark" => [
						"default-contrast" => 22,
						"high-contrast" => 22,
					],
				],
				"background-of" => ["on-surface", "surface-tint", "role"],
			],
			"surface-container-high" => [
				"base-color" => "neutral",
				"palette" => [
					"light" => [
						"default-contrast" => 92,
						"high-contrast" => 92,
					],
					"dark" => [
						"default-contrast" => 17,
						"high-contrast" => 17,
					],
				],
				"background-of" => ["on-surface", "surface-tint", "role"],
			],
			"surface-container" => [
				"base-color" => "neutral",
				"palette" => [
					"light" => [
						"default-contrast" => 94,
						"high-contrast" => 94,
					],
					"dark" => [
						"default-contrast" => 12,
						"high-contrast" => 12,
					],
				],
				"background-of" => ["on-surface", "surface-tint", "role"],
			],
			"surface-container-low" => [
				"base-color" => "neutral",
				"palette" => [
					"light" => [
						"default-contrast" => 96,
						"high-contrast" => 96,
					],
					"dark" => [
						"default-contrast" => 10,
						"high-contrast" => 100,
					],
				],
				"background-of" => ["on-surface", "surface-tint", "role"],
			],
			"surface-container-lowest" => [
				"base-color" => "neutral",
				"palette" => [
					"light" => [
						"default-contrast" => 100,
						"high-contrast" => 100,
					],
					"dark" => [
						"default-contrast" => 4,
						"high-contrast" => 4,
					],
				],
				"background-of" => ["on-surface", "surface-tint", "role"],
			],
			"inverse-surface" => [
				"base-color" => "neutral",
				"palette" => [
					"light" => [
						"default-contrast" => 20,
						"high-contrast" => 20,
					],
					"dark" => [
						"default-contrast" => 90,
						"high-contrast" => 90,
					],
				],
				"background-of" => ["inverse-on-surface", "inverse-primary"],
			],
			"inverse-on-surface" => [
				"base-color" => "neutral",
				"palette" => [
					"light" => [
						"default-contrast" => 95,
						"high-contrast" => 100,
					],
					"dark" => [
						"default-contrast" => 20,
						"high-contrast" => 0,
					],
				],
				"background-of" => [],
			],
			"surface-tint" => [
				"base-color" => "primary",
				"palette" => [
					"light" => [
						"default-contrast" => 40,
						"high-contrast" => 20,
					],
					"dark" => [
						"default-contrast" => 80,
						"high-contrast" => 95,
					],
				],
				"background-of" => [],
			],
			"surface-tint-color" => [
				"base-color" => "primary",
				"palette" => [
					"light" => [
						"default-contrast" => 40,
						"high-contrast" => 20,
					],
					"dark" => [
						"default-contrast" => 80,
						"high-contrast" => 95,
					],
				],
				"background-of" => [],
			],
			"outline" => [
				"base-color" => "variant",
				"palette" => [
					"light" => [
						"default-contrast" => 50,
						"high-contrast" => 20,
					],
					"dark" => [
						"default-contrast" => 60,
						"high-contrast" => 95,
					],
				],
				"background-of" => [],
			],
			"outline-variant" => [
				"base-color" => "variant",
				"palette" => [
					"light" => [
						"default-contrast" => 80,
						"high-contrast" => 30,
					],
					"dark" => [
						"default-contrast" => 30,
						"high-contrast" => 80,
					],
				],
				"background-of" => [],
			],
			"background" => [
				"base-color" => "neutral",
				"palette" => [
					"light" => [
						"default-contrast" => 98,
						"high-contrast" => 98,
					],
					"dark" => [
						"default-contrast" => 6,
						"high-contrast" => 6,
					],
				],
				"background-of" => ["on-background", "role"],
			],
			"on-background" => [
				"base-color" => "neutral",
				"palette" => [
					"light" => [
						"default-contrast" => 10,
						"high-contrast" => 0,
					],
					"dark" => [
						"default-contrast" => 90,
						"high-contrast" => 100,
					],
				],
				"background-of" => [],
			],
			"surface-bright" => [
				"base-color" => "neutral",
				"palette" => [
					"light" => [
						"default-contrast" => 98,
						"high-contrast" => 98,
					],
					"dark" => [
						"default-contrast" => 24,
						"high-contrast" => 24,
					],
				],
				"background-of" => ["on-surface", "surface-tint", "role"],
			],
			"surface-dim" => [
				"base-color" => "neutral",
				"palette" => [
					"light" => [
						"default-contrast" => 87,
						"high-contrast" => 87,
					],
					"dark" => [
						"default-contrast" => 6,
						"high-contrast" => 6,
					],
				],
				"background-of" => ["on-surface", "surface-tint", "role"],
			],
			"scrim" => [
				"base-color" => "neutral",
				"palette" => [
					"light" => [
						"default-contrast" => 0,
						"high-contrast" => 0,
					],
					"dark" => [
						"default-contrast" => 0,
						"high-contrast" => 0,
					],
				],
				"background-of" => [],
			],
			"shadow" => [
				"base-color" => "neutral",
				"palette" => [
					"light" => [
						"default-contrast" => 0,
						"high-contrast" => 0,
					],
					"dark" => [
						"default-contrast" => 0,
						"high-contrast" => 0,
					],
				],
				"background-of" => [],
			],
		],
	];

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
			command: "phx-tonal-palette --version",
			verbose: $verbose,
			error_message: <<<OUTPUT
			PHX-CLI Generate Palette requires 'phx-tonal-palette' for HCT color space manipulation.

			For install instructions follow https://github.com/andreapeverelli/phx-tonal-palette/blob/main/README.md
			OUTPUT,
		);
	}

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

	final public static function generateTonalPalettes(array $core_palette, bool &$verbose): array
	{
		echo BOLD . "Generating sRGB/Display P3/Rec. 2020 tonal palettes:\n" . RESET;

		$base_colors = [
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

			// rainbow colors
			// #ff0000
			"red" => ["hue" => 27.41, "chroma" => 113.36],
			// #ff7f00
			"orange" => ["hue" => 52.033, "chroma" => 69.146],
			// #ffff00
			"yellow" => ["hue" => 111.05, "chroma" => 75.504],
			// #00ff00
			"green" => ["hue" => 142.14, "chroma" => 108.41],
			// #00ffff
			"cyan" => ["hue" => 196.55, "chroma" => 58.964],
			// #0000ff
			"blue" => ["hue" => 282.76, "chroma" => 87.228],
			// #4b0082
			"indigo" => ["hue" => 310.96, "chroma" => 60.765],
			// #8f00ff
			"violet" => ["hue" => 308.56, "chroma" => 91.356],

			// other common colors
			// #808080
			"grey" => ["hue" => 209.54, "chroma" => 1.8977],
			// #a52a2a
			"brown" => ["hue" => 22.698, "chroma" => 66.983],
			// #ffc0cb
			"pink" => ["hue" => 6.3747, "chroma" => 25.466],
			// #ff00ff
			"magenta" => ["hue" => 334.63, "chroma" => 107.39],
			// #b300ff
			"fuchsia" => ["hue" => 317.98, "chroma" => 95.403],
			// #800080
			"purple" => ["hue" => 334.57, "chroma" => 70.266],
			// #0080ff
			"lightblue" => ["hue" => 263.87, "chroma" => 69.366],
		];

		foreach($base_colors as $name => $value) {
			$tonal_palettes[$name] = static::indexTonalPalette(tonal_palette: static::generateTonalPalette(
				name: $name,
				hue: $value["hue"],
				chroma: $value["chroma"],
				verbose: $verbose,
			));
		}

		return $tonal_palettes;
	}

	private static function generateTonalPalette(
		string $name,
		float $hue,
		float $chroma,
		bool &$verbose,
	): array
	{
		return json_decode(static::runCommand(
			description: " | $name:",
			get_output: true,
			command: <<<BASH
			phx-tonal-palette $hue $chroma
			BASH,
			verbose: $verbose,
		), true);
	}

	private static function indexTonalPalette(array $tonal_palette): array
	{
		$palette = [];
		foreach($tonal_palette["srgb"] as $i => $tone) {
			$palette[self::TONES[$i]] = static::indexColor(
				srgb: $tone,
				display_p3: $tonal_palette["display-p3"][$i]["coords"],
				rec2020: $tonal_palette["rec2020"][$i]["coords"],
				hct: $tonal_palette["hct"][$i]["coords"],
			);
		}

		return $palette;
	}

	final public static function bakeColorStates(array &$tonal_palettes, bool &$verbose): array
	{
		$color_states = [];
		foreach(self::BASE_COLORS as $base_color) {
			foreach(self::ROLES_PROPERTIES["standard"] as $role_name => $role) {
				static::bakeForegrounds(
					role_name: $role_name,
					role: $role,
					base_color: $base_color,
					tonal_palettes: $tonal_palettes,
					color_states: $color_states,
					verbose: $verbose,
				);
			}
		}

		foreach(self::ROLES_PROPERTIES["special"] as $role_name => $role) {
			static::bakeForegrounds(
				role_name: $role_name,
				role: $role,
				base_color: $role["base-color"],
				tonal_palettes: $tonal_palettes,
				color_states: $color_states,
				verbose: $verbose,
			);
		}

		return $color_states;
	}

	private static function bakeForegrounds(
		string &$role_name,
		array &$role,
		string &$base_color,
		array &$tonal_palettes,
		array &$color_states,
		bool &$verbose,
	): void
	{
		foreach($role["background-of"] as $foreground_role) {
			if(!str_contains($role_name, "role") && str_contains($foreground_role, "role")) {
				foreach(self::BASE_COLORS as $foreground_base_color) {
					static::bakeColorPalette(
						background_name: $role_name,
						background_base_color: $base_color,
						background_role: $role,
						foreground_name: $foreground_role,
						foreground_base_color: $foreground_base_color,
						foreground_role: self::ROLES_PROPERTIES["standard"][$foreground_role],
						tonal_palettes: $tonal_palettes,
						color_states: $color_states,
						verbose: $verbose,
					);
				}
			} else {
				static::bakeColorPalette(
					background_name: $role_name,
					background_base_color: $base_color,
					background_role: $role,
					foreground_name: $foreground_role,
					foreground_base_color: $base_color,
					foreground_role: self::ROLES_PROPERTIES[str_contains($role_name, "role") ? "standard" : "special"][$foreground_role],
					tonal_palettes: $tonal_palettes,
					color_states: $color_states,
					verbose: $verbose,
				);
			}
		}
	}

	private static function bakeColorPalette(
		string &$background_name,
		string &$background_base_color,
		array &$background_role,
		string &$foreground_name,
		string &$foreground_base_color,
		array $foreground_role,
		array &$tonal_palettes,
		array &$color_states,
		bool &$verbose,
	): void
	{
		$_background_name = str_replace("role", $background_base_color, $background_name);
		$_foreground_name = str_replace("role", $foreground_base_color, $foreground_name);
		foreach(self::THEMES as $theme) {
			foreach(self::CONTRASTS as $contrast) {
				$background =
					$tonal_palettes[$background_base_color][$background_role["palette"][$theme]["$contrast-contrast"]]["hct"];
				$foreground =
					$tonal_palettes[$foreground_base_color][$foreground_role["palette"][$theme]["$contrast-contrast"]]["hct"];

				static::bakeColor(
					background_name: $_background_name,
					background: $background,
					foreground_name: $_foreground_name,
					foreground: $foreground,
					theme: $theme,
					contrast: $contrast,
					color_states: $color_states,
					verbose: $verbose,
				);
			}
		}
	}

	private static function bakeColor(
		string &$background_name,
		array &$background,
		string &$foreground_name,
		array &$foreground,
		string &$theme,
		string &$contrast,
		array &$color_states,
		bool &$verbose,
	): void
	{
		$output = json_decode(static::runCommand(
			description: " | $background_name/$foreground_name/$theme/$contrast",
			command: "phx-color-states {$background["h"]} {$background["c"]} {$background["t"]} {$foreground["h"]} {$foreground["c"]} {$foreground["t"]}",
			get_output: true,
			verbose: $verbose,
		), true);

		foreach(self::OPACITIES as $i => $opacity) {
			$color_states[$background_name][$foreground_name][$theme][$contrast][$opacity] = static::indexColor(
				srgb: $output["srgb"][$i],
				display_p3: $output["display-p3"][$i]["coords"],
				rec2020: $output["rec2020"][$i]["coords"],
				hct: $output["hct"][$i]["coords"],
			);
		}
	}

	private static function indexColor(
		string &$srgb,
		array &$display_p3,
		array &$rec2020,
		array &$hct,
	): array
	{
		return [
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
