<?php

/*
 *
 * ArgumentsUtils.php
 * -----------------------------------
 * Copyright (c) 2026 Andrea Peverelli
 * License: GPL-3.0
 * -----------------------------------
 *
 * Shared OS utils used by PHX-CLI commands.
 *
 */

namespace AndreaPeverelli\PhxCli\Utils;

trait ArgumentsUtils
{
	use OsUtils;

	private static function removeArgument(array &$argv, string $argument, bool $has_value = true): void
	{
		if(!($argument_index = array_search("--$argument", $argv))) return;

		unset($argv[$argument_index]);
		if($has_value) unset($argv[$argument_index + 1]);

		$argv = array_values($argv);
	
	}

	private static function badArguments(?string $tool = null): int
	{
		if(!$tool) {
			echo <<<OUTPUT
			Bad arguments.
			Try 'phx --help' for command list or 'phx {command} --help' for specific tool help.\n
			OUTPUT;

			return 2;
		}

		echo <<<OUTPUT
		Bad arguments.
		Try 'phx $tool --help' for tool help.\n
		OUTPUT;

		return 2;
	}

	private static function parseArguments(array $arguments): array
	{
		$arguments_kv = [];

		for($i = 0; $i<count($arguments); $i++) {
			if(str_starts_with($arguments[$i], "--")) {
				if(!isset($arguments[$i+1]) || str_starts_with($arguments[$i+1], "--")) {
					$arguments_kv[$arguments[$i]] = true;
				} else {
					$arguments_kv[$arguments[$i]] = $arguments[$i+1];
					$i++;
				}
			} else {
				array_push($arguments_kv, $arguments[$i]);
			}
		}

		return $arguments_kv;
	}

	private static function getCommandArguments(array &$argv, array $arguments): array
	{
		$command_arguments = [];
		if(in_array("--help", $argv)) $command_arguments["help"] = true;

		if(!isset($command_arguments["help"])) {
			$parsed_arguments = static::parseArguments(arguments: array_slice($argv, 2));

			$has_user_prompted = false;
			foreach($arguments as $key => $value) {
				$new_key = ltrim($key, "-");

				if(isset($parsed_arguments[$key])) $command_arguments[$new_key] = $parsed_arguments[$key];
				else if(isset($value[0])) $command_arguments[$new_key] = $value[0];

				if(
					isset($value["optional"]) &&
					isset($value["required-if"]) &&
					isset($command_arguments[$value["required-if"]]) &&
					$command_arguments[$value["required-if"]] !== ""
				) unset($value["optional"]);

				if(
					// if PHX-CLI should ask user input
					(!isset($parsed_arguments[$key]) && $new_key !== "verbose") &&
					// if optional => dependency doesn't exists or got satisfied
					(
						!isset($value["optional"]) ||
						!isset($value["depends"]) ||
						(
							isset($value["depends"]) &&
							isset($command_arguments[$value["depends"]]) &&
							$command_arguments[$value["depends"]] !== ""
						)
					)
				) {
					$has_user_prompted = true;
					$format = isset($value["format"]) ? " ({$value["format"]})" : "";
					$default = isset($value[0]) ? " (default: {$value[0]})" : "";

					$user_input = static::askUserInput(
						prompt: implode(" ", array_map("ucfirst", explode("_", strtolower($value["help"])))) . "$format$default",
						optional: isset($value["optional"]) ? true : false,
					);
					if($user_input !== "" || !isset($value[0])) $command_arguments[$new_key] = $user_input;
				}

				if(isset($value["sanitizer"])) {
					if($value["sanitizer"] === "file-path")
						$command_arguments[$new_key] = static::filePathSanitizer(value: $command_arguments[$new_key]);
					if($value["sanitizer"] === "directory-path")
						$command_arguments[$new_key] = static::directoryPathSanitizer(value: $command_arguments[$new_key]);
					if($value["sanitizer"] === "uri")
						$command_arguments[$new_key] = static::uriSanitizer(value: $command_arguments[$new_key]);
	}
			}

			if($has_user_prompted) echo "\n";
		}

		return $command_arguments;
	}

	private static function filePathSanitizer(string $value): string
	{
		return static::pathSanitizer(value: $value, is_file: true);
	}

	private static function directoryPathSanitizer(string $value): string
	{
		return static::pathSanitizer(value: $value, is_file: false);
	}

	private static function pathSanitizer(string $value, bool $is_file): string
	{
		if($value === "") return $value;

		$home = getenv("HOME");
		$value = str_replace("~", $home, $value);

		if(str_ends_with($value, "/")) $value .= ".";

		$filename = basename($value) !== "." ? "/" . basename($value) : "";
		$directory = $is_file ? substr($value, 0, -strlen($filename)) : $value;
		if($directory !== "")
			static::ensureDirectoryExists(directory: $directory, verbose: false);
		$dirpath = realpath(dirname($value));

		$value = "$dirpath$filename";

		return $value;
	}

	private static function uriSanitizer(string $value): string
	{
		return rtrim($value, "/");
	}
}
