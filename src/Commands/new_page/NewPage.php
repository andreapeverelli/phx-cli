<?php

/*
 *
 * NewPage.php
 * -----------------------------------
 * Copyright (c) 2026 Andrea Peverelli
 * License: GPL-3.0
 * -----------------------------------
 *
 * PHX-CLI New Page command handler.
 *
 */

namespace AndreaPeverelli\PhxCli\Command;

use AndreaPeverelli\PhxCli\Utils;

trait NewPage
{
	use Utils;

	private const NEW_PAGE_COMMAND = "new:page";
	private const NEW_PAGE_DESCRIPTION =
		"Make a new PHX page.";

	private static function getNewPageArguments(bool $help = false): array|int
	{
		if($help) $project_root = "";
			else if(is_int($project_root = static::getProjectRoot())) return $project_root;

		return [
			"--filename" => ["help" => "FILENAME"],
			"--title" => ["help" => "PAGE_TITLE"],
			"--description" => ["help" => "PAGE_DESCRIPTION"],
			"--output" => [
				"$project_root/src",
				"optional" => true,
				"sanitizer" => "directory-path",
			],
		];
	}

	private const NEW_PAGE_CLI_CONFIGS = [
		["argument" => "phx-config", "config" => "phx-config-path"],
		["argument" => "palette", "config" => "palette-path"],
		["argument" => "icons-uri", "config" => "icons-uri"],
	];

	private static function newPage(array &$argv): int
	{
		if($exit = static::loadCliConfigs(argv: $argv, configs: self::NEW_PAGE_CLI_CONFIGS)) return $exit;
		$arguments = static::getCommandArguments(argv: $argv, arguments: static::getNewPageArguments());

		if(is_int($files = NewPageService::importFiles(arguments: $arguments))) return $files;
		[
			"phx-config" => $phx_config,
			"palette" => $palette,
		] = $files;

		$html = NewPageService::generateHtml(arguments: $arguments, phx_config: $phx_config, palette: $palette);
		$page = NewPageService::generatePage(html: $html);
		NewPageService::writePage(arguments: $arguments, page: $page);

		static::successMessage(message: "Page generated in", output: "{$arguments["output"]}/{$arguments["filename"]}");

		return 0;
	}
}
