# Client Funnel

A small, password-protected personal CRM for freelancers. Save each client
or lead as a card with their chat link (Fiverr, WhatsApp, Instagram, or
anywhere else), track which funnel stage they're in, and jump straight to
the conversation with one click instead of hunting through apps.

## Features

- **Kanban-style board**: New Lead → Contacted → Active Client → Past Client
- **One-click "Open Chat"** button per card, opens the saved link in a new tab
- **Project details** per client: name, description, budget, deadline
- **Notes** field for conversation history / context
- **Follow-up dates** — cards are flagged when a follow-up is due or overdue
- **Search** by client or project name
- Single password login (no user accounts needed — this is for one person)
- Data stored in a local SQLite file, no external database server needed

## Setup

Requires PHP 8+ with the `pdo_sqlite` extension (bundled with most PHP
installs).

1. **Change the password.** The default is `changeme`. Generate a new hash:

   ```bash
   printf '%s' 'your-new-password' | sha256sum
   ```

   Copy the hex digest (the first field) into `APP_PASSWORD_HASH` in
   `config.php`.

2. **Run it locally** with PHP's built-in server:

   ```bash
   php -S localhost:8000
   ```

   Then open <http://localhost:8000>.

3. **Deploy** by uploading the whole folder to any PHP host (shared hosting,
   a small VPS, etc.). Make sure the `data/` directory is writable — that's
   where `funnel.sqlite` (the database) gets created automatically on first
   run. Nothing else needs configuring.

## How to use it

1. Log in with your password.
2. Click **+ Add Client**, paste in the chat link (e.g. your Fiverr inbox
   conversation URL, a `wa.me/...` link, or an Instagram DM link), pick the
   platform and funnel stage, and save.
3. To reach out again, just click **Open Chat** on their card — it opens the
   saved conversation directly.
4. Drag clients along mentally as your relationship progresses: edit the
   card and move its **Stage** from New Lead → Contacted → Active → Past.
5. Set a **Follow up on** date and the card will flag itself once that date
   arrives, so no lead goes cold.

## Notes on the chat links

Each platform's "share a link to this exact conversation" works a little
differently:

- **Fiverr**: open the conversation in your inbox and copy the URL from
  your browser's address bar.
- **WhatsApp**: use a `https://wa.me/<phone number>` link (opens a chat
  with that number directly). WhatsApp Web doesn't expose per-conversation
  URLs, so the phone-number link is the reliable option.
- **Instagram**: open the DM thread in a browser (instagram.com) and copy
  the URL — mobile app deep links aren't consistent enough to rely on.
