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
		string &$oklch,
		string &$srgb,
		array &$display_p3,
		array &$rec2020,
		array &$hct,
	): array
	{
		return [
			"oklch" => $oklch,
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

  final public static function writeTheme(array &$arguments, array $palette): void
  {

    // THEME

/*    $theme = "@theme {\n";

    foreach($palette as $color => $tones) {
      if($color === "states") break;

      foreach($tones as $tone => $values) {
        $theme .= "  --color-$color-$tone: " . $values["oklch"] . ";\n";
      }
    }

    $theme .= "}";

 		static::deleteFile(file_name: $arguments["output-theme"]);
		file_put_contents($arguments["output-theme"], $theme);
*/
    // UTILITIES

    $utilities = "";
    $modes = [
      "bg" => "background-color",
      "text" => "color",
      "fill" => "fill",
      "box-shadow-*" => "box-shadow",
    ];

    foreach($modes as $mode_name => $mode_property) {
      foreach(self::BASE_COLORS as $color) {
        foreach(self::ROLES_PROPERTIES["standard"] as $role_name => $role) {
          $role = $role["palette"];
          $role_name = str_replace("role", $color, $role_name);

          if($mode_name !== "box-shadow-*") {
            $utilities .=
              "@utility $mode_name-$role_name {\n  $mode_property: " .
              $palette[$color][$role["light"]["default-contrast"]]["oklch"] .
              ";\n  @variant dark {\n    $mode_property: " .
              $palette[$color][$role["dark"]["default-contrast"]]["oklch"] .
              ";\n  }\n  @variant contrast-more {\n    $mode_property: " .
              $palette[$color][$role["light"]["high-contrast"]]["oklch"] .
              ";\n  }\n  @variant dark:contrast-more {\n    $mode_property: " .
              $palette[$color][$role["dark"]["high-contrast"]]["oklch"] .
              ";\n  }\n}\n";
          } else {
            $utilities .=
              "@utility $mode_name-$role_name {\n  $mode_property: --value(inset 0 * 0 0 " .
              $palette[$color][$role["light"]["default-contrast"]]["oklch"] .
              ";\n  @variant dark {\n    $mode_property: --value(inset 0 * 0 0 " .
              $palette[$color][$role["dark"]["default-contrast"]]["oklch"] .
              ";\n  }\n  @variant contrast-more {\n    $mode_property: --value(inset 0 * 0 0 " .
              $palette[$color][$role["light"]["high-contrast"]]["oklch"] .
              ";\n  }\n  @variant dark:contrast-more {\n    $mode_property: --value(inset 0 * 0 0 " .
              $palette[$color][$role["dark"]["high-contrast"]]["oklch"] .
              ";\n  }\n}\n";
          }
        }
      }

      foreach(self::ROLES_PROPERTIES["special"] as $role_name => $role) {
          if($mode_name !== "box-shadow-*") {
            $utilities .=
              "@utility $mode_name-$role_name {\n  $mode_property: " .
              $palette[$role["base-color"]][$role["palette"]["light"]["default-contrast"]]["oklch"] .
              ");\n  @variant dark {\n    $mode_property: " .
              $palette[$role["base-color"]][$role["palette"]["light"]["default-contrast"]]["oklch"] .
              ");\n  }\n  @variant contrast-more {\n    $mode_property: " .
              $palette[$role["base-color"]][$role["palette"]["light"]["default-contrast"]]["oklch"] .
              ");\n  }\n  @variant dark:contrast-more {\n    $mode_property: " .
              $palette[$role["base-color"]][$role["palette"]["light"]["default-contrast"]]["oklch"] .
              ");\n  }\n}\n";
          } else {
            $utilities .=
              "@utility $mode_name-$role_name {\n  $mode_property: --value(inset 0 * 0 0 " .
              $palette[$role["base-color"]][$role["palette"]["light"]["default-contrast"]]["oklch"] .
              ");\n  @variant dark {\n    $mode_property: --value(inset 0 * 0 0 " .
              $palette[$role["base-color"]][$role["palette"]["light"]["default-contrast"]]["oklch"] .
              ");\n  }\n  @variant contrast-more {\n    $mode_property: --value(inset 0 * 0 0 " .
              $palette[$role["base-color"]][$role["palette"]["light"]["default-contrast"]]["oklch"] .
              ");\n  }\n  @variant dark:contrast-more {\n    $mode_property: --value(inset 0 * 0 0 " .
              $palette[$role["base-color"]][$role["palette"]["light"]["default-contrast"]]["oklch"] .
              ");\n  }\n}\n";
          }
      }

      $tones = ["008", "010", "016", "038"];

      foreach($palette["states"] as $background => $foregrounds) {
        foreach($foregrounds as $foreground => $values) {
          foreach($values["light"]["default"] as $index => $tone) {
            $tone_value = $tones[$index];

            if($mode_name !== "box-shadow-*") {
              $utilities .=
                "@utility $mode_name--$background--$foreground--$tone_value {\n  $mode_property: --value(inset 0 * 0 0 " .
                $tone["oklch"] .
                ");\n  @variant dark {\n    $mode_property: --value(inset 0 * 0 0 " .
                $values["dark"]["default"][$index]["oklch"] .
                ");\n  }\n  @variant contrast-more {\n    $mode_property: --value(inset 0 * 0 0 " .
                $values["light"]["high"][$index]["oklch"] .
                ");\n  }\n  @variant dark:contrast-more {\n    $mode_property: --value(inset 0 * 0 0 " .
                $values["dark"]["high"][$index]["oklch"] .
                ");\n  }\n}\n";
            } else {
              $utilities .=
                "@utility $mode_name--$background--$foreground--$tone_value {\n  $mode_property: " .
                $tone["oklch"] .
                ";\n  @variant dark {\n    $mode_property: " .
                $values["dark"]["default"][$index]["oklch"] .
                ";\n  }\n  @variant contrast-more {\n    $mode_property: " .
                $values["light"]["high"][$index]["oklch"] .
                ";\n  }\n  @variant dark:contrast-more {\n    $mode_property: " .
                $values["dark"]["high"][$index]["oklch"] .
                ";\n  }\n}\n";
            }
          }
        }
      }
    }

 		static::deleteFile(file_name: $arguments["output-utilities"]);
		file_put_contents($arguments["output-utilities"], $utilities);
 }

	final public static function writePalette(array &$arguments, array $palette): void
	{
		static::deleteFile(file_name: $arguments["output"]);
		file_put_contents($arguments["output"], json_encode($palette, JSON_PRETTY_PRINT));
	}
}
