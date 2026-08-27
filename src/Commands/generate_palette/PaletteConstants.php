<?php

/*
 *
 * PaletteConstants.php
 * -----------------------------------
 * Copyright (c) 2026 Andrea Peverelli
 * License: GPL-3.0
 * -----------------------------------
 *
 * PHX-CLI Generate Palette constants
 *
 */

namespace AndreaPeverelli\PhxCli\Commands;

trait PaletteConstants
{
    private const THEMES = ["light", "dark"];
    private const CONTRASTS = ["default", "high"];
    private const OPACITIES = [0.08, 0.1, 0.16, 0.38];
    private const TONES = [0, 4, 6, 10, 12, 17, 20, 22, 24, 30, 40, 50, 60, 70, 80, 87, 90, 92, 94, 95, 96, 98, 99, 100];

    private const BASE_COLORS = [
        "primary",
        "secondary",
        "tertiary",
        "error",
        "warning",
        "info",

        "red",
        "orange",
        "yellow",
        "green",
        "cyan",
        "blue",
        "indigo",
        "violet",

        "grey",
        "brown",
        "pink",
        "magenta",
        "fuchsia",
        "purple",
        "lightblue",
    ];

    private const ROLES_PROPERTIES = [
        "standard" => [
            "role" => [
                "palette" => [
                    "light" => [
                        "default-contrast" => 40,
                        "high-contrast" => 20,
                    ],
                    "dark" => [
                        "default-contrast" => 80,
                        "high-contrast" => 95,
                    ],
                ],
                "background-of" => ["on-role"],
            ],
            "on-role" => [
                "palette" => [
                    "light" => [
                        "default-contrast" => 100,
                        "high-contrast" => 100,
                    ],
                    "dark" => [
                        "default-contrast" => 20,
                        "high-contrast" => 0,
                    ],
                ],
                "background-of" => [],
            ],
            "role-container" => [
                "palette" => [
                    "light" => [
                        "default-contrast" => 90,
                        "high-contrast" => 30,
                    ],
                    "dark" => [
                        "default-contrast" => 30,
                        "high-contrast" => 80,
                    ],
                ],
                "background-of" => ["on-role-container"],
            ],
            "on-role-container" => [
                "palette" => [
                    "light" => [
                        "default-contrast" => 30,
                        "high-contrast" => 100,
                    ],
                    "dark" => [
                        "default-contrast" => 90,
                        "high-contrast" => 0,
                    ],
                ],
                "background-of" => [],
            ],
            "role-fixed" => [
                "palette" => [
                    "light" => [
                        "default-contrast" => 90,
                        "high-contrast" => 30,
                    ],
                    "dark" => [
                        "default-contrast" => 90,
                        "high-contrast" => 90,
                    ],
                ],
                "background-of" => ["on-role-fixed", "on-role-fixed-variant"],
            ],
            "on-role-fixed" => [
                "palette" => [
                    "light" => [
                        "default-contrast" => 10,
                        "high-contrast" => 100,
                    ],
                    "dark" => [
                        "default-contrast" => 10,
                        "high-contrast" => 0,
                    ],
                ],
                "background-of" => [],
            ],
            "role-fixed-dim" => [
                "palette" => [
                    "light" => [
                        "default-contrast" => 80,
                        "high-contrast" => 20,
                    ],
                    "dark" => [
                        "default-contrast" => 80,
                        "high-contrast" => 80,
                    ],
                ],
                "background-of" => ["on-role-fixed", "on-role-fixed-variant"],
            ],
            "on-role-fixed-variant" => [
                "palette" => [
                    "light" => [
                        "default-contrast" => 30,
                        "high-contrast" => 100,
                    ],
                    "dark" => [
                        "default-contrast" => 30,
                        "high-contrast" => 0,
                    ],
                ],
                "background-of" => [],
            ],
        ],
        "special" => [
            "inverse-primary" => [
                "base-color" => "primary",
                "palette" => [
                    "light" => [
                        "default-contrast" => 80,
                        "high-contrast" => 80,
                    ],
                    "dark" => [
                        "default-contrast" => 40,
                        "high-contrast" => 20,
                    ],
                ],
                "background-of" => [],
            ],
            "surface" => [
                "base-color" => "neutral",
                "palette" => [
                    "light" => [
                        "default-contrast" => 98,
                        "high-contrast" => 98,
                    ],
                    "dark" => [
                        "default-contrast" => 6,
                        "high-contrast" => 6,
                    ],
                ],
                "background-of" => ["on-surface", "surface-tint", "role"],
            ],
            "on-surface" => [
                "base-color" => "neutral",
                "palette" => [
                    "light" => [
                        "default-contrast" => 10,
                        "high-contrast" => 0,
                    ],
                    "dark" => [
                        "default-contrast" => 90,
                        "high-contrast" => 100,
                    ],
                ],
                "background-of" => [],
            ],
            "surface-variant" => [
                "base-color" => "variant",
                "palette" => [
                    "light" => [
                        "default-contrast" => 90,
                        "high-contrast" => 90,
                    ],
                    "dark" => [
                        "default-contrast" => 30,
                        "high-contrast" => 30,
                    ],
                ],
                "background-of" => ["on-surface-variant", "surface-tint", "role"],
            ],
            "on-surface-variant" => [
                "base-color" => "variant",
                "palette" => [
                    "light" => [
                        "default-contrast" => 30,
                        "high-contrast" => 0,
                    ],
                    "dark" => [
                        "default-contrast" => 80,
                        "high-contrast" => 100,
                    ],
                ],
                "background-of" => [],
            ],
            "surface-container-highest" => [
                "base-color" => "neutral",
                "palette" => [
                    "light" => [
                        "default-contrast" => 90,
                        "high-contrast" => 90,
                    ],
                    "dark" => [
                        "default-contrast" => 22,
                        "high-contrast" => 22,
                    ],
                ],
                "background-of" => ["on-surface", "surface-tint", "role"],
            ],
            "surface-container-high" => [
                "base-color" => "neutral",
                "palette" => [
                    "light" => [
                        "default-contrast" => 92,
                        "high-contrast" => 92,
                    ],
                    "dark" => [
                        "default-contrast" => 17,
                        "high-contrast" => 17,
                    ],
                ],
                "background-of" => ["on-surface", "surface-tint", "role"],
            ],
            "surface-container" => [
                "base-color" => "neutral",
                "palette" => [
                    "light" => [
                        "default-contrast" => 94,
                        "high-contrast" => 94,
                    ],
                    "dark" => [
                        "default-contrast" => 12,
                        "high-contrast" => 12,
                    ],
                ],
                "background-of" => ["on-surface", "surface-tint", "role"],
            ],
            "surface-container-low" => [
                "base-color" => "neutral",
                "palette" => [
                    "light" => [
                        "default-contrast" => 96,
                        "high-contrast" => 96,
                    ],
                    "dark" => [
                        "default-contrast" => 10,
                        "high-contrast" => 10,
                    ],
                ],
                "background-of" => ["on-surface", "surface-tint", "role"],
            ],
            "surface-container-lowest" => [
                "base-color" => "neutral",
                "palette" => [
                    "light" => [
                        "default-contrast" => 100,
                        "high-contrast" => 100,
                    ],
                    "dark" => [
                        "default-contrast" => 4,
                        "high-contrast" => 4,
                    ],
                ],
                "background-of" => ["on-surface", "surface-tint", "role"],
            ],
            "inverse-surface" => [
                "base-color" => "neutral",
                "palette" => [
                    "light" => [
                        "default-contrast" => 20,
                        "high-contrast" => 20,
                    ],
                    "dark" => [
                        "default-contrast" => 90,
                        "high-contrast" => 90,
                    ],
                ],
                "background-of" => ["inverse-on-surface", "inverse-primary"],
            ],
            "inverse-on-surface" => [
                "base-color" => "neutral",
                "palette" => [
                    "light" => [
                        "default-contrast" => 95,
                        "high-contrast" => 100,
                    ],
                    "dark" => [
                        "default-contrast" => 20,
                        "high-contrast" => 0,
                    ],
                ],
                "background-of" => [],
            ],
            "surface-tint" => [
                "base-color" => "primary",
                "palette" => [
                    "light" => [
                        "default-contrast" => 40,
                        "high-contrast" => 20,
                    ],
                    "dark" => [
                        "default-contrast" => 80,
                        "high-contrast" => 95,
                    ],
                ],
                "background-of" => [],
            ],
            "surface-tint-color" => [
                "base-color" => "primary",
                "palette" => [
                    "light" => [
                        "default-contrast" => 40,
                        "high-contrast" => 20,
                    ],
                    "dark" => [
                        "default-contrast" => 80,
                        "high-contrast" => 95,
                    ],
                ],
                "background-of" => [],
            ],
            "outline" => [
                "base-color" => "variant",
                "palette" => [
                    "light" => [
                        "default-contrast" => 50,
                        "high-contrast" => 20,
                    ],
                    "dark" => [
                        "default-contrast" => 60,
                        "high-contrast" => 95,
                    ],
                ],
                "background-of" => [],
            ],
            "outline-variant" => [
                "base-color" => "variant",
                "palette" => [
                    "light" => [
                        "default-contrast" => 80,
                        "high-contrast" => 30,
                    ],
                    "dark" => [
                        "default-contrast" => 30,
                        "high-contrast" => 80,
                    ],
                ],
                "background-of" => [],
            ],
            "background" => [
                "base-color" => "neutral",
                "palette" => [
                    "light" => [
                        "default-contrast" => 98,
                        "high-contrast" => 98,
                    ],
                    "dark" => [
                        "default-contrast" => 6,
                        "high-contrast" => 6,
                    ],
                ],
                "background-of" => ["on-background", "role"],
            ],
            "on-background" => [
                "base-color" => "neutral",
                "palette" => [
                    "light" => [
                        "default-contrast" => 10,
                        "high-contrast" => 0,
                    ],
                    "dark" => [
                        "default-contrast" => 90,
                        "high-contrast" => 100,
                    ],
                ],
                "background-of" => [],
            ],
            "surface-bright" => [
                "base-color" => "neutral",
                "palette" => [
                    "light" => [
                        "default-contrast" => 98,
                        "high-contrast" => 98,
                    ],
                    "dark" => [
                        "default-contrast" => 24,
                        "high-contrast" => 24,
                    ],
                ],
                "background-of" => ["on-surface", "surface-tint", "role"],
            ],
            "surface-dim" => [
                "base-color" => "neutral",
                "palette" => [
                    "light" => [
                        "default-contrast" => 87,
                        "high-contrast" => 87,
                    ],
                    "dark" => [
                        "default-contrast" => 6,
                        "high-contrast" => 6,
                    ],
                ],
                "background-of" => ["on-surface", "surface-tint", "role"],
            ],
            "scrim" => [
                "base-color" => "neutral",
                "palette" => [
                    "light" => [
                        "default-contrast" => 0,
                        "high-contrast" => 0,
                    ],
                    "dark" => [
                        "default-contrast" => 0,
                        "high-contrast" => 0,
                    ],
                ],
                "background-of" => [],
            ],
            "shadow" => [
                "base-color" => "neutral",
                "palette" => [
                    "light" => [
                        "default-contrast" => 0,
                        "high-contrast" => 0,
                    ],
                    "dark" => [
                        "default-contrast" => 0,
                        "high-contrast" => 0,
                    ],
                ],
                "background-of" => [],
            ],
        ],
    ];

    private const BASE_COLORS_PROPERTIES = [
        // yellow alias
        "warning" => ["hue" => 111.05, "chroma" => 75.504],
        // lightblue alias
        "info" => ["hue" => 263.87, "chroma" => 69.366],

        // rainbow colors
        // #ff0000
        "red" => ["hue" => 27.41, "chroma" => 113.36],
        // #ff7f00
        "orange" => ["hue" => 52.033, "chroma" => 69.146],
        // #ffff00
        "yellow" => ["hue" => 111.05, "chroma" => 75.504],
        // #00ff00
        "green" => ["hue" => 142.14, "chroma" => 108.41],
        // #00ffff
        "cyan" => ["hue" => 196.55, "chroma" => 58.964],
        // #0000ff
        "blue" => ["hue" => 282.76, "chroma" => 87.228],
        // #4b0082
        "indigo" => ["hue" => 310.96, "chroma" => 60.765],
        // #8f00ff
        "violet" => ["hue" => 308.56, "chroma" => 91.356],

        // other common colors
        // #808080
        "grey" => ["hue" => 209.54, "chroma" => 1.8977],
        // #a52a2a
        "brown" => ["hue" => 22.698, "chroma" => 66.983],
        // #ffc0cb
        "pink" => ["hue" => 6.3747, "chroma" => 25.466],
        // #ff00ff
        "magenta" => ["hue" => 334.63, "chroma" => 107.39],
        // #b300ff
        "fuchsia" => ["hue" => 317.98, "chroma" => 95.403],
        // #800080
        "purple" => ["hue" => 334.57, "chroma" => 70.266],
        // #0080ff
        "lightblue" => ["hue" => 263.87, "chroma" => 69.366],
    ];
}
