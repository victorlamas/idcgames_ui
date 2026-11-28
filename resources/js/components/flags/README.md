# Navbar flags

These five 4:3 assets are lossless WebP renders of the matching flag-icons 7.6.0 SVGs at 96 × 72 pixels. They retain the original colors and emblems at the navbar's 16 and 17.6 CSS pixel heights, including screens at 4× density. See the bundled MIT license.

To regenerate, render the matching flag-icons SVG at 96 × 72 with an SVG renderer and export its RGB pixels as lossless WebP. Keep the SVG fallback and check both sizes in the menu.

The flag component loads the small assets on demand. In a Vite 5 comparison with gzip, the Spanish selector went from 14,831 to 1,679 bytes closed. Opening it went from 85,780 to 10,215 bytes for the five affected assets together. These figures include the per-flag JavaScript wrapper emitted by Vite.
