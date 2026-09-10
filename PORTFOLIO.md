# Your portfolio — how to run and edit it

A single-page portfolio built on Laravel 12 + Blade + Tailwind v4, with a
dark/light theme and scroll animations.

## Run it

```bash
# once
composer install
npm install

# every time you work on it -- this runs the server AND the asset watcher
composer run dev       # -> http://127.0.0.1:8000
```

If you'd rather run them separately, use two terminals:

```bash
php artisan serve      # -> http://127.0.0.1:8000
npm run dev            # rebuilds CSS/JS as you edit
```

When you are done making changes and want the production build:

```bash
npm run build
```

## Add your 5 images

See `public/images/README.md` for the exact filenames. Until you add them the
site shows fallbacks (your initials, project short names) — nothing breaks.

## Change the content

**Everything is in one file: `config/portfolio.php`.**

Your name, role, tagline, about paragraphs, stats, skills, projects, store
links, experience and contact details all live there. Edit it, save, refresh.

Anything marked `// TODO` in that file is a placeholder I guessed — worth
replacing before you share the link. The most important ones:

1. **Store URLs** — `links.playstore` / `links.appstore` for ATB Center and
   H Express. Right now they show "Store link coming soon".
2. **Your real name spelling**, `location`, and the years.
3. **What iiS and CIAC actually are**, and the specific features you built for
   them. The current text is deliberately vague because I don't know the detail.
4. **Contact links** — GitHub, LinkedIn, Telegram, phone. Any left as `null`
   is simply hidden, so the site never shows a dead link.
5. **`stats`** — make sure those numbers are true.

If you add a CV, drop it in `public/files/` and set
`contact.resume => 'files/your-cv.pdf'`. The hero button switches to
"Download CV" automatically.

## Where things live

```
config/portfolio.php              all content (edit this)
routes/web.php                    single route -> portfolio view
resources/views/
  layouts/app.blade.php           <head>, no-flash theme script, progress bar
  portfolio.blade.php             section order
  partials/                       nav, hero, about, work, skills, journey, contact, footer
  components/store-links.blade.php  App Store / Play buttons
resources/css/app.css             theme tokens (light + dark) and animations
resources/js/app.js               theme toggle, scroll reveal, typed text, counters
public/images/                    your photo and project logos
```

## Theme

Colours are CSS variables in `resources/css/app.css`. Light values are on
`:root`, dark overrides are in the `.dark` block — change `--accent` in both to
recolour the whole site.

The theme follows the visitor's OS setting until they click the toggle, after
which their choice is remembered in `localStorage`. The script in `<head>`
applies it before first paint so there is no flash of the wrong theme.

## Animations

Scroll reveals use `IntersectionObserver` — add `data-reveal` to any element to
make it fade up when it enters view, and `style="--reveal-delay: 120ms"` to
stagger it. Everything is disabled automatically for visitors who have
"reduce motion" turned on.

## Deploying

Any PHP host works. Run `npm run build` and `php artisan config:cache` on the
server, and point the web root at `public/`. Free/cheap options that suit this:
Railway, Render, Fly.io, or a shared cPanel host.
