═══START═══
# دلائل الخيرات

# Dalāʾil al-Khayrāt — Web Edition

**Waymarks of Benefits · Guide to Goodness**

A modern, respectful web platform for the classic devotional text **Dalāʾil al-Khayrāt** by **Imam al-Jazuli** (d. 1465).

---

## 🔗 Links

| | |
|---|---|
| **Live site** | https://dalaailul-kheirat.22web.org/?i=1 |
| **GitHub** | https://github.com/AbdulHamid172/dalaailul-kheirat-website |
| **Android app** | https://abdulhamid172.github.io/dalaailul-kheirat-app/ |
| **App source** | https://github.com/AbdulHamid172/dalaailul-kheirat-app |

Dedicated as **Ṣadaqah Jāriyah** (ongoing charity) for the soul of **Ismail Ahmed** — إسماعيل أحمد.

---

## 🏗️ Stack

- **PHP 8.1+** — with PDO prepared statements, secure sessions
- **MySQL 5.7+ / MariaDB 10.3+** — full-text search on Arabic + translation
- **Vanilla CSS + JS** — no framework, no build step
- **Amiri typeface** — bundled locally for reliable Arabic rendering
- **`.htaccess`** — clean URL rewriting, directory listing disabled

---

## ✨ Features

- **The Eight Days** — the complete Dalāʾil cycle
- **The Blessed Rawda** — the description of the Prophet's ﷺ resting place
- **99 Names of Allah** (جَلَّ جَلَالُهُ) **+ 201 Names of the Prophet** (ﷺ)
- **Reader with bookmarks** — save passages per user
- **Search** — Arabic, transliteration, and meaning
- **User accounts** — registration, login, password reset
- **Admin panel** — manage chapters, passages, users, messages, site settings
- **Fully responsive** — desktop, tablet, mobile
- **RTL-aware** — Arabic text renders correctly

---

## 🚀 Local setup

```bash
# 1. Copy this repo into your web server root
git clone https://github.com/AbdulHamid172/dalaailul-kheirat-website.git \
  /opt/lampp/htdocs/Dalaailul-Kheirat.website

# 2. Create the local config
cd /opt/lampp/htdocs/Dalaailul-Kheirat.website
cp config/database.example.php config/database.php
# Then edit config/database.php with your MySQL credentials

# 3. Create the database
mysql -u root -p < database/schema.sql

# 4. Create an admin user via the web UI
#    Visit http://localhost/Dalaailul%20Kheirat/authentication/register.php
#    Then promote to admin:
mysql -u root -p dalailul_khairat -e \
  "UPDATE users SET role='admin' WHERE email='your@email.com';"

# 5. Open http://localhost/Dalaailul%20Kheirat/
