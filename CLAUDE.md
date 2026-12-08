# مدد (Madad): project rules

Read this before changing code. Laravel 12 + Blade, MySQL, Arabic (RTL) and English.

## Code structure (always)

Structure code cleanly: split the UI into small reusable components (one responsibility each), keep logic in hooks/utils separate from markup, no duplicated code, clear file and folder names, and no component over about 150 lines.

How that maps to this project (Blade, not React):

| Rule | Here |
|------|------|
| Small reusable components, one job each | Blade components in `resources/views/components/` (anonymous, `<x-campaign.progress />`) and partials in `resources/views/front/partials/` |
| Logic separate from markup | No queries, math or string building in Blade. Put it in a model accessor, a class in `app/Support/`, a controller, or a helper in `app/helpers.php` |
| "Hooks/utils" | PHP: `app/Support/*` (pure classes), `app/helpers.php` (tiny global helpers). JS: one file per behaviour in `public/js/` (e.g. `amount-picker.js`), never inline `<script>` blocks in views |
| No duplicated code | Used twice? Extract it. Cards, progress bars, amount pickers and page headers each exist once |
| Clear names | Folder = feature (`campaign/`, `home/`), file = what it renders (`progress.blade.php`). No `partial1`, `new`, `temp` |
| Max ~150 lines per file | Views, components, controllers, CSS and JS files. When a file grows past it, split it |

CSS lives in `public/css/madad/` as small files by concern (`tokens`, `header`, `hero`, `campaign`, ...), listed in one place in the layout. Use CSS variables from `tokens.css`; never hard-code a colour or font twice.

## Design rules

From the `frontend-design` skill (anthropics/skills). Make choices for this subject (a donation platform for Gaza), not defaults.

- **Type:** Arabic = IBM Plex Sans Arabic. English = Fraunces for headings, IBM Plex Sans for body. Self-hosted in `public/fonts/`. Line length under 80 characters; serif body gets more line-height.
- **Avoid the generated-page tells:** accenting one word in a headline, all-caps labels, a small label above every heading, numbered markers on content that is not a sequence, identical cards with the same shadow everywhere, "→" on every button.
- **Spend boldness in one place.** On the donation page it is one clear donate button. Everything around it stays quiet, with wide spacing.
- **Motion only when it helps:** answer an action (button text follows the chosen amount). No fade-in on every section. Respect `prefers-reduced-motion`.
- **Quality floor:** responsive to 360px, visible keyboard focus, contrast 4.5:1, touch targets 44px, RTL checked.
- **Copy:** plain verbs, sentence case, say exactly what a button does ("Donate $25"), keep one name for one action through the whole flow.

## Trust and honesty

- Numbers on screen must be real: raised amounts come from completed payments; unit costs come from the campaign's `unit_cost` and `unit_label`, based on published figures noted in `database/seeders/ContentSeeder.php`. Never invent percentages or claims such as "100% reaches families".
- Money is shown through `money()`; amounts use Western digits.

## Workflow

- Work on `develop`. Merge into `main` only after the owner says so.
- Never touch the `charitizex` project.
- Database is MySQL. Tests run on `madad_test`: `php artisan test` (or `sail artisan test`).
- Routes are localized (`/ar`, `/en`). In production use `route:trans:cache`, not `route:cache`.
- Run `npm run build` after changing dashboard (Tailwind) views.
- Commit messages: short imperative title, a few lines of why.
