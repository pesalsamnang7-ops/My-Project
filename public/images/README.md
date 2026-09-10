# Images

All five images are in place. Nothing to do here unless you want to swap one.

## What the site uses

| Purpose        | File                                    |
|----------------|-----------------------------------------|
| Your portrait  | `myprofile.jpg`                         |
| ATB Hub        | `projects/atb-hub.png`                  |
| H Express      | `projects/h-express.png`                |
| iiS School     | `projects/iis-school.png`               |
| CIAC           | `projects/ciac-school.png`              |
| Telegram icon  | `social/telegram.png`                   |
| LinkedIn icon  | `social/linkedin.png`                   |
| Facebook icon  | `social/facebook.png`                   |

These paths are set in `config/portfolio.php`.

The three social icons arrived in `projects/`; I moved them to `social/` so that
folder stays app logos only, and renamed `linkin.png` to `linkedin.png`. To add
another network (GitHub, say), drop its icon in `social/` and copy a line in the
`social` array in `config/portfolio.php`.

## About the `projects/` files

The four logos you supplied had solid backgrounds — black behind ATB and iiS,
white behind H Express and CIAC — which looked wrong on the site's white logo
tiles. The files in `projects/` are processed versions with the background made
transparent and the empty margin trimmed, then padded back to a square so each
logo keeps its proportions.

The background removal is a flood fill seeded from the image border, so it only
clears background actually connected to the edge. That is why the black word
"Center" inside the ATB mark survived, and why the iiS leaf — which pokes
outside the green circle — was not clipped.

**Your originals are untouched**, still sitting in this folder under their
original names (`ATB Hub.png`, `H-Express.jpg`, `IIS School.jpg`,
`CIAC School.jpg`). Delete them whenever you like; the site does not read them.

## Swapping an image later

Drop the new file in and point `config/portfolio.php` at it. If the new logo has
a solid background, either save it as a transparent PNG first or ask me to run
the same processing over it.

The portrait is shown in a 4:5 crop aligned to the top, so keep your face in the
upper half of the frame.
