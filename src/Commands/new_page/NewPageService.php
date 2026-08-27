<?php

/*
 *
 * NewPageService.php
 * -----------------------------------
 * Copyright (c) 2026 Andrea Peverelli
 * License: GPL-3.0
 * -----------------------------------
 *
 * PHX-CLI New Page command functionalities.
 *
 */

namespace AndreaPeverelli\PhxCli\Commands;

final class NewPageService
{
	private function __construct() {}

	final public static function generateHtml(
		array &$arguments,
		array &$phx_config,
		array &$palette,
	): string
	{
		$language = explode(",", $phx_config["languages"])[0];
		$title = $arguments["title"];
		$description = $arguments["descriptions"];
		$icons_uri = $arguments["icons-uri"];

		$app_name = implode(" ", array_map("ucfirst", explode("_", $phx_config["app-name"])));
		$url = $phx_config("homepage");

		return <<<HTML
		<!doctype html>
		<html lang="$language">
		<head>
			<meta charset="utf-8">

			<meta
				name="viewport"
				content="width=device-width, initial-scale=1, viewport-fit=cover"
			>

			<title>$title</title>
			<meta
				name="description"
				content="$description"
			>
			<meta name="author" content="{$phx_config["name_surname"]}">

			<meta name="robots" content="index, follow, max-image-preview:large">
			<meta name="googlebot" content="index, follow">

			<link rel="canonical" href="{$phx_config["homepage"]}">

			<meta name="theme-color" content="{$palette["primary"][40]["srgb"]}">
			<meta name="color-scheme" content="light dark">

			<link rel="manifest" href="/site.webmanifest">

			<link
				rel="icon"
				href="$icons_uri/favicon.ico"
				sizes="any"
			>
			<link
				rel="icon"
				type="image/svg+xml"
				href="$icons_uri/favicon.svg"
			>

			<link
				rel="icon"
				type="image/png"
				sizes="32x32"
				href="$icons_uri/favicon-32x32.png"
			>
			<link
				rel="icon"
				type="image/png"
				sizes="16x16"
				href="$icons_uri/favicon-16x16.png"
			>

			<link
				rel="apple-touch-icon"
				sizes="180x180"
				href="$icons_uri/apple-touch-icon.png"
			>

			<link
				rel="icon"
				type="image/png"
				sizes="192x192"
				href="$icons_uri/icon-192.png"
			>
			<link
				rel="icon"
				type="image/png"
				sizes="512x512"
				href="$icons_uri/icon-512.png"
			>

			<meta
				name="msapplication-TileColor"
				content="{$palette["primary"][40]["srgb"]}"
			>
			<meta
				name="msapplication-TileImage"
				content="$icons_uri/mstile-144x144.png"
			>

			<meta property="og:type" content="website">
			<meta property="og:url" content="$url">
			<meta property="og:title" content="$title">
			<meta
				property="og:description"
				content="$description"
			>
			<meta
				property="og:image"
				content="{$phx_config["homepage"]}$icons_uri/og-image.png"
			>
			<meta property="og:image:width" content="1200">
			<meta property="og:image:height" content="630">
			<meta property="og:locale" content="$language">

			<meta name="twitter:card" content="summary_large_image">
			<meta name="twitter:url" content="$url">
			<meta name="twitter:title" content="$title">
			<meta
				name="twitter:description"
				content="$description"
			>
			<meta
				name="twitter:image"
				content="{$phx_config["homepage"]}$icons_uri/og-image.png"
			>

			<script type="application/ld+json">
				{
					"@context": "https://schema.org",
					"@type": "WebSite",
					"name": "$app_name",
					"url": "{$phx_config["homepage"]}"
				}
			</script>
		</head>
		<body />
		</html>
		HTML;
	}

	final public static function generatePage(): string
	{
		
	}
}
