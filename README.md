# Blue Horizon Beach Resort & Villas – Website

Complete resort website: rooms, resort views, food menu, experiences, 360° tour, gallery, guest login and enquiry form.
**Every guest login, sign-up and enquiry is sent to the owner's WhatsApp (7893638990)** and also saved in the staff page.

## Run on XAMPP (no MySQL needed)
1. Copy the `blue-horizon` folder to `C:\xampp\htdocs\`
2. Start **Apache** in XAMPP
3. Open http://localhost/blue-horizon/
The database file is created automatically in `data/`.

Staff page: http://localhost/blue-horizon/admin.php  (password in `config.php` → `ADMIN_PASSWORD`, change it!)

## Make WhatsApp 100% automatic (free – CallMeBot, 2 minutes)
Without this step the site still works: after an enquiry the guest sees a "Send on WhatsApp" button, and everything is stored in admin.php.

1. On the phone that has WhatsApp number **7893638990**, send this message to **+34 644 51 95 23**:
   `I allow callmebot to send me messages`
2. CallMeBot replies with an **API key**.
3. Open `config.php` and paste it: `define('CALLMEBOT_APIKEY', 'YOUR_KEY');`
4. Done – the next login / enquiry arrives on WhatsApp automatically.
(The server needs internet access. If you host online, make sure cURL is enabled.)

Alternative: official WhatsApp Cloud API – fill the `WHATSAPP_*` settings in `config.php`.

## Things to edit
| What | Where |
|---|---|
| Phone, email, address, map, admin password, login rules | `config.php` |
| Rooms, prices, food menu, views, gallery, reviews, images | `includes/data.php` |
| Colours & layout | `css/style.css` |
| Real 360° photos | save as `assets/beach.jpg`, `assets/pool.jpg`, `assets/sunset.jpg` |
| Hero video | save as `assets/resort-drone.mp4` |

## Files
```
index.php            main page
admin.php            staff page (enquiries, guests, WhatsApp log)
config.php           all settings
api/                 session, register, login, logout, enquiry
includes/            bootstrap (db, helpers), whatsapp, data
css/  js/            style.css, admin.css, app.js, panorama.js
```

## Security built in
Passwords hashed (bcrypt) · CSRF token on every POST · prepared SQL statements · escaped output · login attempt limit · database folder blocked from the web (.htaccess).
