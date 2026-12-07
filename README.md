# Blockkit

Five small Gutenberg blocks that render on the server. No build step, no npm, no compiled assets:
every block is a folder with a `block.json`, an editor script, a stylesheet and a `render.php`.

![The five blocks on a page](docs/screenshots/01-front-end.png)

## The blocks

| Block | What it does | Rendered |
| --- | --- | --- |
| `blockkit/callout` | A note with a tone (information, success, warning), a heading and a body | PHP |
| `blockkit/testimonial` | A quote with an author, a role and a 0-5 star rating | PHP |
| `blockkit/stats` | Two to four figures with labels, as a definition list | PHP |
| `blockkit/faq` | Questions as native `<details>` disclosures, plus optional FAQPage JSON-LD | PHP |
| `blockkit/progress` | Labelled bars with real `progressbar` semantics | PHP |

Every block is dynamic: the editor stores attributes, and the front end is built by PHP at render
time. That is the whole point of the plugin, and the reason each block earns it:

- **Callout** — the tone has to be validated. An attribute of `purple` falls back to `info`
  instead of producing a class that matches nothing.
- **Testimonial** — the stars are generated from the rating, so the number of filled stars can
  never drift from the stored value, and the rating is announced as "Rated 4 out of 5".
- **Stats** — a `<dl>` is the correct markup for label/figure pairs, and the column count is
  clamped to 2-4 whatever the attribute says.
- **FAQ** — `<details>` needs no JavaScript and is keyboard- and screen-reader-friendly. The
  `FAQPage` structured data is emitted from the same attributes, so the two cannot disagree, and
  it is encoded with `JSON_HEX_TAG` so a question containing `</script>` cannot break out.
- **Progress** — percentages are clamped to 0-100 and rounded before they reach `aria-valuenow` or
  the inline width, so a hand-edited post cannot produce an invalid bar.

![The same page in the block editor](docs/screenshots/02-editor.png)

## Stack

| Layer | Choice |
| --- | --- |
| CMS | WordPress 6.5+ (tested on 7.1.5) |
| PHP | 8.1+ |
| Blocks | `block.json` + `register_block_type()`, no JSX |
| Editor JS | Plain `wp.element.createElement`, loaded as-is from each block folder |
| Styles | Per-block `style.css` (front end) and `editor.css` where the editor needs its own |
| Tests | `tests/render-test.php`, run inside a real WordPress install |

## Install

Copy the folder into `wp-content/plugins/blockkit` and activate it. There is nothing to build.

```bash
git clone <this-repo> wp-content/plugins/blockkit
wp plugin activate blockkit
```

The blocks appear in the inserter under their own **Blockkit** category.

## Tests

The tests run inside a real WordPress install, so what they check is what WordPress actually
renders:

```bash
wp eval-file tests/render-test.php
```

They render each block through `do_blocks()` with the same serialized markup a post would hold,
then check the HTML: tone fallback, escaping, clamping, empty-row handling, star counts, the
JSON-LD payload, `aria-*` attributes, and that every `block.json` points at files that exist.

Last run: **84 checks, 0 failed**.

There is no PHPUnit and no WP test library, on purpose: the whole suite is one file you can read,
it needs nothing but the plugin and `wp-cli`, and it exits non-zero so it drops into CI as is.

## Layout

```
blockkit.php              plugin header, block registration, inserter category
includes/helpers.php      one_of(), clamp(), rows() - the shared attribute validation
blocks/callout/           block.json, editor.js, editor.asset.php, render.php, style.css
blocks/testimonial/
blocks/stats/             + editor.css
blocks/faq/               + editor.css
blocks/progress/          + editor.css
tests/render-test.php
```

## Decisions worth arguing about

- **No build step.** `@wordpress/scripts` would let the editor code be JSX, and it would also mean
  every clone needs npm, a lockfile and a build before the plugin works. The editor code here is
  `wp.element.createElement` calls: more verbose to write, zero to build, and readable to anyone
  who knows React.
- **`editor.asset.php` in every block.** This is the trap in build-free block development. When
  `block.json` points at `"file:./editor.js"`, WordPress looks for an `editor.asset.php` beside it
  to learn the script's dependencies. Without that file the script is enqueued with no
  dependencies, runs before `window.wp` exists, and every block shows up in the editor as
  "your site doesn't include support for this block" even though the front end renders fine. I hit
  exactly that here; the test suite now checks the file exists and depends on `wp-blocks`.
- **Server rendering for all five.** Static blocks would save a render pass, but every one of these
  blocks has logic that belongs in PHP: validation, escaping, the star count, the schema payload.
- **`wp_kses_post()` on rich text, `esc_html()` on plain text.** Headings and quotes accept inline
  HTML because editors expect `<strong>` to work; author names, labels and figures do not, so they
  are escaped outright.
- **Attribute shapes are never trusted.** `rows()` keeps only the keys a block renders and drops
  rows that are empty or the wrong type, because a post can be edited by hand or imported.
- **No `render_callback` in `blockkit.php`.** Each block's `block.json` names its own `render.php`,
  so a block is a folder and registration is a loop. Adding a sixth block is adding a folder.

## License

MIT. See [LICENSE](LICENSE).
