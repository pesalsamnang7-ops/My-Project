# Pesal Samnang — Portfolio

Personal portfolio site for **Pesal Samnang**, Flutter Mobile Developer at Soft
Creative, Phnom Penh.

Built with Laravel 12, Blade and Tailwind CSS v4, with a dark/light theme and
scroll animations. The published site is a static export, served from GitHub
Pages.

## Live site

<https://pesalsamnang7-ops.github.io/My-Project/>

## Editing the content

All the text on the site lives in one file: **`config/portfolio.php`**. Your
name, role, about paragraphs, skills, projects, store links, experience,
education and contact details are all there. No HTML needed.

Anything marked `// TODO` in that file still needs a real value.

## Running it locally

```bash
composer install
npm install
composer run dev        # server + asset watcher -> http://127.0.0.1:8000
```

## Publishing changes

The live site is the static copy in `docs/`. After editing content, regenerate
it and push:

```bash
npm run build              # compile CSS/JS
php artisan portfolio:export   # render docs/
git add -A
git commit -m "Update portfolio"
git push
```

GitHub Pages serves `docs/` on the `main` branch, so the site updates a minute
or so after the push.

`php artisan portfolio:export` renders the page to plain HTML, rewrites asset
URLs to be relative (GitHub Pages serves this from a `/My-Project/` subpath, so
absolute paths would 404), and copies across only the images the page actually
references.

## Layout

```
config/portfolio.php              all site content -- edit this
routes/web.php                    single route -> portfolio view
resources/views/
  layouts/app.blade.php           <head>, theme script, progress bar
  portfolio.blade.php             section order
  partials/                       nav, hero, about, work, skills, journey, contact, footer
  components/                     project card, store links, social links
resources/css/app.css             theme tokens (light + dark) and animations
resources/js/app.js               theme toggle, scroll reveal, typed text, counters
public/images/                    photo, project logos, social icons
app/Console/Commands/ExportStatic.php    the static export command
docs/                             generated output -- served by GitHub Pages
```

## Notes

- The theme follows the visitor's system setting until they use the toggle,
  after which the choice is remembered. It is applied before first paint, so
  there is no flash of the wrong theme.
- All animations are disabled automatically for visitors who have "reduce
  motion" enabled.
- `docs/` is generated. Edit the Blade views or the config, then re-export —
  don't edit `docs/` by hand.
