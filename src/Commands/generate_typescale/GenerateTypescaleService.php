<?php

/*
 *
 * GenerateTypescaleService.php
 * -----------------------------------
 * Copyright (c) 2026 Andrea Peverelli
 * License: GPL-3.0
 * -----------------------------------
 *
 * PHX-CLI Generate Typescale command functionalities.
 *
 */

namespace AndreaPeverelli\PhxCli\Commands;

use AndreaPeverelli\PhxCli\Utils;

final class GenerateTypescaleService
{
    use Utils;

    use TypescaleConstants;

    private function __construct() {}

    final public static function checkDependencies(bool &$verbose): void
    {
        static::runCommand(
            command: "phx-font-metrics --version",
            verbose: $verbose,
            error_message: <<<OUTPUT
			PHX-CLI Generate Typescale requires 'phx-font-metrics' for generating a Material You typescale.
			
			For install instructions follow https://github.com/andreapeverelli/phx-font-metrics/blob/main/README.md
			OUTPUT,
        );
    }

    final public static function getFontMetrics(
        string &$input,
        string &$weight_axis,
        string $description,
        bool &$verbose,
    ): array {
        $weight = self::REFERENCE["display"]["large"]["font_weight"]["regular"];

        return json_decode(static::runCommand(
            description: [$description, "bold" => true, "new_line" => true],
            command: "phx-font-metrics $input $weight_axis $weight",
            get_output: true,
            verbose: $verbose,
        ), true);
    }

    final public static function generateHeadingTypescale(
//      string &$font_name,
      array &$font_metrics,
//      string &$italic,
    ): array
    {
        $roles = ["display", "headline", "title"];
        $sub_roles = ["large", "medium", "small"];

        $typescale = static::generateTypescales(
//            font_name: $font_name,
            font_metrics: $font_metrics,
//            italic: $italic,
            roles: $roles,
            sub_roles: $sub_roles,
        );

//        $typescale["main-font-name"] = $font_name;
//        $typescale["main-italic"] = $italic;

        return $typescale;
    }

    final public static function generateSupportTypescale(
//      string &$font_name,
      array &$font_metrics,
//      string &$italic,
    ): array
    {
        $roles = ["body", "label"];
        $sub_roles = ["large", "medium", "small"];

        $typescale = static::generateTypescales(
//            font_name: $font_name,
            font_metrics: $font_metrics,
//            italic: $italic,
            roles: $roles,
            sub_roles: $sub_roles,
        );

//        $typescale["support-font-name"] = $font_name;
//        $typescale["support-italic"] = $italic;

        return $typescale;
    }

    private static function generateTypescales(
//        string &$font_name,
        array &$font_metrics,
//        string &$italic,
        array &$roles,
        array &$sub_roles,
    ): array {
        $typescale = [];
        foreach ($roles as $role) {
            foreach ($sub_roles as $sub_role) {
                $typescale[$role][$sub_role] = static::generateTypescale(
                    font_metrics: $font_metrics,
                    role: $role,
                    sub_role: $sub_role,
                );
            }
        }

        return $typescale;
    }

    private static function generateTypescale(array &$font_metrics, string &$role, string &$sub_role): array
    {
        echo self::BOLD . " | $role-$sub_role:" . self::RESET;

        $regular_weight = self::REFERENCE[$role][$sub_role]["font_weight"]["regular"];
        $emphasized_weight = self::REFERENCE[$role][$sub_role]["font_weight"]["emphasized"];

        if ($regular_weight === 400 && self::REFERENCE[$role][$sub_role]["font_size"] > 16) {
            $x_ratio = self::REFERENCE["x_ratio"]["400>16px"];
            $natural_line_ratio = self::REFERENCE["natural_line_ratio"]["400>16px"];
        } else {
            $x_ratio = self::REFERENCE["x_ratio"]["regular"];
            $natural_line_ratio = self::REFERENCE["natural_line_ratio"]["regular"];
        }

        if (self::REFERENCE[$role][$sub_role]["font_size"] > 16) {
            $avg_advance_ratio = self::REFERENCE["avg_advance_ratio"][">16px"]["regular"][$regular_weight];
        } else {
            $avg_advance_ratio = self::REFERENCE["avg_advance_ratio"]["<=16px"][$regular_weight];
        }

        $font_size = self::REFERENCE[$role][$sub_role]["font_size"] * $x_ratio / $font_metrics["x_ratio"];
        $line_height = self::REFERENCE[$role][$sub_role]["line_height"] * $natural_line_ratio / $font_metrics["natural_line_ratio"];
        $letter_spacing = self::REFERENCE[$role][$sub_role]["letter_spacing"] * $avg_advance_ratio / $font_metrics["advance_ratio"];

        echo self::BOLD . self::GREEN . "SUCCESS\n" . self::RESET;

        return [
            "font-size" => self::REFERENCE[$role][$sub_role]["font_size"],
            "font-weight" => [
                "regular" => $regular_weight,
                "emphasized" => $emphasized_weight,
            ],
            "line-height" => $line_height,
            "letter-spacing" => $letter_spacing,
        ];
    }

    final public static function writeTypescale(array &$typescale, string &$output): void
    {
        $utilities = "";

        foreach($typescale as $role => $sub_roles) {
          foreach($sub_roles as $sub_role => $properties) {
            $utilities .=
              "@utility $role-$sub_role {\n" .
              "  font-size: " . $properties["font-size"] . "px;\n" .
              "  font-weight: " . $properties["font-weight"]["regular"] . ";\n" .
              "  line-height: " . $properties["line-height"] . "px;\n" .
              "  letter-spacing: " . $properties["letter-spacing"] . "px;\n" .
              "}\n";

            $utilities .=
              "@utility $role-$sub_role-emphasized {\n" .
              "  font-size: " . $properties["font-size"] . "px;\n" .
              "  font-weight: " . $properties["font-weight"]["emphasized"] . ";\n" .
              "  line-height: " . $properties["line-height"] . "px;\n" .
              "  letter-spacing: " . $properties["letter-spacing"] . "px;\n" .
              "}\n";
          }
        }

        static::deleteFile(file_name: $output);
        file_put_contents($output, $utilities);
    }

/*    final public static function copyFonts(array &$arguments): void
    {
        echo self::BOLD . "Copying fonts assets: " . self::RESET;

        $project_root = static::getProjectRoot();

        $italic = $arguments["italic"];
        $ofl = $arguments["ofl"];
        $support_input = $arguments["support-input"];
        $support_italic = $arguments["support-italic"];
        $support_ofl = $arguments["support-ofl"];
        $verbose = $arguments["verbose"];

        $input_filename = pathinfo($arguments["input"])["basename"];
        if ($italic) {
            $italic_filename = pathinfo($italic)["basename"];
        }
        if ($ofl) {
            $ofl_filename = pathinfo($ofl)["basename"];
        }
        if ($support_input) {
            $support_input_filename = pathinfo($support_input)["basename"];
        }
        if ($support_italic) {
            $support_italic_filename = pathinfo($support_italic)["basename"];
        }
        if ($support_ofl) {
            $support_ofl_filename = pathinfo($support_ofl)["basename"];
        }

        $main_font_directory = "$project_root/public/fonts/{$arguments["font-name"]}";
        static::ensureDirectoryExists(directory: $main_font_directory, verbose: $verbose);

        if ($support_input !== "") {
            $support_font_directory = "$project_root/public/fonts/{$arguments["support-font-name"]}";
            static::ensureDirectoryExists(directory: $support_font_directory, verbose: $verbose);
        }

        static::runCommand(
            command: "cp \"{$arguments["input"]}\" \"$main_font_directory/$input_filename\"",
            verbose: $verbose,
        );
        if ($italic !== "") {
            static::runCommand(
                command: "cp \"$italic\" \"$main_font_directory/$italic_filename\"",
                verbose: $verbose,
            );
        }
        if ($ofl !== "") {
            static::runCommand(
                command: "cp \"$ofl\" \"$main_font_directory/$ofl_filename\"",
                verbose: $verbose,
            );
        }

        if ($support_input !== "") {
            static::runCommand(
                command: "cp \"$support_input\" \"$support_font_directory/$support_input_filename\"",
                verbose: $verbose,
            );
        }
        if ($support_italic !== "") {
            static::runCommand(
                command: "cp \"$support_italic\" \"$support_font_directory/$support_italic_filename\"",
                verbose: $verbose,
            );
        }
        if ($support_ofl !== "") {
            static::runCommand(
                command: "cp \"$support_ofl\" \"$support_font_directory/$support_ofl_filename\"",
                verbose: $verbose,
            );
        }

        echo self::BOLD . self::GREEN . "SUCCESS\n\n" . self::RESET;
    }*/
}
