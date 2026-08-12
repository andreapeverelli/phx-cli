<?php

/*
 *
 * OsUtils.php
 * -----------------------------------
 * Copyright (c) 2026 Andrea Peverelli
 * License: GPL-3.0
 * -----------------------------------
 *
 * Shared OS utils used by PHX-CLI commands.
 *
 */

namespace AndreaPeverelli\PhxCli\Utils;

trait OsUtils
{
	use BashConstants;

	private static function runCommand(
		string $command,
		bool $verbose,
		?string $stdin = null,
		bool $get_output = false,
		null|string|array $description = null,
		?string $verbose_argument = null,
		?string $error_message = null,
	): int|string
	{
		if($description) {
			if(gettype($description) === "array") {
				$bold = $description["bold"] ?? false;
				$new_line = $description["new_line"] ?? false;
				$description = $description[0];
			} else {
				$bold = false;
				$new_line = false;
			}

			if($bold) {
				echo self::BOLD . "$description " . self::RESET;
			} else {
				echo "$description ";
			}
		}

		if($verbose && $verbose_argument) {
			$command = str_replace("@verbose_argument()", "$verbose_argument ", $command);
		} else {
			$command = str_replace("@verbose_argument()", "", $command);
		}

		$process = proc_open(
			$command,
			[
				0 => ["pipe", "r"],
				1 => ["pipe", "w"],
				2 => ["pipe", "w"],
			],
			$pipes,
		);

		if($stdin) {
			fwrite($pipes[0], $stdin);
			fclose($pipes[0]);
		}

		$output = stream_get_contents($pipes[1]);
		$error = stream_get_contents($pipes[2]);

		fclose($pipes[1]);
		fclose($pipes[2]);

		$exit_code = proc_close($process);

		if($exit_code) {
			if($error_message) {
				throw new \RuntimeException("$error_message\n\n$output");
			} else {
				throw new \RuntimeException(<<<ERROR
				PHX-CLI failed to run '$command':
				
				$error
				ERROR);
			}
		}

		if($description) {
			$suffix = $new_line ? "\n\n" : "\n";
			echo self::BOLD . self::GREEN . "SUCCESS$suffix" . self::RESET;
		}

		if($verbose) {
			echo $output;
		}

		if($get_output) {
			return $output;
		} else {
			return 0;
		}
	}

	private static function ensureDirectoryExists(string $directory, bool $verbose): void
	{
		if(!file_exists($directory)) {
			static::runCommand(
				command: "mkdir -p $directory",
				verbose: $verbose,
			);
		}
	}

	private static function deleteFile(string $file_name): void
	{
		if(file_exists($file_name)) unlink($file_name);
	}

	private static function askUserInput(string $prompt, bool $optional = false): string
	{
		if($optional) {
			return trim(readline(self::BOLD . "$prompt (optional): " . self::RESET));
		} else {
			$input = "";
			do {
				$input = trim(readline(self::BOLD . "$prompt: " . self::RESET));
			} while($input === "");

			return $input;
		}
	}
}
