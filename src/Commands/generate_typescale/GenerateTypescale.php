<?php

/*
 *
 * GenerateTypescale.php
 * -----------------------------------
 * Copyright (c) 2026 Andrea Peverelli
 * License: GPL-3.0
 * -----------------------------------
 *
 * PHX-CLI Generate Typescale command handler.
 *
 */

namespace AndreaPeverelli\PhxCli\Commands;

use AndreaPeverelli\PhxCli\Utils;
use AndreaPeverelli\PhxCli\Help;

trait GenerateTypescale
{
    use Utils;
    use Help;

    private const GENERATE_TYPESCALE_COMMAND = "generate:typescale";
    private const GENERATE_TYPESCALE_DESCRIPTION
        = "Generate Material You based typescale.";

    private static function getGenerateTypescaleArguments(bool $help = false): array|int
    {
        if ($help) {
            $project_root = "";
        } elseif (is_int($project_root = static::getProjectRoot())) {
            return $project_root;
        }

        return [
//            "--font-name" => ["help" => "FONT_NAME"],
            "--input" => ["help" => "FONT_FILE", "sanitizer" => "file-path"],
            "--weight-axis" => [
                "wght",
                "help" => "WEIGHT_AXIS",
                "optional" => true,
            ],
/*            "--italic" => [
                "",
                "help" => "ITALIC_FONT_FILE",
                "optional" => true,
                "sanitizer" => "file-path",
            ],
            "--ofl" => ["help" => "OFL_FILE", "sanitizer" => "file-path"],
            "--support-font-name" => [
                "",
                "help" => "SUPPORT_FONT_NAME",
                "optional" => true,
            ],*/
            "--support-input" => [
                "",
                "help" => "SUPPORT_FONT_FILE",
                "optional" => true,
                "sanitizer" => "file-path",
//                "depends" => "support-font-name",
//                "required-if" => "support-font-name",
            ],
            "--support-weight-axis" => [
                "wght",
                "help" => "WEIGHT_AXIS",
                "optional" => true,
                "depends" => "support-input",
//                "depends" => "support-font-name",
            ],
/*            "--support-italic" => [
                "",
                "help" => "ITALIC_SUPPORT_FONT_FILE",
                "optional" => true,
                "sanitizer" => "file-path",
                "depends" => "support-font-name",
            ],
            "--support-ofl" => [
                "",
                "help" => "OFL_SUPPORT_FONT_FILE",
                "optional" => true,
                "sanitizer" => "file-path",
                "depends" => "support-font-name",
                "required-if" => "support-font-name",
            ],*/
            "--output" => [
                "$project_root/typescale-utilities.css",
                "help" => "OUTPUT_FILE",
                "optional" => true,
                "sanitizer" => "file-path",
            ],
            "--verbose" => [false, "optional" => true],
        ];
    }

    private const GENERATE_TYPESCALE_CLI_CONFIGS = [
        ["argument" => "output", "config" => "typescale-path"],
//        ["argument" => "font-name", "config" => "main-font-name"],
//        ["argument" => "support-font-name", "config" => "support-font-name"],
    ];

    private static function generateTypescale(array &$argv): int
    {
        if ($exit = static::loadCliConfigs(argv: $argv, configs: [self::GENERATE_TYPESCALE_CLI_CONFIGS[0]])) {
            return $exit;
        }
        $arguments = static::getCommandArguments(argv: $argv, arguments: static::getGenerateTypescaleArguments());

        GenerateTypescaleService::checkDependencies(verbose: $arguments["verbose"]);

        $font_metrics = GenerateTypescaleService::getFontMetrics(
            input: $arguments["input"],
            weight_axis: $arguments["weight-axis"],
            description: "Generating main font metrics:",
            verbose: $arguments["verbose"],
        );
        if ($arguments["support-input"] !== "") {
            $support_font_metrics = GenerateTypescaleService::getFontMetrics(
                input: $arguments["support-input"],
                weight_axis: $arguments["support-weight-axis"],
                description: "Generating support font metrics:",
                verbose: $arguments["verbose"],
            );
        }

        echo self::BOLD . "Generating typescales:\n" . self::RESET;

        $typescale = GenerateTypescaleService::generateHeadingTypescale(
//            font_name: $arguments["font-name"],
            font_metrics: $font_metrics,
//            italic: $arguments["italic"],
        );

//        $font_name = $arguments["support-input"] !== "" ? $arguments["support-font-name"] : $arguments["font-name"];
        $font_metrics = $arguments["support-input"] !== "" ? $support_font_metrics : $font_metrics;
//        $italic = $arguments["support-input"] !== "" ? $arguments["support-italic"] : $arguments["italic"];

        $typescale = array_merge($typescale, GenerateTypescaleService::generateSupportTypescale(
//            font_name: $font_name,
            font_metrics: $font_metrics,
//            italic : $italic,
        ));
        echo "\n";

        GenerateTypescaleService::writeTypescale(typescale: $typescale, output: $arguments["output"]);
//        GenerateTypescaleService::copyFonts(arguments: $arguments);

        static::writeCliConfigs(arguments: $arguments, configs: self::GENERATE_TYPESCALE_CLI_CONFIGS);

        static::successMessage(message: "Typescale generated in", output: $arguments["output"]);

        return 0;
    }
}
