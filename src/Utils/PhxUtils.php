<?php

/*
 *
 * PhxUtils.php
 * -----------------------------------
 * Copyright (c) 2026 Andrea Peverelli
 * License: GPL-3.0
 * -----------------------------------
 *
 * Shared PHX utils used by PHX-CLI commands.
 *
 */

namespace AndreaPeverelli\PhxCli\Utils;

trait PhxUtils
{
	use OsUtils;

	private static function getProjectRoot(): string|int
	{
		$home = getenv("HOME");
		if(file_exists("$home/.config/phx/projects.config.json")) {
			$projects = json_decode(file_get_contents("$home/.config/phx/projects.config.json"), true);
			$cwd = getcwd();

			foreach($projects as $project) {
				if(str_contains($cwd, $project)) {
					return $project;
				}
			}
		}

		echo <<<OUTPUT
		Project root not found.
		Run 'phx init' to create a project or 'phx register:project' for an already existing one\n
		OUTPUT;

		return 1;
	}

	private static function loadCliConfigs(array &$argv, array $configs): int
	{
		if(is_int($project_root = static::getProjectRoot())) return $project_root;
		$cli_config_path = "$project_root/.phx/cli.config.json";

		if(file_exists($cli_config_path))
			$cli_configs = json_decode(file_get_contents($cli_config_path), true);
		else $cli_configs = [];

		foreach($configs as $config) {
			if(!in_array("--{$config["argument"]}", $argv) && isset($cli_configs[$config["config"]]))
				array_push($argv, "--{$config["argument"]}", $cli_configs[$config["config"]]);
		}

		return 0;
	}

	private static function writeCliConfigs(array &$arguments, array $configs): int
	{
		if(is_int($project_root = static::getProjectRoot())) return $project_root;
		$cli_config_dir = "$project_root/.phx";
		$cli_config_path = "$cli_config_dir/cli.config.json";

		if(file_exists($cli_config_path)) {
			$cli_configs = json_decode(file_get_contents($cli_config_path), true);
			unlink($cli_config_path);
		} else {
			static::ensureDirectoryExists(directory: $cli_config_dir, verbose: $arguments["verbose"]);
			$cli_configs = [];
		}

		foreach($configs as $config) {
			$cli_configs[$config["config"]] = $arguments[$config["argument"]];
		}

		file_put_contents($cli_config_path, json_encode($cli_configs, JSON_PRETTY_PRINT));

		return 0;
	}
}
