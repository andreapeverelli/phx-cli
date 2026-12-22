<?php

/*
 *
 * ColorStatesService.php
 * -----------------------------------
 * Copyright (c) 2026 Andrea Peverelli
 * License: GPL-3.0
 * -----------------------------------
 *
 * PHX-CLI Generate Palette color states functionalities
 *
 */

namespace AndreaPeverelli\PhxCli\Commands;

use AndreaPeverelli\PhxCli\Utils;

trait ColorStatesService
{
    use Utils;

    final public static function bakeColorStates(array &$tonal_palettes, bool &$verbose): array
    {
        echo self::BOLD . "Baking color states: " . self::RESET;

        $color_states = [];
        foreach (self::BASE_COLORS as $base_color) {
            foreach (self::ROLES_PROPERTIES["standard"] as $role_name => $role) {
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

        foreach (self::ROLES_PROPERTIES["special"] as $role_name => $role) {
            static::bakeForegrounds(
                role_name: $role_name,
                role: $role,
                base_color: $role["base-color"],
                tonal_palettes: $tonal_palettes,
                color_states: $color_states,
                verbose: $verbose,
            );
        }

        $computed_states = json_decode(static::runCommand(
            command: "phx-color-states",
            stdin: json_encode($color_states),
            get_output: true,
            verbose: $verbose,
        ), true);

        $color_states = static::indexStates(color_states: $computed_states);

        echo self::BOLD . self::GREEN . "SUCCESS\n\n" . self::RESET;

        return $color_states;
    }

    private static function indexStates(array &$color_states): array
    {
        $_color_states = [];

        foreach ($color_states as $key => $color_state) {
            [
                $background,
                $foreground,
                $theme,
                $contrast,
            ] = explode("/", $key);

            if (!isset($_color_states[$background])) {
                $_color_states[$background] = [];
            }
            if (!isset($_color_states[$background][$foreground])) {
                $_color_states[$background][$foreground] = [];
            }
            if (!isset($_color_states[$background][$foreground][$theme])) {
                $_color_states[$background][$foreground][$theme] = [];
            }
            if (!isset($_color_states[$background][$foreground][$theme][$contrast])) {
                $_color_states[$background][$foreground][$theme][$contrast] = [];
            }

            foreach ($color_state as $i => $opacity_state) {
                array_push($_color_states[$background][$foreground][$theme][$contrast], static::indexColor(
                    oklch: $opacity_state["oklch"],
                    srgb: $opacity_state["srgb"],
                    display_p3: $opacity_state["display-p3"],
                    rec2020: $opacity_state["rec2020"],
                    hct: $opacity_state["hct"],
                ));
            }
        }

        return $_color_states;
    }

    private static function bakeForegrounds(
        string &$role_name,
        array &$role,
        string &$base_color,
        array &$tonal_palettes,
        array &$color_states,
        bool &$verbose,
    ): void {
        foreach ($role["background-of"] as $foreground_role) {
            if (!str_contains($role_name, "role") && str_contains($foreground_role, "role")) {
                foreach (self::BASE_COLORS as $foreground_base_color) {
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
    ): void {
        $_background_name = str_replace("role", $background_base_color, $background_name);
        $_foreground_name = str_replace("role", $foreground_base_color, $foreground_name);
        foreach (self::THEMES as $theme) {
            foreach (self::CONTRASTS as $contrast) {
                $background
                    = $tonal_palettes[$background_base_color][$background_role["palette"][$theme]["$contrast-contrast"]]["hct"];
                $foreground
                    = $tonal_palettes[$foreground_base_color][$foreground_role["palette"][$theme]["$contrast-contrast"]]["hct"];

                array_push($color_states, [
                    "key" => "$_background_name/$_foreground_name/$theme/$contrast",
                    "background" => $background,
                    "foreground" => $foreground,
                ]);
            }
        }
    }
}
