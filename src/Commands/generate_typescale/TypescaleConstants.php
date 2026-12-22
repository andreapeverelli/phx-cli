<?php

/*
 *
 * TypescaleConstants.php
 * -----------------------------------
 * Copyright (c) 2026 Andrea Peverelli
 * License: GPL-3.0
 * -----------------------------------
 *
 * PHX-CLI Generate Typescale service constants.
 *
 */

namespace AndreaPeverelli\PhxCli\Commands;

trait TypescaleConstants
{
	private const REFERENCE = [
		"x_ratio" => [
			"400>16px" => 0.51,
			"regular" => 0.526,
		],
		"cap_ratio" => 0.716,
		"natural_line_ratio" => [
			"400>16px" => 0.956,
			"regular" => 1.024,
		],
		"avg_advance_ratio" => [
			">16px" => [
				"regular" => [
					400 => 0.5748269230769231,
					500 => 0.5955576923076923,
					700 => 0.6193846153846153,
				],
				"italic" => [
					400 => 0.5754807692307693,
					500 => 0.5961923076923077,
					700 => 0.6205192307692308,
				],
			],
			"<=16px" => [
				400 => 0.57625,
				500 => 0.5992884615384615,
				700 => 0.6229423076923077,
			],
		],
		"display" => [
			"large" => [
				"font_size" => 57,
				"line_height" => 64,
				"letter_spacing" => -0.25,
				"font_weight" => [
					"regular" => 400,
					"emphasized" => 500,
				],
			],
			"medium" => [
				"font_size" => 45,
				"line_height" => 52,
				"letter_spacing" => 0,
				"font_weight" => [
					"regular" => 400,
					"emphasized" => 500,
				],
			],
			"small" => [
				"font_size" => 36,
				"line_height" => 44,
				"letter_spacing" => 0,
				"font_weight" => [
					"regular" => 400,
					"emphasized" => 500,
				],
			],
		],
		"headline" => [
			"large" => [
				"font_size" => 32,
				"line_height" => 40,
				"letter_spacing" => 0,
				"font_weight" => [
					"regular" => 400,
					"emphasized" => 500,
				],
			],
			"medium" => [
				"font_size" => 28,
				"line_height" => 36,
				"letter_spacing" => 0,
				"font_weight" => [
					"regular" => 400,
					"emphasized" => 500,
				],
			],
			"small" => [
				"font_size" => 24,
				"line_height" => 32,
				"letter_spacing" => 0,
				"font_weight" => [
					"regular" => 400,
					"emphasized" => 500,
				],
			],
		],
		"title" => [
			"large" => [
				"font_size" => 22,
				"line_height" => 28,
				"letter_spacing" => 0,
				"font_weight" => [
					"regular" => 400,
					"emphasized" => 500,
				],
			],
			"medium" => [
				"font_size" => 16,
				"line_height" => 24,
				"letter_spacing" => 0.15,
				"font_weight" => [
					"regular" => 500,
					"emphasized" => 700,
				],
			],
			"small" => [
				"font_size" => 14,
				"line_height" => 20,
				"letter_spacing" => 0.1,
				"font_weight" => [
					"regular" => 500,
					"emphasized" => 700,
				],
			],
		],
		"body" => [
			"large" => [
				"font_size" => 16,
				"line_height" => 24,
				"letter_spacing" => 0.5,
				"font_weight" => [
					"regular" => 400,
					"emphasized" => 500,
				],
			],
			"medium" => [
				"font_size" => 14,
				"line_height" => 20,
				"letter_spacing" => 0.25,
				"font_weight" => [
					"regular" => 400,
					"emphasized" => 500,
				],
			],
			"small" => [
				"font_size" => 12,
				"line_height" => 16,
				"letter_spacing" => 0.4,
				"font_weight" => [
					"regular" => 400,
					"emphasized" => 500,
				],
			],
		],
		"label" => [
			"large" => [
				"font_size" => 14,
				"line_height" => 20,
				"letter_spacing" => 0.1,
				"font_weight" => [
					"regular" => 500,
					"emphasized" => 700,
				],
			],
			"medium" => [
				"font_size" => 12,
				"line_height" => 16,
				"letter_spacing" => 0.5,
				"font_weight" => [
					"regular" => 500,
					"emphasized" => 700,
				],
			],
			"small" => [
				"font_size" => 11,
				"line_height" => 16,
				"letter_spacing" => 0.5,
				"font_weight" => [
					"regular" => 500,
					"emphasized" => 700,
				],
			],
		],
	];
}
