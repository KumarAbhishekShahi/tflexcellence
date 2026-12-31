# Engineering Excellence · The Final Leap — cPanel deployment guide

This package is the complete PHP site for **excellence.thefinalleap.top**.
It needs PHP 7.4 or newer (8.1+ recommended) and no database.

---

## 1. Create the subdomain

1. Log in to cPanel.
2. Open **Domains** (older cPanel: **Subdomains**) → **Create A New Domain**.
3. Domain: `excellence.thefinalleap.top`
4. Untick "Share document root" if shown. cPanel suggests a document root such as
   `excellence.thefinalleap.top` (that is `/home/YOUR_USER/excellence.thefinalleap.top`). Keep it and note it.
5. Click **Submit**.

> Want a different name, e.g. `ee.thefinalleap.top`? Use it here, then change `site_url` in
> `config.php` and the address in `robots.txt` and `sitemap.xml`.

## 2. Upload and extract

1. Open **File Manager** → click **Settings** (top right) → tick **Show Hidden Files (dotfiles)** → Save.
   This makes the `.htaccess` files visible.
2. Open the subdomain's document root folder from step 1.
3. Click **Upload** and upload `engineering-excellence-site.zip`.
4. Back in File Manager, right-click the zip → **Extract** → extract into the same folder.
5. Check that `index.php` sits **directly** in the document root (not inside a sub-folder).
6. Delete the zip file.

## 3. Turn on HTTPS

1. cPanel → **SSL/TLS Status** → tick `excellence.thefinalleap.top` → **Run AutoSSL**.
2. Wait until the padlock shows (usually a few minutes).

`.htaccess` redirects every visitor to HTTPS. If you see a certificate warning before AutoSSL
finishes, put a `#` in front of the three lines under "Force HTTPS" in `.htaccess`, then remove
the `#` once the certificate is active.

## 4. Choose the PHP version

cPanel → **MultiPHP Manager** → tick the subdomain → choose **PHP 8.1** or newer → **Apply**.

## 5. Set up the "Book a Discovery Call" form

The form emails each enquiry and also saves it to a CSV file.

1. cPanel → **Email Accounts** → create `no-reply@thefinalleap.top`
   (or edit `mail_from` in `config.php` to an address that already exists on this hosting account).
2. cPanel → **Email Deliverability** → make sure SPF and DKIM show as valid for `thefinalleap.top`,
   so enquiries don't land in spam.
3. Open `config.php` in File Manager (right-click → **Edit**) and check:
   - `lead_to` → where enquiries are emailed (default `support@thefinalleap.top`)
   - `mail_from` → the mailbox from step 1
4. Submit one test enquiry on the live site and confirm the email arrives.

**Where saved leads go:** `leads.csv` in a folder called `engineering-excellence-leads`, created
one level **above** the site folder (for example `/home/YOUR_USER/engineering-excellence-leads/`),
so it can never be downloaded from the web. If the host doesn't allow that, it falls back to the
site's `storage/` folder, which `.htaccess` blocks from public access. Download it from File
Manager whenever you need it; it opens in Excel or Google Sheets.

## 6. Optional settings in `config.php`

| Setting | What it does |
|---|---|
| `site_url` | Public address of the site (used for canonical link, sharing image, sitemap) |
| `demo_url` | The live product demo the page links to |
| `img_base` | Where photos load from. Default: `https://thefinalleap.top/assets/img/` |
| `email`, `phone`, `hours` | Contact details shown on the page |
| `send_email` / `save_leads` | Turn emailing or CSV saving on or off |
| `ga_id` | Your Google Analytics 4 ID, e.g. `G-XXXXXXX`. Empty = no analytics |

**Photos** are loaded from your main site (`thefinalleap.top/assets/img/`). If you'd rather host
them here, copy these files into `assets/img/` and set `img_base` to `/assets/img/`:
`software-development-pixabay.jpg`, `analytics-charts-pixabay.jpg`, `teamwork-pixabay.jpg`,
`consulting-team-meeting-pixabay.jpg`. If a photo ever fails to load, the page hides it and the
text next to it widens automatically.

## 7. Link it from thefinalleap.top

Add a link to `https://excellence.thefinalleap.top/` on the main site, for example in the
Engineering Excellence Consulting page and the footer. The subdomain already links back to the
main site's consulting, training, case-study, legal and contact pages.

## 8. Check after go-live

- [ ] Page loads on `https://excellence.thefinalleap.top` with a padlock
- [ ] Chapter links in the top bar jump to the right section
- [ ] Metric search and family filters work; persona and product-tour tabs switch
- [ ] ROI calculator and DORA band sliders update
- [ ] Light/dark toggle (sun/moon button) works
- [ ] Test enquiry arrives by email and appears in `leads.csv`
- [ ] Share preview looks right: paste the URL into LinkedIn's Post Inspector
- [ ] `https://excellence.thefinalleap.top/includes/functions.php` shows **403 Forbidden** (internal files are protected)

## 9. Editing content later

| To change… | Edit… |
|---|---|
| Any of the 37 metrics | `data/metrics.php` |
| Developer / Manager / CTO views and playbooks | `data/personas.php` |
| Industry evidence and frameworks | `data/references.php` |
| Text of a chapter | `includes/sections/<chapter>.php` |
| Header, chapter menu | `includes/header.php` |
| Footer and sources | `includes/footer.php` |
| Colours, fonts, layout | `assets/css/style.css` |
| Interactions | `assets/js/app.js` |

CSS and JS URLs carry their file date, so visitors get your changes immediately; no cache clearing needed.

## 10. Troubleshooting

| Symptom | Fix |
|---|---|
| **500 Internal Server Error** right after upload | Your server may not support a directive in `.htaccess`. Put `#` in front of the `Header always set Content-Security-Policy` line first; if still failing, comment out the whole `<IfModule mod_headers.c>` block. |
| Blank page | PHP version too old. Set PHP 8.1+ in MultiPHP Manager. |
| Form says "could not be sent" | Neither email nor CSV worked. Check `mail_from` exists, and that the folder above the site is writable. |
| Enquiry emails go to spam | Fix SPF/DKIM in Email Deliverability; use a real mailbox for `mail_from`. |
| Photos missing | Check the files exist at `img_base`, or self-host them (section 6). |
| Fonts look plain | The page uses Google Fonts; check nothing on the network blocks `fonts.googleapis.com`. |

## Folder structure

```
index.php            The page
contact.php          Form handler (POST only)
404.php              Not-found page
config.php           Your settings (blocked from the web)
.htaccess            HTTPS, security headers, caching, folder protection
robots.txt, sitemap.xml
assets/css/style.css
assets/js/app.js
assets/img/          favicon.svg, apple-touch-icon.png, og-image.png (sharing image)
data/                metrics.php, personas.php, references.php (blocked from the web)
includes/            functions, head, header, footer, sections/ (blocked from the web)
storage/             fallback lead storage (blocked from the web)
```
