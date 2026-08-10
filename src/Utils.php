<?php

/*
 *
 * Utils.php
 * -----------------------------------
 * Copyright (c) 2026 Andrea Peverelli
 * License: GPL-3.0
 * -----------------------------------
 *
 * Shared utilities used by PHX-CLI commands.
 *
 */

namespace AndreaPeverelli\PhxCli;

use AndreaPeverelli\PhxCli\Utils\PhxUtils;
use AndreaPeverelli\PhxCli\Utils\OsUtils;
use AndreaPeverelli\PhxCli\Utils\ArgumentsUtils;
use AndreaPeverelli\PhxCli\Utils\BashConstants;

trait Utils
{
	use PhxUtils;
	use OsUtils;
	use ArgumentsUtils;
	use BashConstants;

	private static function successMessage(string $message, ?string $output = null): void
	{
		$line = $output ? "$message " . self::GREEN . $output . self::RESET . self::BOLD . ".\n" : "$message\n";

		echo self::BOLD . self::GREEN . "\n" . str_repeat("#", strlen($message)) . "\n" . self::RESET;
		echo self::BOLD . $line . self::RESET;
		echo self::BOLD . self::GREEN . str_repeat("#", strlen($message)) . "\n" . self::RESET;
	}
}
