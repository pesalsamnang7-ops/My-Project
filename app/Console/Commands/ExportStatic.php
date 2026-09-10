<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

/**
 * Renders the portfolio to plain HTML in /docs, ready for GitHub Pages.
 *
 * The site has no database, forms or authentication -- every page is rendered
 * once from config/portfolio.php -- so a static copy behaves identically to
 * the Laravel app, without needing PHP on the host.
 *
 * Run `npm run build` first so public/build holds current assets.
 */
class ExportStatic extends Command
{
    protected $signature = 'portfolio:export {--out=docs : Output directory, relative to the project root}';

    protected $description = 'Export the portfolio to static HTML for GitHub Pages';

    public function handle(): int
    {
        $out = base_path($this->option('out'));

        // public/build is produced by `npm run build`; without it the page has no CSS/JS.
        if (! File::exists(public_path('build/manifest.json'))) {
            $this->error('public/build/manifest.json is missing. Run `npm run build` first.');

            return self::FAILURE;
        }

        $this->info('Rendering portfolio...');
        $html = view('portfolio')->render();

        $html = $this->makeUrlsRelative($html);

        // Start from a clean directory so deleted assets do not linger.
        if (File::exists($out)) {
            File::deleteDirectory($out);
        }
        File::makeDirectory($out, 0755, true);

        File::put($out.'/index.html', $html);
        $this->line('  index.html');

        if (File::isDirectory(public_path('build'))) {
            File::copyDirectory(public_path('build'), $out.'/build');
            $this->line('  build/');
        }

        // Copy only images the page actually references. Copying public/images
        // wholesale would publish the untouched source logos and this folder's
        // README -- files the site never loads.
        $copied = $this->copyReferencedImages($html, $out);
        $this->line('  images/ ('.$copied.' referenced files)');

        // Stop GitHub Pages running the output through Jekyll.
        File::put($out.'/.nojekyll', '');

        // A 404 that still shows the portfolio, so any stray path lands somewhere useful.
        File::put($out.'/404.html', $html);

        $this->newLine();
        $this->info('Exported to '.$this->option('out').'/');
        $this->line('Size: '.$this->humanSize($this->dirSize($out)));

        return self::SUCCESS;
    }

    /**
     * Rewrite absolute asset URLs to relative ones.
     *
     * GitHub Pages serves project sites from a subpath
     * (user.github.io/My-Project/), so a leading slash would resolve to the
     * domain root and 404. Relative paths work at any depth.
     */
    protected function makeUrlsRelative(string $html): string
    {
        $appUrl = rtrim(config('app.url'), '/');

        if ($appUrl !== '') {
            $html = str_replace($appUrl.'/', '', $html);
        }

        // Catch anything still rooted at "/", but leave protocol-relative
        // ("//fonts.googleapis.com") and in-page anchors ("#work") alone.
        return preg_replace('~\b(src|href)="/(?!/)~', '$1="', $html);
    }

    /**
     * Copy every image the rendered HTML points at, preserving its path.
     */
    protected function copyReferencedImages(string $html, string $out): int
    {
        preg_match_all('~(?:src|href|content)="(images/[^"]+)"~', $html, $matches);

        $count = 0;

        foreach (array_unique($matches[1]) as $relative) {
            $source = public_path($relative);

            if (! File::isFile($source)) {
                $this->warn('  missing: '.$relative);

                continue;
            }

            $target = $out.'/'.$relative;
            File::ensureDirectoryExists(dirname($target));
            File::copy($source, $target);
            $count++;
        }

        return $count;
    }

    protected function dirSize(string $dir): int
    {
        $bytes = 0;
        foreach (File::allFiles($dir) as $file) {
            $bytes += $file->getSize();
        }

        return $bytes;
    }

    protected function humanSize(int $bytes): string
    {
        $units = ['B', 'KB', 'MB'];
        $i = 0;
        while ($bytes >= 1024 && $i < count($units) - 1) {
            $bytes /= 1024;
            $i++;
        }

        return round($bytes, 1).' '.$units[$i];
    }
}
